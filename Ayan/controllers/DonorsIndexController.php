<?php

require_once __DIR__ . "/../models/Donor.php";

session_start();

$_SESSION["donors"] = getAllDonors();
if (!isset($_SESSION["globalErrMsg"])) {
	$_SESSION["globalErrMsg"] = "";
}

$view = "../views/donors.php";
if (isset($_GET["msg"])) {
	$view = $view . "?msg=" . $_GET["msg"];
}
header("Location: " . $view);
exit();

?>