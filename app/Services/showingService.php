<?php

class ShowingService
{
    private $connection;
    private $showingRepository;
    private $hallRepository;

    public function __construct($connection, $showingRepository, $hallRepository)
    {
        $this->connection = $connection;
        $this->showingRepository = $showingRepository;
        $this->hallRepository = $hallRepository;
    }

    public function deleteShowing($showingId)
    {
        mysqli_begin_transaction($this->connection);

        try {
            // Lock the showing before checking its bookings.
            $showing = $this->showingRepository->getShowingForUpdate($showingId);

            if (!$showing) {
                mysqli_rollback($this->connection);
                return "not_found";
            }

            if ($this->showingRepository->hasBookings($showingId)) {
                mysqli_rollback($this->connection);
                return "has_bookings";
            }

            $result = $this->showingRepository->deleteShowing($showingId);

            mysqli_commit($this->connection);

            return $result;
        } catch (Throwable $e) {
            mysqli_rollback($this->connection);
            error_log($e->getMessage());
            return "error";
        }
    }

    public function saveShowing(
        $filmId,
        $hallId,
        $startsAt,
        $endsAt,
        $basePrice,
        $showingId = null
    ) {
        mysqli_begin_transaction($this->connection);

        try {
            // When editing, lock the existing showing first.
            if ($showingId) {
                $showing = $this->showingRepository->getShowingForUpdate($showingId);

                if (!$showing) {
                    mysqli_rollback($this->connection);
                    return "not_found";
                }

                // Do not modify a showing that already has bookings.
                if ($this->showingRepository->hasBookings($showingId)) {
                    mysqli_rollback($this->connection);
                    return "has_bookings";
                }
            }

            // Lock the target hall before checking for overlaps.
            if (!$this->hallRepository->lockHall($hallId)) {
                mysqli_rollback($this->connection);
                return "invalid_hall";
            }

            // Prevent overlapping showings in the same hall.
            if ($this->showingRepository->hasOverlappingShowing(
                $hallId,
                $startsAt,
                $endsAt,
                $showingId
            )) {
                mysqli_rollback($this->connection);
                return "overlap";
            }

            $result = $this->showingRepository->saveShowing(
                $filmId,
                $hallId,
                $startsAt,
                $endsAt,
                $basePrice,
                $showingId
            );

            mysqli_commit($this->connection);

            return $result;
        } catch (Throwable $e) {
            mysqli_rollback($this->connection);
            error_log($e->getMessage());
            return "error";
        }
    }
}
