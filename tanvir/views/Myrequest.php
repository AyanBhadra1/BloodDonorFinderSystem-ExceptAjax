<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Requests</title>
  <link rel="stylesheet" type="text/css" href="../Myrequest.css">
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
      <a href="../controllers/EditprofileIndexController.php" >Profile</a>
    </div>
  </div>

  <div class="page">
    <h1>My Requests</h1>
    <p class="sub">View and track your submitted blood requests.</p>

    <div class="card">
      <div class="top">
        <a href="bloodreq.php" class="btn post">Post New Request</a>
        <h2>Submitted Requests</h2>
      </div>

      <table id="reqTable">
        <thead>
          <tr>
            <th>#</th>
            <th>Patient Name</th>
            <th>Hospital Name</th>
            <th>Blood Group</th>
            <th>District</th>
            <th>Date</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>1</td>
            <td class="pname">Hasan Mahmud</td>
            <td>Dhaka Medical College</td>
            <td><span class="blood">A+</span></td>
            <td>Dhaka</td>
            <td>12 Jan 2026</td>
            <td><span class="badge pending">Pending</span></td>
            <td><button type="button" class="view">View</button></td>
          </tr>
          <tr>
            <td>2</td>
            <td class="pname">Sadia Karim</td>
            <td>Square Hospital</td>
            <td><span class="blood">B+</span></td>
            <td>Dhaka</td>
            <td>10 Jan 2026</td>
            <td><span class="badge done">Fulfilled</span></td>
            <td><button type="button" class="view">View</button></td>
          </tr>
          <tr>
            <td>3</td>
            <td class="pname">Rafiq Ahmed</td>
            <td>Chittagong Medical College</td>
            <td><span class="blood">O-</span></td>
            <td>Chattogram</td>
            <td>08 Jan 2026</td>
            <td><span class="badge progress">In Progress</span></td>
            <td><button type="button" class="view">View</button></td>
          </tr>
          <tr>
            <td>4</td>
            <td class="pname">Nusrat Jahan</td>
            <td>Rajshahi Medical College</td>
            <td><span class="blood">AB+</span></td>
            <td>Rajshahi</td>
            <td>05 Jan 2026</td>
            <td><span class="badge done">Fulfilled</span></td>
            <td><button type="button" class="view">View</button></td>
          </tr>
          <tr>
            <td>5</td>
            <td class="pname">Imran Hossain</td>
            <td>Sylhet MAG Osmani Medical College</td>
            <td><span class="blood">A-</span></td>
            <td>Sylhet</td>
            <td>02 Jan 2026</td>
            <td><span class="badge pending">Pending</span></td>
            <td><button type="button" class="view">View</button></td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>

</body>
</html>