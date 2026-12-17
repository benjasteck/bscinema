<?php

class AdminRepository
{
    private mysqli $connection;

    public function __construct(mysqli $connection)
    {
        $this->connection = $connection;
    }

    public function getDashboardStats()
    {
        $sql = "
            SELECT
                (
                    SELECT COALESCE(SUM(amount), 0)
                    FROM payment
                    WHERE status = 'paid'
                    AND DATE(paid_at) = CURDATE()
                ) AS revenue_today,

                (
                    SELECT COUNT(*)
                    FROM plan
                    WHERE DATE(created_at) = CURDATE()
                ) AS bookings_today,

                (
                    SELECT COUNT(*)
                    FROM plan_seat ps
                    JOIN plan p ON p.plan_id = ps.plan_id
                    WHERE p.status = 'confirmed'
                    AND DATE(p.confirmed_at) = CURDATE()
                ) AS seats_confirmed_today,

                (
                    SELECT COUNT(*)
                    FROM plan
                    WHERE status = 'open'
                ) AS open_bookings
        ";

        $result = mysqli_query($this->connection, $sql);

        return mysqli_fetch_assoc($result);
    }
}
