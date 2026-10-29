<?php

require("../../data/config.php");
require("../../data/db_helper.php");


session_start();


$error = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $voornaam = $_POST["voornaam"] ?? '';
    $achternaam = $_POST["achternaam"] ?? '';
    $email = $_POST["email"] ?? '';
    $password = $_POST["password"] ?? '';
    $display_name = $_POST["displayName"] ?? '';

    if (SignUp($email, $password, $display_name, $voornaam, $achternaam) == true) {
        $_SESSION['email'] = $email;
        $_SESSION['password'] = $password;
        $_SESSION['displayName'] = $display_name;
        $_SESSION['id'] = GetUserIDAfterLogin();
        $_SESSION['loggedIn'] = true;

        SendEmail($_SESSION['id']);


        header("Location: ../EmailVerification/emailVerification.php");
        exit;

    }
    else {
        header(__DIR__ . "pages/emailVerificationView/emailVerification_bewerk.php");
        exit;

    }
}


