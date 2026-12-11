<?php
class PlanController
{
    private $planRepository;
    private $seatRepository;
    private $participantRepository;
    private $packageRepository;
    private $showingRepository;
    private $bookingService;
    private $pricingService;

    private const PACKAGE_ERRORS = [
        'not_found' => "The selected package or plan could not be found.",
        'not_organiser' => "Only the organiser can add packages.",
        'closed' => "This planning session is no longer open.",
        'inactive' => "This package is no longer available.",
        'invalid_group_size' => "Your group size does not meet this package's attendance requirements.",
        'outside_time' => "This package is not available for the selected event or film time.",
        'already_added' => "This package has already been added to this plan.",
        'error' => "Could not add the package. Please try again."
    ];

    private const SEAT_ERRORS = [
        'occupied' => "One or more selected seats are no longer available.",
        'closed' => "This plan can no longer change seats.",
        'invalid_count' => "You must select exactly the same number of seats.",
        'invalid_selection' => "Please select consecutive seats in the same row.",
        'error' => "Could not update the seats. Please try again."
    ];

    private const JOIN_ERRORS = [
        'full' => "This group is already full.",
        'closed' => "This invitation is no longer accepting participants.",
        'error' => "Could not join this group. Please try again."
    ];

    public function __construct(
        $planRepository,
        $seatRepository,
        $participantRepository,
        $packageRepository,
        $showingRepository,
        $bookingService,
        $pricingService
    ) {
        $this->planRepository = $planRepository;
        $this->seatRepository = $seatRepository;
        $this->participantRepository = $participantRepository;
        $this->packageRepository = $packageRepository;
        $this->showingRepository = $showingRepository;
        $this->bookingService = $bookingService;
        $this->pricingService = $pricingService;
    }

    /**
     * Handles every request to views/plan.php:
     *   ?invite=CODE  -> view/join a plan through an invitation link
     *   ?plan=ID      -> view a plan you belong to
     *   (POST only)   -> create a new plan, then redirect to ?plan=ID
     */
    public function index()
    {
        $userId = $_SESSION['user_id'] ?? null;
        $errors = [];
        $inviteCode = null;
        $showInviteForm = false;
        $inviteError = '';
        $this->planRepository->expireOverduePlans();
        // ---- 1. Work out which plan we are looking at -------------------
        if (isset($_GET['invite'])) {

            $inviteCode = is_string($_GET['invite']) ? trim($_GET['invite']) : '';

            $plan = $this->planRepository->getPlanDetailsByInviteCode($inviteCode);

            if (!$plan) {
                $this->abort(404, "Plan not found.");
            }

            [$showInviteForm, $inviteError] = $this->handleInvite(
                $plan,
                $userId,
                $inviteCode
            );
        } elseif (isset($_GET['plan'])) {

            $this->requireLogin($userId);

            $planId = filter_input(INPUT_GET, 'plan', FILTER_VALIDATE_INT);



            $plan = $this->planRepository->getPlanDetailsById($planId, $userId);
        } else {

            // Creating a plan always ends in a redirect or an abort.
            $this->requireLogin($userId);
            $this->createPlan($userId);
        }



        $isOrganiser = $userId
            && (int) $userId === (int) $plan->getOrganiserId();

        // ---- 2. Handle POST actions (packages and seats) ----------------
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $errors = $this->handlePostActions(
                $plan,
                $isOrganiser,
                (int) $userId,
                $inviteCode
            );
        }

        // ---- 3. Load everything the view needs --------------------------
        $participants = $this->participantRepository->getPlanParticipants($plan->getPlanId());
        if ($userId) {
            foreach ($participants as $data) {
                $participant = $data['participant'];

                if ((int) $participant->getUserId() === (int) $userId) {
                    $_SESSION['participant_ids'][(int) $plan->getPlanId()] =
                        (int) $participant->getParticipantId();

                    break;
                }
            }
        }
        $seats = $this->seatRepository->getPlanSeats($plan->getPlanId());
        $seatMap = $this->seatRepository->getPlanSeatMap($plan->getPlanId());
        $planPackages = $this->packageRepository->getPlanPackages($plan->getPlanId());

        // ---- 4. Prepare presentation data -------------------------------
        $seatCount = count($seats);
        $participantCount = count($participants);

        $avatarClasses = [
            'avatar-cyan',
            'avatar-green',
            'avatar-purple',
            'avatar-pink'
        ];

        $participantDTOs = [];

        foreach ($participants as $index => $data) {
            $participant = $data['participant'];

            $participantDTOs[] = new ParticipantDTO(
                participant: $participant,
                hasPaid: $data['hasPaid'],
                isOrganiser: (int) $participant->getUserId() === (int) $plan->getOrganiserId(),
                avatarClass: $avatarClasses[$index % count($avatarClasses)]
            );
        }

        $paidCount = count(array_filter(
            $participantDTOs,
            fn($participantDTO) => $participantDTO->hasPaid()
        ));

        $openSpots = max(0, $seatCount - $participantCount);
        $progressCount = min($paidCount, $seatCount);

        // Prices are stored in øre.
        $packageTotal = 0;

        foreach ($planPackages as $package) {
            $packageTotal += (int) (is_object($package) ? $package->getPrice() : $package['price']) * $seatCount;
        }

        $totalPrice = ((int) $plan->getTotalPrice() + $packageTotal) / 100;
        $pricePerPerson = $seatCount > 0 ? $totalPrice / $seatCount : 0;

        // Row/seat summary text.
        $rowLabel = $seats[0]?->getRowNum() ?? '-';
        $firstSeatNumber = $seats[0]?->getSeatNumber() ?? '-';
        $lastSeatNumber = $seats[$seatCount - 1]?->getSeatNumber() ?? '-';

        // Only the organiser's own row is drawn in the small preview.
        $selectedRow = null;

        foreach ($seatMap as $seat) {
            if ($seat->isMine()) {
                $selectedRow = $seat->getRowNum();
                break;
            }
        }

        $previewSeats = $selectedRow === null
            ? []
            : array_values(array_filter(
                $seatMap,
                fn($seat) => $seat->getRowNum() === $selectedRow
            ));

        $seatsPerRow = 0;

        if (!empty($seatMap)) {
            $rowCounts = array_count_values(
                array_map(
                    fn($seat) => $seat->getRowNum(),
                    $seatMap
                )
            );

            $seatsPerRow = max($rowCounts);
        }

        return [
            'plan' => $plan,
            'errors' => $errors,
            'isOrganiser' => (bool) $isOrganiser,
            'showInviteForm' => $showInviteForm,
            'inviteError' => $inviteError,
            'participants' => $participantDTOs,
            'seats' => $seats,
            'seatMap' => $seatMap,
            'planPackages' => $planPackages,
            'seatCount' => $seatCount,
            'paidCount' => $paidCount,
            'openSpots' => $openSpots,
            'progressCount' => $progressCount,
            'totalPrice' => $totalPrice,
            'pricePerPerson' => $pricePerPerson,
            'rowLabel' => $rowLabel,
            'firstSeatNumber' => $firstSeatNumber,
            'lastSeatNumber' => $lastSeatNumber,
            'previewSeats' => $previewSeats,
            'seatsPerRow' => $seatsPerRow,
            'startsAt' => strtotime($plan->getStartsAt()),
            'deadlineTimestamp' => strtotime($plan->getDeadline()),
            'posterUrl' => $this->buildImageUrl($plan),
            'inviteUrl' => $this->buildInviteUrl($plan->getInviteCode()),
            'seatRows'     => $previewSeats,
        ];
    }

    // ------------------------------------------------------------------
    // Creating a plan
    // ------------------------------------------------------------------

    private function createPlan($userId)
    {
        $errors = [];
        $planId = null;

        $people = filter_input(INPUT_POST, 'people', FILTER_VALIDATE_INT);
        $eventId = filter_input(INPUT_POST, 'event', FILTER_VALIDATE_INT);
        $showingId = filter_input(INPUT_POST, 'showing', FILTER_VALIDATE_INT);

        if (!$people || $people < 1) {
            $errors[] = "Invalid group size.";
        }

        if ($eventId !== null && $eventId !== false) {

            // Event plan.
            if ($eventId < 1) {
                $errors[] = "Invalid event.";
            }

            if (empty($errors)) {
                $planId = $this->bookingService->createEventPlan(
                    $userId,
                    $eventId,
                    $people
                );
            }
        } elseif ($showingId !== null && $showingId !== false) {

            // Movie showing plan.
            if ($showingId < 1 || $people > 10) {
                $errors[] = "Invalid showing or group size.";
            }

            $showing = null;

            if (empty($errors)) {
                $showing = $this->showingRepository->getShowingById($showingId);

                if (!$showing) {
                    $errors[] = "Showing not found.";
                }
            }

            if (empty($errors)) {
                $offerId = $_SESSION['selected_offer'] ?? null;

                $priceData = $this->pricingService->calculateShowingPrice(
                    $showing->getBasePrice(),
                    $people,
                    $userId,
                    $offerId
                );

                $totalPriceOre = (int) round($priceData['total_price'] * 100);

                $planId = $this->bookingService->createShowingPlan(
                    $userId,
                    $showingId,
                    $people,
                    $totalPriceOre,
                    $priceData['price_lines'],
                    $offerId
                );
            }
        } else {
            $errors[] = "No event or showing selected.";
        }



        if (!empty($errors)) {
            $this->abort(400, implode("<br>", $errors));
        }

        $this->redirect("/cinema/views/plan.php?plan=" . (int) $planId);
    }

    // ------------------------------------------------------------------
    // Invitation links
    // ------------------------------------------------------------------

    /**
     * @return array [bool $showInviteForm, string $inviteError]
     */
    private function handleInvite($plan, $userId, $inviteCode)
    {
        $planId = (int) $plan->getPlanId();
        $showInviteForm = false;
        $inviteError = '';

        $isOtherAction =
            isset($_POST['change_seats']) ||
            isset($_POST['add_package']) ||
            isset($_POST['remove_package']);

        if ($userId && !$isOtherAction) {

            // Logged-in visitors join automatically.
            $result = $this->bookingService->joinPlan($planId, $userId);

            if (in_array($result['status'], ['joined', 'already_joined'], true)) {
                $_SESSION['participant_ids'][$planId] = $result['participant_id'];
            } else {
                $inviteError = self::JOIN_ERRORS[$result['status']]
                    ?? self::JOIN_ERRORS['error'];
            }
        } elseif (!$userId && !$isOtherAction) {

            // Guests must provide their details.
            $showInviteForm = empty($_SESSION['participant_ids'][$planId]);

            if ($_SERVER['REQUEST_METHOD'] === 'POST' && $showInviteForm) {

                $firstName = trim($_POST['first_name'] ?? '');
                $email = trim($_POST['email'] ?? '');

                if ($firstName === '' || strlen($firstName) > 50) {
                    $inviteError = "Please enter a valid first name.";
                } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) {
                    $inviteError = "Please enter a valid email address.";
                } else {
                    $result = $this->bookingService->joinPlan(
                        $planId,
                        null,
                        $firstName,
                        $email
                    );

                    if (in_array($result['status'], ['joined', 'already_joined'], true)) {
                        $_SESSION['participant_ids'][$planId] = $result['participant_id'];

                        $this->redirect(
                            "/cinema/views/plan.php?invite=" . urlencode($inviteCode)
                        );
                    }

                    $inviteError = self::JOIN_ERRORS[$result['status']]
                        ?? self::JOIN_ERRORS['error'];
                }
            }
        }

        return [$showInviteForm, $inviteError];
    }

    // ------------------------------------------------------------------
    // POST actions: add_package / remove_package / change_seats
    // ------------------------------------------------------------------

    /**
     * Redirects on success, returns a list of error messages on failure.
     */
    private function handlePostActions($plan, $isOrganiser, $userId, $inviteCode)
    {
        $errors = [];
        $planId = (int) $plan->getPlanId();

        if (isset($_POST['add_package'])) {

            if (!$isOrganiser) {
                $this->abort(403, "You are not allowed to add packages to this plan.");
            }

            $submittedPlanId = filter_var($_POST['plan_id'] ?? null, FILTER_VALIDATE_INT);
            $packageId = filter_var($_POST['package_id'] ?? null, FILTER_VALIDATE_INT);

            if (
                !$submittedPlanId ||
                $submittedPlanId !== $planId ||
                !$packageId ||
                $packageId < 1
            ) {
                $errors[] = "Invalid package or planning session.";
            } else {
                $result = $this->bookingService->addPackageToPlan(
                    $planId,
                    $packageId,
                    $userId
                );

                if ($result === 'added') {
                    $this->redirect(
                        "/cinema/views/plan.php?plan=" . $planId . "&package=added"
                    );
                }

                $errors[] = self::PACKAGE_ERRORS[$result] ?? "Something went wrong.";
            }
        }

        if (isset($_POST['remove_package'])) {

            if (!$isOrganiser) {
                $this->abort(403, "You are not allowed to remove packages from this plan.");
            }

            $packageId = filter_var($_POST['package_id'] ?? null, FILTER_VALIDATE_INT);

            if (!$packageId || $packageId < 1) {
                $errors[] = "Invalid package.";
            } else {
                try {
                    $result = $this->packageRepository->removePlanPackage(
                        $planId,
                        $packageId,
                        $userId
                    );
                } catch (Throwable $e) {
                    error_log($e->getMessage());
                    $result = 'error';
                }

                if ($result === 'removed') {
                    $this->redirect("/cinema/views/plan.php?plan=" . $planId);
                }

                $errors[] = $result === 'not_removable'
                    ? "This package can no longer be removed."
                    : "Could not remove the package. Please try again.";
            }
        }

        if (isset($_POST['change_seats'])) {

            if (!$isOrganiser) {
                $this->abort(403, "You are not allowed to change these seats.");
            }

            $result = $this->bookingService->changePlanSeats(
                $planId,
                $_POST['seat_ids'] ?? []
            );

            if ($result === 'updated') {
                $this->redirect(
                    $inviteCode !== null
                        ? "/cinema/views/plan.php?invite=" . urlencode($inviteCode)
                        : "/cinema/views/plan.php?plan=" . $planId
                );
            }

            $errors[] = self::SEAT_ERRORS[$result] ?? self::SEAT_ERRORS['error'];
        }

        return $errors;
    }

    // ------------------------------------------------------------------
    // Helpers
    // ------------------------------------------------------------------

    private function buildImageUrl($plan)
    {
        // Film plans have a poster, event plans have a picture.
        $path = !empty($plan->getPoster())
            ? $plan->getPoster()
            : ($plan->getEventPicture() ?? '');

        if (strpos($path, 'cinema/') === 0) {
            return '/' . $path;
        }

        return '/cinema/' . ltrim($path, '/');
    }

    private function buildInviteUrl($inviteCode)
    {
        $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            ? 'https'
            : 'http';

        return $scheme . "://" . $_SERVER['HTTP_HOST']
            . "/cinema/views/plan.php?invite="
            . urlencode($inviteCode);
    }

    private function requireLogin($userId)
    {
        if (!$userId) {
            $this->redirect("/cinema/views/login.php");
        }
    }

    private function redirect($url)
    {
        header("Location: " . $url);
        exit;
    }

    private function abort($statusCode, $message)
    {
        http_response_code($statusCode);
        exit($message);
    }
}
