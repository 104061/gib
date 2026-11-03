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
        $_SESSION['id'] = GetUserIDAfterLogin($email);
        $_SESSION['displayName'] = GetValueFromUser('display_name', $_SESSION['id']);;

        $_SESSION['loggedIn'] = true;

        SendEmail($_SESSION['id']);


        header("Location: ../EmailVerification/emailVerification.php");
        exit;

    }
    else {
        header("Location: signUpPage.php?error=signup_failed");
        exit;
    }
}

