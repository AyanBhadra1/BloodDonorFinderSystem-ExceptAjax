<?php

session_start();

require_once(__DIR__ . "/../views/contact.php");

$_SESSION['nameErrMsg'] = "";
$_SESSION['contactEmailErrMsg'] = "";
$_SESSION['phoneErrMsg'] = "";
$_SESSION['messageErrMsg'] = "";
$_SESSION['successMsg'] = "";
$_SESSION['name'] = "";
$_SESSION['contactEmail'] = "";
$_SESSION['phone'] = "";
$_SESSION['message'] = "";

?>
