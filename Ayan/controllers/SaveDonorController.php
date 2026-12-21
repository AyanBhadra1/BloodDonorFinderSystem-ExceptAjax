<?php

session_start();
$_SESSION['editNameErrMsg'] = "";
$_SESSION['editBloodErrMsg'] = "";
$_SESSION['editDistrictErrMsg'] = "";
$_SESSION['editPhoneErrMsg'] = "";
$_SESSION['editLastDonationErrMsg'] = "";
$_SESSION['globalErrMsg'] = "";

if ($_SERVER['REQUEST_METHOD'] === "POST") {
	$id = htmlspecialchars($_POST['editId']);
	$name = htmlspecialchars($_POST['editName']);
	$blood = htmlspecialchars($_POST['editBlood']);
	$district = htmlspecialchars($_POST['editDistrict']);
	$phone = htmlspecialchars($_POST['editPhone']);
	$lastDonation = htmlspecialchars($_POST['editLastDonation']);

	if (empty($name) or empty($blood) or empty($district) or empty($phone) or empty($lastDonation)) {
		if (empty($name)) {
			$_SESSION['editNameErrMsg'] = "Please fill up the donor name properly";
		}
		if (empty($blood)) {
			$_SESSION['editBloodErrMsg'] = "Please fill up the blood group properly";
		}
		if (empty($district)) {
			$_SESSION['editDistrictErrMsg'] = "Please fill up the district properly";
		}
		if (empty($phone)) {
			$_SESSION['editPhoneErrMsg'] = "Please fill up the contact number properly";
		}
		if (empty($lastDonation)) {
			$_SESSION['editLastDonationErrMsg'] = "Please fill up the last donation date properly";
		}
		header("Location: ManageDonorsIndexController.php?msg=donor-error");
		exit();
	}
	else {
		require_once __DIR__ . "/../models/Donor.php";
		if ($id === "") {
			saveDonor($name, $blood, $district, $phone, $lastDonation);
			$_SESSION['donorOkMsg'] = "Donor added.";
		}
		else {
			updateDonor($id, $name, $blood, $district, $phone, $lastDonation);
			$_SESSION['donorOkMsg'] = "Donor updated.";
		}
		header("Location: ManageDonorsIndexController.php?msg=donor-saved");
		exit();
	}
}
else {
	$_SESSION['globalErrMsg'] = "Something went wrong";
	header("Location: ManageDonorsIndexController.php?msg=form-error");
	exit();
}
?>