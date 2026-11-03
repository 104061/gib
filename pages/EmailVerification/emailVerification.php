<?php
session_start();

if (empty($_SESSION['id'])) {
    header("Location: ../signInPage/signInPage.php");
    exit;
}

include_once "emailVerification_view.php";