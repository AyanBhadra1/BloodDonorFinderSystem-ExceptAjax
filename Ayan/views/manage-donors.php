<?php
session_start();
if (!isset($_SESSION["email"])) {
	header("Location: ../views/home.php");
	exit();
}
if (!isset($_SESSION["donors"])) {
	header("Location: ../controllers/ManageDonorsIndexController.php");
	exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Donors — Blood Donor Finder</title>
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
<h2>Manage Donors</h2>
<p><button class="btn" type="button" onclick="openAdd()">Add Donor</button></p>

<div class="card filter-row">
<label for="searchName">Search</label>
<input class="search-box" type="text" id="searchName" placeholder="Search by name">
<label for="districtFilter">District</label>
<select class="search-select" id="districtFilter">
<option value="">All</option>
<option>Dhaka</option>
<option>Chattogram</option>
<option>Sylhet</option>
<option>Khulna</option>
<option>Rajshahi</option>
<option>Barishal</option>
</select>
</div>
<p id="donorCount"></p>

<table>
<thead>
<tr>
<th>Donor Name</th>
<th>Blood Group</th>
<th>District</th>
<th>Status</th>
<th>Actions</th>
</tr>
</thead>
<tbody id="donorTable"><?php foreach ($_SESSION["donors"] as $donor) { if ($donor["blocked"]) { $status = "Blocked"; } elseif ($donor["verified"]) { $status = "Verified"; } else { $status = "Pending"; } if ($status === "Verified") { $badgeClass = "badge-active"; } elseif ($status === "Pending") { $badgeClass = "badge-pending"; } else { $badgeClass = ""; } echo '<tr data-name="' . htmlspecialchars(strtolower($donor["name"])) . '" data-district="' . htmlspecialchars($donor["district"]) . '"><td>' . htmlspecialchars($donor["name"]) . '</td><td><span class="blood-badge">' . htmlspecialchars($donor["blood"]) . '</span></td><td>' . htmlspecialchars($donor["district"]) . '</td><td><span class="badge ' . $badgeClass . '">' . $status . '</span></td><td><button class="btn btn-blue" type="button" data-id="' . $donor["id"] . '" data-name="' . htmlspecialchars($donor["name"]) . '" data-blood="' . htmlspecialchars($donor["blood"]) . '" data-district="' . htmlspecialchars($donor["district"]) . '" data-phone="' . htmlspecialchars($donor["phone"]) . '" data-lastdonation="' . htmlspecialchars($donor["last_donation"]) . '" onclick="openEdit(this)">Edit</button></td></tr>'; } ?></tbody>
</table>

<div class="card" id="editBox" hidden>
<h3 id="editTitle">Edit Donor</h3>
<form id="editForm" action="../controllers/SaveDonorController.php" method="post" novalidate>
<input type="hidden" id="editId" name="editId">
<label for="editName">Full name</label>
<input type="text" id="editName" name="editName">
<span class="error" id="editNameError"><?php echo isset($_SESSION['editNameErrMsg']) ? $_SESSION['editNameErrMsg'] : ""; $_SESSION['editNameErrMsg'] = ""; ?></span>
<label for="editBlood">Blood group</label>
<select id="editBlood" name="editBlood">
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
<span class="error" id="editBloodError"><?php echo isset($_SESSION['editBloodErrMsg']) ? $_SESSION['editBloodErrMsg'] : ""; $_SESSION['editBloodErrMsg'] = ""; ?></span>
<label for="editDistrict">District</label>
<select id="editDistrict" name="editDistrict">
<option value="">Select district</option>
<option>Dhaka</option>
<option>Chattogram</option>
<option>Sylhet</option>
<option>Khulna</option>
<option>Rajshahi</option>
<option>Barishal</option>
</select>
<span class="error" id="editDistrictError"><?php echo isset($_SESSION['editDistrictErrMsg']) ? $_SESSION['editDistrictErrMsg'] : ""; $_SESSION['editDistrictErrMsg'] = ""; ?></span>
<label for="editPhone">Contact number</label>
<input type="text" id="editPhone" name="editPhone">
<span class="error" id="editPhoneError"><?php echo isset($_SESSION['editPhoneErrMsg']) ? $_SESSION['editPhoneErrMsg'] : ""; $_SESSION['editPhoneErrMsg'] = ""; ?></span>
<label for="editLastDonation">Last donation date</label>
<input type="date" id="editLastDonation" name="editLastDonation">
<span class="error" id="editLastDonationError"><?php echo isset($_SESSION['editLastDonationErrMsg']) ? $_SESSION['editLastDonationErrMsg'] : ""; $_SESSION['editLastDonationErrMsg'] = ""; ?></span>
<p>
<button class="btn" type="submit" id="saveEditBtn">Save Changes</button>
<button class="btn btn-grey" type="button" onclick="closeEdit()">Cancel</button>
</p>
<p class="ok" id="editOk"><?php echo isset($_SESSION['donorOkMsg']) ? $_SESSION['donorOkMsg'] : ""; $_SESSION['donorOkMsg'] = ""; ?></p>
</form>
</div>
</div>
</main>
<div hidden>Built by Aniruddha Bhadra Ayan (23-54862-3) | Group 10 | CSC 3215 Web Technologies, Fall 2026-27</div>

<script src="js/appAyan.js"></script>
<script src="js/validationAyan.js"></script>
<script>

function showDonors() {
  var search = document.getElementById("searchName").value.trim().toLowerCase();
  var district = document.getElementById("districtFilter").value;
  var body = document.getElementById("donorTable");
  var rows = body.getElementsByTagName("tr");
  var shown = 0;
  for (var i = 0; i < rows.length; i++) {
    var row = rows[i];
    var name = row.getAttribute("data-name");
    var rowDistrict = row.getAttribute("data-district");
    if (search !== "" && name.indexOf(search) === -1) { row.style.display = "none"; continue; }
    if (district !== "" && rowDistrict !== district) { row.style.display = "none"; continue; }
    row.style.display = "";
    shown++;
  }
  document.getElementById("donorCount").textContent = shown + " donor(s) shown.";
}

function openAdd() {
  document.getElementById("editId").value = "";
  document.getElementById("editName").value = "";
  document.getElementById("editBlood").value = "";
  document.getElementById("editDistrict").value = "";
  document.getElementById("editPhone").value = "";
  document.getElementById("editLastDonation").value = "";
  clearError("editName");
  clearError("editBlood");
  clearError("editDistrict");
  clearError("editPhone");
  clearError("editLastDonation");
  document.getElementById("editOk").textContent = "";
  document.getElementById("editTitle").textContent = "Add Donor";
  document.getElementById("saveEditBtn").textContent = "Add Donor";
  document.getElementById("editBox").removeAttribute("hidden");
  document.getElementById("editBox").scrollIntoView();
}

function openEdit(button) {
  document.getElementById("editId").value = button.getAttribute("data-id");
  document.getElementById("editName").value = button.getAttribute("data-name");
  document.getElementById("editBlood").value = button.getAttribute("data-blood");
  document.getElementById("editDistrict").value = button.getAttribute("data-district");
  document.getElementById("editPhone").value = button.getAttribute("data-phone");
  document.getElementById("editLastDonation").value = button.getAttribute("data-lastdonation");
  document.getElementById("editOk").textContent = "";
  document.getElementById("editTitle").textContent = "Edit Donor";
  document.getElementById("saveEditBtn").textContent = "Save Changes";
  document.getElementById("editBox").removeAttribute("hidden");
  document.getElementById("editBox").scrollIntoView();
}

function closeEdit() {
  document.getElementById("editBox").setAttribute("hidden", "");
}

document.getElementById("editForm").addEventListener("submit", function (event) {
  var ok = true;
  if (!validNotEmpty("editName", "Donor name is needed.")) { ok = false; }
  if (!validSelect("editBlood", "Choose a blood group.")) { ok = false; }
  if (!validSelect("editDistrict", "Choose a district.")) { ok = false; }
  if (!validPhone("editPhone")) { ok = false; }
  if (!validNotEmpty("editLastDonation", "Choose the last donation date.")) { ok = false; }
  if (!ok) { event.preventDefault(); return; }
});

var donorMsg = getParam("msg");
if (donorMsg === "donor-saved") {
  document.getElementById("editOk").textContent = "Donor saved.";
}
if (donorMsg === "donor-error" || donorMsg === "form-error") {
  document.getElementById("editOk").textContent = "Please fill up all the fields properly.";
}

document.getElementById("searchName").addEventListener("input", showDonors);
document.getElementById("districtFilter").addEventListener("change", showDonors);
showDonors();
</script>
<footer><p>Created by Aniruddha Bhadra Ayan</p></footer>
</body>
</html>
