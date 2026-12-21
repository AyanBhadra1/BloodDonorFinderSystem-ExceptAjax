<?php

require_once __DIR__ . "/../models/Donor.php";

session_start();

$_SESSION["donors"] = getAllDonors();
if (!isset($_SESSION["editNameErrMsg"])) {
	$_SESSION["editNameErrMsg"] = "";
}
if (!isset($_SESSION["editBloodErrMsg"])) {
	$_SESSION["editBloodErrMsg"] = "";
}
if (!isset($_SESSION["editDistrictErrMsg"])) {
	$_SESSION["editDistrictErrMsg"] = "";
}
if (!isset($_SESSION["editPhoneErrMsg"])) {
	$_SESSION["editPhoneErrMsg"] = "";
}
if (!isset($_SESSION["editLastDonationErrMsg"])) {
	$_SESSION["editLastDonationErrMsg"] = "";
}
if (!isset($_SESSION["donorOkMsg"])) {
	$_SESSION["donorOkMsg"] = "";
}
if (!isset($_SESSION["globalErrMsg"])) {
	$_SESSION["globalErrMsg"] = "";
}

$view = "../views/manage-donors.php";
if (isset($_GET["msg"])) {
	$view = $view . "?msg=" . $_GET["msg"];
}
header("Location: " . $view);
exit();

?>