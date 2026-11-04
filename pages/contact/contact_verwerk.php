<?php


require("../../data/config.php");
require("../../data/db_helper.php");


session_start();


$error = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $voornaam = $_POST["first_name"] ?? '';
    $tussenVoegsel = $_POST["name_prefix"] ?? '';
    $achternaam = $_POST["last_name"] ?? '';
    $email = $_POST["email"] ?? '';
    $telefoonNummer = $_POST["phone"] ?? '';
    $bericht = $_POST["message"] ?? '';

    SendContactEmail($voornaam, $tussenVoegsel, $achternaam, $email, $telefoonNummer, $bericht);
    header("location: ../../index.php");












}


