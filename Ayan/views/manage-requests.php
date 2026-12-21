<?php
session_start();
if (!isset($_SESSION["email"])) {
	header("Location: ../views/home.php");
	exit();
}
if (!isset($_SESSION["requests"])) {
	header("Location: ../controllers/ManageRequestsIndexController.php");
	exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Requests — Blood Donor Finder</title>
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
<h2>Manage Requests</h2>

<div class="card filter-row">
<label for="searchText">Search</label>
<input class="search-box" type="text" id="searchText" placeholder="Search patient or hospital">
</div>
<p id="requestCount"></p>

<table>
<thead>
<tr>
<th>Patient Name</th>
<th>Hospital Name</th>
<th>Blood Type</th>
<th>District</th>
<th>Date</th>
<th>Status</th>
</tr>
</thead>
<tbody id="requestTable"><?php foreach ($_SESSION["requests"] as $request) { if ($request["status"] === "Fulfilled") { $badgeClass = "badge-fulfilled"; } elseif ($request["status"] === "Approved") { $badgeClass = "badge-active"; } elseif ($request["status"] === "Removed") { $badgeClass = "badge-removed"; } else { $badgeClass = "badge-pending"; } echo '<tr data-search="' . htmlspecialchars(strtolower($request["patient"] . " " . $request["hospital"] . " " . $request["blood"])) . '"><td>' . htmlspecialchars($request["patient"]) . '</td><td>' . htmlspecialchars($request["hospital"]) . '</td><td><span class="blood-badge">' . htmlspecialchars($request["blood"]) . '</span></td><td>' . htmlspecialchars($request["district"]) . '</td><td>' . htmlspecialchars($request["date_needed"]) . '</td><td><span class="badge ' . $badgeClass . '">' . htmlspecialchars($request["status"]) . '</span></td></tr>'; } ?></tbody>
</table>
<p id="noResult"></p>
</div>
</main>
<div hidden>Built by Aniruddha Bhadra Ayan (23-54862-3) | Group 10 | CSC 3215 Web Technologies, Fall 2026-27</div>

<script src="js/appAyan.js"></script>
<script>

function showRequests() {
  var search = document.getElementById("searchText").value.trim().toLowerCase();
  var body = document.getElementById("requestTable");
  var rows = body.getElementsByTagName("tr");
  var shown = 0;
  for (var i = 0; i < rows.length; i++) {
    var row = rows[i];
    var haystack = row.getAttribute("data-search");
    if (search !== "" && haystack.indexOf(search) === -1) { row.style.display = "none"; continue; }
    row.style.display = "";
    shown++;
  }
  document.getElementById("requestCount").textContent = shown + " request(s) shown.";
  document.getElementById("noResult").textContent =
    shown === 0 ? "No requests match this search." : "";
}

document.getElementById("searchText").addEventListener("input", showRequests);
showRequests();
</script>
<footer><p>Created by Aniruddha Bhadra Ayan</p></footer>
</body>
</html>
