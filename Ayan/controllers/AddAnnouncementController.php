<?php

session_start();
$_SESSION['announcementTitleErrMsg'] = "";
$_SESSION['announcementTextErrMsg'] = "";
$_SESSION['globalErrMsg'] = "";

if ($_SERVER['REQUEST_METHOD'] === "POST") {
	$title = htmlspecialchars($_POST['announcementTitle']);
	$message = htmlspecialchars($_POST['announcementText']);

	if (empty($title) or empty($message)) {
		if (empty($title)) {
			$_SESSION['announcementTitleErrMsg'] = "Please fill up the title properly";
		}
		if (empty($message)) {
			$_SESSION['announcementTextErrMsg'] = "Please fill up the announcement message properly";
		}
		header("Location: AdminDashboardIndexController.php?msg=announcement-error");
		exit();
	}
	else {
		require_once __DIR__ . "/../models/Announcement.php";
		saveAnnouncement($title, $message);
		$_SESSION['announcementOkMsg'] = "Announcement posted.";
		header("Location: AdminDashboardIndexController.php?msg=announcement-saved");
		exit();
	}
}
else {
	$_SESSION['globalErrMsg'] = "Something went wrong";
	header("Location: AdminDashboardIndexController.php?msg=form-error");
	exit();
}
?>