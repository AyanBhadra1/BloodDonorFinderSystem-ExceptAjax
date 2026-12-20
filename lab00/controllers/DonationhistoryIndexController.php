<?php
require_once __DIR__ . '/../models/DonationRecord.php';

$records = getAllDonationRecords();

require '../views/donationhistory.php';
?>