<?php

session_start();
$_SESSION['campNameErrMsg'] = "";
$_SESSION['campDistrictErrMsg'] = "";
$_SESSION['campDateErrMsg'] = "";
$_SESSION['globalErrMsg'] = "";

if ($_SERVER['REQUEST_METHOD'] === "POST") {
	$name = htmlspecialchars($_POST['campName']);
	$district = htmlspecialchars($_POST['campDistrict']);
	$date = htmlspecialchars($_POST['campDate']);

	if (empty($name) or empty($district) or empty($date)) {
		if (empty($name)) {
			$_SESSION['campNameErrMsg'] = "Please fill up the camp name properly";
		}
		if (empty($district)) {
			$_SESSION['campDistrictErrMsg'] = "Please fill up the district properly";
		}
		if (empty($date)) {
			$_SESSION['campDateErrMsg'] = "Please fill up the camp date properly";
		}
		header("Location: AdminDashboardIndexController.php?msg=camp-error");
		exit();
	}
	else {
		require_once __DIR__ . "/../models/Camp.php";
		saveCamp($name, $district, $date);
		$_SESSION['campOkMsg'] = "Blood camp added.";
		header("Location: AdminDashboardIndexController.php?msg=camp-saved");
		exit();
	}
}
else {
	$_SESSION['globalErrMsg'] = "Something went wrong";
	header("Location: AdminDashboardIndexController.php?msg=form-error");
	exit();
}
?>