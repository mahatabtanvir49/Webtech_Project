<?php
// Single entry point. Works under any XAMPP htdocs subfolder without rewrite rules.
require __DIR__.'/model/Database.php';
require __DIR__.'/model/Account.php';
require __DIR__.'/model/Shop.php';
require __DIR__.'/model/Catalog.php';
require __DIR__.'/model/Cover.php';
require __DIR__.'/control/modules.php';
require __DIR__.'/control/registrationControl.php';
require __DIR__.'/control/app.php';
require __DIR__.'/view/icons.php';

ini_set('session.use_strict_mode', '1');
$cookie = [
    'path' => rtrim(str_replace('\\','/',dirname($_SERVER['SCRIPT_NAME'])), '/').'/',
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'httponly' => true, 'samesite' => 'Lax'
];
session_name('MoonlightSession');
session_set_cookie_params($cookie);
session_start();
$_SESSION['token'] ??= bin2hex(random_bytes(32));
header('X-Content-Type-Options: nosniff');
header("Content-Security-Policy: default-src 'self'; base-uri 'none'; frame-ancestors 'none'; form-action 'self'");
header('Cache-Control: no-store');

$page = query('page') ?: 'home';
$ajax = in_array($page, ['search','catalog-search'], true);
if ($page === 'cover') {
    $key = query('section');
    $photoId = positiveId(query('id'));
    if (Cover::supports($key) && $photoId) {
        Cover::send($key,$photoId);
    }
    http_response_code(404);
    exit;
}
$actor = null;
$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);
$error = '';
$config = require __DIR__.'/config/database.php';
try {
    if (isFormSubmitted() && !hash_equals($_SESSION['token'],getInput('token'))) {
        throw new DomainException('Form expired. Reload the page and try again.');
    }
    if ($page === 'logout' && isFormSubmitted()) {
        $_SESSION = [];
        setcookie(session_name(), '', ['expires'=>time()-3600] + $cookie);
        session_destroy();
        go('?page=login');
    }
    $ready = false;
    $problem = '';
    try {
        $pdo = Database::connect($config);
        $ready = (bool)$pdo->query('SELECT id FROM installation WHERE id=1')->fetchColumn();
    } catch (PDOException $e) {
        $code = $e->errorInfo[1] ?? 0;
        if (!in_array($code, [1049,1146], true)) {
            $problem = in_array('mysql', PDO::getAvailableDrivers(), true)
                ? 'Could not connect. Start MySQL and check the host, port, user and password in config/database.php.'
                : 'Enable pdo_mysql in php.ini and restart Apache.';
        }
    }
    if (!$ready) {
        if ($ajax) {
            jsonResponse(['error'=>'Database unavailable.'],503);
        }
        if ($page === 'setup' && isFormSubmitted() && !$problem) {
            try {
                Database::install($config);
                go('index.php','Setup complete. Sign in with a demo account or register.');
            } catch (Throwable $e) {
                error_log($e->getMessage());
                $problem = 'Setup failed. Check database permissions or import database/curtain_shop.sql in phpMyAdmin.';
            }
        }
        render('setup',compact('problem'));
    }

    $accounts = new Account($pdo);
    if (isset($_SESSION['uid'])) {
        $actor = $accounts->active((int)$_SESSION['uid']);
        if (!$actor) {
            unset($_SESSION['uid']);
        }
    }
    $role = query('role');
    if (!isset(WORKSPACES[$role])) {
        $role = '';
    }
    if (in_array($page, ['home','setup','catalog','catalog-search','product'], true)) {
        require __DIR__.'/control/storefront.php';
    }
    if ($page === 'login') {
        if ($actor) {
            go('?page=desk');
        }
        require __DIR__.'/control/loginControl.php';
    }
    if ($page === 'register') {
        if ($actor) {
            go('?page=desk');
        }
        if (!$role) {
            render('register');
        }
        [$old,$errors] = match ($role) {
            'admin'=>registerAdmin(), 'seller'=>registerSeller(),
            'manager'=>registerManager(), 'customer'=>registerCustomer()
        };
        render('registration/'.$role, compact('old','errors'));
    }
    if ($page === 'success' && isset($_SESSION['registration_success'])) {
        $registration = $_SESSION['registration_success'];
        unset($_SESSION['registration_success']);
        render('success',compact('registration'));
    }
    if (!$actor) {
        if ($ajax) {
            jsonResponse(['error'=>'Session expired. Log in again.'],401);
        }
        go('?page=login&role='.$role);
    }
    require __DIR__.'/control/dashboard.php';
} catch (Throwable $e) {
    $error = friendly($e);
    if ($ajax) {
        jsonResponse(['error'=>$error],400);
    }
    http_response_code(400);
    render('error');
}
