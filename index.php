<?php
session_start();

$page = $_GET['page'] ?? 'login';

switch ($page) {

    case 'login':
        include __DIR__ . '/controllers/AuthController.php';
        break;

    case 'customers':
        include __DIR__ . '/controllers/CustomerController.php';
        break;

    case 'projects':
        include __DIR__ . '/controllers/ProjectController.php';
        break;
    case 'dasboards':
        include __DIR__ . '/controllers/DasboardController.php';
        break;
    case 'logout':
        session_destroy();
        header("Location: index.php?page=login");
        exit;

    default:
        echo "404 Page Not Found";
}
