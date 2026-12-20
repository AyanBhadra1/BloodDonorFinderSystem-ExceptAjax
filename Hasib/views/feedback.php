
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback</title>

    <link rel="stylesheet" href="../views/project.css">
</head>

<body class="page">
    <div class="topnav">

        <span class="brand"> Blood Donor Finder</span>

        <div class="links">
            <a href="../controllers/HomeIndexController.php">Home</a>
            <a href="../controllers/EligibilityIndexController.php">Eligibility</a>
            <a href="../controllers/AboutIndexController.php">About Us</a>
            <a href="../controllers/ContactIndexController.php">Contact Us</a>
            <a href="../controllers/SignupIndexController.php">sign_up</a>
            <a href="../controllers/loginindexcontroller.php">Login</a>
            <a href="../controllers/DashboardIndexController.php">Dashboard</a>



        </div>

    </div>

    <div class="container-3">

        <h1 class="title">Your Feedback</h1>

        <p class="description">
            Your feedback helps us improve our Blood Donor Finder System.
        </p>

        <p style="color:green;">
            <?php echo $_SESSION['successMsg'] ?? ""; ?>
        </p>

        <form id="feedbackForm" method="POST" action="../controllers/FeedbackController.php" novalidate>

    <div class="rating">

    <input type="radio" name="rating" id="star1" value="1" <?php echo (($_SESSION['rating'] ?? "") === "1") ? "checked" : ""; ?>>
    <label for="star1">★</label>

    <input type="radio" name="rating" id="star2" value="2" <?php echo (($_SESSION['rating'] ?? "") === "2") ? "checked" : ""; ?>>
    <label for="star2">★</label>

    <input type="radio" name="rating" id="star3" value="3" <?php echo (($_SESSION['rating'] ?? "") === "3") ? "checked" : ""; ?>>
    <label for="star3">★</label>

    <input type="radio" name="rating" id="star4" value="4" <?php echo (($_SESSION['rating'] ?? "") === "4") ? "checked" : ""; ?>>
    <label for="star4">★</label>

    <input type="radio" name="rating" id="star5" value="5" <?php echo (($_SESSION['rating'] ?? "") === "5") ? "checked" : ""; ?>>
    <label for="star5">★</label>

</div>

    <span id="ratingError" class="error-3"><?php echo $_SESSION['ratingErrMsg'] ?? ""; ?></span>

    <textarea class="textbox" name="message" id="feedbackMessage"
              placeholder="Your Message..."
              maxlength="500"><?php echo $_SESSION['message'] ?? ""; ?></textarea>

    <span id="messageError" class="error-3"><?php echo $_SESSION['messageErrMsg'] ?? ""; ?></span>

    <div class="bottom">

        <div class="user">
            <div class="avatar">👤</div>
            <span>Your Name</span>
        </div>

        <button class="mybutton" type="submit">Submit</button>
        <button class="mybutton" type="reset">Reset</button>

    </div>

</form>

    </div>
    <script src="../views/project.js"></script>

</body>
</html>
