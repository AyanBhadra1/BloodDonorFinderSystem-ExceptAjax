<?php

require_once(__DIR__ . "/../models/DonorStatus.php");

session_start();

if (!isset($_SESSION['email'])) {
    header("Location: loginindexcontroller.php");
    exit();
}

$statusId = (int)($_GET['statusId'] ?? 0);

$status = getStatusById($statusId, $_SESSION['email']);

if ($status) {
    $_SESSION['editStatus'] = $status;
}

header("Location: DashboardIndexController.php");
exit();

?>
