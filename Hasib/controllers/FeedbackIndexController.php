<?php

session_start();

require_once(__DIR__ . "/../views/feedback.php");

$_SESSION['ratingErrMsg'] = "";
$_SESSION['messageErrMsg'] = "";
$_SESSION['successMsg'] = "";
$_SESSION['rating'] = "";
$_SESSION['message'] = "";

?>
