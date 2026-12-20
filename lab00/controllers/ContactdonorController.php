<?php
session_start();

$_SESSION['nameErrMsg']    = "";
$_SESSION['phoneErrMsg']   = "";
$_SESSION['messageErrMsg'] = "";
$_SESSION['successMsg']    = "";

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $name    = htmlspecialchars(trim($_POST['name']    ?? ""));
    $phone   = htmlspecialchars(trim($_POST['phone']   ?? ""));
    $message = htmlspecialchars(trim($_POST['message'] ?? ""));

    $_SESSION['name']    = $name;
    $_SESSION['phone']   = $phone;
    $_SESSION['message'] = $message;

    $isValid = true;

    if (empty($name)) {
        $_SESSION['nameErrMsg'] = "Name is required";
        $isValid = false;
    } elseif (!preg_match("/^[a-zA-Z-' ]*$/", $name)) {
        $_SESSION['nameErrMsg'] = "Only letters and white space allowed";
        $isValid = false;
    }

    if (empty($phone)) {
        $_SESSION['phoneErrMsg'] = "Phone number is required";
        $isValid = false;
    } elseif (!preg_match("/^[0-9]{11}$/", $phone)) {
        $_SESSION['phoneErrMsg'] = "Phone number must be 11 digits";
        $isValid = false;
    }

    if (empty($message)) {
        $_SESSION['messageErrMsg'] = "Message is required";
        $isValid = false;
    }

if ($isValid) {
    require_once __DIR__ . '/../models/ContactMessage.php';

    insertContactMessage($name, $phone, $message);

    $_SESSION['successMsg'] = "Your message has been sent successfully!";
    $_SESSION['name'] = $_SESSION['phone'] = $_SESSION['message'] = "";
}
    header("Location: ContactdonorIndexController.php");
    exit();
} else {
    header("Location: ContactdonorIndexController.php");
    exit();
}
?>