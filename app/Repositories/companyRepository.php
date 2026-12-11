<?php

class CompanyRepository
{
    private mysqli $connection;

    public function __construct(mysqli $connection)
    {
        $this->connection = $connection;
    }

    public function getCompanyInfo()
    {
        $sql = "
            SELECT heading, body_text
            FROM company_info
            ORDER BY company_info_id ASC
            LIMIT 1
        ";

        $result = mysqli_query($this->connection, $sql);

        $row = mysqli_fetch_assoc($result);
        return $row ? $this->mapRowToCompanyInfo($row) : false;
    }

    public function updateCompanyInfo(string $heading, string $bodyText)
    {
        $sql = "
            UPDATE company_info
            SET heading = ?, body_text = ?
            LIMIT 1
        ";

        $stmt = mysqli_prepare($this->connection, $sql);
        mysqli_stmt_bind_param($stmt, "ss", $heading, $bodyText);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        return true;
    }

    public function getOpeningHours()
    {
        $sql = "
            SELECT *
            FROM opening_hours
            ORDER BY opening_hours_id ASC
        ";

        $result = mysqli_query($this->connection, $sql);

        $rows = mysqli_fetch_all($result, MYSQLI_ASSOC);
        $result = [];
        foreach ($rows as $row) {
            $result[] = $this->mapRowToOpeningHours($row);
        }
        return $result;
    }

    public function updateOpeningHours(array $hours): bool
    {
        $sql = "
            UPDATE opening_hours
            SET opens = ?, closes = ?, is_closed = ?
            WHERE opening_hours_id = ?
        ";

        $stmt = mysqli_prepare($this->connection, $sql);

        foreach ($hours as $hour) {
            $opens = $hour->getOpens();
            $closes = $hour->getCloses();
            $isClosed = (int) $hour->getIsClosed();
            $id = $hour->getOpeningHoursId();

            mysqli_stmt_bind_param(
                $stmt,
                "ssii",
                $opens,
                $closes,
                $isClosed,
                $id
            );

            mysqli_stmt_execute($stmt);
        }

        mysqli_stmt_close($stmt);

        return true;
    }

    public function getContactInfo()
    {
        $sql = "
            SELECT *
            FROM contact_info
            LIMIT 1
        ";

        $result = mysqli_query($this->connection, $sql);

        $row = mysqli_fetch_assoc($result);
        return $row ? $this->mapRowToContactInfo($row) : false;
    }

    public function updateContactInfo(string $email, string $phone, string $address)
    {
        $sql = "
            UPDATE contact_info
            SET email = ?, phone = ?, address = ?
            LIMIT 1
        ";

        $stmt = mysqli_prepare($this->connection, $sql);
        mysqli_stmt_bind_param($stmt, "sss", $email, $phone, $address);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        return true;
    }

    private function mapRowToCompanyInfo(array $row): CompanyInfo
    {
        return new CompanyInfo(
            isset($row['company_info_id']) ? (int) $row['company_info_id'] : null,
            $row['heading'] ?? null,
            $row['body_text'] ?? null
        );
    }

    private function mapRowToContactInfo(array $row): ContactInfo
    {
        return new ContactInfo(
            isset($row['contact_info_id']) ? (int) $row['contact_info_id'] : null,
            $row['email'] ?? null,
            $row['phone'] ?? null,
            $row['address'] ?? null
        );
    }

    private function mapRowToOpeningHours(array $row): OpeningHours
    {
        return new OpeningHours(
            isset($row['opening_hours_id']) ? (int) $row['opening_hours_id'] : null,
            $row['days'] ?? null,
            $row['opens'] ?? null,
            $row['closes'] ?? null,
            isset($row['is_closed']) ? (bool) $row['is_closed'] : null
        );
    }
}
