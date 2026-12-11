<?php

class Offer
{
    private ?int $offerId = null;
    private ?string $title = null;
    private ?string $description = null;
    private ?string $discountType = null;
    private ?float $discountValue = null;
    private ?string $validFrom = null;
    private ?string $validTill = null;
    private ?int $minPeople = null;
    private ?string $requiredUserType = null;
    private ?int $minPoints = null;
    private ?bool $reqMember = null;

    public function __construct(
        ?int $offerId = null,
        ?string $title = null,
        ?string $description = null,
        ?string $discountType = null,
        ?float $discountValue = null,
        ?string $validFrom = null,
        ?string $validTill = null,
        ?int $minPeople = null,
        ?string $requiredUserType = null,
        ?int $minPoints = null,
        ?bool $reqMember = null
    ) {
        $this->offerId = $offerId;
        $this->title = $title;
        $this->description = $description;
        $this->discountType = $discountType;
        $this->discountValue = $discountValue;
        $this->validFrom = $validFrom;
        $this->validTill = $validTill;
        $this->minPeople = $minPeople;
        $this->requiredUserType = $requiredUserType;
        $this->minPoints = $minPoints;
        $this->reqMember = $reqMember;
    }

    public function getOfferId(): ?int
    {
        return $this->offerId;
    }
    public function setOfferId(?int $offerId): void
    {
        $this->offerId = $offerId;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }
    public function setTitle(?string $title): void
    {
        $this->title = $title;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }
    public function setDescription(?string $description): void
    {
        $this->description = $description;
    }

    public function getDiscountType(): ?string
    {
        return $this->discountType;
    }
    public function setDiscountType(?string $discountType): void
    {
        $this->discountType = $discountType;
    }

    public function getDiscountValue(): ?float
    {
        return $this->discountValue;
    }
    public function setDiscountValue(?float $discountValue): void
    {
        $this->discountValue = $discountValue;
    }

    public function getValidFrom(): ?string
    {
        return $this->validFrom;
    }
    public function setValidFrom(?string $validFrom): void
    {
        $this->validFrom = $validFrom;
    }

    public function getValidTill(): ?string
    {
        return $this->validTill;
    }
    public function setValidTill(?string $validTill): void
    {
        $this->validTill = $validTill;
    }

    public function getMinPeople(): ?int
    {
        return $this->minPeople;
    }
    public function setMinPeople(?int $minPeople): void
    {
        $this->minPeople = $minPeople;
    }

    public function getRequiredUserType(): ?string
    {
        return $this->requiredUserType;
    }
    public function setRequiredUserType(?string $requiredUserType): void
    {
        $this->requiredUserType = $requiredUserType;
    }

    public function getMinPoints(): ?int
    {
        return $this->minPoints;
    }
    public function setMinPoints(?int $minPoints): void
    {
        $this->minPoints = $minPoints;
    }

    public function getReqMember(): ?bool
    {
        return $this->reqMember;
    }
    public function setReqMember(?bool $reqMember): void
    {
        $this->reqMember = $reqMember;
    }
}
