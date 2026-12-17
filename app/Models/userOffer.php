<?php

class UserOffer
{
    private ?int $userId = null;
    private ?int $offerId = null;
    private ?bool $isRedeemed = null;
    private ?string $redeemedAt = null;
    private ?string $expiresAt = null;

    public function __construct(
        ?int $userId = null,
        ?int $offerId = null,
        ?bool $isRedeemed = null,
        ?string $redeemedAt = null,
        ?string $expiresAt = null
    ) {
        $this->userId = $userId;
        $this->offerId = $offerId;
        $this->isRedeemed = $isRedeemed;
        $this->redeemedAt = $redeemedAt;
        $this->expiresAt = $expiresAt;
    }

    public function getUserId(): ?int
    {
        return $this->userId;
    }
    public function setUserId(?int $userId): void
    {
        $this->userId = $userId;
    }

    public function getOfferId(): ?int
    {
        return $this->offerId;
    }
    public function setOfferId(?int $offerId): void
    {
        $this->offerId = $offerId;
    }

    public function getIsRedeemed(): ?bool
    {
        return $this->isRedeemed;
    }
    public function setIsRedeemed(?bool $isRedeemed): void
    {
        $this->isRedeemed = $isRedeemed;
    }

    public function getRedeemedAt(): ?string
    {
        return $this->redeemedAt;
    }
    public function setRedeemedAt(?string $redeemedAt): void
    {
        $this->redeemedAt = $redeemedAt;
    }

    public function getExpiresAt(): ?string
    {
        return $this->expiresAt;
    }
    public function setExpiresAt(?string $expiresAt): void
    {
        $this->expiresAt = $expiresAt;
    }
}
