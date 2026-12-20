<?php
require_once __DIR__ . '/../db.php';

function insertUser($fullname, $email, $password) {

    $conn = getConnection();

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $sql  = "INSERT INTO users (fullname, email, password)
             VALUES (?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sss",
                           $fullname, $email, $hashedPassword);
    mysqli_stmt_execute($stmt);

    mysqli_close($conn);
}

function getUserByEmail($email) {

    $conn = getConnection();

    $sql  = "SELECT * FROM users WHERE email = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $user   = mysqli_fetch_assoc($result);

    mysqli_close($conn);

    return $user;
}

function emailExists($email) {

    $user = getUserByEmail($email);

    return $user ? true : false;
}

function credentialsMatch($email, $password) {

    $user = getUserByEmail($email);

    if ($user && password_verify($password, $user['password'])) {
        return true;
    }

    return false;
}

?>
