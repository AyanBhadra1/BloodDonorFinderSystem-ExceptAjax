<?php

function getConnection() {

    $conn = mysqli_connect("localhost", "root", "", "blood_donor_finder");

    if (!$conn) {
        die("Database connection failed: " . mysqli_connect_error());
    }

    return $conn;
}

?>
