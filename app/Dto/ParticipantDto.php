<?php
class ParticipantDTO
{
    private Participant $participant;
    private ?Ticket $ticket;
    private bool $hasPaid;
    private bool $isOrganiser;
    private string $avatarClass;

    public function __construct(
        Participant $participant,
        bool $hasPaid,
        bool $isOrganiser,
        string $avatarClass,
        ?Ticket $ticket = null
    ) {
        $this->participant = $participant;
        $this->hasPaid = $hasPaid;
        $this->isOrganiser = $isOrganiser;
        $this->avatarClass = $avatarClass;
        $this->ticket = $ticket;
    }

    public function getParticipant(): Participant
    {
        return $this->participant;
    }

    public function getTicket(): ?Ticket
    {
        return $this->ticket;
    }

    public function hasPaid(): bool
    {
        return $this->hasPaid;
    }

    public function isOrganiser(): bool
    {
        return $this->isOrganiser;
    }

    public function getAvatarClass(): string
    {
        return $this->avatarClass;
    }
}
