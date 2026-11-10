<?php
session_start();

require_once "../../data/config.php";
require_once "../../data/db_helper.php";

if (empty($_SESSION['id']) && !empty($_SESSION['email'])) {
    $_SESSION['id'] = GetUserIDAfterLogin($_SESSION['email']);
}

if (empty($_SESSION['id'])) {
    header("Location: ../signInPage/signInPage.php");
    exit;
}

include ("fitagenda_view.php");