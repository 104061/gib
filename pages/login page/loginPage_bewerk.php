<?php

require("../../data/config.php");
require("../../data/db_helper.php");


session_start();


$error = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"] ?? '';
    $password = $_POST["password"] ?? '';

    if (Login($email, $password)) {
        $_SESSION['email'] = $email;
        $_SESSION['password'] = $password;
        $_SESSION['id'] = GetUserIDAfterLogin();
        $_SESSION['loggedIn'] = true;
        header("Location: ../profile page/profilePage.php");
        exit;
    } else {
        $error = "Invalid username or password";
    }
}



