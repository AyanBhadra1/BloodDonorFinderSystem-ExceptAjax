
<?php

session_start();

if (!isset($_SESSION['emailErrMsg'])) {
    $_SESSION['emailErrMsg'] = "";
}

if (!isset($_SESSION['passwordErrMsg'])) {
    $_SESSION['passwordErrMsg'] = "";
}

if (!isset($_SESSION['globalErrMsg'])) {
    $_SESSION['globalErrMsg'] = "";
}

require_once(__DIR__ . "/../views/login.php");

$_SESSION['emailErrMsg'] = "";
$_SESSION['passwordErrMsg'] = "";
$_SESSION['globalErrMsg'] = "";

?>
