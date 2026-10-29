<?php

require("../../data/config.php");
require("../../data/db_helper.php");


session_start();


$error = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $char1 = $_POST["verificationCode1"] ?? '';
    $char2 = $_POST["verificationCode2"] ?? '';
    $char3 = $_POST["verificationCode3"] ?? '';
    $char4 = $_POST["verificationCode4"] ?? '';

    $verificationCode = $char1 . $char2 . $char3 . $char4;


if(CheckOneTimeVerificationCode($_SESSION['id'], $verificationCode)) {

    header("location: ../../index.php");

}
else {
    header("location: emailVerification_bewerk.php?error=verification code was invalid, if this is wrong please contact us via our support page");
}
}

