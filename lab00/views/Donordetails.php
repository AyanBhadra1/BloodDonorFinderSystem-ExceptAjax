<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Donor Details</title>
  <link rel="stylesheet" type="text/css" href="../Donordetails.css">
</head>
<body>

  <div class="topnav">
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
  </div>

  <div class="page">
    <h1>Donor Details</h1>
    <p class="sub">Check the donor's profile and get in touch.</p>

    <div class="card">
      <div class="profile">
        <div class="avatar"></div>
        <div class="who">
          <span class="name">Hasan Rahman</span>
          <div class="type">Regular Blood Donor</div>
        </div>
      </div>

      <fieldset class="donor-info">
        <legend>Donor Information</legend>

        <table>
          <tr>
            <td class="label">Blood Group</td>
            <td class="value">A+</td>
          </tr>
          <tr>
            <td class="label">District</td>
            <td class="value">Dhaka</td>
          </tr>
          <tr>
            <td class="label">Hospital Preference</td>
            <td class="value">Dhaka Medical College</td>
          </tr>
          <tr>
            <td class="label">Last Donation Date</td>
            <td class="value">15 Nov 2024</td>
          </tr>
          <tr>
            <td class="label">Health Status</td>
            <td class="value">Healthy</td>
          </tr>
          <tr>
            <td class="label">Contact Number</td>
            <td class="value">01111-523344</td>
          </tr>
        </table>
      </fieldset>

      <a href="../controllers/ContactdonorIndexController.php" class="contact">Contact Donor</a>
    </div>
  </div>

</body>
</html>