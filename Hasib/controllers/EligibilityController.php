<?php

session_start();

$_SESSION['ageErrMsg'] = "";
$_SESSION['weightErrMsg'] = "";
$_SESSION['genderErrMsg'] = "";
$_SESSION['bloodErrMsg'] = "";
$_SESSION['healthErrMsg'] = "";
$_SESSION['donatedErrMsg'] = "";
$_SESSION['medicationErrMsg'] = "";
$_SESSION['surgeryErrMsg'] = "";
$_SESSION['infectionErrMsg'] = "";
$_SESSION['diseaseErrMsg'] = "";
$_SESSION['declarationErrMsg'] = "";
$_SESSION['resultMsg'] = "";

if ($_SERVER['REQUEST_METHOD'] === "POST") {

    $age         = trim($_POST['age'] ?? "");
    $weight      = trim($_POST['weight'] ?? "");
    $gender      = $_POST['gender'] ?? "";
    $blood       = $_POST['blood_group'] ?? "";
    $health      = $_POST['health'] ?? "";
    $donated     = $_POST['donated'] ?? "";
    $medication  = $_POST['medication'] ?? "";
    $surgery     = $_POST['surgery'] ?? "";
    $infection   = isset($_POST['infection']);
    $disease     = isset($_POST['disease']);
    $declaration = isset($_POST['declaration']);

    $_SESSION['age']        = htmlspecialchars($age);
    $_SESSION['weight']     = htmlspecialchars($weight);
    $_SESSION['gender']     = htmlspecialchars($gender);
    $_SESSION['blood']      = htmlspecialchars($blood);
    $_SESSION['health']     = htmlspecialchars($health);
    $_SESSION['donated']    = htmlspecialchars($donated);
    $_SESSION['medication'] = htmlspecialchars($medication);
    $_SESSION['surgery']    = htmlspecialchars($surgery);

    $isValid = true;

    if ($age === "") {
        $_SESSION['ageErrMsg'] = "Please fill up the age";
        $isValid = false;
    } elseif (!is_numeric($age) || $age < 18 || $age > 65) {
        $_SESSION['ageErrMsg'] = "Age must be between 18 and 65 years";
        $isValid = false;
    }

    if ($weight === "") {
        $_SESSION['weightErrMsg'] = "Please fill up the weight";
        $isValid = false;
    } elseif (!is_numeric($weight) || $weight < 50) {
        $_SESSION['weightErrMsg'] = "Weight must be at least 50 kg";
        $isValid = false;
    }

    if (empty($gender)) {
        $_SESSION['genderErrMsg'] = "Please select your gender";
        $isValid = false;
    }

    if (empty($blood)) {
        $_SESSION['bloodErrMsg'] = "Please select your blood group";
        $isValid = false;
    }

    if (empty($health)) {
        $_SESSION['healthErrMsg'] = "Please select your health status";
        $isValid = false;
    }

    if (empty($donated)) {
        $_SESSION['donatedErrMsg'] = "Please select your last donation status";
        $isValid = false;
    }

    if (empty($medication)) {
        $_SESSION['medicationErrMsg'] = "Please select your medication status";
        $isValid = false;
    }

    if (empty($surgery)) {
        $_SESSION['surgeryErrMsg'] = "Please select your surgery status";
        $isValid = false;
    }

    if ($infection) {
        $_SESSION['infectionErrMsg'] = "You cannot donate blood while you have an active infection or fever";
        $isValid = false;
    }

    if ($disease) {
        $_SESSION['diseaseErrMsg'] = "Medical screening is required due to your medical history";
        $isValid = false;
    }

    if (!$declaration) {
        $_SESSION['declarationErrMsg'] = "Please accept the declaration";
        $isValid = false;
    }

    if ($isValid) {

        if ($donated === "No" && $medication === "No" &&
            $surgery === "No" && $health !== "Poor") {

            $_SESSION['resultMsg'] = "You may meet the basic eligibility criteria! Final approval requires medical screening.";

        } else {

            $_SESSION['resultMsg'] = "You are not currently eligible based on these answers, or you need further medical screening. Please consult a blood donation professional.";
        }

        $_SESSION['age'] = $_SESSION['weight'] = $_SESSION['gender'] = $_SESSION['blood'] = "";
        $_SESSION['health'] = $_SESSION['donated'] = $_SESSION['medication'] = $_SESSION['surgery'] = "";
    }

    header("Location: EligibilityIndexController.php");
    exit();

} else {
    header("Location: EligibilityIndexController.php");
    exit();
}

?>
