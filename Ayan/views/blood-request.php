<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>New Request — Blood Donor Finder</title>
<link rel="stylesheet" href="css/styleAyan.css">
</head>
<body>
<div class="topnav">
<span class="brand">Blood Donor Finder</span>
<div class="links">
<a href="home.php">Home</a>
<a href="donors.php">Find Donor</a>
<a href="blood-request.php">New Request</a>
<a href="respond-requests.php">Respond Requests</a>
<a href="user-requests.php">User Requests</a>
<a href="about.php">About</a>
<a href="contact.php">Contact</a>
<a href="dashboard.php">Dashboard</a>
<a href="admin-dashboard.php">Admin</a>
<a href="login.php" id="loginLink">Login</a>
<a href="login.php" id="logoutLink">Logout</a>
</div>
</div>

<main>
<div class="card narrow">
<h2>New Request</h2>
<p>Fill in the details to request blood.</p>
<form id="requestForm" action="../controllers/SubmitRequestController.php" method="post" novalidate>
<div class="form-row">
<div class="form-col">
<label for="patient">Patient Name</label>
<input type="text" id="patient" name="patient" placeholder="Patient name">
<span class="error" id="patientError"><?php echo isset($_SESSION['patientErrMsg']) ? $_SESSION['patientErrMsg'] : ""; $_SESSION['patientErrMsg'] = ""; ?></span>
</div>
<div class="form-col">
<label for="blood">Blood Group</label>
<select id="blood" name="blood">
<option value="">Select blood group</option>
<option>A+</option>
<option>A-</option>
<option>B+</option>
<option>B-</option>
<option>O+</option>
<option>O-</option>
<option>AB+</option>
<option>AB-</option>
</select>
<span class="error" id="bloodError"><?php echo isset($_SESSION['bloodErrMsg']) ? $_SESSION['bloodErrMsg'] : ""; $_SESSION['bloodErrMsg'] = ""; ?></span>
</div>
</div>

<div class="form-row">
<div class="form-col">
<label for="hospital">Hospital Name</label>
<input type="text" id="hospital" name="hospital" placeholder="Hospital name">
<span class="error" id="hospitalError"><?php echo isset($_SESSION['hospitalErrMsg']) ? $_SESSION['hospitalErrMsg'] : ""; $_SESSION['hospitalErrMsg'] = ""; ?></span>
</div>
<div class="form-col">
<label for="district">District</label>
<select id="district" name="district">
<option value="">Select district</option>
<option>Dhaka</option>
<option>Chattogram</option>
<option>Sylhet</option>
<option>Khulna</option>
<option>Rajshahi</option>
<option>Barishal</option>
</select>
<span class="error" id="districtError"><?php echo isset($_SESSION['districtErrMsg']) ? $_SESSION['districtErrMsg'] : ""; $_SESSION['districtErrMsg'] = ""; ?></span>
</div>
</div>

<div class="form-row">
<div class="form-col">
<label for="dateNeeded">Date Needed</label>
<input type="date" id="dateNeeded" name="dateNeeded">
<span class="error" id="dateNeededError"><?php echo isset($_SESSION['dateNeededErrMsg']) ? $_SESSION['dateNeededErrMsg'] : ""; $_SESSION['dateNeededErrMsg'] = ""; ?></span>
</div>
<div class="form-col">
<label for="units">Units Needed</label>
<input type="number" id="units" name="units" min="1" max="10" placeholder="e.g. 2">
<span class="error" id="unitsError"><?php echo isset($_SESSION['unitsErrMsg']) ? $_SESSION['unitsErrMsg'] : ""; $_SESSION['unitsErrMsg'] = ""; ?></span>
</div>
</div>

<label for="contact">Your Contact Number</label>
<input type="text" id="contact" name="contact" placeholder="01XXXXXXXXX">
<span class="error" id="contactError"><?php echo isset($_SESSION['contactErrMsg']) ? $_SESSION['contactErrMsg'] : ""; $_SESSION['contactErrMsg'] = ""; ?></span>

<p><button class="btn btn-block" type="submit">Submit Request</button></p>
<p class="ok" id="requestOk"><?php echo isset($_SESSION['requestOkMsg']) ? $_SESSION['requestOkMsg'] : ""; $_SESSION['requestOkMsg'] = ""; ?></p>
</form>
</div>

<div class="card side-panel narrow">
<h3>Need Blood Quickly?</h3>
<p>We help you reach donors fast and connect with them.</p>
</div>
</main>
<div hidden>Built by Aniruddha Bhadra Ayan (23-54862-3) | Group 10 | CSC 3215 Web Technologies, Fall 2026-27</div>

<script src="js/appAyan.js"></script>
<script src="js/validationAyan.js"></script>
<script>

document.getElementById("requestForm").addEventListener("submit", function (event) {
  var ok = true;
  if (!validNotEmpty("patient", "Patient name is needed.")) { ok = false; }
  if (!validSelect("blood", "Choose a blood group.")) { ok = false; }
  if (!validNotEmpty("hospital", "Hospital name is needed.")) { ok = false; }
  if (!validSelect("district", "Choose a district.")) { ok = false; }
  if (!validNotEmpty("dateNeeded", "Choose the date blood is needed.")) { ok = false; }
  if (!validNotEmpty("units", "How many units are needed?")) { ok = false; }
  if (!validPhone("contact")) { ok = false; }
  if (!ok) { event.preventDefault(); return; }
});

var requestMsg = getParam("msg");
if (requestMsg === "request-saved") {
  document.getElementById("requestOk").textContent = "Request submitted. Thank you.";
}
if (requestMsg === "request-error" || requestMsg === "form-error") {
  document.getElementById("requestOk").textContent = "Please fill up all the fields properly.";
}
</script>
<footer><p>Created by Aniruddha Bhadra Ayan</p></footer>
</body>
</html>
