<?php
session_start();

if (empty($_SESSION['id'])) {
    header("Location: ../signInPage/signInPage.php");
    exit;
}
require_once "../../data/config.php";
include_once "emailVerification_view.php";