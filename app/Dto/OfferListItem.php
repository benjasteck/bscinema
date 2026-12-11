<?php

/**
 * Read model: Offer + display fields for the offers page.
 */
class OfferListItem
{
    private Offer $offer;
    private array $requirements;
    private bool $isEveryone;
    private string $discountLabel;

    public function __construct(
        Offer $offer,
        array $requirements,
        bool $isEveryone,
        string $discountLabel
    ) {
        $this->offer = $offer;
        $this->requirements = $requirements;
        $this->isEveryone = $isEveryone;
        $this->discountLabel = $discountLabel;
    }

    public function getOffer(): Offer
    {
        return $this->offer;
    }

    /** @return string[] */
    public function getRequirements(): array
    {
        return $this->requirements;
    }

    public function isEveryone(): bool
    {
        return $this->isEveryone;
    }

    public function getDiscountLabel(): string
    {
        return $this->discountLabel;
    }

    // Convenience for the view
    public function getTitle(): ?string
    {
        return $this->offer->getTitle();
    }

    public function getDescription(): ?string
    {
        return $this->offer->getDescription();
    }
}
