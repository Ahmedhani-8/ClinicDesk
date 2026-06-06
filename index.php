<?php
session_start();

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/core/Database.php';
require_once __DIR__ . '/core/Auth.php';
require_once __DIR__ . '/core/CSRF.php';
require_once __DIR__ . '/core/helpers.php';

$page = $_GET['page'] ?? 'auth';
$action = $_GET['action'] ?? ($page === 'auth' ? 'login' : 'index');

if (!Auth::check() && $page !== 'auth') {
    redirect('index.php?page=auth&action=login');
}

if (Auth::check() && $page === 'auth' && $action === 'login') {
    redirect('index.php?page=dashboard&action=index');
}


$map = [
    'auth' => 'AuthController',
    'dashboard' => 'DashboardController',
    'users' => 'UserController',
    'doctors' => 'DoctorController',
    'appointments' => 'AppointmentController',
    'prescriptions' => 'PrescriptionController',
    'reports' => 'ReportController',
    'specializations' => 'SpecializationController',
    'file' => 'FileController',
    'errors' => 'ErrorController',
];

if (isset($map[$page])) {
    $controllerFile = __DIR__ . '/controllers/' . $map[$page] . '.php';
    if (file_exists($controllerFile)) {
        require_once $controllerFile;
        $cname = $map[$page];
        $c = new $cname();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (method_exists($c, 'post')) {
                $c->post($action);
            } else {
                // try specific action method
                $method = $action ?: 'post';
                if (method_exists($c, $method)) {
                    $c->{$method}();
                }
            }
        } else {
            if (method_exists($c, 'get')) {
                $c->get($action);
            } else {
                $method = $action ?: 'index';
                if (method_exists($c, $method)) {
                    $c->{$method}();
                }
            }
        }
    } else {
        header('HTTP/1.1 404 Not Found');
        echo 'Controller not found';
    }
} else {
    header('HTTP/1.1 404 Not Found');
    echo 'Page not found';
}
