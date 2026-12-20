<?php 
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Forgot Password</title>
  <link rel="stylesheet" type="text/css" href="../forgotpass.css">
  <script src="../forgtpass.js"></script>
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
      <h1>Forgot Password?</h1>
      <p class="sub">Enter your email to receive a reset link.</p>

      <p style="color:green;">
        <?php echo isset($_SESSION['successMsg']) ? $_SESSION['successMsg'] : ""; ?>
      </p>

      <form action="../controllers/ForgotpassController.php" method="post" onsubmit="return validateForm()" novalidate>
        <fieldset>
          <legend>Password Reset</legend>

          <label for="email">Email Address</label>
          <input type="text" id="email" name="email"
                 placeholder="your@email.com"
                 value="<?php echo isset($_SESSION['email']) ? $_SESSION['email'] : ""; ?>">
          <span class="error" id="emailError">
            <?php echo isset($_SESSION['emailErrMsg']) ? $_SESSION['emailErrMsg'] : ""; ?>
          </span>

          <button type="submit" class="reset-btn">Send Reset Link</button>

          <a href="../login.php" class="back-link">Back to Login</a>
        </fieldset>
      </form>
    </div>
  </div>

</body>
</html>