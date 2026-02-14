<?php
if (!isset($_SESSION['user'])) {
    header("Location: index.php?page=login");
    exit;
}

include __DIR__ . "/../config/config.php";
include __DIR__ . "/../models/Customer.php";

$customerModel = new Customer($conn);
$action = $_GET['action'] ?? 'list';

// SAVE
if (isset($_POST['save'])) {
    $customerModel->add($_POST);
    header("Location: index.php?page=customers");
    exit;
}

// VIEW
include __DIR__ . "/../layout/header.php";
include __DIR__ . "/../layout/sideber.php";

if ($action == 'add') {
    include __DIR__ . "/../views/customers/add.php";
} else {
    $customers = $customerModel->getAll();
    include __DIR__ . "/../views/customers/list.php";
}

include __DIR__ . "/../layout/footer.php";
