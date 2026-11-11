<?php

require_once dirname(__DIR__, 2) . "/data/config.php";
require_once dirname(__DIR__, 2) . "/data/db_helper.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['id']) && !empty($_SESSION['email'])) {
    $_SESSION['id'] = GetUserIDAfterLogin($_SESSION['email']);
}

if (empty($_SESSION['loggedIn']) || empty($_SESSION['id'])) {
    header("Location: ../signInPage/signInPage.php");
    exit;
}

include("fitagenda_view.php");