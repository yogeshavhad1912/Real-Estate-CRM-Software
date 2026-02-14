<?php
if (!isset($_SESSION['user'])) {
    header("Location: index.php?page=login");
    exit;
}

include __DIR__ . "/../config/config.php";
include __DIR__ . "/../models/Project.php";

$projectModel = new Project($conn);
$action = $_GET['action'] ?? 'list';

if (isset($_POST['save'])) {
    $projectModel->insertProject($_POST, $_FILES);
    header("Location: index.php?page=projects");
    exit;
}


include __DIR__ . "/../layout/header.php";
include __DIR__ . "/../layout/sideber.php";

if ($action == 'add') {
    include __DIR__ . "/../views/projects/add.php";
} else {
    $projects = $projectModel->getAllProjects();
    include __DIR__ . "/../views/projects/list.php";
}

include __DIR__ . "/../layout/footer.php";
