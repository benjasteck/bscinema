<?php

session_start();

require_once __DIR__ . '/../config/Database.php';

//models
require_once __DIR__ . '/Models/castFilm.php';
require_once __DIR__ . '/Models/castMember.php';
require_once __DIR__ . '/Models/companyInfo.php';
require_once __DIR__ . '/Models/contactInfo.php';
require_once __DIR__ . '/Models/event.php';
require_once __DIR__ . '/Models/eventTimeline.php';
require_once __DIR__ . '/Models/faq.php';
require_once __DIR__ . '/Models/film.php';
require_once __DIR__ . '/Models/genre.php';
require_once __DIR__ . '/Models/hall.php';
require_once __DIR__ . '/Models/invoice.php';
require_once __DIR__ . '/Models/invoiceLine.php';
require_once __DIR__ . '/Models/news.php';
require_once __DIR__ . '/Models/offer.php';
require_once __DIR__ . '/Models/openingHours.php';
require_once __DIR__ . '/Models/package.php';
require_once __DIR__ . '/Models/packagePlanContext.php';
require_once __DIR__ . '/Models/packageTimeline.php';
require_once __DIR__ . '/Models/participant.php';
require_once __DIR__ . '/Models/payment.php';
require_once __DIR__ . '/Models/plan.php';
require_once __DIR__ . '/Models/planPackage.php';
require_once __DIR__ . '/Models/planPriceLine.php';
require_once __DIR__ . '/Models/seat.php';
require_once __DIR__ . '/Models/showing.php';
require_once __DIR__ . '/Models/ticket.php';
require_once __DIR__ . '/Models/user.php';
require_once __DIR__ . '/Models/userOffer.php';

// DTOs (read models)
require_once __DIR__ . '/Dto/FilmCardDto.php';
require_once __DIR__ . '/Dto/HallListItem.php';
require_once __DIR__ . '/Dto/InvoiceDetailDto.php';
require_once __DIR__ . '/Dto/OfferListItem.php';
require_once __DIR__ . '/Dto/ShowingListDto.php';
require_once __DIR__ . '/Dto/ShowingSeat.php';
require_once __DIR__ . '/Dto/ShowingSummaryDto.php';
require_once __DIR__ . '/Dto/PlanViewDto.php';
require_once __DIR__ . '/Dto/ParticipantDto.php';

// Repositories
require_once __DIR__ . '/Repositories/ShowingRepository.php';
require_once __DIR__ . '/Repositories/hallRepository.php';
require_once __DIR__ . '/Repositories/seatRepository.php';
require_once __DIR__ . '/Repositories/planRepository.php';
require_once __DIR__ . '/Repositories/eventRepository.php';
require_once __DIR__ . '/Repositories/userRepository.php';
require_once __DIR__ . '/Repositories/participantRepository.php';
require_once __DIR__ . '/Repositories/packageRepository.php';
require_once __DIR__ . '/Repositories/adminRepository.php';
require_once __DIR__ . '/Repositories/companyRepository.php';
require_once __DIR__ . '/Repositories/filmRepository.php';
require_once __DIR__ . '/Repositories/invoiceRepository.php';
require_once __DIR__ . '/Repositories/newsRepository.php';
require_once __DIR__ . '/Repositories/offerRepository.php';
require_once __DIR__ . '/Repositories/paymentRepository.php';

// Controllers
require_once __DIR__ . '/Controllers/HomeController.php';
require_once __DIR__ . '/Controllers/AboutController.php';
require_once __DIR__ . '/Controllers/AuthController.php';
require_once __DIR__ . '/Controllers/AdventureController.php';
require_once __DIR__ . '/Controllers/EventController.php';
require_once __DIR__ . '/Controllers/FilmController.php';
require_once __DIR__ . '/Controllers/FilmsController.php';
require_once __DIR__ . '/Controllers/LoginController.php';
require_once __DIR__ . '/Controllers/NewsController.php';
require_once __DIR__ . '/Controllers/OffersController.php';
require_once __DIR__ . '/Controllers/PaymentController.php';
require_once __DIR__ . '/Controllers/ContactController.php';
require_once __DIR__ . '/Controllers/PlanController.php';
require_once __DIR__ . '/Controllers/ProfileController.php';
require_once __DIR__ . '/Controllers/RegisterController.php';
require_once __DIR__ . '/Controllers/AdminController.php';
require_once __DIR__ . '/Controllers/AdminBookingsController.php';
require_once __DIR__ . '/Controllers/AdminCompanyController.php';
require_once __DIR__ . '/Controllers/AdminNewsController.php';
require_once __DIR__ . '/Controllers/AdminFilmsController.php';
require_once __DIR__ . '/Controllers/AdminInvoiceController.php';
require_once __DIR__ . '/Controllers/AdminShowingController.php';

// Services
require_once __DIR__ . '/Services/bookingService.php';
require_once __DIR__ . '/Services/EmailService.php';
require_once __DIR__ . '/Services/invoiceService.php';
require_once __DIR__ . '/Services/PaymentService.php';
require_once __DIR__ . '/Services/pricingService.php';
require_once __DIR__ . '/Services/showingService.php';
require_once __DIR__ . '/Services/StripeCheckoutClient.php';
require_once __DIR__ . '/Services/StripePaymentClient.php';

$stripeConfig = require __DIR__ . '/../config/Stripe.php';

$stripeWebhookSecret = $stripeConfig['webhook_secret'];
$stripePublishableKey = $stripeConfig['publishable_key'];
$stripeSecretKey = $stripeConfig['secret_key'];

$stripeClient = new StripeCheckoutClient($stripeSecretKey);
$stripePaymentClient = new StripePaymentClient($stripeSecretKey);

// Database
$database = new Database();
$connection = $database->getConnection();

// Repositories
$showingRepository = new ShowingRepository($connection);
$hallRepository = new HallRepository($connection);
$seatRepository = new SeatRepository($connection);
$planRepository = new PlanRepository($connection);
$eventRepository = new EventRepository($connection);
$userRepository = new UserRepository($connection);
$participantRepository = new ParticipantRepository($connection);
$packageRepository = new PackageRepository($connection);
$adminRepository = new AdminRepository($connection);
$companyRepository = new CompanyRepository($connection);
$filmRepository = new FilmRepository($connection);
$invoiceRepository = new InvoiceRepository($connection);
$newsRepository = new NewsRepository($connection);
$offerRepository = new OfferRepository($connection);
$paymentRepository = new PaymentRepository($connection);



// Shared footer data
$contactInfo = $companyRepository->getContactInfo();
$openingHours = $companyRepository->getOpeningHours();

// Services
$bookingService = new BookingService(
    $connection,
    $showingRepository,
    $hallRepository,
    $seatRepository,
    $planRepository,
    $eventRepository,
    $userRepository,
    $participantRepository,
    $packageRepository
);

$emailService = new EmailService();

$invoiceService = new InvoiceService(
    $connection,
    $invoiceRepository
);

$paymentService = new PaymentService(
    $connection,
    $invoiceRepository,
    $participantRepository,
    $paymentRepository
);

$pricingService = new PricingService(
    $userRepository,
    $offerRepository
);

$showingService = new ShowingService(
    $connection,
    $showingRepository,
    $hallRepository
);

// Controllers
$homeController = new HomeController(
    $showingRepository,
    $planRepository,
    $packageRepository,
    $eventRepository,
    $newsRepository,
    $companyRepository,
    $offerRepository,
    $hallRepository
);

$contactController = new ContactController(
    $emailService
);

$aboutController = new AboutController(
    $companyRepository,
    $hallRepository
);

$adventureController = new AdventureController(
    $packageRepository,
    $planRepository
);
$authController = new AuthController(
    $userRepository
);
$eventsController = new EventsController(
    $eventRepository
);

$filmController = new FilmController(
    $showingRepository,
    $filmRepository,
    $hallRepository,
    $pricingService
);

$filmsController = new FilmsController(
    $showingRepository,
    $bookingService,
    $pricingService
);

$loginController = new LoginController(
    $userRepository
);

$newsController = new NewsController(
    $newsRepository
);
$offersController = new OffersController(
    $offerRepository
);
$paymentController = new PaymentController(
    $planRepository,
    $seatRepository,
    $invoiceService,
    $invoiceRepository,
    $paymentService,
    $stripePaymentClient
);

$planController = new PlanController(
    $planRepository,
    $seatRepository,
    $participantRepository,
    $packageRepository,
    $showingRepository,
    $bookingService,
    $pricingService
);

$profileController = new ProfileController(
    $userRepository,
    $offerRepository
);
$registerController = new RegisterController(
    $userRepository
);
$adminController = new AdminController(
    $authController,
    $adminRepository
);
$adminBookingsController = new AdminBookingsController(
    $authController,
    $showingRepository
);

$adminCompanyController = new AdminCompanyController(
    $authController,
    $companyRepository
);

$adminNewsController = new AdminNewsController(
    $authController,
    $newsRepository
);
$adminFilmsController = new AdminFilmsController(
    $authController,
    $filmRepository,
    $showingRepository
);
$adminInvoiceController = new AdminInvoiceController(
    $authController,
    $adminRepository,
    $planRepository,
    $invoiceRepository,
    $participantRepository,
    $invoiceService
);
$adminShowingsController = new AdminShowingsController(
    $authController,
    $showingRepository,
    $filmRepository,
    $hallRepository
);
