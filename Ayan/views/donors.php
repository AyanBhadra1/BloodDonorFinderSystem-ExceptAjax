<?php
session_start();
if (!isset($_SESSION["donors"])) {
	header("Location: ../controllers/DonorsIndexController.php");
	exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Our Donors — Blood Donor Finder</title>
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
<div class="card">
<h2>Our Donors</h2>
<p>Here are some available donors in the directory.</p>

<div class="card filter-row">
<label for="bloodFilter">Blood Type</label>
<select id="bloodFilter">
<option value="">All</option>
<option>A+</option>
<option>A-</option>
<option>B+</option>
<option>B-</option>
<option>O+</option>
<option>O-</option>
<option>AB+</option>
<option>AB-</option>
</select>
<label for="districtFilter">District</label>
<select id="districtFilter">
<option value="">All</option>
<option>Dhaka</option>
<option>Chattogram</option>
<option>Sylhet</option>
<option>Khulna</option>
<option>Rajshahi</option>
<option>Barishal</option>
</select>
<button class="btn" type="button" id="searchBtn">Search</button>
</div>

<div class="row" id="donorList"><?php foreach ($_SESSION["donors"] as $donor) { $days = (time() - strtotime($donor["last_donation"])) / 86400; $available = $days >= 90; $badge = $available ? '<span class="badge badge-active">Available</span>' : '<span class="badge badge-pending">Not eligible yet</span>'; $verified = $donor["verified"] ? " ✅ Verified" : ""; echo '<div class="card donor-card" data-blood="' . htmlspecialchars($donor["blood"]) . '" data-district="' . htmlspecialchars($donor["district"]) . '"><div class="avatar">' . htmlspecialchars(substr($donor["name"], 0, 1)) . '</div><h3>' . htmlspecialchars($donor["name"]) . $verified . '</h3><p><span class="blood-badge">' . htmlspecialchars($donor["blood"]) . '</span></p><p>📍 ' . htmlspecialchars($donor["district"]) . '</p><p>📞 ' . htmlspecialchars($donor["phone"]) . '</p><p>Last donation: ' . htmlspecialchars($donor["last_donation"]) . '</p><p>' . $badge . '</p><p><a class="btn btn-green" href="contactdonor.php">Contact</a> <a class="btn btn-grey" href="donor-details.php">Details</a></p></div>'; } ?></div>
<p id="noResult"></p>
</div>
</main>
<div hidden>Built by Aniruddha Bhadra Ayan (23-54862-3) | Group 10 | CSC 3215 Web Technologies, Fall 2026-27</div>

<script src="js/appAyan.js"></script>
<script>

var fromHome = getParam("blood");
if (fromHome !== null) {
  document.getElementById("bloodFilter").value = fromHome;
}

function showDonors() {
  var blood = document.getElementById("bloodFilter").value;
  var district = document.getElementById("districtFilter").value;
  var list = document.getElementById("donorList");
  var cards = list.getElementsByClassName("donor-card");
  var shown = 0;
  for (var i = 0; i < cards.length; i++) {
    var card = cards[i];
    if (blood !== "" && card.getAttribute("data-blood") !== blood) { card.style.display = "none"; continue; }
    if (district !== "" && card.getAttribute("data-district") !== district) { card.style.display = "none"; continue; }
    card.style.display = "";
    shown++;
  }
  document.getElementById("noResult").textContent =
    shown === 0 ? "No donors match these filters." : shown + " donor(s) found.";
}

document.getElementById("searchBtn").addEventListener("click", showDonors);
showDonors();
</script>
<footer><p>Created by Aniruddha Bhadra Ayan</p></footer>
</body>
</html>
