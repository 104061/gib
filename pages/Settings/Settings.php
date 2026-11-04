<?php
require_once "../../data/config.php";
session_start();

if (empty($_SESSION['loggedIn']) || empty($_SESSION['id'])) {
    header("Location: ../signInPage/signInPage.php");
    exit;
}

require_once dirname(__DIR__, 2) . "/data/config.php";
require_once dirname(__DIR__, 2) . "/data/db_helper.php";

// Account deleted? Log out.
if (!GetUser((int) $_SESSION['id'])) {
    session_destroy();
    header("Location: ../signInPage/signInPage.php");
    exit;
}

require __DIR__ . "/Settings_view.php";
