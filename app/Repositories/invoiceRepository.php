<?php

class InvoiceRepository
{
    private mysqli $connection;

    public function __construct(mysqli $connection)
    {
        $this->connection = $connection;
    }

    public function getInvoiceForUpdate($invoiceId)
    {
        $sql = "SELECT
                    invoice_id,
                    plan_id,
                    participant_id,
                    total
                FROM invoice
                WHERE invoice_id = ?
                FOR UPDATE";

        $stmt = mysqli_prepare($this->connection, $sql);
        mysqli_stmt_bind_param($stmt, "i", $invoiceId);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);
        return $row ? $this->mapRowToInvoice($row) : false;
    }

    public function getParticipantInvoice($planId, $participantId)
    {
        $sql = "
            SELECT
                invoice_id,
                plan_id,
                participant_id,
                invoice_number,
                total
            FROM invoice
            WHERE plan_id = ?
            AND participant_id = ?
            LIMIT 1
        ";

        $stmt = mysqli_prepare($this->connection, $sql);
        mysqli_stmt_bind_param($stmt, "ii", $planId, $participantId);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);
        return $row ? $this->mapRowToInvoice($row) : false;
    }

    public function getParticipantForUpdate($planId, $participantId)
    {
        $sql = "
            SELECT participant_id
            FROM participant
            WHERE participant_id = ?
            AND plan_id = ?
            FOR UPDATE
        ";

        $stmt = mysqli_prepare($this->connection, $sql);
        mysqli_stmt_bind_param($stmt, "ii", $participantId, $planId);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);
        return $row ? $this->mapRowToParticipant($row) : false;
    }

    public function getPlanPriceLines(int $planId): array
    {
        $sql = "
        SELECT description, unit_price, sort_order
        FROM plan_price_lines
        WHERE plan_id = ?
        ORDER BY sort_order
    ";

        $stmt = mysqli_prepare($this->connection, $sql);
        mysqli_stmt_bind_param($stmt, "i", $planId);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $lines = [];
        $index = 0;

        while ($row = mysqli_fetch_assoc($result)) {
            $lines[] = $this->mapRowToPlanPriceLine($row, $planId, $index);
            $index++;
        }

        mysqli_stmt_close($stmt);

        return $lines;
    }



    public function getPlanPackages($planId)
    {
        $sql = "
            SELECT p.title, pp.price
            FROM plans_package pp
            JOIN package p ON p.package_id = pp.package_id
            WHERE pp.plan_id = ?
            AND pp.status IN ('held', 'confirmed')
            ORDER BY pp.package_id
        ";

        $stmt = mysqli_prepare($this->connection, $sql);
        mysqli_stmt_bind_param($stmt, "i", $planId);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $packages = mysqli_fetch_all($result, MYSQLI_ASSOC);

        mysqli_stmt_close($stmt);

        return array_map(fn(array $row) => $this->mapRowToPackage($row), $packages);
    }

    public function createInvoice($planId, $participantId, $invoiceNumber, $total)
    {
        $sql = "
            INSERT INTO invoice (
                plan_id,
                participant_id,
                invoice_number,
                total
            )
            VALUES (?, ?, ?, ?)
        ";

        $stmt = mysqli_prepare($this->connection, $sql);
        mysqli_stmt_bind_param(
            $stmt,
            "iisd",
            $planId,
            $participantId,
            $invoiceNumber,
            $total
        );

        mysqli_stmt_execute($stmt);

        $invoiceId = mysqli_insert_id($this->connection);

        mysqli_stmt_close($stmt);

        return $invoiceId;
    }

    public function createInvoiceLine(InvoiceLine $line): void
    {
        $sql = "
        INSERT INTO invoice_lines (
            invoice_id,
            description,
            quantity,
            unit_price
        )
        VALUES (?, ?, ?, ?)
    ";

        $invoiceId = (int) $line->getInvoiceId();
        $description = $line->getDescription();
        $quantity = $line->getQuantity() ?? 1;
        $unitPrice = $line->getUnitPrice();

        $stmt = mysqli_prepare($this->connection, $sql);
        mysqli_stmt_bind_param(
            $stmt,
            "isid",
            $invoiceId,
            $description,
            $quantity,
            $unitPrice
        );

        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }

    public function getInvoiceLines($invoiceId)
    {
        $sql = "
            SELECT
                invoice_lines_id,
                description,
                quantity,
                unit_price
            FROM invoice_lines
            WHERE invoice_id = ?
            ORDER BY invoice_lines_id
        ";

        $stmt = mysqli_prepare($this->connection, $sql);
        mysqli_stmt_bind_param($stmt, "i", $invoiceId);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $lines = mysqli_fetch_all($result, MYSQLI_ASSOC);

        mysqli_stmt_close($stmt);

        return array_map(fn(array $row) => $this->mapRowToInvoiceLine($row), $lines);
    }

    public function getInvoiceById($invoiceId)
    {
        $sql = "
            SELECT
                i.invoice_id,
                i.plan_id,
                i.participant_id,
                i.invoice_number,
                i.total,
                pt.first_name,
                pt.email
            FROM invoice i
            JOIN participant pt
                ON pt.participant_id = i.participant_id
            WHERE i.invoice_id = ?
            LIMIT 1
        ";

        $stmt = mysqli_prepare($this->connection, $sql);
        mysqli_stmt_bind_param($stmt, "i", $invoiceId);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);
        return $row ? $this->mapRowToInvoiceDetail($row) : false;
    }

    private function mapRowToInvoice(array $row): Invoice
    {
        return new Invoice(
            isset($row['invoice_id']) ? (int) $row['invoice_id'] : null,
            isset($row['plan_id']) ? (int) $row['plan_id'] : null,
            isset($row['participant_id']) ? (int) $row['participant_id'] : null,
            $row['invoice_number'] ?? null,
            isset($row['total']) ? (float) $row['total'] : null
        );
    }
    private function mapRowToInvoiceDetail(array $row): InvoiceDetailDto
    {
        return new InvoiceDetailDto(
            $this->mapRowToInvoice($row),
            $row['first_name'] ?? null,
            $row['email'] ?? null
        );
    }

    private function mapRowToInvoiceLine(array $row): InvoiceLine
    {
        return new InvoiceLine(
            isset($row['invoice_lines_id']) ? (int) $row['invoice_lines_id'] : (isset($row['invoice_line_id']) ? (int) $row['invoice_line_id'] : null),
            isset($row['invoice_id']) ? (int) $row['invoice_id'] : null,
            $row['description'] ?? null,
            isset($row['quantity']) ? (int) $row['quantity'] : 1,
            isset($row['unit_price']) ? (float) $row['unit_price'] : null
        );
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
    private function mapRowToPlanPriceLine(
        array $row,
        ?int $planId = null,
        int $index = 0
    ): PlanPriceLine {
        return new PlanPriceLine(
            null,
            $planId,
            $row['description'] ?? null,
            isset($row['unit_price']) ? (float) $row['unit_price'] : null,
            isset($row['sort_order']) ? (int) $row['sort_order'] : $index
        );
    }
}
