<?php

class EventRepository
{
    private mysqli $connection;

    public function __construct(mysqli $connection)
    {
        $this->connection = $connection;
    }

    public function getEventForUpdate(int $eventId)
    {
        $sql = "SELECT
                    event_id,
                    hall_id,
                    title,
                    event_start,
                    event_end,
                    base_price,
                    min_attend,
                    max_attend,
                    status
                FROM event
                WHERE event_id = ?
                FOR UPDATE";

        $stmt = mysqli_prepare($this->connection, $sql);

        mysqli_stmt_bind_param($stmt, "i", $eventId);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);
        return $row ? $this->mapRowToEvent($row) : null;
    }



    public function getFeaturedEvents()
    {
        $sql = "SELECT
                e.event_id,
                e.title,
                e.description,
                e.picture_1,
                e.picture_2,
                e.event_start,
                e.event_end,
                e.includes_desc,
                e.base_price,
                e.min_attend,
                e.max_attend,
                h.name AS hall_name
            FROM `event` e
            JOIN hall h ON e.hall_id = h.hall_id
            WHERE e.status IN ('upcoming', 'active')
            AND e.event_end > NOW()
            ORDER BY e.event_id DESC
            LIMIT 2";

        $result = mysqli_query($this->connection, $sql);

        $rows = mysqli_fetch_all($result, MYSQLI_ASSOC);

        $result = [];
        foreach ($rows as $row) {
            $result[] = $this->mapRowToEvent($row);
        }
        return $result;
    }

    public function getAllEvents()
    {
        $sql = "SELECT
                e.event_id,
                e.title,
                e.description,
                e.picture_1,
                e.picture_2,
                e.event_start,
                e.event_end,
                e.includes_desc,
                e.base_price,
                e.min_attend,
                e.max_attend,
                h.name AS hall_name
            FROM `event` e
            JOIN hall h ON e.hall_id = h.hall_id
            WHERE e.status IN ('upcoming', 'active')
            AND e.event_end > NOW()
            ORDER BY e.event_start ASC";

        $result = mysqli_query($this->connection, $sql);

        $rows = mysqli_fetch_all($result, MYSQLI_ASSOC);

        $result = [];
        foreach ($rows as $row) {
            $result[] = $this->mapRowToEvent($row);
        }
        return $result;
    }

    public function getEventTimeline(int $eventId)
    {
        $sql = "SELECT
                title,
                description,
                time_offset
            FROM event_timeline
            WHERE event_id = ?
            ORDER BY event_timeline_id ASC";

        $stmt = mysqli_prepare($this->connection, $sql);
        mysqli_stmt_bind_param($stmt, "i", $eventId);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $timeline = mysqli_fetch_all($result, MYSQLI_ASSOC);

        mysqli_stmt_close($stmt);


        $result = [];
        foreach ($timeline as $row) {
            $result[] = $this->mapRowToEventTimeline($row);
        }
        return $result;
        var_dump([
            'event' => $event,
            'status' => $event?->getStatus(),
            'start' => $event?->getEventStart(),
            'end' => $event?->getEventEnd(),
            'hall' => $event?->getHallId(),
            'min' => $event?->getMinAttend(),
            'max' => $event?->getMaxAttend(),
            'price' => $event?->getBasePrice()
        ]);
        exit;
    }




    private function mapRowToEvent(array $row): Event
    {
        return new Event(
            isset($row['event_id']) ? (int) $row['event_id'] : null,
            isset($row['hall_id']) ? (int) $row['hall_id'] : null,
            $row['title'] ?? null,
            $row['description'] ?? null,
            $row['picture_1'] ?? null,
            $row['picture_2'] ?? null,
            $row['event_start'] ?? null,
            $row['event_end'] ?? null,
            $row['status'] ?? null,
            $row['includes_desc'] ?? null,
            isset($row['base_price']) ? (int) $row['base_price'] : null,
            isset($row['min_attend']) ? (int) $row['min_attend'] : null,
            isset($row['max_attend']) ? (int) $row['max_attend'] : null
        );
    }

    private function mapRowToEventTimeline(array $row): EventTimeline
    {
        return new EventTimeline(
            isset($row['event_timeline_id']) ? (int) $row['event_timeline_id'] : null,
            isset($row['event_id']) ? (int) $row['event_id'] : null,
            $row['title'] ?? null,
            $row['description'] ?? null,
            isset($row['time_offset']) ? (int) $row['time_offset'] : null
        );
    }
}
