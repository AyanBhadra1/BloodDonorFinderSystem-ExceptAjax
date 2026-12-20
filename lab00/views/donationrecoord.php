<?php 
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Donation Record</title>
  <link rel="stylesheet" type="text/css" href="../donationrecord.css">
  <script src="../donationrecord.js"></script>
  <style>.error { color: red; }</style>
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
      <a href="../controllers/EditprofileIndexController.php">Profile</a>
    </div>
  </div>

  <div class="page">
    <div class="card">
      <h1>Add Donation Record</h1>
      <p class="sub">Submit the details of your donation.</p>

      <p style="color:green;">
        <?php echo isset($_SESSION['successMsg']) ? $_SESSION['successMsg'] : ""; ?>
      </p>

      <form action="../controllers/DonationrecoordController.php" method="post" onsubmit="return validateForm()" novalidate>
        <fieldset>
          <legend>Donation Details</legend>

          <label for="donation-date">Donation Date</label>
          <input type="date" id="donation-date" name="donation-date"
                 value="<?php echo isset($_SESSION['donationDate']) ? $_SESSION['donationDate'] : ""; ?>">
          <span class="error" id="dateError">
            <?php echo isset($_SESSION['dateErrMsg']) ? $_SESSION['dateErrMsg'] : ""; ?>
          </span>

          <label for="hospital-name">Hospital Name</label>
          <input type="text" id="hospital-name" name="hospital-name"
                 placeholder="Enter hospital name"
                 value="<?php echo isset($_SESSION['hospitalName']) ? $_SESSION['hospitalName'] : ""; ?>">
          <span class="error" id="hospitalError">
            <?php echo isset($_SESSION['hospitalErrMsg']) ? $_SESSION['hospitalErrMsg'] : ""; ?>
          </span>

          <label for="blood-group">Blood Group</label>
          <select id="blood-group" name="blood-group">
            <option value="">Select blood group</option>
            <option value="A+" <?php if (isset($_SESSION['bloodGroup']) && $_SESSION['bloodGroup'] == "A+") echo "selected"; ?>>A+</option>
            <option value="A-" <?php if (isset($_SESSION['bloodGroup']) && $_SESSION['bloodGroup'] == "A-") echo "selected"; ?>>A-</option>
            <option value="B+" <?php if (isset($_SESSION['bloodGroup']) && $_SESSION['bloodGroup'] == "B+") echo "selected"; ?>>B+</option>
            <option value="B-" <?php if (isset($_SESSION['bloodGroup']) && $_SESSION['bloodGroup'] == "B-") echo "selected"; ?>>B-</option>
            <option value="AB+" <?php if (isset($_SESSION['bloodGroup']) && $_SESSION['bloodGroup'] == "AB+") echo "selected"; ?>>AB+</option>
            <option value="AB-" <?php if (isset($_SESSION['bloodGroup']) && $_SESSION['bloodGroup'] == "AB-") echo "selected"; ?>>AB-</option>
            <option value="O+" <?php if (isset($_SESSION['bloodGroup']) && $_SESSION['bloodGroup'] == "O+") echo "selected"; ?>>O+</option>
            <option value="O-" <?php if (isset($_SESSION['bloodGroup']) && $_SESSION['bloodGroup'] == "O-") echo "selected"; ?>>O-</option>
          </select>
          <span class="error" id="bloodError">
            <?php echo isset($_SESSION['bloodErrMsg']) ? $_SESSION['bloodErrMsg'] : ""; ?>
          </span>

          <label for="recipient-name">Recipient Name</label>
          <input type="text" id="recipient-name" name="recipient-name"
                 placeholder="Enter recipient name"
                 value="<?php echo isset($_SESSION['recipientName']) ? $_SESSION['recipientName'] : ""; ?>">
          <span class="error" id="recipientError">
            <?php echo isset($_SESSION['recipientErrMsg']) ? $_SESSION['recipientErrMsg'] : ""; ?>
          </span>

          <button type="submit" class="save-btn">Save Record</button>
        </fieldset>
      </form>
    </div>
  </div>

</body>
</html>