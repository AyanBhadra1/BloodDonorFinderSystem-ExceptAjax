<?php
session_start();
if (!isset($_SESSION["email"])) {
	header("Location: ../views/home.php");
	exit();
}
if (!isset($_SESSION["donors"]) || !isset($_SESSION["requests"]) || !isset($_SESSION["hospitals"]) || !isset($_SESSION["announcements"]) || !isset($_SESSION["camps"])) {
	header("Location: ../controllers/AdminDashboardIndexController.php");
	exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard — Blood Donor Finder</title>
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
<h2>Admin Dashboard</h2>
<p><span class="btn">Welcome Admin</span></p>

<div class="row">
<div class="card stat-card">
<h3>Total Donors</h3>
<p><strong><?php echo count($_SESSION["donors"]); ?></strong></p>
</div>
<div class="card stat-card">
<h3>Active Requests</h3>
<p><strong><?php $active = 0; foreach ($_SESSION["requests"] as $request) { if ($request["status"] === "Pending") { $active++; } } echo $active; ?></strong></p>
</div>
<div class="card stat-card">
<h3>Fulfilled</h3>
<p><strong><?php $fulfilled = 0; foreach ($_SESSION["requests"] as $request) { if ($request["status"] === "Fulfilled") { $fulfilled++; } } echo $fulfilled; ?></strong></p>
</div>
</div>

<h3>Quick charts</h3>
<div class="row">
<div class="card chart-card">
<h3>Donations by month</h3>
<div id="monthChart"><?php $months = ["2026-07", "2026-06"]; foreach ($months as $month) { $count = 0; foreach ($_SESSION["donors"] as $donor) { if (substr($donor["last_donation"], 0, 7) === $month) { $count++; } } echo '<div class="chart-row"><span class="chart-label">' . $month . '</span> <span class="chart-bar" style="width: 80px;"></span> <span class="chart-count">' . $count . '</span></div>'; } ?></div>
</div>
<div class="card chart-card">
<h3>Requests by District</h3>
<div id="districtChart"><?php $districts = ["Dhaka", "Chattogram", "Sylhet", "Khulna", "Rajshahi"]; foreach ($districts as $district) { $count = 0; foreach ($_SESSION["requests"] as $request) { if ($request["district"] === $district) { $count++; } } echo '<div class="chart-row"><span class="chart-label">' . $district . '</span> <span class="chart-bar" style="width: 80px;"></span> <span class="chart-count">' . $count . '</span></div>'; } ?></div>
</div>
</div>

<div class="card">
<h3>Manage</h3>
<p>
<a class="btn" href="manage-donors.php">Manage Donors</a>
<a class="btn" href="manage-requests.php">Manage Requests</a>
</p>
</div>

<div class="card">
<h3>Add Partner Hospital</h3>
<form id="hospitalForm" action="../controllers/AddHospitalController.php" method="post" novalidate>
<label for="hospitalName">Hospital name</label>
<input type="text" id="hospitalName" name="hospitalName" placeholder="Hospital name">
<span class="error" id="hospitalNameError"><?php echo isset($_SESSION['hospitalNameErrMsg']) ? $_SESSION['hospitalNameErrMsg'] : ""; $_SESSION['hospitalNameErrMsg'] = ""; ?></span>
<label for="hospitalDistrict">District</label>
<select id="hospitalDistrict" name="hospitalDistrict">
<option value="">Select district</option>
<option>Dhaka</option>
<option>Chattogram</option>
<option>Sylhet</option>
<option>Khulna</option>
<option>Rajshahi</option>
<option>Barishal</option>
</select>
<span class="error" id="hospitalDistrictError"><?php echo isset($_SESSION['hospitalDistrictErrMsg']) ? $_SESSION['hospitalDistrictErrMsg'] : ""; $_SESSION['hospitalDistrictErrMsg'] = ""; ?></span>
<label for="hospitalPhone">Contact number</label>
<input type="text" id="hospitalPhone" name="hospitalPhone" placeholder="01XXXXXXXXX">
<span class="error" id="hospitalPhoneError"><?php echo isset($_SESSION['hospitalPhoneErrMsg']) ? $_SESSION['hospitalPhoneErrMsg'] : ""; $_SESSION['hospitalPhoneErrMsg'] = ""; ?></span>
<p><button class="btn" type="submit">Add Hospital</button></p>
<p class="ok" id="hospitalOk"><?php echo isset($_SESSION['hospitalOkMsg']) ? $_SESSION['hospitalOkMsg'] : ""; $_SESSION['hospitalOkMsg'] = ""; ?></p>
</form>
<p id="hospitalList"><?php echo count($_SESSION["hospitals"]) === 0 ? "No partner hospitals added yet." : count($_SESSION["hospitals"]) . " partner hospital(s) added."; ?></p>
</div>

<div class="card">
<h3>Post Announcement</h3>
<form id="announcementForm" action="../controllers/AddAnnouncementController.php" method="post" novalidate>
<label for="announcementTitle">Title</label>
<input type="text" id="announcementTitle" name="announcementTitle" placeholder="Announcement title">
<span class="error" id="announcementTitleError"><?php echo isset($_SESSION['announcementTitleErrMsg']) ? $_SESSION['announcementTitleErrMsg'] : ""; $_SESSION['announcementTitleErrMsg'] = ""; ?></span>
<label for="announcementText">Message</label>
<textarea id="announcementText" name="announcementText" placeholder="Announcement message"></textarea>
<span class="error" id="announcementTextError"><?php echo isset($_SESSION['announcementTextErrMsg']) ? $_SESSION['announcementTextErrMsg'] : ""; $_SESSION['announcementTextErrMsg'] = ""; ?></span>
<p><button class="btn" type="submit">Post Announcement</button></p>
<p class="ok" id="announcementOk"><?php echo isset($_SESSION['announcementOkMsg']) ? $_SESSION['announcementOkMsg'] : ""; $_SESSION['announcementOkMsg'] = ""; ?></p>
</form>
<div id="announcementList"><?php if (empty($_SESSION["announcements"])) { echo "No announcements posted yet."; } foreach ($_SESSION["announcements"] as $announcement) { echo "<div><p><strong>" . htmlspecialchars($announcement["title"]) . "</strong></p><p>" . htmlspecialchars($announcement["message"]) . "</p></div>"; } ?></div>
</div>

<div class="card">
<h3>Add Blood Camp / Event</h3>
<form id="campForm" action="../controllers/AddCampController.php" method="post" novalidate>
<label for="campName">Camp name</label>
<input type="text" id="campName" name="campName" placeholder="Camp name">
<span class="error" id="campNameError"><?php echo isset($_SESSION['campNameErrMsg']) ? $_SESSION['campNameErrMsg'] : ""; $_SESSION['campNameErrMsg'] = ""; ?></span>
<label for="campDistrict">District</label>
<select id="campDistrict" name="campDistrict">
<option value="">Select district</option>
<option>Dhaka</option>
<option>Chattogram</option>
<option>Sylhet</option>
<option>Khulna</option>
<option>Rajshahi</option>
<option>Barishal</option>
</select>
<span class="error" id="campDistrictError"><?php echo isset($_SESSION['campDistrictErrMsg']) ? $_SESSION['campDistrictErrMsg'] : ""; $_SESSION['campDistrictErrMsg'] = ""; ?></span>
<label for="campDate">Date</label>
<input type="date" id="campDate" name="campDate">
<span class="error" id="campDateError"><?php echo isset($_SESSION['campDateErrMsg']) ? $_SESSION['campDateErrMsg'] : ""; $_SESSION['campDateErrMsg'] = ""; ?></span>
<p><button class="btn" type="submit">Add Camp</button></p>
<p class="ok" id="campOk"><?php echo isset($_SESSION['campOkMsg']) ? $_SESSION['campOkMsg'] : ""; $_SESSION['campOkMsg'] = ""; ?></p>
</form>
<div id="campList"><?php if (empty($_SESSION["camps"])) { echo "No blood camps added yet."; } foreach ($_SESSION["camps"] as $camp) { echo "<div><p><strong>" . htmlspecialchars($camp["name"]) . "</strong></p><p>" . htmlspecialchars($camp["district"]) . " - " . htmlspecialchars($camp["camp_date"]) . "</p></div>"; } ?></div>
</div>
</main>
<div hidden>Built by Aniruddha Bhadra Ayan (23-54862-3) | Group 10 | CSC 3215 Web Technologies, Fall 2026-27</div>

<script src="js/appAyan.js"></script>
<script src="js/validationAyan.js"></script>
<script>

document.getElementById("hospitalForm").addEventListener("submit", function (event) {
  var ok = true;
  if (!validNotEmpty("hospitalName", "Hospital name is needed.")) { ok = false; }
  if (!validSelect("hospitalDistrict", "Choose a district.")) { ok = false; }
  if (!validPhone("hospitalPhone")) { ok = false; }
  if (!ok) { event.preventDefault(); return; }
});

document.getElementById("announcementForm").addEventListener("submit", function (event) {
  var ok = true;
  if (!validNotEmpty("announcementTitle", "A title is needed.")) { ok = false; }
  if (!validNotEmpty("announcementText", "Write the announcement message.")) { ok = false; }
  if (!ok) { event.preventDefault(); return; }
});

document.getElementById("campForm").addEventListener("submit", function (event) {
  var ok = true;
  if (!validNotEmpty("campName", "Camp name is needed.")) { ok = false; }
  if (!validSelect("campDistrict", "Choose a district.")) { ok = false; }
  if (!validNotEmpty("campDate", "Choose the camp date.")) { ok = false; }
  if (!ok) { event.preventDefault(); return; }
});

var adminMsg = getParam("msg");
if (adminMsg === "hospital-saved") {
  document.getElementById("hospitalOk").textContent = "Hospital added.";
}
if (adminMsg === "announcement-saved") {
  document.getElementById("announcementOk").textContent = "Announcement posted.";
}
if (adminMsg === "camp-saved") {
  document.getElementById("campOk").textContent = "Blood camp added.";
}
if (adminMsg === "hospital-error") {
  document.getElementById("hospitalOk").textContent = "Please fill up all the fields properly.";
}
if (adminMsg === "announcement-error") {
  document.getElementById("announcementOk").textContent = "Please fill up all the fields properly.";
}
if (adminMsg === "camp-error") {
  document.getElementById("campOk").textContent = "Please fill up all the fields properly.";
}
if (adminMsg === "form-error") {
  document.getElementById("hospitalOk").textContent = "Something went wrong.";
}

</script>
<footer><p>Created by Aniruddha Bhadra Ayan</p></footer>
</body>
</html>
