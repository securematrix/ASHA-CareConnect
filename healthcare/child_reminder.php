<?php
session_start();
if (!isset($_SESSION['userid'])) {
    header("Location: ../common/login.php");
    exit();
}

if(isset($_GET['cid'])){
    $child_id=$_GET['cid'];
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
       $sql = "INSERT INTO `tbl_reminder`(`patient_id`,`child_id`, `health_id`, `date`, `type`, `note`) VALUES('$patient_id','$child_id','$healthid','$rem_date','$rem_type','$notes')";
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

.page-container {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    border-radius: 15px;
    width: 95%;
    max-width: 1300px;
    margin: 40px auto;
    padding: 25px 30px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    border: 1px solid rgba(255, 255, 255, 0.3);
    animation: fadeIn 0.6s ease-out;
}

h3 {
    text-align: center;
    color: #2c3e50;
    font-size: 1.8rem;
    font-weight: 600;
    margin: 0 0 25px 0;
    padding: 0;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
}

.left-col {
    border-right: 2px solid #dee2e6;
    padding-right: 30px;
}

.form-control {
    border: 1.5px solid #bdc3c7;
    border-radius: 8px;
    padding: 12px 15px;
    font-size: 0.95rem;
    transition: all 0.3s ease;
    background: rgba(255, 255, 255, 0.9);
}

.form-control:focus {
    border-color: #3498db;
    box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
    background: white;
}

.form-label {
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 8px;
    font-size: 0.95rem;
}

.btn-success {
    background: linear-gradient(135deg, #27ae60, #219653);
    border: none;
    padding: 12px 25px;
    border-radius: 8px;
    font-weight: 600;
    font-size: 1rem;
    transition: all 0.3s ease;
    box-shadow: 0 2px 8px rgba(39, 174, 96, 0.3);
}

.btn-success:hover {
    background: linear-gradient(135deg, #219653, #27ae60);
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(39, 174, 96, 0.4);
}

.btn-primary {
    background: linear-gradient(135deg, #3498db, #2980b9);
    border: none;
    padding: 8px 16px;
    border-radius: 6px;
    font-weight: 600;
    font-size: 0.85rem;
    transition: all 0.3s ease;
    box-shadow: 0 2px 6px rgba(52, 152, 219, 0.3);
}

.btn-primary:hover {
    background: linear-gradient(135deg, #2980b9, #3498db);
    transform: translateY(-1px);
    box-shadow: 0 3px 10px rgba(52, 152, 219, 0.4);
}

.table {
    width: 100%;
    border-collapse: collapse;
    margin: 0;
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.table th {
    background: linear-gradient(135deg, #3498db, #2980b9);
    color: white;
    padding: 16px 12px;
    text-align: center;
    font-weight: 600;
    font-size: 0.95rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border: none;
}

.table td {
    padding: 14px 12px;
    text-align: center;
    color: #2c3e50;
    border-bottom: 1px solid #ecf0f1;
    background: white;
    font-size: 0.9rem;
}

.table tbody tr {
    transition: all 0.3s ease;
}

.table tbody tr:hover {
    background-color: #f8f9fa;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.table tbody tr:nth-child(even) {
    background-color: #fafbfc;
}

.table tbody tr:nth-child(even):hover {
    background-color: #f1f8ff;
}

.badge {
    padding: 6px 12px;
    border-radius: 20px;
    font-weight: 600;
    font-size: 0.8rem;
}

.bg-success {
    background: linear-gradient(135deg, #27ae60, #219653) !important;
}

.bg-warning {
    background: linear-gradient(135deg, #f39c12, #e67e22) !important;
    color: white !important;
}

.alert {
    border-radius: 10px;
    padding: 15px 20px;
    font-weight: 500;
    border: none;
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
}

.alert-success {
    background: linear-gradient(135deg, #d4edda, #c3e6cb);
    color: #155724;
    border-left: 4px solid #27ae60;
}

.alert-info {
    background: linear-gradient(135deg, #d1ecf1, #bee5eb);
    color: #0c5460;
    border-left: 4px solid #3498db;
}

.alert-danger {
    background: linear-gradient(135deg, #f8d7da, #f1b0b7);
    color: #721c24;
    border-left: 4px solid #e74c3c;
}

.form-select {
    border: 1.5px solid #bdc3c7;
    border-radius: 8px;
    padding: 8px 12px;
    font-size: 0.9rem;
    transition: all 0.3s ease;
    background: rgba(255, 255, 255, 0.9);
}

.form-select:focus {
    border-color: #3498db;
    box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

@media (max-width: 1200px) {
    .page-container {
        width: 90%;
        margin: 30px auto;
        padding: 20px;
    }
    
    .table {
        font-size: 0.85rem;
    }
}

@media (max-width: 768px) {
    h3 {
        font-size: 1.5rem;
        margin: 0 0 20px 0;
    }
    
    .left-col {
        border-right: none;
        border-bottom: 2px solid #dee2e6;
        padding-right: 0;
        padding-bottom: 30px;
        margin-bottom: 30px;
    }
    
    .table th, .table td {
        padding: 12px 8px;
        font-size: 0.8rem;
    }
    
    .btn-primary, .btn-success {
        padding: 10px 20px;
        font-size: 0.9rem;
    }
    
    .page-container {
        margin: 20px auto;
        padding: 15px;
    }
}

@media (max-width: 480px) {
    .page-container {
        margin: 15px auto;
        padding: 12px;
    }
    
    h3 {
        font-size: 1.3rem;
    }
    
    .table {
        font-size: 0.75rem;
    }
    
    .table th, .table td {
        padding: 10px 6px;
    }
    
    .form-control, .form-select {
        padding: 10px 12px;
        font-size: 0.85rem;
    }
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
                      <option value="">---Select---</option>
                      <option value="BCG Vaccine">BCG Vaccine</option>
<option value="OPV Birth Dose">OPV Birth Dose</option>
<option value="Hepatitis B Birth Dose">Hepatitis B Birth Dose</option>
<option value="Pentavalent/DPT 6 Weeks">Pentavalent/DPT 6 Weeks</option>
<option value="Rotavirus Vaccine">Rotavirus Vaccine</option>
<option value="PCV Vaccine">PCV Vaccine</option>
<option value="Measles/MR 1st Dose">Measles/MR 1st Dose</option>
<option value="Vitamin A Supplement">Vitamin A Supplement</option>
<option value="DPT/OPV Booster">DPT/OPV Booster</option>
<option value="Typhoid Conjugate Vaccine">Typhoid Conjugate Vaccine</option>
<option value="Monthly Growth Monitoring">Monthly Growth Monitoring</option>
<option value="Developmental Milestone Check">Developmental Milestone Check</option>
<option value="Dental Check-up">Dental Check-up</option>
<option value="Complementary Feeding Counseling">Complementary Feeding Counseling</option>
<option value="Iron & Folic Acid Supplement">Iron & Folic Acid Supplement</option>
<option value="Deworming Tablet">Deworming Tablet</option>
<option value="Diarrhea/ORS Follow-up">Diarrhea/ORS Follow-up</option>
<option value="Respiratory Illness Check">Respiratory Illness Check</option>
<option value="Injury Prevention Counseling">Injury Prevention Counseling</option>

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
            $sql = "SELECT r.reminder_id, p.name AS child_name, r.type,
               r.date, r.status, r.note
        FROM tbl_reminder r
        JOIN tbl_child p ON r.child_id = p.child_id
        WHERE r.health_id='$healthid' and r.child_id='$child_id'
        ORDER BY r.date ASC";
$records = getDatas($sql);
            if (!$records || count($records) == 0) {
                echo "<div class='alert alert-info text-center'>No reminders found.</div>";
            } else {
                echo "<table class='table table-bordered table-striped align-middle'>
                        <thead class='table-primary'>
                            <tr>
                                <th>SI no</th>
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
