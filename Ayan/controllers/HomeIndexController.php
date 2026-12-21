<?php

require_once __DIR__ . "/../models/Request.php";
require_once __DIR__ . "/../models/Announcement.php";
require_once __DIR__ . "/../models/Camp.php";

session_start();

$_SESSION["requests"] = getAllRequests();
$_SESSION["announcements"] = getAllAnnouncements();
$_SESSION["camps"] = getAllCamps();
$_SESSION["alertEmailErrMsg"] = "";
$_SESSION["alertBloodErrMsg"] = "";
$_SESSION["alertOkMsg"] = "";
$_SESSION["globalErrMsg"] = "";

header("Location: ../views/home.php");
exit();

?>