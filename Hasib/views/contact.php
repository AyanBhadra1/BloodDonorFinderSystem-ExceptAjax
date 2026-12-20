<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Home - Blood Donor Finder</title>

<link rel="stylesheet" href="../views/project.css">
</head>

<body class="page-3">
    <div class="topnav">

        <span class="brand-2"> Blood Donor Finder</span>

        <div class="links-2">
            <a href="../controllers/HomeIndexController.php">Home</a>
            <a href="../controllers/EligibilityIndexController.php">Eligibility</a>
            <a href="../controllers/AboutIndexController.php">About Us</a>
            <a href="../controllers/ContactIndexController.php">Contact Us</a>
            <a href="../controllers/DashboardIndexController.php">Dashboard</a>
            <a href="../controllers/SignupIndexController.php">Sign Up</a>
            <a href="../controllers/loginindexcontroller.php">Login</a>



        </div>

    </div>


    <div class="main-2">

        <div class="text-2">
            <h1>
                Contact Us
            </h1>

            <p>
                Get Touch With Us.We are here to help
                <br>
                with generous blood donors.
            </p>
        </div>

        

    </div>

    <form class="info-2" id="contactForm" method="POST" action="../controllers/ContactController.php" novalidate>

        <p style="color:green;">
            <?php echo $_SESSION['successMsg'] ?? ""; ?>
        </p>

        <label for="name">Name:</label>
        <br>
        <input type="text" name="name" id="name" placeholder="Enter your name"
               value="<?php echo $_SESSION['name'] ?? ""; ?>">
        <span id="nameError" class="error-2"><?php echo $_SESSION['nameErrMsg'] ?? ""; ?></span>

    <br>
    <label for="Email">Email</label>
    <input type="email" name="email" id="email" placeholder="Enter your email"
           value="<?php echo $_SESSION['contactEmail'] ?? ""; ?>">
    <span id="emailError" class="error-2"><?php echo $_SESSION['contactEmailErrMsg'] ?? ""; ?></span>
    
    <label for="Phone">Phone</label>
    <input type="number" name="Phone" id="Phone" placeholder="Enter your Phone Number"
           value="<?php echo $_SESSION['phone'] ?? ""; ?>">
     <span id="phoneError" class="error-2"><?php echo $_SESSION['phoneErrMsg'] ?? ""; ?></span>


   <label for="message">Message</label>
   <textarea name="message" id="message" placeholder="Enter your message"><?php echo $_SESSION['message'] ?? ""; ?></textarea>
   <span id="messageError" class="error-2"><?php echo $_SESSION['messageErrMsg'] ?? ""; ?></span>

    <button type="submit">Send Message</button>

    <button type="reset">Reset</button>

    </form>
    <script src="../views/project.js"></script>



</body>
</html>