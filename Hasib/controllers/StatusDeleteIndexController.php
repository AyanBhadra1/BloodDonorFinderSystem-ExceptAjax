<?php

require_once(__DIR__ . "/../models/DonorStatus.php");

session_start();

if (!isset($_SESSION['email'])) {
    header("Location: loginindexcontroller.php");
    exit();
}

if (isset($_GET['statusId'])) {

    $id = (int)$_GET['statusId'];
    deleteStatus($id, $_SESSION['email']);
}

unset($_SESSION['editStatus']);

header("Location: DashboardIndexController.php");
exit();

?>
