<?php

require_once __DIR__ . "/../models/Request.php";

session_start();

$_SESSION["requests"] = getAllRequests();
$_SESSION["globalErrMsg"] = "";

header("Location: ../views/manage-requests.php");
exit();

?>