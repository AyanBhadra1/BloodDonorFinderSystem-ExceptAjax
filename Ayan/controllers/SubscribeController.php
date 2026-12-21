<?php

session_start();
$_SESSION['alertEmailErrMsg'] = "";
$_SESSION['alertBloodErrMsg'] = "";
$_SESSION['globalErrMsg'] = "";

if ($_SERVER['REQUEST_METHOD'] === "POST") {
	$email = htmlspecialchars($_POST['alertEmail']);
	$blood = htmlspecialchars($_POST['alertBlood']);

	if (empty($email) or empty($blood)) {
		if (empty($email)) {
			$_SESSION['alertEmailErrMsg'] = "Please fill up the email properly";
		}
		if (empty($blood)) {
			$_SESSION['alertBloodErrMsg'] = "Please fill up the blood group properly";
		}
		header("Location: HomeIndexController.php?msg=alert-error");
		exit();
	}
	else {
		require_once __DIR__ . "/../models/Subscriber.php";
		saveSubscriber($email, $blood);
		$_SESSION['alertOkMsg'] = "Subscribed. You will get alerts for this blood group.";
		header("Location: HomeIndexController.php?msg=alert-saved");
		exit();
	}
}
else {
	$_SESSION['globalErrMsg'] = "Something went wrong";
	header("Location: HomeIndexController.php?msg=form-error");
	exit();
}
?>