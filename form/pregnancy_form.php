<?php
session_start();
$user=$_SESSION['userid'];

include('../shares/db/mydatabase.inc'); // your DB connection file
$sql="select * from tbl_patient where email='$user";
$tb=getDatas($sql);
$pid=$tb[0][0];

$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $month       = trim($_POST['month']);
    $due_date    = trim($_POST['due_date']);
    $preg_status = trim($_POST['preg_status']);

    // Simple validation
    if ($patient_id > 0) {
        $sql = "INSERT INTO tbl_pregnancy (patient_id, current_month, due_date, preg_status)
                VALUES ('$pid', '$month', '$due_date', '$preg_status')";
        if (setDatas($sql)) { // setDatas() from your mydatabase.inc
            $message = "<div class='alert alert-success text-center'>
                            Pregnancy record added successfully!
                        </div>";
        } else {
            $message = "<div class='alert alert-danger text-center'>
                            Error inserting pregnancy record!
                        </div>";
        }
    } else {
        $message = "<div class='alert alert-warning text-center'>
                        Invalid patient ID.
                    </div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Pregnancy Record</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body{
        background: #f8f9fa url("../common/image/bg6.jpg") no-repeat center center/cover;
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

<div class="form-container">
    <h3 class="text-center mb-4">Add Pregnancy Record</h3>

    <?php echo $message; ?>

    <form method="POST" action="">
        <div class="mb-3">
            <label class="form-label">Current Month</label>
            <input type="text" name="month" class="form-control" placeholder="e.g. 5th month" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Due Date</label>
            <input type="date" name="due_date" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Pregnancy Status</label>
            <input type="text" name="preg_status" class="form-control" maxlength="100"
                   placeholder="Ongoing / High Risk / etc." required>
        </div>

        <button type="submit" class="btn btn-success w-100">Save Pregnancy Record</button>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
