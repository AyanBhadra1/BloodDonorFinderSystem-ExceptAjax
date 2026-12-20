<?php
require_once __DIR__ . '/../db.php';

function insertDonationRecord($donationDate, $hospitalName, $bloodGroup, $recipientName) {

    $conn = getConnection();

    $sql  = "INSERT INTO donation_records (donation_date, hospital_name, blood_group, recipient_name)
             VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssss",
                           $donationDate, $hospitalName, $bloodGroup, $recipientName);
    mysqli_stmt_execute($stmt);

    mysqli_close($conn);
}

function getAllDonationRecords() {

    $conn = getConnection();

    $sql     = "SELECT * FROM donation_records ORDER BY donation_date DESC";
    $result  = mysqli_query($conn, $sql);
    $records = mysqli_fetch_all($result, MYSQLI_ASSOC);

    mysqli_close($conn);

    return $records;
}

?>