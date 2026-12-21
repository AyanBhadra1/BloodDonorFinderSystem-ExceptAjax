<?php

require_once __DIR__ . "/../db.php";

function saveHospital($name, $district, $phone) {
	$conn = getConnection();
	$sql = "INSERT INTO hospitals (name, district, phone) VALUES (?, ?, ?)";
	$stmt = mysqli_prepare($conn, $sql);
	mysqli_stmt_bind_param($stmt, "sss", $name, $district, $phone);
	mysqli_stmt_execute($stmt);
	mysqli_close($conn);
}

function getAllHospitals() {
	$conn = getConnection();
	$sql = "SELECT * FROM hospitals";
	$result = mysqli_query($conn, $sql);
	$hospitals = mysqli_fetch_all($result, MYSQLI_ASSOC);
	mysqli_close($conn);
	return $hospitals;
}

?>