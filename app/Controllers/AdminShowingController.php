<?php

class AdminShowingsController
{
    public function __construct(
        private $authController,
        private $showingRepository,
        private $filmRepository,
        private $hallRepository
    ) {}

    public function index(): array
    {
        $this->authController->requireAdmin();

        $message = null;
        $editingShowingId = null;
        $showingData = [
            'film_id' => '',
            'hall_id' => '',
            'starts_at' => '',
            'ends_at' => '',
            'base_price' => '',
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_POST['delete_showing'])) {
                $message = $this->handleDelete();
            }

            if (isset($_POST['save_showing'])) {
                $message = $this->handleSave($showingData, $editingShowingId);
            }
        } else {
            $editId = filter_input(INPUT_GET, 'edit', FILTER_VALIDATE_INT);
            if ($editId) {
                $this->loadEditingShowing($editId, $showingData, $editingShowingId, $message);
            }
        }

        if ($message === null && !empty($_SESSION['flash_message'])) {
            $message = $_SESSION['flash_message'];
            unset($_SESSION['flash_message']);
        }

        $futureOnly = ($_GET['future'] ?? '1') === '1';
        $films = $this->filmRepository->getAllFilms();
        $halls = $this->hallRepository->getAllHalls();

        return [
            'showingData' => $showingData,
            'editingShowingId' => $editingShowingId,
            'films' => $films,
            'halls' => $halls,
            'showings' => $this->showingRepository->getAllShowings($futureOnly),
            'futureOnly' => $futureOnly,
            'message' => $message,
            'currentPage' => 'showings',
        ];
    }

    private function handleDelete(): ?array
    {
        $showingId = filter_input(INPUT_POST, 'showing_id', FILTER_VALIDATE_INT);
        if (!$showingId) {
            return null;
        }

        $result = $this->showingRepository->deleteShowing($showingId);

        if ($result === true) {
            $_SESSION['flash_message'] = [
                'type' => 'success',
                'text' => 'Showing deleted successfully.',
            ];
            $this->redirect('showings.php');
        }

        if ($result === 'has_bookings') {
            return [
                'type' => 'error',
                'text' => 'This showing has booking plans and cannot be deleted.',
            ];
        }

        return [
            'type' => 'error',
            'text' => 'Could not delete showing.',
        ];
    }

    private function handleSave(array &$showingData, ?int &$editingShowingId): ?array
    {
        $editingShowingId = filter_input(INPUT_POST, 'showing_id', FILTER_VALIDATE_INT) ?: null;

        $showingData = [
            'film_id' => $_POST['film_id'] ?? '',
            'hall_id' => $_POST['hall_id'] ?? '',
            'starts_at' => $_POST['starts_at'] ?? '',
            'ends_at' => $_POST['ends_at'] ?? '',
            'base_price' => $_POST['base_price'] ?? '',
        ];

        $filmId = filter_var($showingData['film_id'], FILTER_VALIDATE_INT);
        $hallId = filter_var($showingData['hall_id'], FILTER_VALIDATE_INT);
        $basePrice = $showingData['base_price'];

        $startTimestamp = strtotime((string) $showingData['starts_at']);
        $endTimestamp = strtotime((string) $showingData['ends_at']);

        if (
            !$filmId ||
            !$hallId ||
            !$startTimestamp ||
            !$endTimestamp ||
            $endTimestamp <= $startTimestamp ||
            !is_numeric($basePrice) ||
            (float) $basePrice < 0
        ) {
            return [
                'type' => 'error',
                'text' => 'Please enter valid showing information.',
            ];
        }

        $result = $this->showingRepository->saveShowing(
            $filmId,
            $hallId,
            date('Y-m-d H:i:s', $startTimestamp),
            date('Y-m-d H:i:s', $endTimestamp),
            (float) $basePrice,
            $editingShowingId
        );

        if ($result === true) {
            $_SESSION['flash_message'] = [
                'type' => 'success',
                'text' => $editingShowingId ? 'Showing updated successfully.' : 'Showing added successfully.',
            ];
            $this->redirect('showings.php');
        }

        if ($result === 'overlap') {
            return [
                'type' => 'error',
                'text' => 'This hall already has a showing during that time.',
            ];
        }

        if ($result === 'has_bookings') {
            return [
                'type' => 'error',
                'text' => 'This showing has booking plans and cannot be edited.',
            ];
        }

        return [
            'type' => 'error',
            'text' => 'Could not save showing.',
        ];
    }

    private function loadEditingShowing(int $editId, array &$showingData, ?int &$editingShowingId, ?array &$message): void
    {
        $existingShowing = $this->showingRepository->getShowingById($editId);

        if (!$existingShowing) {
            $message = [
                'type' => 'error',
                'text' => 'Showing not found.',
            ];
            $editingShowingId = null;
            return;
        }

        $editingShowingId = $editId;
        $showingData = [
            'showing_id' => $existingShowing->getShowingId(),
            'film_id' => $existingShowing->getFilmId(),
            'hall_id' => $existingShowing->getHallId(),
            'base_price' => $existingShowing->getBasePrice(),
            'starts_at' => date('Y-m-d\TH:i', strtotime($existingShowing->getStartsAt())),
            'ends_at' => date('Y-m-d\TH:i', strtotime($existingShowing->getEndsAt())),
        ];
    }

    private function redirect(string $url): never
    {
        header('Location: ' . $url);
        exit;
    }
}
