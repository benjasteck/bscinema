<?php

class HallRepository
{
    private mysqli $connection;

    public function __construct(mysqli $connection)
    {
        $this->connection = $connection;
    }

    public function lockHall(int $hallId): ?Hall
    {
        $sql = "SELECT hall_id, name, description, photo
                FROM hall
                WHERE hall_id = ?
                FOR UPDATE";

        $stmt = mysqli_prepare($this->connection, $sql);
        mysqli_stmt_bind_param($stmt, "i", $hallId);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);

        mysqli_stmt_close($stmt);

        return $row ? $this->mapRowToHall($row) : null;
    }

    public function getHallById(int $hallId): ?Hall
    {
        $sql = "SELECT hall_id, name, description, photo
                FROM hall
                WHERE hall_id = ?";

        $stmt = mysqli_prepare($this->connection, $sql);
        mysqli_stmt_bind_param($stmt, "i", $hallId);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);

        mysqli_stmt_close($stmt);

        return $row ? $this->mapRowToHall($row) : null;
    }


    public function getCinemaStats()
    {
        $sql = "
        SELECT
            COUNT(DISTINCT h.hall_id) AS hall_count,
            COUNT(s.seat_id) AS seat_count
        FROM hall h
        LEFT JOIN seat s ON h.hall_id = s.hall_id
    ";

        $result = mysqli_query($this->connection, $sql);

        return mysqli_fetch_assoc($result) ?: false;
    }

    public function getAllHalls(): array
    {
        $sql = "
        SELECT
            h.hall_id,
            h.name,
            h.description,
            h.photo,
            COUNT(s.seat_id) AS seat_count
        FROM hall h
        LEFT JOIN seat s ON h.hall_id = s.hall_id
        GROUP BY h.hall_id, h.name, h.description, h.photo
        ORDER BY h.hall_id ASC
    ";

        $result = mysqli_query($this->connection, $sql);

        $rows = mysqli_fetch_all($result, MYSQLI_ASSOC);
        return array_map(fn(array $row) => $this->mapRowToHallListItem($row), $rows);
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
    private function mapRowToHallListItem(array $row): HallListItem
    {
        return new HallListItem(
            $this->mapRowToHall($row),
            isset($row['seat_count']) ? (int) $row['seat_count'] : null
        );
    }
}
