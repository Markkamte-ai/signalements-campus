<?php
declare(strict_types=1);

use App\Core\Database;
use App\Core\Env;
use App\Controllers\AuthController;
use App\Controllers\ReportController;
use App\Models\Report;
use App\Models\User;
use App\Services\ImageUpload;
use App\Services\Mailer;

require dirname(__DIR__) . '/vendor/autoload.php';
require __DIR__ . '/Core/helpers.php';

Env::load(dirname(__DIR__) . '/.env');

$isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
session_set_cookie_params([
    'httponly' => true,
    'secure' => $isHttps,
    'samesite' => 'Lax',
]);
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$db = Database::connection();
$userModel = new User($db);
$reportModel = new Report($db);

$authController = new AuthController($userModel);
$reportController = new ReportController(
    $reportModel,
    new ImageUpload(dirname(__DIR__) . '/public/uploads/originals', dirname(__DIR__) . '/public/uploads/thumbs'),
    new Mailer()
);
