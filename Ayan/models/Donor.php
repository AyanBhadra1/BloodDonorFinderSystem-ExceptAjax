<?php

require_once __DIR__ . "/../db.php";

function saveDonor($name, $blood, $district, $phone, $lastDonation) {
	$conn = getConnection();
	$sql = "INSERT INTO donors (name, blood, district, phone, last_donation, verified, blocked) VALUES (?, ?, ?, ?, ?, 1, 0)";
	$stmt = mysqli_prepare($conn, $sql);
	mysqli_stmt_bind_param($stmt, "sssss", $name, $blood, $district, $phone, $lastDonation);
	mysqli_stmt_execute($stmt);
	mysqli_close($conn);
}

function updateDonor($id, $name, $blood, $district, $phone, $lastDonation) {
	$conn = getConnection();
	$sql = "UPDATE donors SET name = ?, blood = ?, district = ?, phone = ?, last_donation = ? WHERE id = ?";
	$stmt = mysqli_prepare($conn, $sql);
	mysqli_stmt_bind_param($stmt, "sssssi", $name, $blood, $district, $phone, $lastDonation, $id);
	mysqli_stmt_execute($stmt);
	mysqli_close($conn);
}

function getAllDonors() {
	$conn = getConnection();
	$sql = "SELECT * FROM donors";
	$result = mysqli_query($conn, $sql);
	$donors = mysqli_fetch_all($result, MYSQLI_ASSOC);
	mysqli_close($conn);
	return $donors;
}

?>