<?php

require("../../data/config.php");
require("../../data/db_helper.php");


session_start();


$error = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"] ?? '';
    $password = $_POST["password"] ?? '';

    if (SingUp($username, $password)) {
        $_SESSION['username'] = $username;
        $_SESSION['password'] = $password;
        $_SESSION['id'] = GetUserIDAfterLogin();
        $_SESSION['loggedIn'] = true;
        header("Location: ../profile page/profilePage.php");
        exit;
    } else {
        $error = "Invalid username or password";
    }
}



