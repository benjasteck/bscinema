<?php

class UserRepository
{
    private mysqli $connection;

    public function __construct(mysqli $connection)
    {
        $this->connection = $connection;
    }

    public function registerUser(
        $name,
        $email,
        $passwordHash,
        $birthday,
        $createdAt,
        $userType
    ) {
        $sql = "INSERT INTO `user`
                (name, email, password_hash, birthday, created_at, user_type)
                VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($this->connection, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "ssssss",
            $name,
            $email,
            $passwordHash,
            $birthday,
            $createdAt,
            $userType
        );

        mysqli_stmt_execute($stmt);

        $userId = mysqli_insert_id($this->connection);

        mysqli_stmt_close($stmt);

        return $userId;
    }

    public function getUserByEmail($email): User|false
    {
        $sql = "SELECT user_id, password_hash, role
                FROM `user`
                WHERE email = ?";

        $stmt = mysqli_prepare($this->connection, $sql);

        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);

        mysqli_stmt_close($stmt);

        return $row ? $this->mapRowToUser($row) : false;
    }

    public function getUserById($userId): User|false
    {
        $sql = "SELECT
                    user_id,
                    name,
                    email,
                    birthday,
                    role,
                    is_member,
                    points,
                    user_type,
                    created_at
                FROM `user`
                WHERE user_id = ?";

        $stmt = mysqli_prepare($this->connection, $sql);

        mysqli_stmt_bind_param($stmt, "i", $userId);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);

        mysqli_stmt_close($stmt);

        return $row ? $this->mapRowToUser($row) : false;
    }

    public function getUserDetails($userId): User|false
    {
        $sql = "SELECT name, email
                FROM `user`
                WHERE user_id = ?";

        $stmt = mysqli_prepare($this->connection, $sql);

        mysqli_stmt_bind_param($stmt, "i", $userId);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);

        mysqli_stmt_close($stmt);

        return $row ? $this->mapRowToUser($row) : false;
    }

    public function getUserPricingInfo($userId): ?User
    {
        $sql = "SELECT is_member, points, user_type
                FROM `user`
                WHERE user_id = ?";

        $stmt = mysqli_prepare($this->connection, $sql);

        mysqli_stmt_bind_param($stmt, "i", $userId);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);

        mysqli_stmt_close($stmt);

        return $row ? $this->mapRowToUser($row) : null;
    }

    public function getUserActiveBookings($userId)
    {
        $sql = "
            SELECT
                pd.plan_id,
                pd.title,
                pd.starts_at,
                pd.ends_at,
                pd.hall_name,
                pd.deadline,
                pd.seat_count,
                pd.paid_count,
                f.poster,
                pt.participant_id,
                p.invite_code AS plan_invite_code,
                CASE
                    WHEN p.organiser_id = pt.user_id THEN 'Organiser'
                    ELSE 'Invited'
                END AS participant_role
            FROM participant pt
            JOIN `plan` p ON p.plan_id = pt.plan_id
            JOIN plan_details pd ON pd.plan_id = p.plan_id
            JOIN showing s ON s.showing_id = p.showing_id
            JOIN film f ON f.film_id = s.film_id
            WHERE pt.user_id = ?
              AND pd.starts_at > NOW()
              AND (
                  p.status = 'confirmed'
                  OR (p.status = 'open' AND p.deadline > NOW())
              )
            ORDER BY pd.starts_at ASC
        ";

        $stmt = mysqli_prepare($this->connection, $sql);

        mysqli_stmt_bind_param($stmt, "i", $userId);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $rows = mysqli_fetch_all($result, MYSQLI_ASSOC);
        mysqli_stmt_close($stmt);

        $bookings = array_map(
            fn(array $row) => $this->mapRowToPlan($row),
            $rows
        );

        return $bookings;
    }

    public function getUserBookingHistory($userId)
    {
        $sql = "
            SELECT
                pd.title,
                pd.starts_at,
                pd.hall_name,
                f.poster,
                (
                    SELECT COUNT(*)
                    FROM participant p2
                    WHERE p2.plan_id = p.plan_id
                ) AS group_size,
                COALESCE(
                    (
                        SELECT SUM(pay.amount)
                        FROM payment pay
                        WHERE pay.invoice_id = i.invoice_id
                          AND pay.paid_for_id = pt.participant_id
                          AND pay.status = 'paid'
                    ),
                    0
                ) / 100 AS amount_paid
            FROM participant pt
            JOIN `plan` p ON p.plan_id = pt.plan_id
            JOIN plan_details pd ON pd.plan_id = p.plan_id
            JOIN showing s ON s.showing_id = p.showing_id
            JOIN film f ON f.film_id = s.film_id
            LEFT JOIN invoice i
                ON i.plan_id = p.plan_id
                AND i.participant_id = pt.participant_id
            WHERE pt.user_id = ?
              AND p.status = 'confirmed'
              AND s.ends_at < NOW()
            ORDER BY s.starts_at DESC
        ";

        $stmt = mysqli_prepare($this->connection, $sql);

        mysqli_stmt_bind_param($stmt, "i", $userId);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $rows = mysqli_fetch_all($result, MYSQLI_ASSOC);

        mysqli_stmt_close($stmt);

        $history = array_map(
            fn(array $row) => $this->mapRowToPlan($row),
            $rows
        );

        return $history;
    }

    public function getUserRole($userId)
    {
        $sql = "SELECT role
                FROM `user`
                WHERE user_id = ?";

        $stmt = mysqli_prepare($this->connection, $sql);

        mysqli_stmt_bind_param($stmt, "i", $userId);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);
        return $row ? $this->mapRowToUser($row) : false;
    }

    private function mapRowToPlan(array $row): PlanViewDto
    {
        $invite = $row['invite_code'] ?? $row['plan_invite_code'] ?? null;
        $plan = new Plan(
            isset($row['plan_id']) ? (int) $row['plan_id'] : null,
            isset($row['organiser_id']) ? (int) $row['organiser_id'] : null,
            isset($row['showing_id']) ? (int) $row['showing_id'] : null,
            isset($row['event_id']) ? (int) $row['event_id'] : null,
            isset($row['offer_id']) ? (int) $row['offer_id'] : null,
            $row['status'] ?? null,
            isset($row['total_price']) ? (int) $row['total_price'] : null,
            $invite,
            $row['created_at'] ?? null,
            $row['deadline'] ?? null,
            $row['confirmed_at'] ?? null
        );
        $dto = new PlanViewDto($plan);
        $title = $row['title'] ?? $row['activity_title'] ?? null;
        if ($title !== null) {
            $dto->setDisplayTitle($title);
        }
        if (isset($row['starts_at'])) {
            $dto->setStartsAt($row['starts_at']);
        } elseif (isset($row['activity_date'])) {
            $dto->setStartsAt($row['activity_date']);
        }
        if (isset($row['ends_at'])) {
            $dto->setEndsAt($row['ends_at']);
        }
        if (isset($row['hall_name'])) {
            $dto->setHallName($row['hall_name']);
        }
        if (isset($row['poster'])) {
            $dto->setPoster($row['poster']);
        }
        if (isset($row['event_picture'])) {
            $dto->setEventPicture($row['event_picture']);
        }
        if (isset($row['seat_count'])) {
            $dto->setSeatCount((int) $row['seat_count']);
        } elseif (isset($row['participant_count'])) {
            $dto->setSeatCount((int) $row['participant_count']);
        }
        if (isset($row['paid_count'])) {
            $dto->setPaidCount((int) $row['paid_count']);
        }
        if (isset($row['participant_id'])) {
            $dto->setParticipantId((int) $row['participant_id']);
        }
        if (isset($row['participant_role'])) {
            $dto->setParticipantRole($row['participant_role']);
        }
        if (isset($row['group_size'])) {
            $dto->setGroupSize((int) $row['group_size']);
        }
        if (isset($row['amount_paid'])) {
            $dto->setAmountPaid((float) $row['amount_paid']);
        }
        if (isset($row['first_name'])) {
            $dto->setFirstName($row['first_name']);
        }
        return $dto;
    }

    private function mapRowToUser(array $row): User
    {
        return new User(
            isset($row['user_id']) ? (int) $row['user_id'] : null,
            $row['name'] ?? null,
            $row['email'] ?? null,
            $row['password_hash'] ?? ($row['password'] ?? null),
            $row['role'] ?? null,
            isset($row['is_member']) ? (bool) $row['is_member'] : null,
            isset($row['points']) ? (int) $row['points'] : null,
            $row['birthday'] ?? null,
            $row['created_at'] ?? null,
            $row['user_type'] ?? null
        );
    }
}
