<?php

require_once __DIR__ . "/../models/Donor.php";

session_start();

$_SESSION["donors"] = getAllDonors();
$_SESSION["globalErrMsg"] = "";

header("Location: ../views/donors.php");
exit();

?>