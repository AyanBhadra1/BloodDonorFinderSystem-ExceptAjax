
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Blood Donor Finder</title>
    <link rel="stylesheet" href="../views/project.css">
</head>
<body class="page">

    <div class="topnav">
        <span class="brand">Blood Donor Finder</span>

        <div class="links">
            <a href="../controllers/HomeIndexController.php">Home</a>
            <a href="../controllers/SignupIndexController.php">Sign up</a>
            <a href="../controllers/loginindexcontroller.php">Login</a>
        </div>
    </div>

    <div class="container">

        <form id="signupForm" method="POST" action="../controllers/SignupController.php" novalidate>

            <h1 class="title-2">Sign Up</h1>

            <p style="color:green;">
                <?php echo $_SESSION['successMsg'] ?? ""; ?>
            </p>

            <label class="labeltext" for="fullname">Full Name</label>
            <input class="inputbox" type="text" id="fullname" name="fullname" placeholder="Enter your full name"
                   value="<?php echo $_SESSION['fullname'] ?? ""; ?>">
            <span id="errName" class="error"><?php echo $_SESSION['nameErrMsg'] ?? ""; ?></span>

            <label class="labeltext" for="email">Email</label>
            <input class="inputbox" type="email" id="email" name="email" placeholder="Enter your email"
                   value="<?php echo $_SESSION['signupEmail'] ?? ""; ?>">
            <span id="errEmail" class="error"><?php echo $_SESSION['signupEmailErrMsg'] ?? ""; ?></span>

            <label class="labeltext" for="password">Password</label>
            <input class="inputbox" type="password" id="password" name="password" placeholder="Enter your password">
            <span id="errPassword" class="error"><?php echo $_SESSION['signupPasswordErrMsg'] ?? ""; ?></span>

            <label class="labeltext" for="confirm">Confirm Password</label>
            <input class="inputbox" type="password" id="confirm" name="confirm" placeholder="Confirm your password">
            <span id="errConfirm" class="error"><?php echo $_SESSION['confirmErrMsg'] ?? ""; ?></span>

            <input type="submit" value="Sign Up" class="btn inputbox">

            <p>Already have an account?
                <a href="../controllers/loginindexcontroller.php">Login</a>
            </p>

        </form>

    </div>

    <script src="../views/project.js"></script>

</body>
</html>
