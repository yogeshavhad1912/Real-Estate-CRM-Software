<?php
include "config/config.php";

$error = "";

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $pass  = md5($_POST['password']);

    $q = $conn->query("SELECT * FROM users WHERE email='$email' AND password='$pass'");

    if($q->num_rows == 1){
        $_SESSION['user'] = $email;
        header("Location: index.php?page=customers");
        exit;
    } else {
        $error = "Invalid email or password";
    }
}

include "views/auth/login.php";
?>
