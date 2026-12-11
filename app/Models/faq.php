<?php

class Faq
{
    private ?int $faqId = null;
    private ?int $companyInfoId = null;
    private ?string $title = null;
    private ?string $text = null;

    public function __construct(
        ?int $faqId = null,
        ?int $companyInfoId = null,
        ?string $title = null,
        ?string $text = null
    ) {
        $this->faqId = $faqId;
        $this->companyInfoId = $companyInfoId;
        $this->title = $title;
        $this->text = $text;
    }

    public function getFaqId(): ?int
    {
        return $this->faqId;
    }
    public function setFaqId(?int $faqId): void
    {
        $this->faqId = $faqId;
    }

    public function getCompanyInfoId(): ?int
    {
        return $this->companyInfoId;
    }
    public function setCompanyInfoId(?int $companyInfoId): void
    {
        $this->companyInfoId = $companyInfoId;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }
    public function setTitle(?string $title): void
    {
        $this->title = $title;
    }

    public function getText(): ?string
    {
        return $this->text;
    }
    public function setText(?string $text): void
    {
        $this->text = $text;
    }
}
