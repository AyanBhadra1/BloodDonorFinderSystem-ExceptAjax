
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Eligibility - Blood Donor Finder</title>

    <link rel="stylesheet" href="../views/project.css">
    
</head>

<body class="page-2">
    <div class="topnav">

        <span class="brand-2">Blood Donor Finder</span>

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

    <h1 class="title-3">Am I Eligible to Donate Blood?</h1>

    <p class="description">
        Please fill out the details to check if you can become a donor and save lives.
    </p>

    <div class="container-2">

       <form class="info" id="eligibilityForm" method="POST" action="../controllers/EligibilityController.php" novalidate>

            <p style="color:green;">
                <?php echo $_SESSION['resultMsg'] ?? ""; ?>
            </p>

            <h2>Basic Information</h2>

            <label for="age">Age (Years):</label>
            <input type="number" id="age" name="age"
                   value="<?php echo $_SESSION['age'] ?? ""; ?>"
                   min="18" max="65" required>
                   <span id="ageError" class="error-2"><?php echo $_SESSION['ageErrMsg'] ?? ""; ?></span>

            <label for="weight">Weight (kg):</label>
            <input type="number" id="weight" name="weight"
                   value="<?php echo $_SESSION['weight'] ?? ""; ?>"
                   min="50" required>
                   <span id="weightError" class="error-2"><?php echo $_SESSION['weightErrMsg'] ?? ""; ?></span>
            
            
                   <p>Gender:</p>

            <input type="radio" id="male" name="gender"
                   value="Male" required <?php echo (($_SESSION['gender'] ?? "") === "Male") ? "checked" : ""; ?>>
            <label for="male">Male</label>

            <input type="radio" id="female" name="gender"
                   value="Female" <?php echo (($_SESSION['gender'] ?? "") === "Female") ? "checked" : ""; ?>>
            <label for="female">Female</label>
            

            <input type="radio" id="other" name="gender"
                   value="Other" <?php echo (($_SESSION['gender'] ?? "") === "Other") ? "checked" : ""; ?>>
            <label for="other">Other</label>
            <span id="genderError" class="error-2"><?php echo $_SESSION['genderErrMsg'] ?? ""; ?></span>

            <br><br>

            <label for="blood_group">Blood Group:</label>

            <select name="blood_group" id="blood_group" required>
                <option value="">Select Blood Group</option>
                <option value="A+" <?php echo (($_SESSION['blood'] ?? "") === "A+") ? "selected" : ""; ?>>A+</option>
                <option value="A-" <?php echo (($_SESSION['blood'] ?? "") === "A-") ? "selected" : ""; ?>>A-</option>
                <option value="B+" <?php echo (($_SESSION['blood'] ?? "") === "B+") ? "selected" : ""; ?>>B+</option>
                <option value="B-" <?php echo (($_SESSION['blood'] ?? "") === "B-") ? "selected" : ""; ?>>B-</option>
                <option value="AB+" <?php echo (($_SESSION['blood'] ?? "") === "AB+") ? "selected" : ""; ?>>AB+</option>
                <option value="AB-" <?php echo (($_SESSION['blood'] ?? "") === "AB-") ? "selected" : ""; ?>>AB-</option>
                <option value="O+" <?php echo (($_SESSION['blood'] ?? "") === "O+") ? "selected" : ""; ?>>O+</option>
                <option value="O-" <?php echo (($_SESSION['blood'] ?? "") === "O-") ? "selected" : ""; ?>>O-</option>
            </select>
            <span id="bloodError" class="error-2"><?php echo $_SESSION['bloodErrMsg'] ?? ""; ?></span>

            <h2>Health & Lifestyle</h2>

            <p>General Health Status:</p>

            <input type="radio" name="health" value="Excellent" required <?php echo (($_SESSION['health'] ?? "") === "Excellent") ? "checked" : ""; ?>>
           <label for="excellent">Excellent</label>

            <input type="radio" name="health" value="Good" <?php echo (($_SESSION['health'] ?? "") === "Good") ? "checked" : ""; ?>>
            <label>Good</label>

            <input type="radio" name="health" value="Fair" <?php echo (($_SESSION['health'] ?? "") === "Fair") ? "checked" : ""; ?>>
            <label>Fair</label>

            <input type="radio" name="health" value="Poor" <?php echo (($_SESSION['health'] ?? "") === "Poor") ? "checked" : ""; ?>>
            <label>Poor</label>
            <span id="healthError" class="error-2"><?php echo $_SESSION['healthErrMsg'] ?? ""; ?></span>

            <p>Have you donated blood in the last 3 months?</p>

            <input type="radio" name="donated" value="Yes" required <?php echo (($_SESSION['donated'] ?? "") === "Yes") ? "checked" : ""; ?>>
            <label>Yes</label>

            <input type="radio" name="donated" value="No" <?php echo (($_SESSION['donated'] ?? "") === "No") ? "checked" : ""; ?>>
            <label>No</label>
            <span id="donatedError" class="error-2"><?php echo $_SESSION['donatedErrMsg'] ?? ""; ?></span>

            <p>Are you currently taking any medication or antibiotics?</p>

            <input type="radio" name="medication" value="Yes" required <?php echo (($_SESSION['medication'] ?? "") === "Yes") ? "checked" : ""; ?>>
            <label>Yes</label>

            <input type="radio" name="medication" value="No" <?php echo (($_SESSION['medication'] ?? "") === "No") ? "checked" : ""; ?>>
            <label>No</label>
            <span id="medicationError" class="error-2"><?php echo $_SESSION['medicationErrMsg'] ?? ""; ?></span>

            <p>Have you had any major surgery, tattoo, or piercing in the last 6 months?</p>

            <input type="radio" name="surgery" value="Yes" required <?php echo (($_SESSION['surgery'] ?? "") === "Yes") ? "checked" : ""; ?>>
            <label>Yes</label>

            <input type="radio" name="surgery" value="No" <?php echo (($_SESSION['surgery'] ?? "") === "No") ? "checked" : ""; ?>>
            <label>No</label>
            <span id="surgeryError" class="error-2"><?php echo $_SESSION['surgeryErrMsg'] ?? ""; ?></span>

            <p>
                <input type="checkbox" name="infection" value="Yes">
                Do you have a cold, fever, or active infection today?
            </p>
            <span id="infectionError" class="error-2"><?php echo $_SESSION['infectionErrMsg'] ?? ""; ?></span>

            <p>
                <input type="checkbox" name="disease" value="Yes">
                Have you ever had heart disease, cancer, or blood disease?
            </p>
            <span id="diseaseError" class="error-2"><?php echo $_SESSION['diseaseErrMsg'] ?? ""; ?></span>

            <h2>Declaration</h2>

            <input type="checkbox" id="declaration"
                   name="declaration" value="Agreed" required>

            <label for="declaration">
                I declare that the information provided is accurate
                and true to the best of my knowledge.
            </label>
            <span id="declarationError" class="error-2"><?php echo $_SESSION['declarationErrMsg'] ?? ""; ?></span>

            <br><br>

            <button type="submit">Check Eligibility</button>

            <button type="reset">Reset</button>

        </form>

        <div class="summary">

            <h2>Eligibility Criteria Summary</h2>

            <h3>Age:</h3>
            <p>18 - 65 years</p>

            <h3>Weight:</h3>
            <p>Minimum 50 kg</p>

            <h3>Last Donation:</h3>
            <p>At least 90 days ago (for whole blood)</p>

            <h3>Health:</h3>
            <p>Must be in good general health</p>

        </div>

    </div>

    <script src="../views/project.js"></script>


</body>
</html>
