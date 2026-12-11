<?php

class AdminCompanyController
{
    private AuthController $authController;
    private CompanyRepository $companyRepository;

    public function __construct(AuthController $authController, CompanyRepository $companyRepository)
    {
        $this->authController = $authController;
        $this->companyRepository = $companyRepository;
    }

    public function index()
    {
        // Only admins are allowed on this page.
        $this->authController->requireAdmin();

        // A message for each section of the page (shown under its heading).
        $messages = [
            'company' => null,
            'hours' => null,
            'contact' => null
        ];

        // Which section failed to save (if any).
        $failedSection = '';

        // Show the success message from the save that just happened.
        if (isset($_SESSION['company_flash'])) {
            $section = $_SESSION['company_flash']['section'];

            $messages[$section] = [
                'type' => 'success',
                'text' => $_SESSION['company_flash']['text']
            ];

            unset($_SESSION['company_flash']);
        }

        // Save whichever form was submitted.
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            if (isset($_POST['save_company'])) {
                $error = $this->saveCompany();

                if ($error === '') {
                    $this->redirectAfterSave('company', 'Company description updated.');
                }

                $messages['company'] = ['type' => 'error', 'text' => $error];
                $failedSection = 'company';
            } elseif (isset($_POST['save_hours'])) {
                $error = $this->saveHours();

                if ($error === '') {
                    $this->redirectAfterSave('hours', 'Opening hours updated.');
                }

                $messages['hours'] = ['type' => 'error', 'text' => $error];
                $failedSection = 'hours';
            } elseif (isset($_POST['save_contact'])) {
                $error = $this->saveContact();

                if ($error === '') {
                    $this->redirectAfterSave('contact', 'Contact information updated.');
                }

                $messages['contact'] = ['type' => 'error', 'text' => $error];
                $failedSection = 'contact';
            }
        }

        // Load domain objects for the forms.
        $company = $this->companyRepository->getCompanyInfo();
        $hours = $this->companyRepository->getOpeningHours() ?: [];
        $contact = $this->companyRepository->getContactInfo();

        // If a save failed, overwrite object fields with what the admin typed.
        if ($failedSection === 'company' && $company) {
            $company->setHeading(trim($_POST['heading'] ?? ''));
            $company->setBodyText(trim($_POST['body_text'] ?? ''));
        }

        if ($failedSection === 'contact' && $contact) {
            $contact->setEmail(trim($_POST['email'] ?? ''));
            $contact->setPhone(trim($_POST['phone'] ?? ''));
            $contact->setAddress(trim($_POST['address'] ?? ''));
        }

        // Prepare each OpeningHours object for the form (display values via setters).
        foreach ($hours as $hour) {
            $id = $hour->getOpeningHoursId();

            if ($failedSection === 'hours') {
                $opens = $_POST['hours'][$id]['opens'] ?? '';
                $closes = $_POST['hours'][$id]['closes'] ?? '';
                $isClosed = isset($_POST['hours'][$id]['is_closed']);
                $hour->setOpens($opens);
                $hour->setCloses($closes);
                $hour->setIsClosed($isClosed);
            } else {
                // Cut "10:00:00" down to "10:00" for the time inputs.
                if ($hour->getOpens()) {
                    $hour->setOpens(substr($hour->getOpens(), 0, 5));
                }
                if ($hour->getCloses()) {
                    $hour->setCloses(substr($hour->getCloses(), 0, 5));
                }
            }
        }

        return [
            'company' => $company,
            'hours' => $hours,
            'contact' => $contact,
            'messages' => $messages
        ];
    }

    //returns nothin if succesful

    private function saveCompany()
    {
        $heading = trim($_POST['heading'] ?? '');
        $bodyText = trim($_POST['body_text'] ?? '');

        if ($heading === '' || $bodyText === '') {
            return "Please fill in the company heading and description.";
        }

        if (strlen($heading) > 150) {
            return "The heading can be at most 150 characters.";
        }

        try {
            $this->companyRepository->updateCompanyInfo($heading, $bodyText);
        } catch (Exception $e) {
            error_log($e->getMessage());
            return "Could not update the company description.";
        }

        return '';
    }

    private function saveHours()
    {
        // Go through the rows that exist in the database and read the
        // submitted values for each one. That way only real rows are saved.
        $existingHours = $this->companyRepository->getOpeningHours();
        $hoursToSave = [];

        foreach ($existingHours as $row) {
            $id = $row->getOpeningHoursId();

            $opens = $_POST['hours'][$id]['opens'] ?? '';
            $closes = $_POST['hours'][$id]['closes'] ?? '';
            $isClosed = isset($_POST['hours'][$id]['is_closed']) ? 1 : 0;

            if ($isClosed == 1) {
                // Closed days have no opening times.
                $opens = null;
                $closes = null;
            } elseif ($opens === '' || $closes === '') {
                return "Please enter both opening and closing times, or mark the day as closed.";
            }

            $hoursToSave[] = new OpeningHours(
                $id,
                $row->getDays(),
                $opens,
                $closes,
                (bool) $isClosed
            );
        }

        try {
            $this->companyRepository->updateOpeningHours($hoursToSave);
        } catch (Exception $e) {
            error_log($e->getMessage());
            return "Could not update the opening hours.";
        }

        return '';
    }

    private function saveContact()
    {
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $address = trim($_POST['address'] ?? '');

        if ($email === '' || $phone === '' || $address === '') {
            return "Please fill in the email, phone and address.";
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return "Please enter a valid email address.";
        }

        // Same limits as the database columns.
        if (strlen($email) > 150 || strlen($phone) > 30 || strlen($address) > 150) {
            return "One of the fields is too long.";
        }

        try {
            $this->companyRepository->updateContactInfo($email, $phone, $address);
        } catch (Exception $e) {
            error_log($e->getMessage());
            return "Could not update the contact information.";
        }

        return '';
    }

    // ------------------------------------------------------------------
    // After a successful save we redirect back to the page, so that
    // refreshing the browser does not submit the form a second time.
    // ------------------------------------------------------------------

    private function redirectAfterSave($section, $text)
    {
        $_SESSION['company_flash'] = [
            'section' => $section,
            'text' => $text
        ];

        header("Location: /cinema/views/admin/company.php");
        exit;
    }
}
