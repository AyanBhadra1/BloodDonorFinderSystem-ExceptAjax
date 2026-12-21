<?php 
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Respond to Request</title>
  <link rel="stylesheet" type="text/css" href="../respond.css">
  <script src="../respond.js"></script>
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
      <h1>Respond to Request</h1>
      <p class="sub">Fill in the details below to contact the requester.</p>

      <p style="color:green;">
        <?php echo isset($_SESSION['successMsg']) ? $_SESSION['successMsg'] : ""; ?>
      </p>

      <form action="../controllers/RespondController.php" method="post" onsubmit="return validateForm()" novalidate>
        <fieldset>
          <legend>Response Details</legend>

          <label for="name">Your Name</label>
          <input type="text" id="name" name="name"
                 placeholder="Enter your full name"
                 value="<?php echo isset($_SESSION['name']) ? $_SESSION['name'] : ""; ?>">
          <span class="error" id="nameError">
            <?php echo isset($_SESSION['nameErrMsg']) ? $_SESSION['nameErrMsg'] : ""; ?>
          </span>

          <label for="contact">Contact Number</label>
          <input type="tel" id="contact" name="contact"
                 placeholder="Enter your contact number"
                 value="<?php echo isset($_SESSION['contact']) ? $_SESSION['contact'] : ""; ?>">
          <span class="error" id="contactError">
            <?php echo isset($_SESSION['contactErrMsg']) ? $_SESSION['contactErrMsg'] : ""; ?>
          </span>

          <label for="date">Available Date</label>
          <input type="date" id="date" name="date"
                 value="<?php echo isset($_SESSION['date']) ? $_SESSION['date'] : ""; ?>">
          <span class="error" id="dateError">
            <?php echo isset($_SESSION['dateErrMsg']) ? $_SESSION['dateErrMsg'] : ""; ?>
          </span>

          <label for="message">Message</label>
          <textarea id="message" name="message" rows="3"
                    placeholder="Write a message"><?php echo isset($_SESSION['message']) ? $_SESSION['message'] : ""; ?></textarea>
          <span class="error" id="messageError">
            <?php echo isset($_SESSION['messageErrMsg']) ? $_SESSION['messageErrMsg'] : ""; ?>
          </span>

          <button type="submit" class="submit-btn">Send Response</button>
        </fieldset>
      </form>
    </div>
  </div>

</body>
</html>