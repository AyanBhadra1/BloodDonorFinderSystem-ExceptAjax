<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donor Dashboard</title>

    <link rel="stylesheet" href="../views/project.css">
</head>

<body class="page">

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

    <h1 class="dash-title">Donor Dashboard</h1>

    <div class="dash-container">

        <div class="left-col">

        <div class="profile">

            <h2>My Profile</h2>

            <p><b>Name:</b> <?php echo htmlspecialchars($user['fullname'] ?? "Your Name"); ?></p>
            <p><b>Blood Group:</b> O+</p>
            <p><b>Email:</b> <?php echo htmlspecialchars($_SESSION['email'] ?? ""); ?></p>
            <p><b>Phone:</b> 01712345678</p>
            <p><b>Current Status:</b> <span id="currentStatus"><?php echo !empty($statuses) ? htmlspecialchars($statuses[count($statuses) - 1]['status']) : "Not set"; ?></span></p>

        </div>

        <a href="../controllers/FeedbackIndexController.php" class="box dash-box">
            <h2>Feedback</h2>
            <p>give your feedback</p>
        </a>

        </div>

        <div class="status-box">

            <h2>Availability Status</h2>

            <form id="statusForm" method="POST" action="../controllers/StatusController.php" novalidate>

                <input type="hidden" id="statusId" name="statusId" value="<?php echo htmlspecialchars($edit['id'] ?? ""); ?>">

                <label class="dash-label" for="status">Status:</label>
                <select class="dash-input" id="status" name="status">
                    <option value="">-- Select Status --</option>
                    <option value="Available" <?php echo (($edit['status'] ?? "") === "Available") ? "selected" : ""; ?>>Available</option>
                    <option value="Not Available" <?php echo (($edit['status'] ?? "") === "Not Available") ? "selected" : ""; ?>>Not Available</option>
                    <option value="Available Later" <?php echo (($edit['status'] ?? "") === "Available Later") ? "selected" : ""; ?>>Available Later</option>
                </select>
                <span id="statusError" class="error-2"><?php echo $_SESSION['statusErrMsg'] ?? ""; ?></span>

                <label class="dash-label" for="statusDate">Date:</label>
                <input class="dash-input" type="date" id="statusDate" name="statusDate"
                       value="<?php echo htmlspecialchars($edit['status_date'] ?? ""); ?>">
                <span id="dateError" class="error-2"><?php echo $_SESSION['dateErrMsg'] ?? ""; ?></span>

                <label class="dash-label" for="statusNote">Location</label>
                <input class="dash-input" type="text" id="statusNote" name="statusNote" maxlength="60" placeholder="Location"
                       value="<?php echo htmlspecialchars($edit['note'] ?? ""); ?>">
                <span id="noteError" class="error-2"><?php echo $_SESSION['noteErrMsg'] ?? ""; ?></span>

                <button class="dash-btn" type="submit" id="saveBtn"><?php echo !empty($edit['id']) ? "Update Status" : "Add Status"; ?></button>
                <button class="dash-btn" type="reset" id="cancelBtn">Cancel</button>

            </form>

            <table class="dash-table">
                <thead>
                    <tr>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Note</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="statusList">
                    <?php foreach ($statuses as $item) { ?>
                    <tr>
                        <td><?php echo htmlspecialchars($item['status']); ?></td>
                        <td><?php echo htmlspecialchars($item['status_date']); ?></td>
                        <td><?php echo htmlspecialchars($item['note']); ?></td>
                        <td>
                            <a href="../controllers/StatusEditIndexController.php?statusId=<?php echo urlencode((string)$item['id']); ?>"
                               class="small-btn">Edit</a>
                            <a href="../controllers/StatusDeleteIndexController.php?statusId=<?php echo urlencode((string)$item['id']); ?>"
                               class="small-btn"
                               onclick="return confirm('Are you sure you want to delete this status?')">Delete</a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>

            <?php if (empty($statuses)) { ?>
            <p id="emptyMessage" class="empty">No status added yet.</p>
            <?php } ?>

            <a href="../controllers/LogoutController.php">Logout</a>

        </div>

    </div>

    <script src="../views/project.js"></script>

</body>
</html>
