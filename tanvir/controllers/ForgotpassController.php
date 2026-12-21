<?php
session_start();

$_SESSION['emailErrMsg'] = "";
$_SESSION['successMsg']  = "";

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $email = htmlspecialchars(trim($_POST['email'] ?? ""));

    $_SESSION['email'] = $email;

    $isValid = true;

    if (empty($email)) {
        $_SESSION['emailErrMsg'] = "Email is required";
        $isValid = false;
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['emailErrMsg'] = "Invalid email format";
        $isValid = false;
    }

    if ($isValid) {
        $_SESSION['successMsg'] = "If this email exists, a reset link has been sent.";
        $_SESSION['email'] = "";
    }

    header("Location: ForgotpassIndexController.php");
    exit();
} else {
    header("Location: ForgotpassIndexController.php");
    exit();
}
?>