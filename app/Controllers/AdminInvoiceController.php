<?php

class AdminInvoiceController
{
    private $authController;
    private $invoiceService;
    private $adminRepository;
    private $planRepository;
    private $invoiceRepository;
    private $participantRepository;


    public function __construct($authController, $adminRepository, $planRepository, $invoiceRepository, $participantRepository, $invoiceService)
    {

        $this->authController = $authController;
        $this->invoiceService = $invoiceService;
        $this->adminRepository = $adminRepository;
        $this->planRepository = $planRepository;
        $this->invoiceRepository = $invoiceRepository;
        $this->participantRepository = $participantRepository;
    }

    public function index()
    {
        // Only admins are allowed on this page.
        $this->authController->requireAdmin();
        $invoiceError = "";
        $message = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $planId = filter_input(INPUT_POST, 'plan_id', FILTER_VALIDATE_INT);
            $participantId = filter_input(INPUT_POST, 'participant_id', FILTER_VALIDATE_INT);

            if (!$planId || !$participantId) {
                $message = [
                    'type' => 'error',
                    'text' => 'Please select a plan and participant.'
                ];
            } else {
                $invoice = $this->invoiceService->createParticipantInvoice($planId, $participantId);

                if (!$invoice) {
                    $message = [
                        'type' => 'error',
                        'text' => 'Could not create or retrieve the invoice.'
                    ];
                } else {
                    $this->redirect('invoices.php?invoice_id=' . (int) $invoice->getInvoiceId());
                }
            }
        }

        $plans = $this->planRepository->getAdminPlans();

        $selectedPlanId = $_SERVER['REQUEST_METHOD'] === 'POST'
            ? filter_input(INPUT_POST, 'plan_id', FILTER_VALIDATE_INT)
            : filter_input(INPUT_GET, 'plan_id', FILTER_VALIDATE_INT);

        $participants = $selectedPlanId
            ? $this->participantRepository->getPlanParticipants((int) $selectedPlanId)
            : [];

        $selectedInvoice = false;
        $invoiceLines = [];
        $invoiceId = filter_input(INPUT_GET, 'invoice_id', FILTER_VALIDATE_INT);

        if ($invoiceId) {
            $selectedInvoice = $this->invoiceRepository->getInvoiceById((int) $invoiceId);

            if ($selectedInvoice) {
                $invoiceLines = $this->invoiceRepository->getInvoiceLines((int) $invoiceId);
            }
        }

        return [
            'plans' => $plans,
            'selectedPlanId' => $selectedPlanId ?: null,
            'participants' => $participants,
            'selectedInvoice' => $selectedInvoice,
            'invoiceLines' => $invoiceLines,
            'message' => $message,
            'currentPage' => 'invoices',
            'invoiceId' => $invoiceId ?: null,
        ];
    }
    private function redirect(string $url): never
    {
        header('Location: ' . $url);
        exit;
    }
}
