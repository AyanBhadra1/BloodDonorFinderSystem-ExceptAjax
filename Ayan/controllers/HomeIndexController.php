<?php

require_once __DIR__ . "/../models/Request.php";
require_once __DIR__ . "/../models/Announcement.php";
require_once __DIR__ . "/../models/Camp.php";

session_start();

$_SESSION["requests"] = getAllRequests();
$_SESSION["announcements"] = getAllAnnouncements();
$_SESSION["camps"] = getAllCamps();
if (!isset($_SESSION["alertEmailErrMsg"])) {
	$_SESSION["alertEmailErrMsg"] = "";
}
if (!isset($_SESSION["alertBloodErrMsg"])) {
	$_SESSION["alertBloodErrMsg"] = "";
}
if (!isset($_SESSION["alertOkMsg"])) {
	$_SESSION["alertOkMsg"] = "";
}
if (!isset($_SESSION["globalErrMsg"])) {
	$_SESSION["globalErrMsg"] = "";
}

$view = "../views/home.php";
if (isset($_GET["msg"])) {
	$view = $view . "?msg=" . $_GET["msg"];
}
header("Location: " . $view);
exit();

?>