<?php

class PlanRepository
{
    private $connection;

    public function __construct($connection)
    {
        $this->connection = $connection;
    }
    public function expireOverduePlans(): void
    {
        $sql = "UPDATE `plan`
            SET status = 'expired'
            WHERE status = 'open'
              AND deadline <= NOW()";

        mysqli_query($this->connection, $sql);
    }
    public function createShowingPlan(
        int $userId,
        int $showingId,
        ?int $offerId,
        int $totalPriceOre,
        string $inviteCode,
        string $deadline
    ) {
        $sql = "INSERT INTO `plan`
                (organiser_id, showing_id, offer_id, total_price,
                 invite_code, created_at, deadline)
                VALUES (?, ?, ?, ?, ?, NOW(), ?)";

        $stmt = mysqli_prepare($this->connection, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "iiiiss",
            $userId,
            $showingId,
            $offerId,
            $totalPriceOre,
            $inviteCode,
            $deadline
        );

        mysqli_stmt_execute($stmt);

        $planId = mysqli_insert_id($this->connection);

        mysqli_stmt_close($stmt);

        return $planId;
    }

    public function createEventPlan(
        int $userId,
        int $eventId,
        int $totalPriceOre,
        string $inviteCode,
        string $deadline
    ) {
        $sql = "INSERT INTO `plan`
                (organiser_id, event_id, total_price,
                 invite_code, created_at, deadline)
                VALUES (?, ?, ?, ?, NOW(), ?)";

        $stmt = mysqli_prepare($this->connection, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "iiiss",
            $userId,
            $eventId,
            $totalPriceOre,
            $inviteCode,
            $deadline
        );

        mysqli_stmt_execute($stmt);

        $planId = mysqli_insert_id($this->connection);

        mysqli_stmt_close($stmt);

        return $planId;
    }


    public function insertPlanPriceLines(int $planId, array $priceLines): bool
    {
        if (empty($priceLines)) {
            return false;
        }

        $sql = "INSERT INTO plan_price_lines
            (plan_id, description, unit_price, sort_order)
            VALUES (?, ?, ?, ?)";

        $stmt = mysqli_prepare($this->connection, $sql);

        foreach ($priceLines as $index => $line) {
            $description = $line->getDescription();
            $unitPrice = $line->getUnitPrice();
            $sortOrder = $line->getSortOrder() ?? $index;

            mysqli_stmt_bind_param(
                $stmt,
                "isdi",
                $planId,
                $description,
                $unitPrice,
                $sortOrder
            );

            mysqli_stmt_execute($stmt);
        }

        mysqli_stmt_close($stmt);

        return true;
    }

    public function getPlanDetailsById(int $planId, int $userId)
    {
        $sql = "SELECT pd.*,
                   p.showing_id,
                   p.event_id,
                   f.poster,
                   f.length_mins,
                   f.age_rating,
                   e.picture_1 AS event_picture,
                   e.picture_2 AS event_picture_2,
                   e.description AS event_description
            FROM plan_details pd
            JOIN `plan` p ON p.plan_id = pd.plan_id
            LEFT JOIN showing s ON s.showing_id = p.showing_id
            LEFT JOIN film f ON f.film_id = s.film_id
            LEFT JOIN `event` e ON e.event_id = p.event_id
            WHERE pd.plan_id = ?
            AND EXISTS (
                SELECT 1
                FROM participant pt
                WHERE pt.plan_id = p.plan_id
                AND pt.user_id = ?
            )";

        $stmt = mysqli_prepare($this->connection, $sql);

        mysqli_stmt_bind_param($stmt, "ii", $planId, $userId);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);
        return $row ? $this->mapRowToPlan($row) : false;
    }

    public function getPlanDetailsByInviteCode(string $inviteCode)
    {
        $sql = "SELECT pd.*,
                   p.showing_id,
                   p.event_id,
                   f.poster,
                   f.length_mins,
                   f.age_rating,
                   e.picture_1 AS event_picture,
                   e.picture_2 AS event_picture_2,
                   e.description AS event_description
            FROM plan_details pd
            JOIN `plan` p ON p.plan_id = pd.plan_id
            LEFT JOIN showing s ON s.showing_id = p.showing_id
            LEFT JOIN film f ON f.film_id = s.film_id
            LEFT JOIN `event` e ON e.event_id = p.event_id
            WHERE p.invite_code = ?
            LIMIT 1";

        $stmt = mysqli_prepare($this->connection, $sql);

        mysqli_stmt_bind_param($stmt, "s", $inviteCode);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);
        return $row ? $this->mapRowToPlan($row) : false;
    }

    public function getPlanActivityIds(int $planId)
    {
        $sql = "SELECT showing_id, event_id
            FROM `plan`
            WHERE plan_id = ?";

        $stmt = mysqli_prepare($this->connection, $sql);

        mysqli_stmt_bind_param($stmt, "i", $planId);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);
        return $row ? $this->mapRowToPlan($row) : false;
    }

    public function getPlanStatusForUpdate(int $planId)
    {
        $sql = "SELECT status, deadline
            FROM `plan`
            WHERE plan_id = ?
            FOR UPDATE";

        $stmt = mysqli_prepare($this->connection, $sql);

        mysqli_stmt_bind_param($stmt, "i", $planId);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);
        return $row ? $this->mapRowToPlan($row) : false;
    }

    public function getPlanForJoining(int $planId)
    {
        $sql = "SELECT
                p.status,
                p.deadline,
                (
                    SELECT COUNT(*)
                    FROM plan_seat ps
                    WHERE ps.plan_id = p.plan_id
                ) AS seat_count
            FROM `plan` p
            WHERE p.plan_id = ?
            FOR UPDATE";

        $stmt = mysqli_prepare($this->connection, $sql);

        mysqli_stmt_bind_param($stmt, "i", $planId);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);
        return $row ? $this->mapRowToPlan($row) : false;
    }

    public function findExistingParticipant(int $planId, ?int $userId, string $email)
    {
        if ($userId !== null) {
            $sql = "SELECT participant_id
                FROM participant
                WHERE plan_id = ?
                AND (user_id = ? OR email = ?)";

            $stmt = mysqli_prepare($this->connection, $sql);

            mysqli_stmt_bind_param(
                $stmt,
                "iis",
                $planId,
                $userId,
                $email
            );
        } else {
            $sql = "SELECT participant_id
                FROM participant
                WHERE plan_id = ?
                AND email = ?
                AND user_id IS NULL";

            $stmt = mysqli_prepare($this->connection, $sql);

            mysqli_stmt_bind_param(
                $stmt,
                "is",
                $planId,
                $email
            );
        }

        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);
        return $row ? $this->mapRowToParticipant($row) : false;
    }

    public function getParticipantCount(int $planId)
    {
        $sql = "SELECT COUNT(*) AS participant_count
            FROM participant
            WHERE plan_id = ?";

        $stmt = mysqli_prepare($this->connection, $sql);

        mysqli_stmt_bind_param($stmt, "i", $planId);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $count = mysqli_fetch_assoc($result);

        mysqli_stmt_close($stmt);

        return (int) $count['participant_count'];
    }

    public function createParticipant(int $planId, ?int $userId, string $firstName, string $email)
    {
        $sql = "INSERT INTO participant
            (plan_id, user_id, first_name, email)
            VALUES (?, ?, ?, ?)";

        $stmt = mysqli_prepare($this->connection, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "iiss",
            $planId,
            $userId,
            $firstName,
            $email
        );

        mysqli_stmt_execute($stmt);

        $participantId = mysqli_insert_id($this->connection);

        mysqli_stmt_close($stmt);

        return $participantId;
    }

    public function getPlanDetailsByParticipant(int $participantId)
    {
        $sql = "SELECT
                pd.*,
                pt.first_name,
                p.showing_id,
                p.event_id,
                f.poster,
                f.length_mins,
                f.age_rating,
                e.picture_1 AS event_picture,
                e.picture_2 AS event_picture_2,
                e.description AS event_description
            FROM plan_details pd
            JOIN `plan` p ON p.plan_id = pd.plan_id
            JOIN participant pt ON pt.plan_id = p.plan_id
            LEFT JOIN showing s ON s.showing_id = p.showing_id
            LEFT JOIN film f ON f.film_id = s.film_id
            LEFT JOIN `event` e ON e.event_id = p.event_id
            WHERE pt.participant_id = ?";

        $stmt = mysqli_prepare($this->connection, $sql);

        mysqli_stmt_bind_param($stmt, "i", $participantId);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);
        return $row ? $this->mapRowToPlan($row) : false;
    }

    public function getOrganiserOpenPlans(int $userId)
    {
        $sql = "SELECT
                p.plan_id,
                p.showing_id,
                p.event_id,
                COALESCE(f.title, e.title) AS title,
                COALESCE(s.starts_at, e.event_start) AS starts_at
            FROM `plan` p
            LEFT JOIN showing s ON s.showing_id = p.showing_id
            LEFT JOIN film f ON f.film_id = s.film_id
            LEFT JOIN `event` e ON e.event_id = p.event_id
            WHERE p.organiser_id = ?
            AND p.status = 'open'
            AND p.deadline > NOW()
            AND COALESCE(s.starts_at, e.event_start) > NOW()
            ORDER BY starts_at ASC";

        $stmt = mysqli_prepare($this->connection, $sql);

        mysqli_stmt_bind_param($stmt, "i", $userId);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $plans = mysqli_fetch_all($result, MYSQLI_ASSOC);

        mysqli_stmt_close($stmt);

        return array_map(fn(array $row) => $this->mapRowToPlan($row), $plans);
    }

    public function getAdminPlans()
    {
        $sql = "
        SELECT
            p.plan_id,
            p.status,
            p.created_at,
            COALESCE(f.title, e.title) AS activity_title,
            COALESCE(s.starts_at, e.event_start) AS activity_date,
            (
                SELECT COUNT(*)
                FROM participant pt
                WHERE pt.plan_id = p.plan_id
            ) AS participant_count
        FROM `plan` p
        LEFT JOIN showing s ON s.showing_id = p.showing_id
        LEFT JOIN film f ON f.film_id = s.film_id
        LEFT JOIN `event` e ON e.event_id = p.event_id
        ORDER BY p.created_at DESC
    ";

        $result = mysqli_query($this->connection, $sql);

        $rows = mysqli_fetch_all($result, MYSQLI_ASSOC);
        return array_map(fn(array $row) => $this->mapRowToPlan($row), $rows);
    }

    private function mapRowToParticipant(array $row): Participant
    {
        $p = new Participant(
            isset($row['participant_id']) ? (int) $row['participant_id'] : null,
            isset($row['plan_id']) ? (int) $row['plan_id'] : null,
            isset($row['user_id']) ? (int) $row['user_id'] : null,
            $row['first_name'] ?? ($row['name'] ?? null),
            $row['email'] ?? null
        );

        return $p;
    }

    private function mapRowToPlanEntity(array $row): Plan
    {
        $invite = $row['invite_code'] ?? $row['plan_invite_code'] ?? null;
        return new Plan(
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
    }

    /**
     * Plan + join fields for UI (strict: display data not on Plan entity).
     */
    private function mapRowToPlan(array $row): PlanViewDto
    {
        $dto = new PlanViewDto($this->mapRowToPlanEntity($row));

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
        if (isset($row['length_mins'])) {
            $dto->setLengthMins((int) $row['length_mins']);
        }
        if (isset($row['age_rating'])) {
            $dto->setAgeRating((int) $row['age_rating']);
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
}
