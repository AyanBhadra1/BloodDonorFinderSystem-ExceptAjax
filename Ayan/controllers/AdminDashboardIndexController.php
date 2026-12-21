<?php

require_once __DIR__ . "/../models/Donor.php";
require_once __DIR__ . "/../models/Request.php";
require_once __DIR__ . "/../models/Hospital.php";
require_once __DIR__ . "/../models/Announcement.php";
require_once __DIR__ . "/../models/Camp.php";

session_start();

$_SESSION["donors"] = getAllDonors();
$_SESSION["requests"] = getAllRequests();
$_SESSION["hospitals"] = getAllHospitals();
$_SESSION["announcements"] = getAllAnnouncements();
$_SESSION["camps"] = getAllCamps();
if (!isset($_SESSION["hospitalNameErrMsg"])) {
	$_SESSION["hospitalNameErrMsg"] = "";
}
if (!isset($_SESSION["hospitalDistrictErrMsg"])) {
	$_SESSION["hospitalDistrictErrMsg"] = "";
}
if (!isset($_SESSION["hospitalPhoneErrMsg"])) {
	$_SESSION["hospitalPhoneErrMsg"] = "";
}
if (!isset($_SESSION["hospitalOkMsg"])) {
	$_SESSION["hospitalOkMsg"] = "";
}
if (!isset($_SESSION["announcementTitleErrMsg"])) {
	$_SESSION["announcementTitleErrMsg"] = "";
}
if (!isset($_SESSION["announcementTextErrMsg"])) {
	$_SESSION["announcementTextErrMsg"] = "";
}
if (!isset($_SESSION["announcementOkMsg"])) {
	$_SESSION["announcementOkMsg"] = "";
}
if (!isset($_SESSION["campNameErrMsg"])) {
	$_SESSION["campNameErrMsg"] = "";
}
if (!isset($_SESSION["campDistrictErrMsg"])) {
	$_SESSION["campDistrictErrMsg"] = "";
}
if (!isset($_SESSION["campDateErrMsg"])) {
	$_SESSION["campDateErrMsg"] = "";
}
if (!isset($_SESSION["campOkMsg"])) {
	$_SESSION["campOkMsg"] = "";
}
if (!isset($_SESSION["globalErrMsg"])) {
	$_SESSION["globalErrMsg"] = "";
}

$view = "../views/admin-dashboard.php";
if (isset($_GET["msg"])) {
	$view = $view . "?msg=" . $_GET["msg"];
}
header("Location: " . $view);
exit();

?>