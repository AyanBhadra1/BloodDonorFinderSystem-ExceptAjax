<?php

session_start();

if (!isset($_SESSION["patientErrMsg"])) {
	$_SESSION["patientErrMsg"] = "";
}
if (!isset($_SESSION["bloodErrMsg"])) {
	$_SESSION["bloodErrMsg"] = "";
}
if (!isset($_SESSION["hospitalErrMsg"])) {
	$_SESSION["hospitalErrMsg"] = "";
}
if (!isset($_SESSION["districtErrMsg"])) {
	$_SESSION["districtErrMsg"] = "";
}
if (!isset($_SESSION["dateNeededErrMsg"])) {
	$_SESSION["dateNeededErrMsg"] = "";
}
if (!isset($_SESSION["unitsErrMsg"])) {
	$_SESSION["unitsErrMsg"] = "";
}
if (!isset($_SESSION["contactErrMsg"])) {
	$_SESSION["contactErrMsg"] = "";
}
if (!isset($_SESSION["requestOkMsg"])) {
	$_SESSION["requestOkMsg"] = "";
}
if (!isset($_SESSION["globalErrMsg"])) {
	$_SESSION["globalErrMsg"] = "";
}

$view = "../views/blood-request.php";
if (isset($_GET["msg"])) {
	$view = $view . "?msg=" . $_GET["msg"];
}
header("Location: " . $view);
exit();

?>