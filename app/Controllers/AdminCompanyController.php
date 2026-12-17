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
        // Admin auth
        $this->authController->requireAdmin();

        $messages = [
            'company' => null,
            'hours' => null,
            'contact' => null
        ];

        $failedSection = '';

        // vis save succes
        if (isset($_SESSION['company_flash'])) {
            $section = $_SESSION['company_flash']['section'];

            $messages[$section] = [
                'type' => 'success',
                'text' => $_SESSION['company_flash']['text']
            ];

            unset($_SESSION['company_flash']);
        }

        // type form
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

        $company = $this->companyRepository->getCompanyInfo();
        $hours = $this->companyRepository->getOpeningHours() ?: [];
        $contact = $this->companyRepository->getContactInfo();

        // hvis db failed, gemmes de indtastede værdier i objektet, så de kan vises i form igen.
        if ($failedSection === 'company' && $company) {
            $company->setHeading(trim($_POST['heading'] ?? ''));
            $company->setBodyText(trim($_POST['body_text'] ?? ''));
        }

        if ($failedSection === 'contact' && $contact) {
            $contact->setEmail(trim($_POST['email'] ?? ''));
            $contact->setPhone(trim($_POST['phone'] ?? ''));
            $contact->setAddress(trim($_POST['address'] ?? ''));
        }

        // hvis db failed, gemmes de indtastede værdier i objektet, så de kan vises i form igen.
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
                // omskær time til kun at vise HH:MM.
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
        //hvis good returner nada
        return '';
    }

    private function saveHours()
    {
        // basere på eksisterende tider, så jeinere ikke kan indsætte ekstra opening hours.
        $existingHours = $this->companyRepository->getOpeningHours();
        $hoursToSave = [];

        foreach ($existingHours as $row) {
            $id = $row->getOpeningHoursId();

            $opens = $_POST['hours'][$id]['opens'] ?? '';
            $closes = $_POST['hours'][$id]['closes'] ?? '';
            $isClosed = isset($_POST['hours'][$id]['is_closed']) ? 1 : 0;

            if ($isClosed == 1) {
                // hvis der lukket så er der jo æt nogen tider vi åbner på.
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

        // same længde som database.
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

    // efter save redirect til company.php med flash message.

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
