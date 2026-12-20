<?php

session_start();

require_once(__DIR__ . "/../views/signup.php");

$_SESSION['nameErrMsg'] = "";
$_SESSION['signupEmailErrMsg'] = "";
$_SESSION['signupPasswordErrMsg'] = "";
$_SESSION['confirmErrMsg'] = "";
$_SESSION['successMsg'] = "";
$_SESSION['fullname'] = "";
$_SESSION['signupEmail'] = "";

?>
