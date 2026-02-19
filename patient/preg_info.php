<?php
session_start();
$user=$_SESSION['userid'];
include('../shares/db/mydatabase.inc'); // your DB connection file
$sql="select * from tbl_patients where email='$user'";
$tb=getDatas($sql);
$pid=$tb[0][0];

$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $month       = trim($_POST['month']);
    $due_date    = trim($_POST['due_date']);
    $preg_status = trim($_POST['preg_status']);

   
        $sql = "INSERT INTO `tbl_pregnancy`(`patient_id`, `current_month`, `due_date`, `preg_status`) VALUES ('$pid', '$month', '$due_date', '$preg_status')";
     setDatas($sql); // setDatas() from your mydatabase.inc
            $message = "<div class='alert alert-success text-center'>
                            Pregnancy record added successfully!
                        </div>";
       nextpage("view_preginfo.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Pregnancy Record</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
      body {
            background: #f0f4f7 url('../temp/images/loginbg.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
        }
    .form-container{
        max-width: 500px;
        margin: 60px auto;
        background: #ffffffcc;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0,0,0,0.2);
    }
</style>
</head>
<body>
    <?php
     include('preg_top.php');
     ?>

<div class="form-container">
    <h3 class="text-center mb-4">Add Pregnancy Record</h3>

    <?php echo $message; ?>

    <form method="POST" action="">
        <!-- Month Dropdown -->
        <div class="mb-3">
            <label class="form-label">Current Month</label>
            <select name="month" class="form-select" required>
                <option value="">Select Month</option>
                <option value="1st Month">1st Month</option>
                <option value="2nd Month">2nd Month</option>
                <option value="3rd Month">3rd Month</option>
                <option value="4th Month">4th Month</option>
                <option value="5th Month">5th Month</option>
                <option value="6th Month">6th Month</option>
                <option value="7th Month">7th Month</option>
                <option value="8th Month">8th Month</option>
                <option value="9th Month">9th Month</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Due Date</label>
            <input type="date" name="due_date" class="form-control" required>
        </div>

        <!-- Pregnancy Status Dropdown -->
        <div class="mb-3">
            <label class="form-label">Pregnancy Status</label>
            <select name="preg_status" class="form-select" required>
                <option value="">Select Status</option>
                <option value="First Trimester">First Trimester</option>
                <option value="Second Trimester">Second Trimester</option>
                <option value="Third Trimester">Third Trimester</option>
                <option value="Normal Pregnancy">Normal Pregnancy</option>
                <option value="High-Risk Pregnancy">High-Risk Pregnancy</option>
                <option value="Post-Delivery Care">Post-Delivery Care</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success w-100">Save Pregnancy Record</button>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
 