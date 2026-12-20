<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Donation History</title>
  <link rel="stylesheet" type="text/css" href="../donationhistory.css">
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
    <div class="page-head">
      <div class="heading">
        <h1>Your Donation History</h1>
        <p class="sub">A timeline of your past donation records.</p>
      </div>

      <a href="../controllers/DonationrecoordIndexController.php" class="add-btn">Add Donation Record</a>
    </div>

    <div class="card">
      <div class="card-head">
        <div class="card-title">
          <h2>Your Donation History</h2>
          <p class="sub">A timeline of your past donation records.</p>
        </div>

        <div class="total">
          <span>Total Donations</span>
          <strong><?php echo count($records ?? []); ?></strong>
        </div>
      </div>

      <fieldset>
        <legend>Donation Records</legend>

        <table class="history">
          <?php foreach (($records ?? []) as $row) { ?>
          <tr>
            <td class="date"><?php echo date("d M Y", strtotime($row['donation_date'])); ?></td>
            <td class="marker">
              <span class="dot"></span>
            </td>
            <td>
              <div class="record">
                <span class="blood-group"><?php echo $row['blood_group']; ?></span>
                <strong><?php echo $row['hospital_name']; ?></strong>
                <p>Recipient: <?php echo $row['recipient_name']; ?></p>
              </div>
            </td>
          </tr>
          <?php } ?>
        </table>

      </fieldset>
    </div>
  </div>

</body>
</html>