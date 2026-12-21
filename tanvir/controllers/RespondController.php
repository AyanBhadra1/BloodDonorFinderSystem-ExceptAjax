<?php
session_start();

$_SESSION['nameErrMsg']    = "";
$_SESSION['contactErrMsg'] = "";
$_SESSION['dateErrMsg']    = "";
$_SESSION['messageErrMsg'] = "";
$_SESSION['successMsg']    = "";

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $name    = htmlspecialchars(trim($_POST['name']    ?? ""));
    $contact = htmlspecialchars(trim($_POST['contact'] ?? ""));
    $date    = htmlspecialchars(trim($_POST['date']    ?? ""));
    $message = htmlspecialchars(trim($_POST['message'] ?? ""));

    $_SESSION['name']    = $name;
    $_SESSION['contact'] = $contact;
    $_SESSION['date']    = $date;
    $_SESSION['message'] = $message;

    $isValid = true;

    if (empty($name)) {
        $_SESSION['nameErrMsg'] = "Name is required";
        $isValid = false;
    } elseif (!preg_match("/^[a-zA-Z-' ]*$/", $name)) {
        $_SESSION['nameErrMsg'] = "Only letters and white space allowed";
        $isValid = false;
    }

    if (empty($contact)) {
        $_SESSION['contactErrMsg'] = "Contact number is required";
        $isValid = false;
    } elseif (!preg_match("/^[0-9]{11}$/", $contact)) {
        $_SESSION['contactErrMsg'] = "Contact number must be 11 digits";
        $isValid = false;
    }

    if (empty($date)) {
        $_SESSION['dateErrMsg'] = "Available date is required";
        $isValid = false;
    }

    if (empty($message)) {
        $_SESSION['messageErrMsg'] = "Message is required";
        $isValid = false;
    }

    if ($isValid) {
        require_once __DIR__ . '/../models/Response.php';

         insertResponse($name, $contact, $date, $message);
        

        $_SESSION['successMsg'] = "Your response has been sent successfully!";
        $_SESSION['name'] = $_SESSION['contact'] = $_SESSION['date'] = $_SESSION['message'] = "";
    }

    header("Location: RespondIndexController.php");
    exit();
} else {
    header("Location: RespondIndexController.php");
    exit();
}
?>