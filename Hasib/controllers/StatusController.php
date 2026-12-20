<?php

require_once(__DIR__ . "/../models/DonorStatus.php");

session_start();

if (!isset($_SESSION['email'])) {
    header("Location: loginindexcontroller.php");
    exit();
}

$_SESSION['statusErrMsg'] = "";
$_SESSION['dateErrMsg'] = "";
$_SESSION['noteErrMsg'] = "";

if ($_SERVER['REQUEST_METHOD'] === "POST") {

    $id     = trim($_POST['statusId'] ?? "");
    $status = $_POST['status'] ?? "";
    $date   = $_POST['statusDate'] ?? "";
    $note   = htmlspecialchars(trim($_POST['statusNote'] ?? ""));

    $isValid = true;

    if (!in_array($status, ["Available", "Not Available", "Available Later"])) {
        $_SESSION['statusErrMsg'] = "Please select your status";
        $isValid = false;
    }

    if (empty($date)) {
        $_SESSION['dateErrMsg'] = "Please select a date";
        $isValid = false;
    } elseif ($date < date("Y-m-d")) {
        $_SESSION['dateErrMsg'] = "Date cannot be in the past";
        $isValid = false;
    }

    if (empty($note)) {
        $_SESSION['noteErrMsg'] = "Please enter a note or location";
        $isValid = false;
    } elseif (strlen($note) < 3) {
        $_SESSION['noteErrMsg'] = "Note must be at least 3 characters";
        $isValid = false;
    } elseif (strlen($note) > 60) {
        $_SESSION['noteErrMsg'] = "Note cannot exceed 60 characters";
        $isValid = false;
    }

    if ($isValid) {

        if ($id === "") {
            insertStatus($_SESSION['email'], $status, $date, $note);
        } else {
            updateStatus((int)$id, $_SESSION['email'], $status, $date, $note);
        }

        unset($_SESSION['editStatus']);

    } else {

        $_SESSION['editStatus'] = [
            'id'          => $id,
            'status'      => $status,
            'status_date' => $date,
            'note'        => $note
        ];
    }

    header("Location: DashboardIndexController.php");
    exit();

} else {
    header("Location: DashboardIndexController.php");
    exit();
}

?>
