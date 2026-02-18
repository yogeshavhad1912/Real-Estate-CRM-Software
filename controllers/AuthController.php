<?php
include "config/config.php";
include __DIR__ . "/../models/User.php";

$error = "";

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $pass  = md5($_POST['password']);

    $q = $conn->query("SELECT * FROM users WHERE email='$email' AND password='$pass'");

    if($q->num_rows == 1){
        $user = $q->fetch_assoc();   // 👈 get full row (id, email, password)

        $_SESSION['user'] = $user;   // 👈 store full user in session

        header("Location: index.php?page=customers");
        exit;
    } else {
        $error = "Invalid email or password";
    }
}

include "views/auth/login.php";
?>
