<?php
session_start();
if (!isset($_SESSION["requests"]) || !isset($_SESSION["announcements"]) || !isset($_SESSION["camps"])) {
	header("Location: ../controllers/HomeIndexController.php");
	exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Blood Donor Finder — Find Blood Donors, Save Lives</title>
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

<div class="hero">
<div class="hero-inner">
<h2>Find Blood Donors, Save Lives</h2>
<p>A simple platform to connect people in need with generous blood donors.</p>
<p><a class="btn" href="blood-request.php">Request Blood</a></p>
</div>
</div>

<main>
<div class="row">
<div class="card link-card tint-red">
<h3><a href="blood-request.php">Request Blood</a></h3>
<p>Need blood urgently? Post a request.</p>
</div>
<div class="card link-card tint-blue">
<h3><a href="donors.php">Find Donor</a></h3>
<p>Search the donor directory.</p>
</div>
<div class="card link-card tint-green">
<h3><a href="signup.php">Become a Donor</a></h3>
<p>Join us and save lives.</p>
</div>
<div class="card link-card tint-purple">
<h3><a href="eligibility.php">When Can I Donate?</a></h3>
<p>Check your eligibility.</p>
</div>
</div>

<div class="card">
<h3>Find Donors by Blood Group</h3>
<div id="groupButtons">
<button class="group-btn" type="button" data-blood="A+">A+</button>
<button class="group-btn" type="button" data-blood="A-">A-</button>
<button class="group-btn" type="button" data-blood="B+">B+</button>
<button class="group-btn" type="button" data-blood="B-">B-</button>
<button class="group-btn" type="button" data-blood="O+">O+</button>
<button class="group-btn" type="button" data-blood="O-">O-</button>
<button class="group-btn" type="button" data-blood="AB+">AB+</button>
<button class="group-btn" type="button" data-blood="AB-">AB-</button>
</div>
</div>

<div class="card">
<h3>Urgent Requests Right Now</h3>
<p id="urgentText"><?php $pending = 0; foreach ($_SESSION["requests"] as $request) { if ($request["status"] === "Pending") { $pending++; } } echo $pending . " blood request(s) waiting for a donor right now."; ?></p>
<p><a href="respond-requests.php">See all live requests</a></p>
</div>

<div class="card">
<h3>Announcements</h3>
<div id="homeAnnouncements"><?php if (empty($_SESSION["announcements"])) { echo "No announcements yet."; } foreach ($_SESSION["announcements"] as $announcement) { echo "<div><p><strong>" . htmlspecialchars($announcement["title"]) . "</strong></p><p>" . htmlspecialchars($announcement["message"]) . "</p></div>"; } ?></div>
</div>

<div class="card">
<h3>Blood Camps & Events</h3>
<div id="homeCamps"><?php if (empty($_SESSION["camps"])) { echo "No blood camps scheduled yet."; } foreach ($_SESSION["camps"] as $camp) { echo "<div><p><strong>" . htmlspecialchars($camp["name"]) . "</strong></p><p>" . htmlspecialchars($camp["district"]) . " - " . htmlspecialchars($camp["camp_date"]) . "</p></div>"; } ?></div>
</div>

<div class="card">
<h3>Subscribe to Blood Alerts</h3>
<form id="alertForm" action="../controllers/SubscribeController.php" method="post" novalidate>
<label for="alertEmail">Email</label>
<input type="text" id="alertEmail" name="alertEmail" placeholder="you@example.com">
<span class="error" id="alertEmailError"><?php echo isset($_SESSION['alertEmailErrMsg']) ? $_SESSION['alertEmailErrMsg'] : ""; $_SESSION['alertEmailErrMsg'] = ""; ?></span>
<label for="alertBlood">Blood group you want alerts for</label>
<select id="alertBlood" name="alertBlood">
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
<span class="error" id="alertBloodError"><?php echo isset($_SESSION['alertBloodErrMsg']) ? $_SESSION['alertBloodErrMsg'] : ""; $_SESSION['alertBloodErrMsg'] = ""; ?></span>
<p><button class="btn" type="submit">Subscribe</button></p>
<p class="ok" id="alertOk"><?php echo isset($_SESSION['alertOkMsg']) ? $_SESSION['alertOkMsg'] : ""; $_SESSION['alertOkMsg'] = ""; ?></p>
</form>
</div>
</main>
<div hidden>Built by Aniruddha Bhadra Ayan (23-54862-3) | Group 10 | CSC 3215 Web Technologies, Fall 2026-27</div>

<script src="js/appAyan.js"></script>
<script src="js/validationAyan.js"></script>
<script>

var buttons = document.getElementById("groupButtons").getElementsByTagName("button");
for (var i = 0; i < buttons.length; i++) {
  buttons[i].addEventListener("click", function () {
    window.location.href = "donors.php?blood=" + encodeURIComponent(this.getAttribute("data-blood"));
  });
}

document.getElementById("alertForm").addEventListener("submit", function (event) {
  var emailOk = validEmail("alertEmail");
  var bloodOk = validSelect("alertBlood", "Choose a blood group.");
  if (!emailOk || !bloodOk) { event.preventDefault(); return; }
});

var alertMsg = getParam("msg");
if (alertMsg === "alert-saved") {
  document.getElementById("alertOk").textContent = "Subscribed. You will get alerts for this blood group.";
}
if (alertMsg === "alert-error" || alertMsg === "form-error") {
  document.getElementById("alertOk").textContent = "Please fill up all the fields properly.";
}

</script>
<footer><p>Created by Aniruddha Bhadra Ayan</p></footer>
</body>
</html>
