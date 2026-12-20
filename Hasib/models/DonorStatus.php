<?php
require_once __DIR__ . '/../db.php';

function insertStatus($userEmail, $status, $date, $note) {

    $conn = getConnection();

    $sql  = "INSERT INTO donor_status (user_email, status, status_date, note)
             VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssss",
                           $userEmail, $status, $date, $note);
    mysqli_stmt_execute($stmt);

    mysqli_close($conn);
}

function getAllStatuses($userEmail) {

    $conn = getConnection();

    $sql  = "SELECT * FROM donor_status WHERE user_email = ? ORDER BY id ASC";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $userEmail);
    mysqli_stmt_execute($stmt);

    $result   = mysqli_stmt_get_result($stmt);
    $statuses = mysqli_fetch_all($result, MYSQLI_ASSOC);

    mysqli_close($conn);

    return $statuses;
}

function getStatusById($id, $userEmail) {

    $conn = getConnection();

    $sql  = "SELECT * FROM donor_status WHERE id = ? AND user_email = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "is", $id, $userEmail);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $status = mysqli_fetch_assoc($result);

    mysqli_close($conn);

    return $status;
}

function updateStatus($id, $userEmail, $status, $date, $note) {

    $conn = getConnection();

    $sql  = "UPDATE donor_status SET status = ?, status_date = ?, note = ?
             WHERE id = ? AND user_email = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sssis",
                           $status, $date, $note, $id, $userEmail);
    mysqli_stmt_execute($stmt);

    mysqli_close($conn);
}

function deleteStatus($id, $userEmail) {

    $conn = getConnection();

    $sql  = "DELETE FROM donor_status WHERE id = ? AND user_email = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "is", $id, $userEmail);
    mysqli_stmt_execute($stmt);

    mysqli_close($conn);
}

?>
