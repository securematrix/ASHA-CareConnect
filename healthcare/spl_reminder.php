<?php
session_start();
if (!isset($_SESSION['userid'])) {
    header("Location: ../common/login.php");
    exit();
}
if(isset($_GET['pid'])){
    $patient_id=$_GET['pid'];
    //echo $patient_id;
}
$asha_id = $_SESSION['userid'];
//echo $asha_id;
include('../shares/db/mydatabase.inc'); // DB connection
date_default_timezone_set('Asia/Calcutta');

$message = "";
$sql="select * from tbl_healthcare where email='$asha_id'";
$tb=getDatas($sql);
$healthid=$tb[0][0];
//echo $healthid;
/* --------------------------------------------------------
   1️⃣  Handle: Add New Reminder
-------------------------------------------------------- */
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_reminder'])) {
   // $patient_id   = trim($_POST['patient_id']);
    $rem_type     = trim($_POST['reminder_type']);
    $rem_date     = trim($_POST['reminder_date']);
    $notes        = trim($_POST['notes']);

    if ($rem_type && $rem_date) {
        $sql = "INSERT INTO `tbl_reminder`(`patient_id`,`child_id`, `health_id`, `date`, `type`, `note`) VALUES('$patient_id','0','$healthid','$rem_date','$rem_type','$notes')";
        if (setDatas($sql)) {
            $message = "<div class='alert alert-success text-center'>Reminder added successfully!</div>";
        } else {
           // $message = "<div class='alert alert-danger text-center'></div>";
        }
    }
}

/* --------------------------------------------------------
   2️⃣  Handle: Update Status
-------------------------------------------------------- */
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $reminder_id = intval($_POST['reminder_id']);
    $new_status  = $_POST['new_status'] === 'Completed' ? 'Completed' : 'Pending';
    $sql = "UPDATE tbl_reminder
            SET status='$new_status'
            WHERE reminder_id='$reminder_id' AND health_id='$healthid'";
    setDatas($sql);
}

/* --------------------------------------------------------
   3️⃣  Data for Form & Table
-------------------------------------------------------- */
$patients = getDatas("SELECT patient_id, name FROM tbl_patients ORDER BY name ASC");


?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Pregnancy Reminders</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    background: #f0f4f7 url('../temp/images/loginbg.jpg') no-repeat center center fixed;
    background-size: cover;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin: 0;
    padding: 0;
    color: #333;
}
.page-container{
    max-width: 1200px;
    margin: 40px auto;
    background: #ffffffcc;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 4px 8px rgba(0,0,0,0.2);
}
h3{
    color:#0b5a8d;
}
.left-col{
    border-right: 2px solid #dee2e6;
}
</style>
</head>
<body>
    <?php
    include("top.php");
    ?>

<div class="page-container">
    <?php echo $message; ?>
    <div class="row">
        <!-- Left Portion : Add Reminder -->
        <div class="col-md-4 left-col">
            <h3 class="text-center mb-4">Add Reminder</h3>
            <form method="POST" action="">
                <input type="hidden" name="add_reminder" value="1">
               
                <div class="mb-3">
                    <label class="form-label">Reminder Type</label>
                    <select name="reminder_type" class="form-control" required>
                <option value="Regular Medical Review">Regular Medical Review</option>
<option value="Neurology/Developmental Clinic Visit">Neurology/Developmental Clinic Visit</option>
<option value="Orthopedic Check-up">Orthopedic Check-up</option>
<option value="ENT/Vision Screening">ENT/Vision Screening</option>
<option value="Dental Check-up">Dental Check-up</option>
<option value="Physiotherapy Session">Physiotherapy Session</option>
<option value="Occupational Therapy Session">Occupational Therapy Session</option>
<option value="Speech & Language Therapy">Speech & Language Therapy</option>
<option value="Behavioral Therapy/ABA">Behavioral Therapy/ABA</option>
<option value="Assistive Device Assessment">Assistive Device Assessment</option>
<option value="Nutrition & Feeding Plan">Nutrition & Feeding Plan</option>
<option value="Medication Refill & Adherence">Medication Refill & Adherence</option>
<option value="Vitamin/Supplement Reminder">Vitamin/Supplement Reminder</option>
<option value="Counseling/Psychotherapy Session">Counseling/Psychotherapy Session</option>
<option value="Special Education Review/IEP Meeting">Special Education Review/IEP Meeting</option>
<option value="Parental Support Group Meeting">Parental Support Group Meeting</option>
<option value="Disability Certificate Renewal">Disability Certificate Renewal</option>
<option value="Seizure Monitoring Follow-up">Seizure Monitoring Follow-up</option>
<option value="Home Safety Assessment">Home Safety Assessment</option>
<option value="Emergency Contact Update">Emergency Contact Update</option>

                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Reminder Date</label>
                    <input type="date" name="reminder_date" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Notes</label>
                    <textarea name="notes" class="form-control" rows="3"></textarea>
                </div>

                <button type="submit" class="btn btn-success w-100">Save Reminder</button>
            </form>
        </div>

        <!-- Right Portion : View & Update -->
        <div class="col-md-8">
            <h3 class="text-center mb-4">Existing Reminders</h3>
            <?php
            $sql = "SELECT r.reminder_id, p.name AS patient_name, r.type,
               r.date, r.status, r.note
        FROM tbl_reminder r
        JOIN tbl_patients p ON r.patient_id = p.patient_id
        WHERE r.health_id='$healthid' and r.patient_id='$patient_id'
        ORDER BY r.date ASC";
$records = getDatas($sql);
            if (!$records || count($records) == 0) {
                echo "<div class='alert alert-info text-center'>No reminders found.</div>";
            } else {
                echo "<table class='table table-bordered table-striped align-middle'>
                        <thead class='table-primary'>
                            <tr>
                                <th>#</th>
                                <th>Patient</th>
                                <th>Type</th>
                                <th>Date</th>
                                <th>Notes</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>";
                $p = 1;
               for($i=0;$i<count($records);$i++)
	{
for($j=0;$j<count($records[$i]);$j++)
{
}
       
                    $rid= $records[$i][0];
        $name=$records[$i][1];
        $type=$records[$i][2];
        $note=$records[$i][5];
$date = !empty($records[$i][3]) ? date('d-m-Y', strtotime($records[$i][3])) : '';
                    $st    = $records[$i][4];
                    echo "<tr>
                            <td>$p</td>
                            <td>$name</td>
                            <td>$type</td>
                            <td>$date</td>
                            <td>$note</td>
                            <td><span class='badge ".($st=='Completed'?'bg-success':'bg-warning text-dark')."'>$st</span></td>
                            <td>
                                <form method='POST' class='d-inline'>
                                    <input type='hidden' name='update_status' value='1'>
                                    <input type='hidden' name='reminder_id' value='$rid'>
                                    <select name='new_status' class='form-select form-select-sm d-inline w-auto'>
                                        <option value='Pending' ".($st=='Pending'?'selected':'').">Pending</option>
                                        <option value='Completed' ".($st=='Completed'?'selected':'').">Completed</option>
                                    </select>
                                    <button type='submit' class='btn btn-sm btn-primary mt-1'>Update</button>
                                </form>
                            </td>
                          </tr>";
                    $p++;
                }
                echo "</tbody></table>";
            }
            ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
