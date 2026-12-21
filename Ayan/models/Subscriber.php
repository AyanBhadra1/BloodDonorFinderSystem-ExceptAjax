<?php

require_once __DIR__ . "/../db.php";

function saveSubscriber($email, $blood) {
	$conn = getConnection();
	$sql = "INSERT INTO subscribers (email, blood) VALUES (?, ?)";
	$stmt = mysqli_prepare($conn, $sql);
	mysqli_stmt_bind_param($stmt, "ss", $email, $blood);
	mysqli_stmt_execute($stmt);
	mysqli_close($conn);
}

function getAllSubscribers() {
	$conn = getConnection();
	$sql = "SELECT * FROM subscribers";
	$result = mysqli_query($conn, $sql);
	$subscribers = mysqli_fetch_all($result, MYSQLI_ASSOC);
	mysqli_close($conn);
	return $subscribers;
}

?>