<?php

class User
{
    private ?int $userId = null;
    private ?string $name = null;
    private ?string $email = null;
    private ?string $passwordHash = null;
    private ?string $role = null;
    private ?bool $isMember = null;
    private ?int $points = null;
    private ?string $birthday = null;
    private ?string $createdAt = null;
    private ?string $userType = null;
    private ?array $offers = null;

    public function __construct(
        ?int $userId = null,
        ?string $name = null,
        ?string $email = null,
        ?string $passwordHash = null,
        ?string $role = null,
        ?bool $isMember = null,
        ?int $points = null,
        ?string $birthday = null,
        ?string $createdAt = null,
        ?string $userType = null,
        ?array $offers = null
    ) {
        $this->userId = $userId;
        $this->name = $name;
        $this->email = $email;
        $this->passwordHash = $passwordHash;
        $this->role = $role;
        $this->isMember = $isMember;
        $this->points = $points;
        $this->birthday = $birthday;
        $this->createdAt = $createdAt;
        $this->userType = $userType;
        $this->offers = $offers;
    }

    public function getUserId(): ?int { return $this->userId; }
    public function setUserId(?int $userId): void { $this->userId = $userId; }

    public function getName(): ?string { return $this->name; }
    public function setName(?string $name): void { $this->name = $name; }

    public function getEmail(): ?string { return $this->email; }
    public function setEmail(?string $email): void { $this->email = $email; }

    public function getPasswordHash(): ?string { return $this->passwordHash; }
    public function setPasswordHash(?string $passwordHash): void { $this->passwordHash = $passwordHash; }

    public function getRole(): ?string { return $this->role; }
    public function setRole(?string $role): void { $this->role = $role; }

    public function getIsMember(): ?bool { return $this->isMember; }
    public function setIsMember(?bool $isMember): void { $this->isMember = $isMember; }

    public function getPoints(): ?int { return $this->points; }
    public function setPoints(?int $points): void { $this->points = $points; }

    public function getBirthday(): ?string { return $this->birthday; }
    public function setBirthday(?string $birthday): void { $this->birthday = $birthday; }

    public function getCreatedAt(): ?string { return $this->createdAt; }
    public function setCreatedAt(?string $createdAt): void { $this->createdAt = $createdAt; }

    public function getUserType(): ?string { return $this->userType; }
    public function setUserType(?string $userType): void { $this->userType = $userType; }

    public function getOffers(): ?array { return $this->offers; }
    public function setOffers(?array $offers): void { $this->offers = $offers; }
}