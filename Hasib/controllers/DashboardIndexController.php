<?php

require_once(__DIR__ . "/../models/User.php");
require_once(__DIR__ . "/../models/DonorStatus.php");

session_start();

if (!isset($_SESSION['email'])) {
    header("Location: loginindexcontroller.php");
    exit();
}

$user     = getUserByEmail($_SESSION['email']);
$statuses = getAllStatuses($_SESSION['email']);
$edit     = $_SESSION['editStatus'] ?? null;

require_once(__DIR__ . "/../views/dashboard.php");

$_SESSION['statusErrMsg'] = "";
$_SESSION['dateErrMsg'] = "";
$_SESSION['noteErrMsg'] = "";
unset($_SESSION['editStatus']);

?>
