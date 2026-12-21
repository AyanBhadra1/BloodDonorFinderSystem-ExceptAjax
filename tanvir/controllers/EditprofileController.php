<?php
session_start();

$_SESSION['nameErrMsg']     = "";
$_SESSION['phoneErrMsg']    = "";
$_SESSION['addressErrMsg']  = "";
$_SESSION['districtErrMsg'] = "";
$_SESSION['bloodErrMsg']    = "";
$_SESSION['successMsg']     = "";

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $fullname   = htmlspecialchars(trim($_POST['fullname']    ?? ""));
    $phone      = htmlspecialchars(trim($_POST['phone']       ?? ""));
    $address    = htmlspecialchars(trim($_POST['address']     ?? ""));
    $district   = htmlspecialchars(trim($_POST['district']    ?? ""));
    $bloodGroup = htmlspecialchars(trim($_POST['blood-group'] ?? ""));

    $_SESSION['fullname']   = $fullname;
    $_SESSION['phone']      = $phone;
    $_SESSION['address']    = $address;
    $_SESSION['district']   = $district;
    $_SESSION['bloodGroup'] = $bloodGroup;

    $isValid = true;

    if (empty($fullname)) {
        $_SESSION['nameErrMsg'] = "Full name is required";
        $isValid = false;
    } elseif (!preg_match("/^[a-zA-Z-' ]*$/", $fullname)) {
        $_SESSION['nameErrMsg'] = "Only letters and white space allowed";
        $isValid = false;
    }

    if (empty($phone)) {
        $_SESSION['phoneErrMsg'] = "Phone number is required";
        $isValid = false;
    } elseif (!preg_match("/^[0-9]{11}$/", $phone)) {
        $_SESSION['phoneErrMsg'] = "Phone number must be 11 digits";
        $isValid = false;
    }

    if (empty($address)) {
        $_SESSION['addressErrMsg'] = "Address is required";
        $isValid = false;
    }

    if (empty($district)) {
        $_SESSION['districtErrMsg'] = "Please select a district";
        $isValid = false;
    }

    if (empty($bloodGroup)) {
        $_SESSION['bloodErrMsg'] = "Please select a blood group";
        $isValid = false;
    }

    if ($isValid) {
       require_once __DIR__ . '/../models/UserProfile.php';

      updateUserProfile($fullname, $phone, $address, $district, $bloodGroup);
       

        $_SESSION['successMsg'] = "Profile updated successfully!";
        $_SESSION['fullname'] = $_SESSION['phone'] = $_SESSION['address'] = "";
        $_SESSION['district'] = $_SESSION['bloodGroup'] = "";
    }

    header("Location: EditprofileIndexController.php");
    exit();
} else {
    header("Location: EditprofileIndexController.php");
    exit();
}
?>