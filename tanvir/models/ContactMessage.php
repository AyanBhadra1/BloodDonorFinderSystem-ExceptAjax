<?php
require_once __DIR__ . '/../db.php';

function insertContactMessage($name, $phone, $message) {

    $conn = getConnection();

    $sql  = "INSERT INTO contact_messages (name, phone, message)
             VALUES (?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sss",
                           $name, $phone, $message);
    mysqli_stmt_execute($stmt);

    mysqli_close($conn);
}

?>