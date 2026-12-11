<?php

class ContactInfo
{
    private ?int $contactInfoId = null;
    private ?string $email = null;
    private ?string $phone = null;
    private ?string $address = null;

    public function __construct(
        ?int $contactInfoId = null,
        ?string $email = null,
        ?string $phone = null,
        ?string $address = null
    ) {
        $this->contactInfoId = $contactInfoId;
        $this->email = $email;
        $this->phone = $phone;
        $this->address = $address;
    }

    public function getContactInfoId(): ?int
    {
        return $this->contactInfoId;
    }
    public function setContactInfoId(?int $contactInfoId): void
    {
        $this->contactInfoId = $contactInfoId;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }
    public function setEmail(?string $email): void
    {
        $this->email = $email;
    }

    public function getPhone(): ?string
    {
        return $this->phone;
    }
    public function setPhone(?string $phone): void
    {
        $this->phone = $phone;
    }

    public function getAddress(): ?string
    {
        return $this->address;
    }
    public function setAddress(?string $address): void
    {
        $this->address = $address;
    }
}
