<?php

require_once __DIR__ . "/../db.php";

function saveCamp($name, $district, $campDate) {
	$conn = getConnection();
	$sql = "INSERT INTO camps (name, district, camp_date) VALUES (?, ?, ?)";
	$stmt = mysqli_prepare($conn, $sql);
	mysqli_stmt_bind_param($stmt, "sss", $name, $district, $campDate);
	mysqli_stmt_execute($stmt);
	mysqli_close($conn);
}

function getAllCamps() {
	$conn = getConnection();
	$sql = "SELECT * FROM camps";
	$result = mysqli_query($conn, $sql);
	$camps = mysqli_fetch_all($result, MYSQLI_ASSOC);
	mysqli_close($conn);
	return $camps;
}

?>