<?php
require_once __DIR__ . '/../db.php';

function insertFeedback($rating, $message) {

    $conn = getConnection();

    $sql  = "INSERT INTO feedbacks (rating, message)
             VALUES (?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "is",
                           $rating, $message);
    mysqli_stmt_execute($stmt);

    mysqli_close($conn);
}

?>
