<?php

require_once(__DIR__ . "/../models/ContactMessage.php");

session_start();

$_SESSION['nameErrMsg'] = "";
$_SESSION['contactEmailErrMsg'] = "";
$_SESSION['phoneErrMsg'] = "";
$_SESSION['messageErrMsg'] = "";
$_SESSION['successMsg'] = "";

if ($_SERVER['REQUEST_METHOD'] === "POST") {

    $name    = htmlspecialchars(trim($_POST['name'] ?? ""));
    $email   = trim($_POST['email'] ?? "");
    $phone   = trim($_POST['Phone'] ?? "");
    $message = htmlspecialchars(trim($_POST['message'] ?? ""));

    $_SESSION['name']         = $name;
    $_SESSION['contactEmail'] = htmlspecialchars($email);
    $_SESSION['phone']        = htmlspecialchars($phone);
    $_SESSION['message']      = $message;

    $isValid = true;

    if (empty($name)) {
        $_SESSION['nameErrMsg'] = "Please enter your name";
        $isValid = false;
    } elseif (strlen($name) < 2) {
        $_SESSION['nameErrMsg'] = "Name must be at least 2 characters";
        $isValid = false;
    } elseif (!preg_match("/^[A-Za-z][A-Za-z .'-]*$/", trim($_POST['name']))) {
        $_SESSION['nameErrMsg'] = "Name can contain only English letters";
        $isValid = false;
    }

    if (empty($email)) {
        $_SESSION['contactEmailErrMsg'] = "Please enter your email";
        $isValid = false;
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['contactEmailErrMsg'] = "Please enter a valid email address";
        $isValid = false;
    }

    $cleanPhone = preg_replace("/[\s-]/", "", $phone);

    if (empty($phone)) {
        $_SESSION['phoneErrMsg'] = "Please enter your phone number";
        $isValid = false;
    } elseif (!preg_match("/^(?:\+?88)?01[3-9]\d{8}$/", $cleanPhone)) {
        $_SESSION['phoneErrMsg'] = "Please enter a valid 11-digit Bangladesh phone number";
        $isValid = false;
    }

    if (empty($message)) {
        $_SESSION['messageErrMsg'] = "Please enter your message";
        $isValid = false;
    } elseif (strlen($message) < 10) {
        $_SESSION['messageErrMsg'] = "Message must be at least 10 characters";
        $isValid = false;
    } elseif (strlen($message) > 500) {
        $_SESSION['messageErrMsg'] = "Message cannot exceed 500 characters";
        $isValid = false;
    }

    if ($isValid) {
        insertContactMessage($name, $email, $cleanPhone, $message);

        $_SESSION['successMsg'] = "Message Sent Successfully!";
        $_SESSION['name'] = $_SESSION['contactEmail'] = $_SESSION['phone'] = $_SESSION['message'] = "";
    }

    header("Location: ContactIndexController.php");
    exit();

} else {
    header("Location: ContactIndexController.php");
    exit();
}

?>
