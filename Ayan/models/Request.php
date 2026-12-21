<?php

require_once __DIR__ . "/../db.php";

function saveRequest($patient, $blood, $hospital, $district, $dateNeeded, $units, $contact) {
	$conn = getConnection();
	$sql = "INSERT INTO requests (patient, blood, hospital, district, date_needed, units, contact, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'Pending')";
	$stmt = mysqli_prepare($conn, $sql);
	mysqli_stmt_bind_param($stmt, "sssssis", $patient, $blood, $hospital, $district, $dateNeeded, $units, $contact);
	mysqli_stmt_execute($stmt);
	mysqli_close($conn);
}

function getAllRequests() {
	$conn = getConnection();
	$sql = "SELECT * FROM requests";
	$result = mysqli_query($conn, $sql);
	$requests = mysqli_fetch_all($result, MYSQLI_ASSOC);
	mysqli_close($conn);
	return $requests;
}

?>