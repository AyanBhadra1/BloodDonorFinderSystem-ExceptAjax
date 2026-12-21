<?php

session_start();

$_SESSION["patientErrMsg"] = "";
$_SESSION["bloodErrMsg"] = "";
$_SESSION["hospitalErrMsg"] = "";
$_SESSION["districtErrMsg"] = "";
$_SESSION["dateNeededErrMsg"] = "";
$_SESSION["unitsErrMsg"] = "";
$_SESSION["contactErrMsg"] = "";
$_SESSION["requestOkMsg"] = "";
$_SESSION["globalErrMsg"] = "";

header("Location: ../views/blood-request.php");
exit();

?>