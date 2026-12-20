<?php
session_start();

$_SESSION['dateErrMsg']      = "";
$_SESSION['hospitalErrMsg']  = "";
$_SESSION['bloodErrMsg']     = "";
$_SESSION['recipientErrMsg'] = "";
$_SESSION['successMsg']      = "";

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $donationDate  = htmlspecialchars(trim($_POST['donation-date']  ?? ""));
    $hospitalName  = htmlspecialchars(trim($_POST['hospital-name']  ?? ""));
    $bloodGroup    = htmlspecialchars(trim($_POST['blood-group']    ?? ""));
    $recipientName = htmlspecialchars(trim($_POST['recipient-name'] ?? ""));

    $_SESSION['donationDate']  = $donationDate;
    $_SESSION['hospitalName']  = $hospitalName;
    $_SESSION['bloodGroup']    = $bloodGroup;
    $_SESSION['recipientName'] = $recipientName;

    $isValid = true;

    if (empty($donationDate)) {
        $_SESSION['dateErrMsg'] = "Donation date is required";
        $isValid = false;
    } elseif ($donationDate > date("Y-m-d")) {
        $_SESSION['dateErrMsg'] = "Donation date cannot be in the future";
        $isValid = false;
    }

    if (empty($hospitalName)) {
        $_SESSION['hospitalErrMsg'] = "Hospital name is required";
        $isValid = false;
    }

    if (empty($bloodGroup)) {
        $_SESSION['bloodErrMsg'] = "Please select a blood group";
        $isValid = false;
    }

    if (empty($recipientName)) {
        $_SESSION['recipientErrMsg'] = "Recipient name is required";
        $isValid = false;
    }

    if ($isValid) {
      require_once __DIR__ . '/../models/DonationRecord.php';

        insertDonationRecord($donationDate, $hospitalName, $bloodGroup, $recipientName);
   

        $_SESSION['successMsg'] = "Donation record saved successfully!";
        $_SESSION['donationDate'] = $_SESSION['hospitalName'] = "";
        $_SESSION['bloodGroup']   = $_SESSION['recipientName'] = "";
    }

    header("Location: DonationrecoordIndexController.php");
    exit();
} else {
    header("Location: DonationrecoordIndexController.php");
    exit();
}
?>