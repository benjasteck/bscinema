<?php

class NewsRepository
{
    private mysqli $connection;

    public function __construct(mysqli $connection)
    {
        $this->connection = $connection;
    }

    public function getLatestNews()
    {
        $sql = "SELECT
                    news_id,
                    title,
                    body,
                    image,
                    published_at
                FROM news
                WHERE status = 'published'
                AND published_at <= NOW()
                ORDER BY published_at DESC
                LIMIT 3";

        $result = mysqli_query($this->connection, $sql);

        $rows = mysqli_fetch_all($result, MYSQLI_ASSOC);
        return array_map(fn(array $row) => $this->mapRowToNews($row), $rows);
    }

    public function getNewsById($newsId)
    {
        $sql = "
            SELECT news_id, title, body, image, published_at
            FROM news
            WHERE news_id = ?
            AND status = 'published'
            LIMIT 1
        ";

        $stmt = mysqli_prepare($this->connection, $sql);
        mysqli_stmt_bind_param($stmt, "i", $newsId);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);
        return $row ? $this->mapRowToNews($row) : false;
    }

    public function getAdminNews()
    {
        $sql = "
            SELECT news_id, title, body, image, published_at, status
            FROM news
            ORDER BY published_at DESC
        ";

        $result = mysqli_query($this->connection, $sql);

        $rows = mysqli_fetch_all($result, MYSQLI_ASSOC);
        return array_map(fn(array $row) => $this->mapRowToNews($row), $rows);
    }

    public function getAdminNewsById($newsId)
    {
        $sql = "
            SELECT news_id, title, body, image, published_at, status
            FROM news
            WHERE news_id = ?
            LIMIT 1
        ";

        $stmt = mysqli_prepare($this->connection, $sql);
        mysqli_stmt_bind_param($stmt, "i", $newsId);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);
        return $row ? $this->mapRowToNews($row) : false;
    }

    public function saveNews(
        $title,
        $body,
        $image,
        $publishedAt,
        $status,
        $newsId = null
    ) {
        if ($newsId) {
            $sql = "
                UPDATE news
                SET title = ?, body = ?, image = ?, published_at = ?, status = ?
                WHERE news_id = ?
            ";

            $stmt = mysqli_prepare($this->connection, $sql);

            mysqli_stmt_bind_param(
                $stmt,
                "sssssi",
                $title,
                $body,
                $image,
                $publishedAt,
                $status,
                $newsId
            );
        } else {
            $sql = "
                INSERT INTO news (title, body, image, published_at, status)
                VALUES (?, ?, ?, ?, ?)
            ";

            $stmt = mysqli_prepare($this->connection, $sql);

            mysqli_stmt_bind_param(
                $stmt,
                "sssss",
                $title,
                $body,
                $image,
                $publishedAt,
                $status
            );
        }

        mysqli_stmt_execute($stmt);

        if (!$newsId) {
            $newsId = mysqli_insert_id($this->connection);
        }

        mysqli_stmt_close($stmt);

        return $newsId;
    }

    public function deleteNews($newsId)
    {
        $sql = "DELETE FROM news WHERE news_id = ?";

        $stmt = mysqli_prepare($this->connection, $sql);
        mysqli_stmt_bind_param($stmt, "i", $newsId);
        mysqli_stmt_execute($stmt);

        $deleted = mysqli_stmt_affected_rows($stmt) > 0;

        mysqli_stmt_close($stmt);

        return $deleted;
    }

    private function mapRowToNews(array $row): News
    {
        return new News(
            isset($row['news_id']) ? (int) $row['news_id'] : null,
            $row['title'] ?? null,
            $row['body'] ?? null,
            $row['image'] ?? null,
            $row['published_at'] ?? null,
            $row['status'] ?? null
        );
    }
}
