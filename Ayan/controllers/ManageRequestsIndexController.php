<?php

require_once __DIR__ . "/../models/Request.php";

session_start();

$_SESSION["requests"] = getAllRequests();
if (!isset($_SESSION["globalErrMsg"])) {
	$_SESSION["globalErrMsg"] = "";
}

$view = "../views/manage-requests.php";
if (isset($_GET["msg"])) {
	$view = $view . "?msg=" . $_GET["msg"];
}
header("Location: " . $view);
exit();

?>