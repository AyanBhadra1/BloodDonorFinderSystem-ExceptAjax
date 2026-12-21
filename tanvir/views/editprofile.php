<?php 
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Profile</title>
  <link rel="stylesheet" type="text/css" href="../editprofile.css">
  <script src="../editprofile.js"></script>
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
      <a href="../controllers/ForgotpassIndexController.php">Password</a>
      <a href="../controllers/ContactdonorIndexController.php">Contact</a>
      <a href="#">Admin</a>
      <a href="../controllers/EditprofileIndexController.php">Profile</a>
    </div>
  </div>

  <div class="page">
    <h1>Edit Profile</h1>
    <div class="card">
      <p class="sub">Keep your information up to date.</p>

      <p style="color:green;">
        <?php echo isset($_SESSION['successMsg']) ? $_SESSION['successMsg'] : ""; ?>
      </p>

      <form action="../controllers/EditprofileController.php" method="post" onsubmit="return validateForm()" novalidate>
        <fieldset>
          <legend>Profile Details</legend>

          <label for="fullname">Full Name</label>
          <input type="text" id="fullname" name="fullname"
                 placeholder="Enter your full name"
                 value="<?php echo isset($_SESSION['fullname']) ? $_SESSION['fullname'] : ""; ?>">
          <span class="error" id="nameError">
            <?php echo isset($_SESSION['nameErrMsg']) ? $_SESSION['nameErrMsg'] : ""; ?>
          </span>

          <label for="phone">Phone Number</label>
          <input type="tel" id="phone" name="phone"
                 placeholder="Enter your phone number"
                 value="<?php echo isset($_SESSION['phone']) ? $_SESSION['phone'] : ""; ?>">
          <span class="error" id="phoneError">
            <?php echo isset($_SESSION['phoneErrMsg']) ? $_SESSION['phoneErrMsg'] : ""; ?>
          </span>

          <label for="address">Address</label>
          <input type="text" id="address" name="address"
                 placeholder="Enter your address"
                 value="<?php echo isset($_SESSION['address']) ? $_SESSION['address'] : ""; ?>">
          <span class="error" id="addressError">
            <?php echo isset($_SESSION['addressErrMsg']) ? $_SESSION['addressErrMsg'] : ""; ?>
          </span>

          <label for="district">District</label>
          <select id="district" name="district">
            <option value="">Select district</option>
            <option value="Dhaka" <?php if (isset($_SESSION['district']) && $_SESSION['district'] == "Dhaka") echo "selected"; ?>>Dhaka</option>
            <option value="Chattogram" <?php if (isset($_SESSION['district']) && $_SESSION['district'] == "Chattogram") echo "selected"; ?>>Chattogram</option>
            <option value="Rajshahi" <?php if (isset($_SESSION['district']) && $_SESSION['district'] == "Rajshahi") echo "selected"; ?>>Rajshahi</option>
            <option value="Khulna" <?php if (isset($_SESSION['district']) && $_SESSION['district'] == "Khulna") echo "selected"; ?>>Khulna</option>
            <option value="Sylhet" <?php if (isset($_SESSION['district']) && $_SESSION['district'] == "Sylhet") echo "selected"; ?>>Sylhet</option>
            <option value="Barishal" <?php if (isset($_SESSION['district']) && $_SESSION['district'] == "Barishal") echo "selected"; ?>>Barishal</option>
            <option value="Rangpur" <?php if (isset($_SESSION['district']) && $_SESSION['district'] == "Rangpur") echo "selected"; ?>>Rangpur</option>
            <option value="Mymensingh" <?php if (isset($_SESSION['district']) && $_SESSION['district'] == "Mymensingh") echo "selected"; ?>>Mymensingh</option>
          </select>
          <span class="error" id="districtError">
            <?php echo isset($_SESSION['districtErrMsg']) ? $_SESSION['districtErrMsg'] : ""; ?>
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

          <button type="submit" class="save-btn">Save Changes</button>
        </fieldset>
      </form>
    </div>
  </div>

</body>
</html>