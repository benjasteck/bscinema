<?php

class Participant
{
    private ?int $participantId = null;
    private ?int $planId = null;
    private ?int $userId = null;
    private ?string $firstName = null;
    private ?string $email = null;

    public function __construct(
        ?int $participantId = null,
        ?int $planId = null,
        ?int $userId = null,
        ?string $firstName = null,
        ?string $email = null
    ) {
        $this->participantId = $participantId;
        $this->planId = $planId;
        $this->userId = $userId;
        $this->firstName = $firstName;
        $this->email = $email;
    }

    public function getParticipantId(): ?int
    {
        return $this->participantId;
    }

    public function getPlanId(): ?int
    {
        return $this->planId;
    }

    public function getUserId(): ?int
    {
        return $this->userId;
    }

    public function getFirstName(): ?string
    {
        return $this->firstName;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setParticipantId(?int $participantId): void
    {
        $this->participantId = $participantId;
    }

    public function setPlanId(?int $planId): void
    {
        $this->planId = $planId;
    }

    public function setUserId(?int $userId): void
    {
        $this->userId = $userId;
    }

    public function setFirstName(?string $firstName): void
    {
        $this->firstName = $firstName;
    }

    public function setEmail(?string $email): void
    {
        $this->email = $email;
    }
}
