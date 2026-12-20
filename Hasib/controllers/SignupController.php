<?php

require_once(__DIR__ . "/../models/User.php");

session_start();

$_SESSION['nameErrMsg'] = "";
$_SESSION['signupEmailErrMsg'] = "";
$_SESSION['signupPasswordErrMsg'] = "";
$_SESSION['confirmErrMsg'] = "";
$_SESSION['successMsg'] = "";

if ($_SERVER['REQUEST_METHOD'] === "POST") {

    $fullname = htmlspecialchars(trim($_POST['fullname'] ?? ""));
    $email    = trim($_POST['email'] ?? "");
    $password = $_POST['password'] ?? "";
    $confirm  = $_POST['confirm'] ?? "";

    $_SESSION['fullname']    = $fullname;
    $_SESSION['signupEmail'] = htmlspecialchars($email);

    $isValid = true;

    if (empty($fullname)) {
        $_SESSION['nameErrMsg'] = "Please enter your full name";
        $isValid = false;
    }

    if (empty($email)) {
        $_SESSION['signupEmailErrMsg'] = "Please enter your email";
        $isValid = false;
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['signupEmailErrMsg'] = "Please enter a valid email";
        $isValid = false;
    } elseif (emailExists($email)) {
        $_SESSION['signupEmailErrMsg'] = "This email is already registered";
        $isValid = false;
    }

    if (empty($password)) {
        $_SESSION['signupPasswordErrMsg'] = "Please enter your password";
        $isValid = false;
    } elseif (strlen($password) < 8) {
        $_SESSION['signupPasswordErrMsg'] = "Password must be at least 8 characters";
        $isValid = false;
    }

    if (empty($confirm)) {
        $_SESSION['confirmErrMsg'] = "Please confirm your password";
        $isValid = false;
    } elseif ($password !== $confirm) {
        $_SESSION['confirmErrMsg'] = "Passwords do not match";
        $isValid = false;
    }

    if ($isValid) {
        insertUser($fullname, $email, $password);

        $_SESSION['successMsg'] = "Sign Up Successful! Please login.";
        $_SESSION['fullname'] = $_SESSION['signupEmail'] = "";
    }

    header("Location: SignupIndexController.php");
    exit();

} else {
    header("Location: SignupIndexController.php");
    exit();
}

?>
