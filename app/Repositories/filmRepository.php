<?php

/**
 * Data access for Film.
 * Returns and accepts Film domain objects only.
 * Maps DB rows to objects privately — never leaks arrays of film data upward.
 */
class FilmRepository
{
    private mysqli $connection;

    public function __construct(mysqli $connection)
    {
        $this->connection = $connection;
    }

    public function getFilmById(int $filmId): ?Film
    {
        $sql = "SELECT * FROM film WHERE film_id = ?";
        $stmt = mysqli_prepare($this->connection, $sql);
        mysqli_stmt_bind_param($stmt, "i", $filmId);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);

        if (!$row) {
            return null;
        }

        $film = $this->mapRowToFilm($row);
        $film->setGenres($this->loadGenresForFilm($filmId));
        return $film;
    }


    public function getAllFilms(): array
    {
        $sql = "
            SELECT
                f.film_id,
                f.title,
                f.description,
                f.trailer_url,
                f.poster,
                f.length_mins,
                f.age_rating,
                f.rating,
                f.premiere
            FROM film f
            ORDER BY f.title ASC
        ";

        $result = mysqli_query($this->connection, $sql);
        $films = [];

        while ($row = mysqli_fetch_assoc($result)) {
            $film = $this->mapRowToFilm($row);
            $film->setGenres($this->loadGenresForFilm((int) $row['film_id']));
            $films[] = $film;
        }

        return $films;
    }


    public function save(Film $film, array $genreIds = [])
    {
        $filmId = $film->getFilmId();

        mysqli_begin_transaction($this->connection);

        try {
            //get object properties
            $title = $film->getTitle();
            $description = $film->getDescription();
            $trailerUrl = $film->getTrailerUrl() ?: null;
            $poster = $film->getPoster() ?: null;
            $length = (int) $film->getLengthMins();
            $ageRating = (int) $film->getAgeRating();
            $rating = $film->getRating();
            $premiere = $film->getPremiere() ?: null;
            //if we se a filmid this is an update
            if ($filmId) {
                $sql = "
                    UPDATE film
                    SET title = ?, description = ?, trailer_url = ?, poster = ?,
                        length_mins = ?, age_rating = ?, rating = ?, premiere = ?
                    WHERE film_id = ?
                ";
                $stmt = mysqli_prepare($this->connection, $sql);
                mysqli_stmt_bind_param(
                    $stmt,
                    "ssssiidsi",
                    $title,
                    $description,
                    $trailerUrl,
                    $poster,
                    $length,
                    $ageRating,
                    $rating,
                    $premiere,
                    $filmId
                );
            } else {
                //if theres no id this is a create film
                $sql = "
                    INSERT INTO film (
                        title, description, trailer_url, poster,
                        length_mins, age_rating, rating, premiere
                    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?)
                ";
                $stmt = mysqli_prepare($this->connection, $sql);
                mysqli_stmt_bind_param(
                    $stmt,
                    "ssssiids",
                    $title,
                    $description,
                    $trailerUrl,
                    $poster,
                    $length,
                    $ageRating,
                    $rating,
                    $premiere
                );
            }

            mysqli_stmt_execute($stmt);
            $savedFilmId = $filmId ?: (int) mysqli_insert_id($this->connection);
            mysqli_stmt_close($stmt);

            $film->setFilmId($savedFilmId);
            //delete the genres and insert new ones
            $stmt = mysqli_prepare($this->connection, "DELETE FROM film_genre WHERE film_id = ?");
            mysqli_stmt_bind_param($stmt, "i", $savedFilmId);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);

            if (!empty($genreIds)) {
                $stmt = mysqli_prepare(
                    $this->connection,
                    "INSERT INTO film_genre (film_id, genre_id) VALUES (?, ?)"
                );
                //insert relationship for each genre id
                foreach ($genreIds as $genreId) {
                    $genreId = (int) $genreId;
                    mysqli_stmt_bind_param($stmt, "ii", $savedFilmId, $genreId);
                    mysqli_stmt_execute($stmt);
                }
                mysqli_stmt_close($stmt);
            }

            mysqli_commit($this->connection);
            return $savedFilmId;
        } catch (Throwable $e) {
            mysqli_rollback($this->connection);
            error_log($e->getMessage());
            return false;
        }
    }

    public function deleteFilm(int $filmId): bool
    {
        $sql = "DELETE FROM film WHERE film_id = ?";
        $stmt = mysqli_prepare($this->connection, $sql);
        mysqli_stmt_bind_param($stmt, "i", $filmId);
        $success = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        return $success;
    }


    public function getAllGenres(): array
    {
        $sql = "SELECT genre_id, name FROM genre ORDER BY name ASC";
        $result = mysqli_query($this->connection, $sql);
        $genres = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $genres[] = $this->mapRowToGenre($row);
        }
        return $genres;
    }

    /** @return int[] */
    public function getFilmGenreIds(int $filmId): array
    {
        $sql = "SELECT genre_id FROM film_genre WHERE film_id = ?";
        $stmt = mysqli_prepare($this->connection, $sql);
        mysqli_stmt_bind_param($stmt, "i", $filmId);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $ids = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $ids[] = (int) $row['genre_id'];
        }
        mysqli_stmt_close($stmt);
        return $ids;
    }

    //returns array of castmembers
    public function getFilmCast(int $filmId): array
    {
        $sql = "
            SELECT c.cast_id, c.first_name, c.last_name, cf.role
            FROM cast_film cf
            JOIN `cast` c ON cf.cast_id = c.cast_id
            WHERE cf.film_id = ?
            ORDER BY cf.role, c.last_name
        ";
        $stmt = mysqli_prepare($this->connection, $sql);
        mysqli_stmt_bind_param($stmt, "i", $filmId);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $cast = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $member = new CastMember(
                isset($row['cast_id']) ? (int) $row['cast_id'] : null,
                $row['first_name'] ?? null,
                $row['last_name'] ?? null,
                [$row['role'] ?? '']
            );
            $cast[] = $member;
        }
        mysqli_stmt_close($stmt);
        return $cast;
    }

    public function addGenre(string $name): void
    {
        $stmt = $this->connection->prepare("INSERT INTO genre (name) VALUES (?)");
        if (!$stmt) {
            throw new RuntimeException("Failed to prepare genre insert: " . $this->connection->error);
        }
        $stmt->bind_param("s", $name);
        if (!$stmt->execute()) {
            $error = $stmt->error;
            $stmt->close();
            throw new RuntimeException("Failed to insert genre: " . $error);
        }
        $stmt->close();
    }

    public function deleteGenre(int $genreId): void
    {
        $stmt = $this->connection->prepare("DELETE FROM genre WHERE genre_id = ?");
        if (!$stmt) {
            throw new RuntimeException("Failed to prepare genre delete: " . $this->connection->error);
        }
        $stmt->bind_param("i", $genreId);
        if (!$stmt->execute()) {
            $error = $stmt->error;
            $stmt->close();
            throw new RuntimeException("Failed to delete genre: " . $error);
        }
        $stmt->close();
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
            isset($row['rating']) && $row['rating'] !== null ? (float) $row['rating'] : null,
            $row['premiere'] ?? null
        );

        return $film;
    }

    private function mapRowToGenre(array $row): Genre
    {
        return new Genre(
            isset($row['genre_id']) ? (int) $row['genre_id'] : null,
            $row['name'] ?? null
        );
    }

    /** @return Genre[] */
    private function loadGenresForFilm(int $filmId): array
    {
        $sql = "
            SELECT g.genre_id, g.name
            FROM genre g
            JOIN film_genre fg ON fg.genre_id = g.genre_id
            WHERE fg.film_id = ?
            ORDER BY g.name
        ";
        $stmt = mysqli_prepare($this->connection, $sql);
        mysqli_stmt_bind_param($stmt, "i", $filmId);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $genres = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $genres[] = $this->mapRowToGenre($row);
        }
        mysqli_stmt_close($stmt);
        return $genres;
    }
}
