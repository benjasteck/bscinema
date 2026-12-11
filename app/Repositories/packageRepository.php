<?php

class PackageRepository
{
    private $connection;

    public function __construct($connection)
    {
        $this->connection = $connection;
    }

    public function getPlanPackages(int $planId)
    {
        $sql = "SELECT
                    pp.package_id,
                    pp.status,
                    pp.price,
                    p.title,
                    p.description
                FROM plans_package pp
                JOIN package p ON pp.package_id = p.package_id
                WHERE pp.plan_id = ?
                AND pp.status IN ('held', 'confirmed')
                ORDER BY p.title ASC";

        $stmt = mysqli_prepare($this->connection, $sql);

        mysqli_stmt_bind_param($stmt, "i", $planId);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $packages = mysqli_fetch_all($result, MYSQLI_ASSOC);

        mysqli_stmt_close($stmt);

        return array_map(fn(array $row) => $this->mapRowToPackage($row), $packages);
    }

    public function removePlanPackage(int $planId, int $packageId, int $userId)
    {
        $sql = "DELETE pp
            FROM plans_package pp
            JOIN `plan` p ON pp.plan_id = p.plan_id
            WHERE pp.plan_id = ?
            AND pp.package_id = ?
            AND pp.status = 'held'
            AND p.organiser_id = ?
            AND p.status = 'open'
            AND p.deadline > NOW()";

        $stmt = mysqli_prepare($this->connection, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "iii",
            $planId,
            $packageId,
            $userId
        );

        mysqli_stmt_execute($stmt);

        $affectedRows = mysqli_stmt_affected_rows($stmt);

        mysqli_stmt_close($stmt);

        return $affectedRows > 0 ? 'removed' : 'not_removable';
    }


    public function getFeaturedPackages()
    {
        $sql = "SELECT
                package_id,
                title,
                description,
                picture_1,
                picture_2,
                address,
                base_price,
                min_movie_start,
                max_movie_start,
                min_attend,
                max_attend,
                includes_desc
            FROM package
            WHERE status = 'active'
            ORDER BY package_id DESC
            LIMIT 3";

        $result = mysqli_query($this->connection, $sql);

        $rows = mysqli_fetch_all($result, MYSQLI_ASSOC);
        return array_map(fn(array $row) => $this->mapRowToPackage($row), $rows);
    }

    public function getPackageTimeline(int $packageId)
    {
        $sql = "SELECT
                title,
                description,
                time_offset
            FROM package_timeline
            WHERE package_id = ?
            ORDER BY package_timeline_id ASC";

        $stmt = mysqli_prepare($this->connection, $sql);
        mysqli_stmt_bind_param($stmt, "i", $packageId);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $timeline = mysqli_fetch_all($result, MYSQLI_ASSOC);

        mysqli_stmt_close($stmt);

        return array_map(fn(array $row) => $this->mapRowToPackageTimeline($row), $timeline);
    }

    public function getAllPackages()
    {
        $sql = "SELECT
                package_id,
                title,
                description,
                picture_1,
                picture_2,
                address,
                base_price,
                min_movie_start,
                max_movie_start,
                min_attend,
                max_attend,
                includes_desc
            FROM package
            WHERE status = 'active'
            ORDER BY package_id DESC";

        $result = mysqli_query($this->connection, $sql);

        $rows = mysqli_fetch_all($result, MYSQLI_ASSOC);
        return array_map(fn(array $row) => $this->mapRowToPackage($row), $rows);
    }

    public function getPackageForPlan(int $planId, int $packageId): PackagePlanContext|false
    {
        $sql = "SELECT
                p.plan_id,
                p.organiser_id,
                p.status AS plan_status,
                p.deadline,
                s.starts_at,
                pd.seat_count,
                pk.status AS package_status,
                pk.base_price,
                pk.min_movie_start,
                pk.max_movie_start,
                pk.min_attend,
                pk.max_attend
            FROM `plan` p
            JOIN plan_details pd ON p.plan_id = pd.plan_id
            JOIN showing s ON p.showing_id = s.showing_id
            JOIN package pk ON pk.package_id = ?
            WHERE p.plan_id = ?";

        $stmt = mysqli_prepare($this->connection, $sql);

        mysqli_stmt_bind_param($stmt, "ii", $packageId, $planId);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);

        mysqli_stmt_close($stmt);

        if (!$row) {
            return false;
        }

        return new PackagePlanContext(
            planId: (int) $row['plan_id'],
            organiserId: (int) $row['organiser_id'],
            planStatus: $row['plan_status'],
            deadline: $row['deadline'],
            startsAt: $row['starts_at'],
            seatCount: (int) $row['seat_count'],
            packageStatus: $row['package_status'],
            basePrice: (int) $row['base_price'],
            minMovieStart: $row['min_movie_start'],
            maxMovieStart: $row['max_movie_start'],
            minAttend: (int) $row['min_attend'],
            maxAttend: (int) $row['max_attend']
        );
    }

    // A duplicate throws mysqli_sql_exception (code 1062) because of
    // MYSQLI_REPORT_STRICT. BookingService::addPackageToPlan catches it.
    public function addPackageToPlan(int $planId, int $packageId, int $priceOre)
    {
        $sql = "INSERT INTO plans_package
                    (plan_id, package_id, status, price)
                VALUES (?, ?, 'held', ?)";

        $stmt = mysqli_prepare($this->connection, $sql);

        mysqli_stmt_bind_param($stmt, "iii", $planId, $packageId, $priceOre);

        $success = mysqli_stmt_execute($stmt);

        mysqli_stmt_close($stmt);

        return $success;
    }


    private function mapRowToPackage(array $row): Package
    {
        $pkg = new Package(
            isset($row['package_id']) ? (int) $row['package_id'] : null,
            $row['title'] ?? null,
            $row['description'] ?? null,
            $row['picture_1'] ?? ($row['picture1'] ?? null),
            $row['picture_2'] ?? ($row['picture2'] ?? null),
            $row['address'] ?? null,
            $row['status'] ?? null,
            isset($row['base_price']) ? (int) $row['base_price'] : null,
            $row['min_movie_start'] ?? null,
            $row['max_movie_start'] ?? null,
            isset($row['min_attend']) ? (int) $row['min_attend'] : null,
            isset($row['max_attend']) ? (int) $row['max_attend'] : null,
            $row['includes_desc'] ?? null
        );
        if (isset($row['price'])) {
            $pkg->setPrice((int) $row['price']);
        }
        return $pkg;
    }

    private function mapRowToPackageTimeline(array $row): PackageTimeline
    {
        return new PackageTimeline(
            isset($row['package_timeline_id']) ? (int) $row['package_timeline_id'] : null,
            isset($row['package_id']) ? (int) $row['package_id'] : null,
            $row['title'] ?? null,
            $row['description'] ?? null,
            isset($row['time_offset']) ? (int) $row['time_offset'] : null
        );
    }
}
