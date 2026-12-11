<?php

class Ticket
{
    private ?int $ticketId = null;
    private ?int $participantId = null;
    private ?string $ticketCode = null;
    private ?string $status = null;

    public function __construct(
        ?int $ticketId = null,
        ?int $participantId = null,
        ?string $ticketCode = null,
        ?string $status = null
    ) {
        $this->ticketId = $ticketId;
        $this->participantId = $participantId;
        $this->ticketCode = $ticketCode;
        $this->status = $status;
    }

    public function getTicketId(): ?int { return $this->ticketId; }
    public function setTicketId(?int $ticketId): void { $this->ticketId = $ticketId; }

    public function getParticipantId(): ?int { return $this->participantId; }
    public function setParticipantId(?int $participantId): void { $this->participantId = $participantId; }

    public function getTicketCode(): ?string { return $this->ticketCode; }
    public function setTicketCode(?string $ticketCode): void { $this->ticketCode = $ticketCode; }

    public function getStatus(): ?string { return $this->status; }
    public function setStatus(?string $status): void { $this->status = $status; }
}