<?php

class SeatRepository
{
    private $connection;

    public function __construct($connection)
    {
        $this->connection = $connection;
    }

    public function getAvailableSeats($hallId, $startsAt, $endsAt)
    {
        $sql = "SELECT s.seat_id, s.row_num, s.seat_number
                FROM seat s
                WHERE s.hall_id = ?
                AND NOT EXISTS (
                    SELECT 1
                    FROM plan_seat ps
                    JOIN `plan` p ON p.plan_id = ps.plan_id
                    LEFT JOIN showing sh ON p.showing_id = sh.showing_id
                    LEFT JOIN `event` e ON p.event_id = e.event_id
                    WHERE ps.seat_id = s.seat_id
                    AND (
                        p.status = 'confirmed'
                        OR (p.status = 'open' AND p.deadline > NOW())
                    )
                    AND COALESCE(sh.starts_at, e.event_start) < ?
                    AND COALESCE(sh.ends_at, e.event_end) > ?
                )
                ORDER BY s.row_num, s.seat_number";

        $stmt = mysqli_prepare($this->connection, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "iss",
            $hallId,
            $endsAt,
            $startsAt
        );

        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $seats = mysqli_fetch_all($result, MYSQLI_ASSOC);

        mysqli_stmt_close($stmt);

        return array_map(fn(array $row) => $this->mapRowToSeat($row), $seats);
    }

    public function assignSeatsToPlan(int $planId, array $seats): void
    {
        $sql = "INSERT INTO plan_seat (seat_id, plan_id)
                VALUES (?, ?)";

        $stmt = mysqli_prepare($this->connection, $sql);

        foreach ($seats as $seat) {
            $seatId = (int) $seat->getSeatId();
            mysqli_stmt_bind_param($stmt, "ii", $seatId, $planId);

            mysqli_stmt_execute($stmt);
        }

        mysqli_stmt_close($stmt);
    }

    public function getPlanSeats($planId)
    {
        $sql = "
        SELECT
            s.seat_id,
            s.row_num,
            s.seat_number
        FROM plan_seat ps
        JOIN seat s ON s.seat_id = ps.seat_id
        WHERE ps.plan_id = ?
        ORDER BY s.row_num, s.seat_number
    ";

        $stmt = mysqli_prepare($this->connection, $sql);

        mysqli_stmt_bind_param($stmt, "i", $planId);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $seats = mysqli_fetch_all($result, MYSQLI_ASSOC);

        mysqli_stmt_close($stmt);

        return array_map(fn(array $row) => $this->mapRowToSeat($row), $seats);
    }


    public function getPlanSeatMap(int $planId): array
    {
        $sql = "SELECT
                s.seat_id,
                s.row_num,
                s.seat_number,
                s.hall_id,
                CASE
                    WHEN EXISTS (
                        SELECT 1
                        FROM plan_seat mine
                        WHERE mine.plan_id = cp.plan_id
                        AND mine.seat_id = s.seat_id
                    ) THEN 'mine'

                    WHEN EXISTS (
                        SELECT 1
                        FROM plan_seat ps
                        JOIN `plan` op ON op.plan_id = ps.plan_id
                        LEFT JOIN showing os ON os.showing_id = op.showing_id
                        LEFT JOIN `event` oe ON oe.event_id = op.event_id
                        WHERE ps.seat_id = s.seat_id
                        AND op.plan_id != cp.plan_id
                        AND (
                            op.status = 'confirmed'
                            OR (op.status = 'open' AND op.deadline > NOW())
                        )
                        AND COALESCE(os.starts_at, oe.event_start)
                            < COALESCE(cs.ends_at, ce.event_end)
                        AND COALESCE(os.ends_at, oe.event_end)
                            > COALESCE(cs.starts_at, ce.event_start)
                    ) THEN 'occupied'

                    ELSE 'available'
                END AS seat_status

            FROM `plan` cp
            LEFT JOIN showing cs ON cs.showing_id = cp.showing_id
            LEFT JOIN `event` ce ON ce.event_id = cp.event_id
            JOIN seat s ON s.hall_id = COALESCE(cs.hall_id, ce.hall_id)

            WHERE cp.plan_id = ?
            ORDER BY s.row_num, s.seat_number";

        $stmt = mysqli_prepare($this->connection, $sql);
        mysqli_stmt_bind_param($stmt, "i", $planId);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $rows = mysqli_fetch_all($result, MYSQLI_ASSOC);

        mysqli_stmt_close($stmt);

        $seatMap = [];

        foreach ($rows as $row) {
            $seat = new Seat(
                seatId: (int) $row['seat_id'],
                rowNum: (int) $row['row_num'],
                seatNumber: (int) $row['seat_number'],
                hallId: (int) $row['hall_id']
            );

            $seatMap[] = new ShowingSeat(
                seat: $seat,
                status: $row['seat_status']
            );
        }

        return $seatMap;
    }


    public function getPlanSeatCount($planId)
    {
        $sql = "SELECT COUNT(*) AS seat_count
            FROM plan_seat
            WHERE plan_id = ?";

        $stmt = mysqli_prepare($this->connection, $sql);

        mysqli_stmt_bind_param($stmt, "i", $planId);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);

        mysqli_stmt_close($stmt);

        return (int) $row['seat_count'];
    }

    public function getHallSeats($hallId)
    {
        $sql = "SELECT seat_id, row_num, seat_number
            FROM seat
            WHERE hall_id = ?
            ORDER BY row_num, seat_number";

        $stmt = mysqli_prepare($this->connection, $sql);

        mysqli_stmt_bind_param($stmt, "i", $hallId);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $seats = mysqli_fetch_all($result, MYSQLI_ASSOC);

        mysqli_stmt_close($stmt);

        return array_map(fn(array $row) => $this->mapRowToSeat($row), $seats);
    }

    public function isSeatOccupied($seatId, $planId, $startsAt, $endsAt)
    {
        $sql = "SELECT COUNT(*) AS occupied
            FROM plan_seat ps
            JOIN `plan` p ON p.plan_id = ps.plan_id
            LEFT JOIN showing sh ON sh.showing_id = p.showing_id
            LEFT JOIN `event` e ON e.event_id = p.event_id
            WHERE ps.seat_id = ?
            AND p.plan_id != ?
            AND (
                p.status = 'confirmed'
                OR (p.status = 'open' AND p.deadline > NOW())
            )
            AND COALESCE(sh.starts_at, e.event_start) < ?
            AND COALESCE(sh.ends_at, e.event_end) > ?";

        $stmt = mysqli_prepare($this->connection, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "iiss",
            $seatId,
            $planId,
            $endsAt,
            $startsAt
        );

        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);

        mysqli_stmt_close($stmt);

        return (int) $row['occupied'] > 0;
    }

    public function removeSeatsFromPlan($planId)
    {
        $sql = "DELETE FROM plan_seat
            WHERE plan_id = ?";

        $stmt = mysqli_prepare($this->connection, $sql);

        mysqli_stmt_bind_param($stmt, "i", $planId);
        mysqli_stmt_execute($stmt);

        mysqli_stmt_close($stmt);

        return true;
    }

    private function mapRowToSeat(array $row): Seat
    {
        return new Seat(
            isset($row['seat_id']) ? (int) $row['seat_id'] : null,
            isset($row['row_num']) ? (int) $row['row_num'] : null,
            isset($row['seat_number']) ? (int) $row['seat_number'] : null,
            isset($row['hall_id']) ? (int) $row['hall_id'] : null
        );
    }
}
