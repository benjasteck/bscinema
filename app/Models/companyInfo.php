<?php

class CompanyInfo
{
    private ?int $companyInfoId = null;
    private ?string $heading = null;
    private ?string $bodyText = null;


    public function __construct(
        ?int $companyInfoId = null,
        ?string $heading = null,
        ?string $bodyText = null,

    ) {
        $this->companyInfoId = $companyInfoId;
        $this->heading = $heading;
        $this->bodyText = $bodyText;
    }

    public function getCompanyInfoId(): ?int
    {
        return $this->companyInfoId;
    }
    public function setCompanyInfoId(?int $companyInfoId): void
    {
        $this->companyInfoId = $companyInfoId;
    }

    public function getHeading(): ?string
    {
        return $this->heading;
    }
    public function setHeading(?string $heading): void
    {
        $this->heading = $heading;
    }

    public function getBodyText(): ?string
    {
        return $this->bodyText;
    }
    public function setBodyText(?string $bodyText): void
    {
        $this->bodyText = $bodyText;
    }
}
