<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Live Blood Requests - Blood Donor Finder</title>
  <link rel="stylesheet" href="../Liverequests.css">
</head>
<body>

  <nav class="topnav">
    <span class="brand">🩸 Blood Donor Finder</span>
     <div class="links">
      <a href="#">Home</a>
      <a href="../controllers/DonationhistoryIndexController.php">Find Donor</a>
      <a href="../controllers/LiverequestsIndexController.php">New Request</a>
      <a href="../controllers/RespondIndexController.php">Respond Requests</a>
      <a href="../controllers/MyrequestIndexController.php">User Requests</a>
      <a href="../controllers/ForgotpassIndexController.php">About</a>
      <a href="../controllers/ContactdonorIndexController.php">Contact</a>
      <a href="#">Admin</a>
      <a href="../controllers/EditprofileIndexController.php" >Profile</a>
    </div>
  </nav>

  <div class="page">
    <h1>Live Blood Requests</h1>
    <p class="sub">Help save lives by responding to people in need.</p>

    <div class="card">
      <div class="card-head">
        <div class="drop-box">A+</div>
        <div class="head-text">
          <p class="small">Emergency Request</p>
          <h2>A+ Blood Needed</h2>
          <p class="small">Request ID: #0175</p>
        </div>
        <span class="urgent">Urgent</span>
      </div>

      <fieldset class="request-details">
        <legend>Request Details</legend>

        <table class="details">
          <tr>
            <td class="label">Patient Name</td>
            <td class="value">Hasan Mahmud</td>
          </tr>
          <tr>
            <td class="label">Hospital Name</td>
            <td class="value">A+ Square Hospital</td>
          </tr>
          <tr>
            <td class="label">District</td>
            <td class="value">Dhaka</td>
          </tr>
          <tr>
            <td class="label">Blood Group</td>
            <td class="value"><span class="group">A+</span></td>
          </tr>
          <tr>
            <td class="label">Needed By</td>
            <td class="value">12 Jan 2026</td>
          </tr>
          <tr>
            <td class="label">Additional Details</td>
            <td class="value note">Patient is undergoing surgery and urgently needs A+ blood. Please contact if you are available to donate.</td>
          </tr>
        </table>
      </fieldset>

      <a href="../controllers/RespondIndexController.php" class="respond-btn">Respond</a>
    </div>
  </div>

</body>
</html>