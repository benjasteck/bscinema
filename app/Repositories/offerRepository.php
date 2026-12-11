<?php
class OfferRepository
{
    private mysqli $connection;

    public function __construct(mysqli $connection)
    {
        $this->connection = $connection;
    }

    public function getAvailableOfferForUser(int $offerId, int $userId)
    {
        $sql = "SELECT o.*
            FROM offer o
            JOIN user_offer uo ON o.offer_id = uo.offer_id
            WHERE o.offer_id = ?
            AND uo.user_id = ?
            AND uo.is_redeemed = 0
            AND uo.expires_at > NOW()
            AND o.valid_from <= NOW()
            AND o.valid_till > NOW()";

        $stmt = mysqli_prepare($this->connection, $sql);

        mysqli_stmt_bind_param($stmt, "ii", $offerId, $userId);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);
        return $row ? $this->mapRowToOffer($row) : null;
    }

    public function getAvailableOffers(int $userId): array
    {
        $sql = "
            SELECT
                o.offer_id,
                o.title,
                o.description,
                o.discount_type,
                o.discount_value,
                o.valid_till,
                o.min_people,
                o.required_user_type,
                o.min_points,
                o.req_member
            FROM offer o
            JOIN `user` u ON u.user_id = ?
            WHERE o.valid_from <= NOW()
              AND o.valid_till > NOW()
              AND (o.required_user_type IS NULL OR o.required_user_type = u.user_type)
              AND (o.min_points IS NULL OR u.points >= o.min_points)
              AND (o.req_member = 0 OR u.is_member = 1)
              AND NOT EXISTS (
                  SELECT 1
                  FROM user_offer uo
                  WHERE uo.user_id = u.user_id
                    AND uo.offer_id = o.offer_id
              )
            ORDER BY o.valid_till ASC
        ";

        $stmt = mysqli_prepare($this->connection, $sql);
        mysqli_stmt_bind_param($stmt, "i", $userId);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $offers = [];

        while ($row = mysqli_fetch_assoc($result)) {
            $offers[] = $this->mapRowToOffer($row);  // new Offer(...)
        }

        mysqli_stmt_close($stmt);

        return $offers;
    }

    public function claimOffer(int $userId, int $offerId)
    {
        $sql = "
            INSERT INTO user_offer (user_id, offer_id, expires_at)
            SELECT
                u.user_id,
                o.offer_id,
                o.valid_till
            FROM `user` u
            JOIN offer o ON o.offer_id = ?
            WHERE u.user_id = ?
              AND o.valid_from <= NOW()
              AND o.valid_till > NOW()
              AND (o.required_user_type IS NULL OR o.required_user_type = u.user_type)
              AND (o.min_points IS NULL OR u.points >= o.min_points)
              AND (o.req_member = 0 OR u.is_member = 1)
              AND NOT EXISTS (
                  SELECT 1
                  FROM user_offer uo
                  WHERE uo.user_id = u.user_id
                    AND uo.offer_id = o.offer_id
              )
        ";

        $stmt = mysqli_prepare($this->connection, $sql);
        mysqli_stmt_bind_param($stmt, "ii", $offerId, $userId);
        mysqli_stmt_execute($stmt);

        $claimed = mysqli_stmt_affected_rows($stmt) === 1;

        mysqli_stmt_close($stmt);

        return $claimed;
    }

    public function getAllActiveOffers()
    {
        $sql = "
            SELECT
                offer_id,
                title,
                description,
                discount_type,
                discount_value,
                valid_from,
                valid_till,
                min_people,
                required_user_type,
                min_points,
                req_member
            FROM offer
            WHERE valid_from <= NOW()
              AND valid_till > NOW()
            ORDER BY valid_till ASC
        ";

        $result = mysqli_query($this->connection, $sql);

        $rows = mysqli_fetch_all($result, MYSQLI_ASSOC);
        return array_map(fn(array $row) => $this->mapRowToOffer($row), $rows);
    }
    public function getPersonalOfferForUser(int $userId)
    {
        $sql = "
        SELECT
            o.offer_id,
            o.title,
            o.description,
            o.discount_type,
            o.discount_value,
            uo.expires_at
        FROM user_offer uo
        JOIN offer o ON uo.offer_id = o.offer_id
        WHERE uo.user_id = ?
          AND uo.is_redeemed = 0
          AND uo.expires_at > NOW()
          AND o.valid_from <= NOW()
          AND o.valid_till > NOW()
          AND o.min_people IS NULL
        LIMIT 1
    ";

        $stmt = mysqli_prepare($this->connection, $sql);

        mysqli_stmt_bind_param($stmt, "i", $userId);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);
        return $row ? $this->mapRowToOffer($row) : null;
    }

    private function mapRowToOffer(array $row): Offer
    {
        return new Offer(
            isset($row['offer_id']) ? (int) $row['offer_id'] : null,
            $row['title'] ?? null,
            $row['description'] ?? null,
            $row['discount_type'] ?? null,
            isset($row['discount_value']) ? (float) $row['discount_value'] : null,
            $row['valid_from'] ?? null,
            $row['valid_till'] ?? null,
            isset($row['min_people']) ? (int) $row['min_people'] : null,
            $row['required_user_type'] ?? null,
            isset($row['min_points']) ? (int) $row['min_points'] : null,
            isset($row['req_member']) ? (bool) $row['req_member'] : null
        );
    }
}
