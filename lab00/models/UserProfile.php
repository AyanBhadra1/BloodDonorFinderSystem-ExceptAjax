<?php
require_once __DIR__ . '/../db.php';

function updateUserProfile($fullname, $phone, $address, $district, $bloodGroup) {

    $conn = getConnection();

    $sql  = "INSERT INTO user_profiles (fullname, phone, address, district, blood_group)
             VALUES (?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sssss",
                           $fullname, $phone, $address, $district, $bloodGroup);
    mysqli_stmt_execute($stmt);

    mysqli_close($conn);
}

?>