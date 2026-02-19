<?php
session_start();
if (!isset($_SESSION['userid'])) {
    header("Location: ../common/login.php");
    exit();
}
include('../shares/db/mydatabase.inc');  // DB connection
date_default_timezone_set('Asia/Calcutta');

$user_email = $_SESSION['userid'];
$message = "";

/* --------------------------------------------------------
   1️⃣  Find current patient id from email
-------------------------------------------------------- */
$sql  = "SELECT patient_id FROM tbl_patients WHERE email='$user_email'";
$data = getDatas($sql);
if (!$data || count($data) == 0) {
    die("<div class='alert alert-danger text-center mt-4'>Patient profile not found.</div>");
}
$patient_id = $data[0][0];

$sql="select child_id from tbl_child where patient_id='$patient_id'";
$tb=getDatas($sql);
$cid=$tb[0][0];

/* --------------------------------------------------------
   2️⃣  Optional: mark a reminder as completed
-------------------------------------------------------- */
if (isset($_GET['done_id'])) {
    $rid = intval($_GET['done_id']);
    setDatas("UPDATE tbl_reminder SET status='completed'
              WHERE reminder_id='$rid' AND patient_id='$patient_id'");
    $message = "<div class='alert alert-success text-center'>Reminder marked as completed.</div>";
}

/* --------------------------------------------------------
   3️⃣  Fetch reminders for this patient
-------------------------------------------------------- */

if ($cid != 0) {
    $sql = "SELECT reminder_id, type, note, date, status
            FROM tbl_reminder
            WHERE patient_id='$patient_id' AND child_id='$cid'
            ORDER BY date DESC";
    $records = getDatas($sql);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Reminders</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
            background: #f0f4f7 url('../temp/images/loginbg.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
        }
.page-container{
    max-width: 1000px;
    margin: 40px auto;
    background: #ffffffcc;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 4px 8px rgba(0,0,0,0.2);
}
h3{ color:#0b5a8d; }
.badge-status{
    font-size: 0.8rem;
}
</style>
</head>
<body>
    <?php
    
include("mother_top.php");
?>
<div class="page-container">
    <h3 class="text-center mb-4">Child Reminders</h3>
    <?php echo $message; ?>

    <?php
    if (!$records || count($records) == 0) {
        echo "<div class='alert alert-info text-center'>No reminders found for your profile.</div>";
    } else {
        echo "<table class='table table-bordered table-striped align-middle'>
                <thead class='table-primary'>
                    <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Details</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>";
        $p = 1;
        foreach ($records as $row) {
            $rid    = $row[0];
            $title  = htmlspecialchars($row[1]);
            $detail = htmlspecialchars($row[2]);
            $date   = !empty($row[3]) ? date('d-m-Y', strtotime($row[3])) : '';
            $status = strtolower($row[4]);

            $badge  = ($status === 'completed')
                        ? "<span class='badge bg-success badge-status'>Completed</span>"
                        : "<span class='badge bg-warning text-dark badge-status'>Pending</span>";

            $action = ($status === 'completed')
                        ? "<span class='text-muted'>—</span>"
                        : "<a href='?done_id=$rid' class='btn btn-sm btn-outline-success'>Mark Done</a>";

            echo "<tr>
                    <td>$p</td>
                    <td>$title</td>
                    <td>$detail</td>
                    <td>$date</td>
                    <td>$badge</td>
                    <td>$action</td>
                  </tr>";
            $p++;
        }
        echo "</tbody></table>";
    }
    ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
