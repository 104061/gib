<?php

require_once __DIR__ . '/../../data/db_helper.php';


session_start();
session_destroy();
header('Location: ../../index.php');
exit;