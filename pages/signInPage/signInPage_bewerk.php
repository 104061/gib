<?php

require("../../data/config.php");
require("../../data/db_helper.php");


session_start();


$error = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"] ?? '';
    $password = $_POST["password"] ?? '';
    $display_name = $_POST["display_name"] ?? '';

    if (LogIn($email, $password)) {
        $_SESSION['email'] = $email;
        $_SESSION['password'] = $password;
        $_SESSION['display_name'] = $display_name;
        $_SESSION['id'] = GetUserIDAfterLogin($email);
        $_SESSION['loggedIn'] = true;
        header("Location: ../Settings/Settings.php?error=");
        exit;

    }
    else {
        header("Location: signInPage.php?error=invalid username or password");
        exit;

    }
}


