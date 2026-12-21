<?php

session_start();
$_SESSION['patientErrMsg'] = "";
$_SESSION['bloodErrMsg'] = "";
$_SESSION['hospitalErrMsg'] = "";
$_SESSION['districtErrMsg'] = "";
$_SESSION['dateNeededErrMsg'] = "";
$_SESSION['unitsErrMsg'] = "";
$_SESSION['contactErrMsg'] = "";
$_SESSION['globalErrMsg'] = "";

if ($_SERVER['REQUEST_METHOD'] === "POST") {
	$patient = htmlspecialchars($_POST['patient']);
	$blood = htmlspecialchars($_POST['blood']);
	$hospital = htmlspecialchars($_POST['hospital']);
	$district = htmlspecialchars($_POST['district']);
	$dateNeeded = htmlspecialchars($_POST['dateNeeded']);
	$units = htmlspecialchars($_POST['units']);
	$contact = htmlspecialchars($_POST['contact']);

	if (empty($patient) or empty($blood) or empty($hospital) or empty($district) or empty($dateNeeded) or empty($units) or empty($contact)) {
		if (empty($patient)) {
			$_SESSION['patientErrMsg'] = "Please fill up the patient name properly";
		}
		if (empty($blood)) {
			$_SESSION['bloodErrMsg'] = "Please fill up the blood group properly";
		}
		if (empty($hospital)) {
			$_SESSION['hospitalErrMsg'] = "Please fill up the hospital name properly";
		}
		if (empty($district)) {
			$_SESSION['districtErrMsg'] = "Please fill up the district properly";
		}
		if (empty($dateNeeded)) {
			$_SESSION['dateNeededErrMsg'] = "Please fill up the date properly";
		}
		if (empty($units)) {
			$_SESSION['unitsErrMsg'] = "Please fill up the units properly";
		}
		if (empty($contact)) {
			$_SESSION['contactErrMsg'] = "Please fill up the contact number properly";
		}
		header("Location: BloodRequestIndexController.php?msg=request-error");
		exit();
	}
	else {
		require_once __DIR__ . "/../models/Request.php";
		saveRequest($patient, $blood, $hospital, $district, $dateNeeded, $units, $contact);
		$_SESSION['requestOkMsg'] = "Request submitted. Thank you.";
		header("Location: BloodRequestIndexController.php?msg=request-saved");
		exit();
	}
}
else {
	$_SESSION['globalErrMsg'] = "Something went wrong";
	header("Location: BloodRequestIndexController.php?msg=form-error");
	exit();
}
?>