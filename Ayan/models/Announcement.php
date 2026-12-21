<?php

require_once __DIR__ . "/../db.php";

function saveAnnouncement($title, $message) {
	$conn = getConnection();
	$sql = "INSERT INTO announcements (title, message) VALUES (?, ?)";
	$stmt = mysqli_prepare($conn, $sql);
	mysqli_stmt_bind_param($stmt, "ss", $title, $message);
	mysqli_stmt_execute($stmt);
	mysqli_close($conn);
}

function getAllAnnouncements() {
	$conn = getConnection();
	$sql = "SELECT * FROM announcements";
	$result = mysqli_query($conn, $sql);
	$announcements = mysqli_fetch_all($result, MYSQLI_ASSOC);
	mysqli_close($conn);
	return $announcements;
}

?>