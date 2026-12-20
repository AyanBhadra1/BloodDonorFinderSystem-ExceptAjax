<?php
require_once __DIR__ . '/../db.php';

function insertResponse($name, $contact, $date, $message) {

    $conn = getConnection();

    $sql  = "INSERT INTO responses (name, contact, available_date, message)
             VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssss",
                           $name, $contact, $date, $message);
    mysqli_stmt_execute($stmt);

    mysqli_close($conn);
}

?>