<?php

session_start();

require_once(__DIR__ . "/../views/eligibility.php");

$_SESSION['ageErrMsg'] = "";
$_SESSION['weightErrMsg'] = "";
$_SESSION['genderErrMsg'] = "";
$_SESSION['bloodErrMsg'] = "";
$_SESSION['healthErrMsg'] = "";
$_SESSION['donatedErrMsg'] = "";
$_SESSION['medicationErrMsg'] = "";
$_SESSION['surgeryErrMsg'] = "";
$_SESSION['infectionErrMsg'] = "";
$_SESSION['diseaseErrMsg'] = "";
$_SESSION['declarationErrMsg'] = "";
$_SESSION['resultMsg'] = "";
$_SESSION['age'] = "";
$_SESSION['weight'] = "";
$_SESSION['gender'] = "";
$_SESSION['blood'] = "";
$_SESSION['health'] = "";
$_SESSION['donated'] = "";
$_SESSION['medication'] = "";
$_SESSION['surgery'] = "";

?>
