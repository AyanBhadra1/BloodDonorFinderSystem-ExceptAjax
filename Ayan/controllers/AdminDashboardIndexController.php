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
$_SESSION["hospitalNameErrMsg"] = "";
$_SESSION["hospitalDistrictErrMsg"] = "";
$_SESSION["hospitalPhoneErrMsg"] = "";
$_SESSION["hospitalOkMsg"] = "";
$_SESSION["announcementTitleErrMsg"] = "";
$_SESSION["announcementTextErrMsg"] = "";
$_SESSION["announcementOkMsg"] = "";
$_SESSION["campNameErrMsg"] = "";
$_SESSION["campDistrictErrMsg"] = "";
$_SESSION["campDateErrMsg"] = "";
$_SESSION["campOkMsg"] = "";
$_SESSION["globalErrMsg"] = "";

header("Location: ../views/admin-dashboard.php");
exit();

?>