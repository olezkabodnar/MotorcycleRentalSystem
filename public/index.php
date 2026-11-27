<?php
// front controller, controller that handles all requests for a web site
//https://dev.to/xxzeroxx/php-design-patterns-front-controller-jjo

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/routes.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();

$view = new App\Kernel\View();

// REFACTORED: Information Leakage - legacy pages printed PDO errors (SQL, table names, DB user) to the user
try {
    $database = new App\Kernel\Database($_ENV['DB_HOST'], $_ENV['DB_NAME'], $_ENV['DB_USER'], $_ENV['DB_PASSWORD']);
    $pdo = $database->connect();
    $basePath = dirname($_SERVER['SCRIPT_NAME']);//determine the base path of the application

    $customerRepository = new App\Repository\CustomerRepository($pdo);
    $customerService = new App\Service\CustomerService($customerRepository);
    $customerController = new App\Controller\CustomerController($customerService, $view);

    // Adapter: PHPMailer behind our MailerInterface, settings from .env
    $mailer = new App\Mail\PhpMailerAdapter($_ENV['MAIL_HOST'], $_ENV['MAIL_PORT'], $_ENV['MAIL_USERNAME'], $_ENV['MAIL_PASSWORD'], $_ENV['MAIL_FROM'], $_ENV['MAIL_FROM_NAME']);

    // Observer: each listener reacts to one reservation event and sends its email
    $dispatcher = new App\Event\EventDispatcher();
    $dispatcher->subscribe(App\Event\ReservationCreated::class, new App\Event\SendConfirmationEmail($mailer));
    $dispatcher->subscribe(App\Event\ReservationCancelled::class, new App\Event\SendCancellationEmail($mailer));

    $reservationRepository = new App\Repository\ReservationRepository($pdo);
    $reservationService = new App\Service\ReservationService($reservationRepository, $customerRepository, new App\Pricing\PricingStrategyFactory(), $dispatcher);
    $motorcycleRepository = new App\Repository\MotorcycleRepository($pdo);
    $extraRepository = new App\Repository\ExtraRepository($pdo);
    $reservationController = new App\Controller\ReservationController($reservationService, $customerService, $motorcycleRepository, $extraRepository, $view);

    $motorcycleService = new App\Service\MotorcycleService($motorcycleRepository, $reservationRepository);
    $motorcycleController = new App\Controller\MotorcycleController($motorcycleService, $view);

    $controllers = [
        'CustomerController' => $customerController,
        'ReservationController' => $reservationController,
        'MotorcycleController' => $motorcycleController,
    ];

    $router = new App\Kernel\Router($routes, $basePath, $controllers);

    $router->dispatch();
} catch (App\Exception\NotFoundException $e) {
    http_response_code(404);
    $view->render('errors/404');
} catch (Throwable $e) {
    // the details go to the log, the user only sees a general message
    error_log($e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());
    http_response_code(500);
    $view->render('errors/500');
}
