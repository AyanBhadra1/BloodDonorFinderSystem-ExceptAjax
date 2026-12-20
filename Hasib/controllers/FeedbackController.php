<?php

require_once(__DIR__ . "/../models/Feedback.php");

session_start();

$_SESSION['ratingErrMsg'] = "";
$_SESSION['messageErrMsg'] = "";
$_SESSION['successMsg'] = "";

if ($_SERVER['REQUEST_METHOD'] === "POST") {

    $rating  = $_POST['rating'] ?? "";
    $message = htmlspecialchars(trim($_POST['message'] ?? ""));

    $_SESSION['rating']  = htmlspecialchars($rating);
    $_SESSION['message'] = $message;

    $isValid = true;

    if (empty($rating)) {
        $_SESSION['ratingErrMsg'] = "Please select a rating";
        $isValid = false;
    } elseif (!in_array($rating, ["1", "2", "3", "4", "5"])) {
        $_SESSION['ratingErrMsg'] = "Please select a valid rating";
        $isValid = false;
    }

    if (empty($message)) {
        $_SESSION['messageErrMsg'] = "Please write your feedback message";
        $isValid = false;
    } elseif (strlen($message) > 500) {
        $_SESSION['messageErrMsg'] = "Feedback cannot exceed 500 characters";
        $isValid = false;
    }

    if ($isValid) {
        insertFeedback((int)$rating, $message);

        $_SESSION['successMsg'] = "Thank you! Your feedback submitted successfully.";
        $_SESSION['rating'] = $_SESSION['message'] = "";
    }

    header("Location: FeedbackIndexController.php");
    exit();

} else {
    header("Location: FeedbackIndexController.php");
    exit();
}

?>
