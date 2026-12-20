<?php

function getConnection() {

    $conn = mysqli_connect("localhost", "root", "", "blood_donor");

    if (!$conn) {
        die("Database connection failed: " . mysqli_connect_error());
    }

    return $conn;
}

?>
