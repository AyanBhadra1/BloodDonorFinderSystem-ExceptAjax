<?php

require_once __DIR__ . "/../models/Donor.php";

session_start();

$_SESSION["donors"] = getAllDonors();
$_SESSION["editNameErrMsg"] = "";
$_SESSION["editBloodErrMsg"] = "";
$_SESSION["editDistrictErrMsg"] = "";
$_SESSION["editPhoneErrMsg"] = "";
$_SESSION["editLastDonationErrMsg"] = "";
$_SESSION["donorOkMsg"] = "";
$_SESSION["globalErrMsg"] = "";

header("Location: ../views/manage-donors.php");
exit();

?>