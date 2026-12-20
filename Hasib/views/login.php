
<?php

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="../views/project.css">
    <script src="../views/project.js" defer></script>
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

    <div id="loginContainer">
        <h1 class="title">Login</h1>
        <p>Welcome back! Please login to your account.</p>

        <form id="login" method="POST" action="../controllers/logincontrollers.php">

            <label class="labeltext" for="email">Email</label>
            <input class="inputbox" type="email" id="email" name="email" placeholder="Enter your email">
            <br>
            <span id="err1" class="error"></span>
            <br>

            <span class="error">
                <?php echo $_SESSION['emailErrMsg'] ?? ""; ?>
            </span>

            <label class="labeltext" for="password">Password</label>
            <input class="inputbox" type="password" id="password" name="password" placeholder="Enter your password">
            <br>
            <span id="err2" class="error"></span>
            <br>

            <span class="error">
                <?php echo $_SESSION['passwordErrMsg'] ?? ""; ?>
            </span>

            <input type="submit" value="Login" class="btn inputbox">
            
            <p class="signup">
                Don't have an account?
                <a href="../controllers/SignupIndexController.php">Sign Up</a>
            </p>

            <p class="error">
                <?php echo $_SESSION['globalErrMsg'] ?? ""; ?>
            </p>

        </form>
    </div>

</body>
</html>