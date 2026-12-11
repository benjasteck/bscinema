<?php

class BookingService
{
    private $connection;
    private $showingRepository;
    private $offerRepository;
    private $hallRepository;
    private $seatRepository;
    private $planRepository;
    private $eventRepository;
    private $userRepository;
    private $participantRepository;
    private $packageRepository;

    public function __construct(
        $connection,
        $showingRepository,
        $hallRepository,
        $seatRepository,
        $planRepository,
        $eventRepository,
        $userRepository,
        $participantRepository,
        $packageRepository
    ) {
        $this->connection = $connection;
        $this->showingRepository = $showingRepository;
        $this->hallRepository = $hallRepository;
        $this->seatRepository = $seatRepository;
        $this->planRepository = $planRepository;
        $this->eventRepository = $eventRepository;
        $this->userRepository = $userRepository;
        $this->participantRepository = $participantRepository;
        $this->packageRepository = $packageRepository;
    }

    public function hasShowingSeatsAvailable($showingId, $people)
    {
        $seats = $this->showingRepository->getShowingSeats($showingId);

        $currentRow = null;
        $consecutiveSeats = 0;
        $previousSeatNumber = null;

        foreach ($seats as $seat) {
            // New row → start counting again
            if ($currentRow !== $seat->getRowNum()) {
                $currentRow = $seat->getRowNum();
                $consecutiveSeats = 0;
                $previousSeatNumber = null;
            }

            if ($seat->isAvailable()) {
                // Next to the previous free seat in this row?
                if (
                    $previousSeatNumber !== null
                    && $seat->getSeatNumber() == $previousSeatNumber + 1
                ) {
                    $consecutiveSeats++;
                } else {
                    $consecutiveSeats = 1;
                }

                if ($consecutiveSeats >= $people) {
                    return true;
                }

                $previousSeatNumber = (int) $seat->getSeatNumber();
            } else {
                $consecutiveSeats = 0;
                $previousSeatNumber = null;
            }
        }

        return false;
    }

    public function createShowingPlan(
        $userId,
        $showingId,
        $people,
        $totalPriceOre,
        $priceLines,
        $offerId = null
    ) {
        $people = (int) $people;

        if ($people < 1) {
            return false;
        }
        $this->planRepository->expireOverduePlans();
        $transactionStarted = false;

        try {
            mysqli_begin_transaction($this->connection);
            $transactionStarted = true;

            // Lock and retrieve the showing.
            $showing = $this->showingRepository
                ->getShowingForUpdate($showingId);

            if (!$showing) {
                throw new Exception("Showing not found.");
            }

            // Lock the hall.
            $hallId = (int) $showing->getHallId();

            $hall = $this->hallRepository->lockHall($hallId);

            if (!$hall) {
                throw new Exception("Showing hall not found.");
            }

            // Calculate the booking deadline.
            $deadline = $this->calculateBookingDeadline($showing->getStartsAt());

            // Retrieve available seats.
            $availableSeats = $this->seatRepository->getAvailableSeats(
                $hallId,
                $showing->getStartsAt(),
                $showing->getEndsAt()
            );

            // Find enough consecutive seats in the same row.
            $selectedSeats = $this->findConsecutiveSeats($availableSeats, $people);

            if (count($selectedSeats) !== $people) {
                throw new Exception("Not enough consecutive seats available.");
            }

            // Generate invitation code.
            $inviteCode = strtoupper(bin2hex(random_bytes(5)));

            // Create the plan.
            $planId = $this->planRepository->createShowingPlan(
                $userId,
                $showingId,
                $offerId,
                $totalPriceOre,
                $inviteCode,
                $deadline
            );

            // Save the price breakdown.
            if (!$this->planRepository->insertPlanPriceLines(
                $planId,
                $priceLines
            )) {
                throw new Exception(
                    "Could not save plan price breakdown."
                );
            }

            // Assign the selected seats.
            $this->seatRepository->assignSeatsToPlan(
                $planId,
                $selectedSeats
            );

            mysqli_commit($this->connection);

            return (int) $planId;
        } catch (Throwable $e) {
            if ($transactionStarted) {
                mysqli_rollback($this->connection);
            }

            error_log(
                "createShowingPlan failed: " .
                    $e->getMessage() .
                    " in " . $e->getFile() .
                    " on line " . $e->getLine()
            );

            return false;
        }
    }

    public function createEventPlan($userId, $eventId, $people)
    {
        $people = (int) $people;

        if ($people < 1) {
            return false;
        }

        $transactionStarted = false;

        try {
            mysqli_begin_transaction($this->connection);
            $transactionStarted = true;

            // Lock and retrieve the event.
            $event = $this->eventRepository->getEventForUpdate($eventId);

            if (!$event) {
                throw new Exception("Event not found.");
            }

            // Check that the event can be booked.
            if (
                !in_array($event->getStatus(), ['upcoming', 'active']) ||
                strtotime($event->getEventEnd()) <= time()
            ) {
                throw new Exception("Event is not available for booking.");
            }

            // Check attendance limits.
            if (
                $people < $event->getMinAttend() ||
                $people > $event->getMaxAttend()
            ) {
                throw new Exception("Invalid number of participants.");
            }

            // Lock the hall.
            $hallId = (int) $event->getHallId();

            $hall = $this->hallRepository->lockHall($hallId);

            if (!$hall) {
                throw new Exception("Event hall not found.");
            }

            // Calculate the booking deadline.
            $deadline = $this->calculateBookingDeadline($event->getEventStart());

            // Retrieve available seats.
            $availableSeats = $this->seatRepository->getAvailableSeats(
                $hallId,
                $event->getEventStart(),
                $event->getEventEnd()
            );

            // Find enough consecutive seats in the same row.
            $selectedSeats = $this->findConsecutiveSeats(
                $availableSeats,
                $people
            );

            if (count($selectedSeats) !== $people) {
                throw new Exception("Not enough consecutive seats available.");
            }

            // Calculate event price in øre.
            $totalPriceOre = (int) round(
                (float) $event->getBasePrice() * $people * 100
            );

            $priceLines = [
                new PlanPriceLine(
                    null,
                    null,
                    $event->getTitle(),
                    (float) $event->getBasePrice(),
                    0
                )
            ];

            // Generate invitation code.
            $inviteCode = strtoupper(bin2hex(random_bytes(5)));

            // Create the event plan.
            $planId = $this->planRepository->createEventPlan(
                $userId,
                $eventId,
                $totalPriceOre,
                $inviteCode,
                $deadline
            );

            // Save the price breakdown.
            if (!$this->planRepository->insertPlanPriceLines(
                $planId,
                $priceLines
            )) {
                throw new Exception("Could not save plan price breakdown.");
            }

            // Assign the selected seats.
            $this->seatRepository->assignSeatsToPlan(
                $planId,
                $selectedSeats
            );

            mysqli_commit($this->connection);

            return (int) $planId;
        } catch (Throwable $e) {
            if ($transactionStarted) {
                mysqli_rollback($this->connection);
            }

            error_log(
                "createEventPlan failed: " .
                    $e->getMessage() .
                    " in " . $e->getFile() .
                    " on line " . $e->getLine()
            );

            return false;
        }
    }


    private function calculateBookingDeadline($startDateTime)
    {
        $now = new DateTime();
        $start = new DateTime($startDateTime);

        $timeUntilStart = $start->getTimestamp() - $now->getTimestamp();

        if ($timeUntilStart <= 3600) {
            throw new Exception("Bookings must be created at least one hour before the activity.");
        }

        $deadlineOffset = max(3600, $timeUntilStart * 0.286);

        return date(
            'Y-m-d H:i:s',
            $start->getTimestamp() - (int) $deadlineOffset
        );
    }

    /**
     * @param Seat[] $availableSeats
     * @return Seat[]
     */
    private function findConsecutiveSeats(array $availableSeats, int $people): array
    {
        $currentRow = [];
        $previousNumber = null;

        foreach ($availableSeats as $seat) {
            if (
                $previousNumber !== null &&
                (
                    $seat->getRowNum() != $currentRow[0]->getRowNum() ||
                    $seat->getSeatNumber() != $previousNumber + 1
                )
            ) {
                $currentRow = [];
                $previousNumber = null;
            }

            $currentRow[] = $seat;

            if (count($currentRow) >= $people) {
                return array_slice($currentRow, 0, $people);
            }

            $previousNumber = $seat->getSeatNumber();
        }

        return [];
    }


    public function changePlanSeats($planId, $seatIds)
    {
        // Validate the submitted seat IDs
        if (!is_array($seatIds)) {
            return 'invalid_selection';
        }

        $seatIds = array_map('intval', $seatIds);

        if (
            count($seatIds) === 0 ||
            in_array(0, $seatIds, true) ||
            count($seatIds) !== count(array_unique($seatIds))
        ) {
            return 'invalid_selection';
        }

        mysqli_begin_transaction($this->connection);

        try {
            // Find whether this plan belongs to a showing or event
            $planActivity = $this->planRepository->getPlanActivityIds($planId);

            if (!$planActivity) {
                throw new Exception("Plan not found.");
            }

            // Lock the activity so its schedule cannot change during this operation
            if ($planActivity->getShowingId()) {
                $activity = $this->showingRepository->getShowingForUpdate(
                    $planActivity->getShowingId()
                );

                $startsAt = (is_object($activity) ? $activity->getStartsAt() : ($activity['starts_at'] ?? null)) ?? null;
                $endsAt = (is_object($activity) ? $activity->getEndsAt() : ($activity['ends_at'] ?? null)) ?? null;
            } elseif ($planActivity->getEventId()) {
                $activity = $this->eventRepository->getEventForUpdate(
                    $planActivity->getEventId()
                );

                $startsAt = (is_object($activity) ? $activity->getEventStart() : ($activity['event_start'] ?? null)) ?? null;
                $endsAt = (is_object($activity) ? $activity->getEventEnd() : ($activity['event_end'] ?? null)) ?? null;
            } else {
                throw new Exception("Plan has no associated activity.");
            }

            if (!$activity) {
                throw new Exception("Activity not found.");
            }

            $hallId = (is_object($activity) ? $activity->getHallId() : $activity['hall_id']);

            // Lock the hall
            if (!$this->hallRepository->lockHall($hallId)) {
                throw new Exception("Hall not found.");
            }

            // Lock the plan and check whether it can still be changed
            $plan = $this->planRepository->getPlanStatusForUpdate($planId);

            if (
                !$plan ||
                $plan->getStatus() !== 'open' ||
                strtotime($plan->getDeadline()) <= time()
            ) {
                mysqli_rollback($this->connection);
                return 'closed';
            }

            // The number of selected seats must match the current booking size
            $currentSeatCount = $this->seatRepository->getPlanSeatCount($planId);

            if (
                $currentSeatCount === 0 ||
                $currentSeatCount !== count($seatIds)
            ) {
                mysqli_rollback($this->connection);
                return 'invalid_count';
            }

            // Retrieve all seats belonging to this hall
            $hallSeats = $this->seatRepository->getHallSeats($hallId);

            $seatLookup = [];

            foreach ($hallSeats as $seat) {
                $seatLookup[$seat->getSeatId()] = $seat;
            }

            // Make sure every selected seat belongs to this hall
            $selectedSeats = [];

            foreach ($seatIds as $seatId) {
                if (!isset($seatLookup[$seatId])) {
                    mysqli_rollback($this->connection);
                    return 'invalid_selection';
                }

                $selectedSeats[] = $seatLookup[$seatId];
            }

            // All selected seats must be in the same row
            $rowNumber = $selectedSeats[0]->getRowNum();

            foreach ($selectedSeats as $seat) {
                if ($seat->getRowNum() != $rowNumber) {
                    mysqli_rollback($this->connection);
                    return 'invalid_selection';
                }
            }

            // Their seat numbers must be consecutive
            $seatNumbers = array_map(
                fn(Seat $seat) => (int) $seat->getSeatNumber(),
                $selectedSeats
            );
            sort($seatNumbers);

            for ($i = 1; $i < count($seatNumbers); $i++) {
                if ($seatNumbers[$i] !== $seatNumbers[$i - 1] + 1) {
                    mysqli_rollback($this->connection);
                    return 'invalid_selection';
                }
            }

            // Check whether another booking occupies any selected seat
            foreach ($seatIds as $seatId) {
                $occupied = $this->seatRepository->isSeatOccupied(
                    $seatId,
                    $planId,
                    $startsAt,
                    $endsAt
                );

                if ($occupied) {
                    mysqli_rollback($this->connection);
                    return 'occupied';
                }
            }

            // Replace the plan's existing seats
            $this->seatRepository->removeSeatsFromPlan($planId);

            $this->seatRepository->assignSeatsToPlan(
                $planId,
                $selectedSeats
            );

            mysqli_commit($this->connection);

            return 'updated';
        } catch (Throwable $e) {
            mysqli_rollback($this->connection);

            error_log("Error changing plan seats: " . $e->getMessage());

            return 'error';
        }
    }

    public function joinPlan($planId, $userId = null, $firstName = null, $email = null)
    {
        mysqli_begin_transaction($this->connection);

        try {
            // Get account details for logged-in visitors
            if ($userId !== null) {
                $user = $this->userRepository->getUserDetails($userId);

                if (!$user) {
                    throw new Exception("User not found.");
                }

                $firstName = explode(' ', trim($user->getName()))[0];
                $email = $user->getEmail();
            }

            // Lock the plan while checking capacity
            $plan = $this->planRepository->getPlanForJoining($planId);

            if (!$plan) {
                throw new Exception("Plan not found.");
            }

            // Check whether the visitor has already joined
            $existingParticipant = $this->planRepository->findExistingParticipant(
                $planId,
                $userId,
                $email
            );

            if ($existingParticipant) {
                mysqli_commit($this->connection);

                return [
                    'status' => 'already_joined',
                    'participant_id' => (int) $existingParticipant->getParticipantId()
                ];
            }

            // Only open plans with an active deadline accept participants
            if (
                $plan->getStatus() !== 'open' ||
                strtotime($plan->getDeadline()) <= time()
            ) {
                mysqli_commit($this->connection);

                return ['status' => 'closed'];
            }

            // Check whether there is an available seat
            $participantCount = $this->planRepository->getParticipantCount(
                $planId
            );

            if ($participantCount >= $plan->getSeatCount()) {
                mysqli_commit($this->connection);

                return ['status' => 'full'];
            }

            // Add the visitor as a participant
            $participantId = $this->planRepository->createParticipant(
                $planId,
                $userId,
                $firstName,
                $email
            );

            mysqli_commit($this->connection);

            return [
                'status' => 'joined',
                'participant_id' => $participantId
            ];
        } catch (Throwable $e) {
            mysqli_rollback($this->connection);

            error_log($e->getMessage());

            return ['status' => 'error'];
        }
    }
    public function addPackageToPlan($planId, $packageId, $userId)
    {
        try {
            $data = $this->packageRepository->getPackageForPlan(
                (int) $planId,
                (int) $packageId
            );

            if (!$data) {
                return 'not_found';
            }

            if ((int) $data->getOrganiserId() !== (int) $userId) {
                return 'not_organiser';
            }

            if (
                $data->getPlanStatus() !== 'open'
                || strtotime($data->getDeadline()) <= time()
            ) {
                return 'closed';
            }

            if ($data->getPackageStatus() !== 'active') {
                return 'inactive';
            }

            if (
                (int) $data->getSeatCount() < (int) $data->getMinAttend()
                || (int) $data->getSeatCount() > (int) $data->getMaxAttend()
            ) {
                return 'invalid_group_size';
            }

            $showingTime = date('H:i:s', strtotime($data->getStartsAt()));

            if (
                $showingTime < $data->getMinMovieStart()
                || $showingTime > $data->getMaxMovieStart()
            ) {
                return 'outside_time';
            }

            $priceOre = (int) $data->getBasePrice() * 100;

            $added = $this->packageRepository->addPackageToPlan(
                $planId,
                $packageId,
                $priceOre
            );

            return $added ? 'added' : 'error';
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() === 1062) {
                return 'already_added';
            }

            error_log($e->getMessage());
            return 'error';
        } catch (Throwable $e) {
            error_log($e->getMessage());
            return 'error';
        }
    }
}
