<?php 
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Contact Donor</title>
  <link rel="stylesheet" href="../contactdonor.css">
  <script src="../contactdonor.js"></script>
  <style>.error { color: red; }</style>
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
      <a href="../controllers/EditprofileIndexController.php">Profile</a>
    </div>
  </nav>

  <div class="page">
    <div class="card">
      <h1>Contact Donor</h1>
      <p class="sub">Send a message to the donor.</p>

      <p style="color:green;">
        <?php echo isset($_SESSION['successMsg']) ? $_SESSION['successMsg'] : ""; ?>
      </p>

      <form action="../controllers/ContactdonorController.php" method="post" onsubmit="return validateForm()" novalidate>
        <fieldset>
          <legend>Message Details</legend>

          <label for="name">Name</label>
          <input type="text" id="name" name="name"
                 placeholder="Enter your name"
                 value="<?php echo isset($_SESSION['name']) ? $_SESSION['name'] : ""; ?>">
          <span class="error" id="nameError">
            <?php echo isset($_SESSION['nameErrMsg']) ? $_SESSION['nameErrMsg'] : ""; ?>
          </span>

          <label for="phone">Phone</label>
          <input type="tel" id="phone" name="phone"
                 placeholder="Enter your phone number"
                 value="<?php echo isset($_SESSION['phone']) ? $_SESSION['phone'] : ""; ?>">
          <span class="error" id="phoneError">
            <?php echo isset($_SESSION['phoneErrMsg']) ? $_SESSION['phoneErrMsg'] : ""; ?>
          </span>

          <label for="message">Message</label>
          <textarea id="message" name="message" rows="5"
                    placeholder="Write your message"><?php echo isset($_SESSION['message']) ? $_SESSION['message'] : ""; ?></textarea>
          <span class="error" id="messageError">
            <?php echo isset($_SESSION['messageErrMsg']) ? $_SESSION['messageErrMsg'] : ""; ?>
          </span>

          <button type="submit" class="btn">Send Message</button>
          <a href="../controllers/DonordetailsIndexController.php" class="back-btn">Back to Donor Details</a>
        </fieldset>
      </form>
    </div>
  </div>

</body>
</html>