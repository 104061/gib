<?php

require_once "../../data/config.php";
require_once "../../data/db_helper.php";

session_start();

if (empty($_SESSION['id'])) {
    header("Location: ../signInPage/signInPage.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: emailVerification.php");
    exit;
}

$verificationCode = $_POST["verificationCode"] ?? '';

if (CheckOneTimeVerificationCode($_SESSION['id'], $verificationCode)) {
    header("Location: ../../index.php");
    exit;
}

header("Location: emailVerification.php?error=invalid");
exit;
