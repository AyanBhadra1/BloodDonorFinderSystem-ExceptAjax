<?php

require_once(__DIR__ . "/../models/User.php");

session_start();

$_SESSION['emailErrMsg'] = "";
$_SESSION['passwordErrMsg'] = "";
$_SESSION['globalErrMsg'] = "";

if ($_SERVER['REQUEST_METHOD'] === "POST") {

    unset($_SESSION['email']);

    $email = trim($_POST['email'] ?? "");
    $password = $_POST['password'] ?? "";

    // Email validation
    if (empty($email)) {
        $_SESSION['emailErrMsg'] = "Please enter your email";
    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['emailErrMsg'] = "Please enter a valid email";
    }

    // Password validation
    if (empty($password)) {
        $_SESSION['passwordErrMsg'] = "Please enter your password";
    }

    // Check validation errors
    if (
        !empty($_SESSION['emailErrMsg']) ||
        !empty($_SESSION['passwordErrMsg'])
    ) {

        header("Location: loginindexcontroller.php");
        exit();

    } else {

        $isValidUser = credentialsMatch($email, $password);

        if ($isValidUser) {

            $_SESSION['email'] = $email;

            header("Location: DashboardIndexController.php");
            exit();

        } else {

            $_SESSION['globalErrMsg'] = "Email or password does not match";

            header("Location: loginindexcontroller.php");
            exit();
        }
    }

} else {

    $_SESSION['globalErrMsg'] = "Something went wrong";

    header("Location: loginindexcontroller.php");
    exit();
}

?>
