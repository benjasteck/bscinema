<?php

class ParticipantRepository
{
    private $connection;

    public function __construct($connection)
    {
        $this->connection = $connection;
    }

    public function getPlanParticipants(int $planId): array
    {
        $sql = "
        SELECT
            pt.participant_id,
            pt.plan_id,
            pt.first_name,
            pt.email,
            pt.user_id,
            CASE
                WHEN EXISTS (
                    SELECT 1
                    FROM payment pay
                    WHERE pay.paid_for_id = pt.participant_id
                    AND pay.status = 'paid'
                ) THEN 1
                ELSE 0
            END AS has_paid
        FROM participant pt
        WHERE pt.plan_id = ?
        ORDER BY pt.participant_id
    ";

        $stmt = mysqli_prepare($this->connection, $sql);

        mysqli_stmt_bind_param($stmt, "i", $planId);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $rows = mysqli_fetch_all($result, MYSQLI_ASSOC);

        mysqli_stmt_close($stmt);

        $participants = [];

        foreach ($rows as $row) {
            $participant = $this->mapRowToParticipant($row);

            $participants[] = [
                'participant' => $participant,
                'hasPaid' => (bool) $row['has_paid']
            ];
        }

        return $participants;
    }


    public function getParticipantsInPlan($planId, $payerId, $paidForId)
    {
        $sql = "SELECT participant_id
            FROM participant
            WHERE plan_id = ?
            AND participant_id IN (?, ?)";

        $stmt = mysqli_prepare($this->connection, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "iii",
            $planId,
            $payerId,
            $paidForId
        );

        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $participants = mysqli_fetch_all($result, MYSQLI_ASSOC);

        mysqli_stmt_close($stmt);

        return array_map(fn(array $row) => $this->mapRowToParticipant($row), $participants);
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
}
