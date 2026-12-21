<?php

session_start();
$_SESSION['hospitalNameErrMsg'] = "";
$_SESSION['hospitalDistrictErrMsg'] = "";
$_SESSION['hospitalPhoneErrMsg'] = "";
$_SESSION['globalErrMsg'] = "";

if ($_SERVER['REQUEST_METHOD'] === "POST") {
	$name = htmlspecialchars($_POST['hospitalName']);
	$district = htmlspecialchars($_POST['hospitalDistrict']);
	$phone = htmlspecialchars($_POST['hospitalPhone']);

	if (empty($name) or empty($district) or empty($phone)) {
		if (empty($name)) {
			$_SESSION['hospitalNameErrMsg'] = "Please fill up the hospital name properly";
		}
		if (empty($district)) {
			$_SESSION['hospitalDistrictErrMsg'] = "Please fill up the district properly";
		}
		if (empty($phone)) {
			$_SESSION['hospitalPhoneErrMsg'] = "Please fill up the contact number properly";
		}
		header("Location: AdminDashboardIndexController.php?msg=hospital-error");
		exit();
	}
	else {
		require_once __DIR__ . "/../models/Hospital.php";
		saveHospital($name, $district, $phone);
		$_SESSION['hospitalOkMsg'] = "Hospital added.";
		header("Location: AdminDashboardIndexController.php?msg=hospital-saved");
		exit();
	}
}
else {
	$_SESSION['globalErrMsg'] = "Something went wrong";
	header("Location: AdminDashboardIndexController.php?msg=form-error");
	exit();
}
?>