<?php

class ShowingRepository
{
    private mysqli $connection;

    public function __construct(mysqli $connection)
    {
        $this->connection = $connection;
    }
    //: array to force array return
    public function getUpcomingShowingsByFilm(int $filmId): array
    {
        $sql = "SELECT showing_id, film_id, hall_id, starts_at, ends_at, base_price
                FROM showing
                WHERE film_id = ?
                AND starts_at > NOW()
                ORDER BY starts_at ASC";

        $stmt = mysqli_prepare($this->connection, $sql);

        mysqli_stmt_bind_param($stmt, "i", $filmId);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $rows = mysqli_fetch_all($result, MYSQLI_ASSOC);

        mysqli_stmt_close($stmt);

        return array_map(fn(array $row) => $this->mapRowToShowing($row), $rows);
    }
    //gets films with upcoming showings
    public function getNowShowing(): array
    {
        $sql = "SELECT
                f.film_id,
                f.title,
                f.poster,
                MIN(s.base_price) AS starting_price,
                MIN(s.starts_at) AS next_showing
            FROM film f
            JOIN showing s ON f.film_id = s.film_id
            WHERE s.starts_at > NOW()
            GROUP BY f.film_id, f.title, f.poster
            ORDER BY next_showing ASC";

        $result = mysqli_query($this->connection, $sql);
        $rows = mysqli_fetch_all($result, MYSQLI_ASSOC);
        return array_map(function (array $row) {
            $film = new Film(
                isset($row['film_id']) ? (int) $row['film_id'] : null,
                $row['title'] ?? null,
                null,
                null,
                $row['poster'] ?? null,
                null,
                null,
                null,
                null
            );
            $startingPrice = isset($row['starting_price']) ? (float) $row['starting_price'] : null;
            return new FilmCardDto($film, $startingPrice);
        }, $rows);
    }


    public function getShowingsByDate(string $date): array
    {
        $sql = "SELECT
                f.film_id,
                f.title,
                f.description,
                f.poster,
                f.length_mins,
                f.age_rating,
                f.rating,
                s.showing_id,
                s.film_id AS showing_film_id,
                s.hall_id,
                s.starts_at,
                s.ends_at,
                s.base_price,
                h.name AS hall_name,
                (
                    SELECT GROUP_CONCAT(g.name SEPARATOR ', ')
                    FROM film_genre fg
                    JOIN genre g ON fg.genre_id = g.genre_id
                    WHERE fg.film_id = f.film_id
                ) AS genres
            FROM film f
            JOIN showing s ON f.film_id = s.film_id
            JOIN hall h ON s.hall_id = h.hall_id
            WHERE s.starts_at >= ?
              AND s.starts_at < DATE_ADD(?, INTERVAL 1 DAY)
              AND s.starts_at > NOW()
            ORDER BY f.title, s.starts_at";

        $stmt = mysqli_prepare($this->connection, $sql);
        mysqli_stmt_bind_param($stmt, "ss", $date, $date);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $rows = mysqli_fetch_all($result, MYSQLI_ASSOC);
        mysqli_stmt_close($stmt);

        // Each row is a showing with film data — return Showing objects enriched with film fields via Film
        $result = [];

        foreach ($rows as $row) {
            $showing = $this->mapRowToShowing($row);
            $film = $this->mapRowToFilm($row);

            $result[] = [
                'showing' => $showing,
                'film' => $film,
            ];
        }

        return $result;
    }

    public function getShowingById(int $showingId): ?Showing
    {
        $sql = "SELECT
                showing_id,
                film_id,
                hall_id,
                starts_at,
                ends_at,
                base_price
            FROM showing
            WHERE showing_id = ?";

        $stmt = mysqli_prepare($this->connection, $sql);
        mysqli_stmt_bind_param($stmt, "i", $showingId);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);

        mysqli_stmt_close($stmt);

        return $row ? $this->mapRowToShowing($row) : null;
    }
    public function getShowingsByFilmId(int $filmId): array
    {
        $sql = "SELECT
                showing_id,
                film_id,
                hall_id,
                starts_at,
                ends_at,
                base_price
            FROM showing
            WHERE film_id = ?
            AND starts_at >= NOW()
            ORDER BY starts_at ASC";

        $stmt = mysqli_prepare($this->connection, $sql);
        mysqli_stmt_bind_param($stmt, "i", $filmId);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        $showings = [];

        while ($row = mysqli_fetch_assoc($result)) {
            $showings[] = $this->mapRowToShowing($row);
        }

        mysqli_stmt_close($stmt);

        return $showings;
    }
    //gets a list of all showings allowing to switch between past and all
    public function getAllShowings($futureOnly = false)
    {
        $sql = "
        SELECT
            s.showing_id,
            s.film_id,
            s.hall_id,
            s.starts_at,
            s.ends_at,
            s.base_price,
            f.title AS film_title,
            h.name AS hall_name,
            (
                SELECT COUNT(*)
                FROM plan p
                WHERE p.showing_id = s.showing_id
            ) AS plan_count
        FROM showing s
        JOIN film f ON f.film_id = s.film_id
        JOIN hall h ON h.hall_id = s.hall_id
    ";

        if ($futureOnly) {
            $sql .= " WHERE s.starts_at > NOW()";
        }

        $sql .= " ORDER BY s.starts_at ASC";

        $result = mysqli_query($this->connection, $sql);
        $rows = mysqli_fetch_all($result, MYSQLI_ASSOC);

        return array_map(
            fn(array $row) => $this->mapRowToShowingListDto($row),
            $rows
        );
    }

    //check if a showing already has bookings
    public function hasBookings(int $showingId)
    {
        $sql = "SELECT COUNT(*) AS plan_count
            FROM plan
            WHERE showing_id = ?";

        $stmt = mysqli_prepare($this->connection, $sql);

        mysqli_stmt_bind_param($stmt, "i", $showingId);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);

        mysqli_stmt_close($stmt);

        return $row['plan_count'] > 0;
    }

    public function hasOverlappingShowing(int $hallId, string $startsAt, string $endsAt, ?int $showingId = null)
    {
        $sql = "SELECT COUNT(*) AS conflict_count
            FROM showing
            WHERE hall_id = ?
            AND starts_at < ?
            AND ends_at > ?";

        if ($showingId) {
            $sql .= " AND showing_id != ?";
        }

        $stmt = mysqli_prepare($this->connection, $sql);

        if ($showingId) {
            mysqli_stmt_bind_param($stmt, "issi", $hallId, $endsAt, $startsAt, $showingId);
        } else {
            mysqli_stmt_bind_param($stmt, "iss", $hallId, $endsAt, $startsAt);
        }

        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);

        mysqli_stmt_close($stmt);

        return $row['conflict_count'] > 0;
    }

    public function saveShowing(int $filmId, int $hallId, string $startsAt, string $endsAt, float $basePrice, ?int $showingId = null)
    {
        if ($showingId) {
            $sql = "UPDATE showing
                SET film_id = ?,
                    hall_id = ?,
                    starts_at = ?,
                    ends_at = ?,
                    base_price = ?
                WHERE showing_id = ?";
        } else {
            $sql = "INSERT INTO showing (
                    film_id,
                    hall_id,
                    starts_at,
                    ends_at,
                    base_price
                )
                VALUES (?, ?, ?, ?, ?)";
        }

        $stmt = mysqli_prepare($this->connection, $sql);

        if ($showingId) {
            mysqli_stmt_bind_param(
                $stmt,
                "iissdi",
                $filmId,
                $hallId,
                $startsAt,
                $endsAt,
                $basePrice,
                $showingId
            );
        } else {
            mysqli_stmt_bind_param(
                $stmt,
                "iissd",
                $filmId,
                $hallId,
                $startsAt,
                $endsAt,
                $basePrice
            );
        }

        try {
            $success = mysqli_stmt_execute($stmt);
        } catch (mysqli_sql_exception $e) {
            if (str_contains($e->getMessage(), 'already booked')) {
                return 'overlap';
            }
            throw $e;
        }

        mysqli_stmt_close($stmt);

        return $success;
    }

    public function deleteShowing(int $showingId)
    {
        $sql = "DELETE FROM showing WHERE showing_id = ?";

        $stmt = mysqli_prepare($this->connection, $sql);

        mysqli_stmt_bind_param($stmt, "i", $showingId);
        $success = mysqli_stmt_execute($stmt);

        mysqli_stmt_close($stmt);

        return $success;
    }
    public function getShowingSeats(int $showingId): array
    {
        $sql = "SELECT
                s.seat_id,
                s.row_num,
                s.seat_number,
                s.hall_id,
                CASE
                    WHEN EXISTS (
                        SELECT 1
                        FROM plan_seat ps
                        JOIN plan p ON ps.plan_id = p.plan_id
                        WHERE ps.seat_id = s.seat_id
                        AND p.showing_id = ?
                        AND (
                            p.status = 'confirmed'
                            OR (p.status = 'open' AND p.deadline > NOW())
                        )
                    )
                    THEN 0
                    ELSE 1
                END AS available
            FROM seat s
            JOIN showing sh ON s.hall_id = sh.hall_id
            WHERE sh.showing_id = ?
            ORDER BY s.row_num, s.seat_number";

        $stmt = mysqli_prepare($this->connection, $sql);
        mysqli_stmt_bind_param($stmt, "ii", $showingId, $showingId);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $seats = [];

        while ($row = mysqli_fetch_assoc($result)) {
            $seat = new Seat(
                (int) $row['seat_id'],
                (int) $row['row_num'],
                (int) $row['seat_number'],
                (int) $row['hall_id']
            );

            $seats[] = new ShowingSeat(
                $seat,
                (int) $row['available'] === 1 ? 'available' : 'occupied'
            );
        }

        mysqli_stmt_close($stmt);

        return $seats;
    }

    public function getShowingForUpdate(int $showingId): ?Showing
    {
        $sql = "SELECT showing_id, film_id, hall_id, starts_at, ends_at, base_price
                FROM showing
                WHERE showing_id = ?
                FOR UPDATE";

        $stmt = mysqli_prepare($this->connection, $sql);
        mysqli_stmt_bind_param($stmt, "i", $showingId);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);

        mysqli_stmt_close($stmt);

        return $row ? $this->mapRowToShowing($row) : null;
    }

    public function getShowingSummary(): array
    {
        $sql = "
        SELECT *
        FROM showing_summary
        ORDER BY starts_at ASC
    ";

        $result = mysqli_query($this->connection, $sql);
        $rows = mysqli_fetch_all($result, MYSQLI_ASSOC);

        return array_map(
            fn(array $row) => $this->mapRowToShowingSummaryDto($row),
            $rows
        );
    }

    public function hasShowingsForFilm(int $filmId): bool
    {
        $sql = "SELECT COUNT(*) AS showing_count
            FROM showing
            WHERE film_id = ?"; // check whether your table is named `showing` or `showings`

        $stmt = mysqli_prepare($this->connection, $sql);
        mysqli_stmt_bind_param($stmt, "i", $filmId);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);

        mysqli_stmt_close($stmt);

        return ((int) ($row['showing_count'] ?? 0)) > 0;
    }
    public function getShowingFilmOptions(): array
    {
        $sql = "SELECT film_id, title FROM film ORDER BY title ASC";
        $result = mysqli_query($this->connection, $sql);
        $rows = mysqli_fetch_all($result, MYSQLI_ASSOC);
        return array_map(
            fn(array $row) => $this->mapRowToFilm($row),
            $rows
        );
    }

    public function getShowingHallOptions(): array
    {
        $sql = "SELECT hall_id, name FROM hall ORDER BY name ASC";
        $result = mysqli_query($this->connection, $sql);
        $rows = mysqli_fetch_all($result, MYSQLI_ASSOC);
        return array_map(fn(array $row) => $this->mapRowToHall($row), $rows);
    }

    private function mapRowToShowing(array $row): Showing
    {
        return new Showing(
            isset($row['showing_id']) ? (int) $row['showing_id'] : null,
            isset($row['film_id']) ? (int) $row['film_id'] : null,
            isset($row['hall_id']) ? (int) $row['hall_id'] : null,
            $row['starts_at'] ?? null,
            $row['ends_at'] ?? null,
            isset($row['base_price']) ? (float) $row['base_price'] : null
        );
    }

    private function mapRowToShowingListDto(array $row): ShowingListDto
    {
        return new ShowingListDto(
            $this->mapRowToShowing($row),
            $row['film_title'] ?? $row['title'] ?? null,
            $row['hall_name'] ?? null,
            isset($row['plan_count']) ? (int) $row['plan_count'] : null
        );
    }

    private function mapRowToShowingSummaryDto(array $row): ShowingSummaryDto
    {
        return new ShowingSummaryDto(
            $this->mapRowToShowing($row),
            $row['film_title'] ?? $row['title'] ?? null,
            $row['hall_name'] ?? null,
            isset($row['total_seats']) ? (int) $row['total_seats'] : null,
            isset($row['confirmed_seats']) ? (int) $row['confirmed_seats'] : null,
            isset($row['held_seats']) ? (int) $row['held_seats'] : null,
            isset($row['free_seats']) ? (int) $row['free_seats'] : null,
            isset($row['revenue']) ? (float) $row['revenue'] : null
        );
    }

    private function mapRowToHall(array $row): Hall
    {
        return new Hall(
            isset($row['hall_id']) ? (int) $row['hall_id'] : null,
            $row['name'] ?? null,
            $row['description'] ?? null,
            $row['photo'] ?? null
        );
    }

    private function mapRowToFilm(array $row): Film
    {
        $film = new Film(
            isset($row['film_id']) ? (int) $row['film_id'] : null,
            $row['title'] ?? null,
            $row['description'] ?? null,
            $row['trailer_url'] ?? null,
            $row['poster'] ?? null,
            isset($row['length_mins']) ? (int) $row['length_mins'] : null,
            isset($row['age_rating']) ? (int) $row['age_rating'] : null,
            isset($row['rating']) ? (float) $row['rating'] : null,
            $row['premiere'] ?? null
        );

        return $film;
    }
}
