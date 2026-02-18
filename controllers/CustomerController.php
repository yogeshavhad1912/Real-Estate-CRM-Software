<?php
if (!isset($_SESSION['user'])) {
    header("Location: index.php?page=login");
    exit;
}

include __DIR__ . "/../config/config.php";
include __DIR__ . "/../models/Customer.php";
include __DIR__ . "/../models/CustomerHistory.php";

$customerModel = new Customer($conn);
$historyModel  = new CustomerHistory($conn);

$action = $_GET['action'] ?? 'list';

// SAVE CUSTOMER
if (isset($_POST['save'])) {
    $customerModel->add($_POST);
    header("Location: index.php?page=customers");
    exit;
}

// SAVE HISTORY
if (isset($_POST['saveHistory'])) {
    $historyModel->add($_POST);
    header("Location: index.php?page=customers&action=history&id=".$_POST['customer_id']);
    exit;
}



include __DIR__ . "/../layout/header.php";
include __DIR__ . "/../layout/sideber.php";

// ROUTES
if ($action == 'add') {
    include __DIR__ . "/../views/customers/add.php";

} elseif ($action == 'history') {
    $customerId = $_GET['id'] ?? null;

    if (!$customerId) {
        $_SESSION['error'] = "No customer selected.";
        header("Location: index.php?page=customers");
        exit;
    }

    // Fetch customer from DB
    $result = $customerModel->getById($customerId);
    $customer = $result ? $result->fetch_assoc() : null;

    // If customer not found, redirect with error
    if (!$customer) {
        $_SESSION['error'] = "Customer not found.";
        header("Location: index.php?page=customers");
        exit;
    }

    // Pass empty array if you don't want history yet
    $history = []; // For now, no follow-up data

    // Load view
    include __DIR__ . "/../views/customers/history.php";
}

 else {
    $customers = $customerModel->getAll();
    include __DIR__ . "/../views/customers/list.php";
}

include __DIR__ . "/../layout/footer.php";
