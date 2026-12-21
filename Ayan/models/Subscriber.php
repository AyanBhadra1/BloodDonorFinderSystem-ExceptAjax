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

?>