<?php
session_start();
$user=$_SESSION['userid'];
if (!isset($_SESSION['userid'])) {
    header("Location: ../common/login.php");
    exit();
}

include('../shares/db/mydatabase.inc');  // DB connection
date_default_timezone_set('Asia/Calcutta');

$message = "";
$sql="SELECT * FROM tbl_patients WHERE email='$user'";
$tb=getDatas($sql);
$pid=$tb[0][0];
/* --------------------------------------------------------
   1️⃣  Handle form submission
-------------------------------------------------------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

   // $patient_id       = trim($_POST['patient_id']);
    $name             = trim($_POST['name']);
    $birth_weight     = trim($_POST['birth_weight']);
    $birth_date       = trim($_POST['birth_date']);
    $delivery_type    = trim($_POST['delivery_type']);
    $mother_name      = trim($_POST['mother_name']);
    $father_name      = trim($_POST['father_name']);
    $delivery_hospital= trim($_POST['delivery_hospital']);
    $ward_no          = trim($_POST['ward_no']);

    if ($name && $birth_date && $mother_name && $father_name) {
        $sql = "INSERT INTO tbl_child
                (patient_id, name, birth_weight, birth_date, delivery_type, mother_name, father_name, delivery_hospital, ward_no)
                VALUES
                ('$pid', '$name', '$birth_weight', '$birth_date', '$delivery_type', '$mother_name', '$father_name', '$delivery_hospital', '$ward_no')";
        setDatas($sql);
            $message = "<div class='alert alert-success text-center'>Child details added successfully!</div>";
       
    } else {
        $message = "<div class='alert alert-warning text-center'>Please fill all required (*) fields.</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Child Details</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
            background: #f0f4f7 url('../temp/images/loginbg.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
        }

.form-container {
    max-width: 750px;
    margin: 40px auto;
    background: rgba(255, 255, 255, 0.95);
    padding: 40px;
    border-radius: 20px;
    box-shadow: 0 20px 40px rgba(0,0,0,0.1);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.form-header {
    text-align: center;
    margin-bottom: 40px;
    color: #2c3e50;
}

.form-header h3 {
    font-size: 2.2rem;
    font-weight: 700;
    margin-bottom: 10px;
    background: linear-gradient(135deg, #3498db, #2c3e50);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.form-header p {
    color: #7f8c8d;
    font-size: 1.1rem;
}

.form-label {
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 8px;
    font-size: 1rem;
}

.form-control, .form-select {
    border: 2px solid #e9ecef;
    border-radius: 12px;
    padding: 12px 15px;
    font-size: 1rem;
    transition: all 0.3s ease;
    background: #fff;
}

.form-control:focus, .form-select:focus {
    border-color: #3498db;
    box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
    outline: none;
}

.form-group {
    margin-bottom: 25px;
}

.btn-submit {
    background: linear-gradient(135deg, #27ae60, #2ecc71);
    border: none;
    border-radius: 12px;
    padding: 15px;
    font-size: 1.1rem;
    font-weight: 600;
    color: white;
    transition: all 0.3s ease;
    margin-top: 10px;
}

.btn-submit:hover {
    background: linear-gradient(135deg, #219653, #27ae60);
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(39, 174, 96, 0.3);
}

.required-field::after {
    content: " *";
    color: #e74c3c;
}

.row {
    margin: 0 -10px;
}

.col-md-6 {
    padding: 0 10px;
}

.alert {
    border-radius: 12px;
    border: none;
    padding: 15px 20px;
    margin-bottom: 25px;
}

@media (max-width: 768px) {
    .form-container {
        margin: 20px;
        padding: 25px;
    }
    
    .form-header h3 {
        font-size: 1.8rem;
    }
}
</style>
</head>
<body>
    <?php include("mother_top.php"); ?>

<div class="form-container">
    <div class="form-header">
        <h3>Add Child Details</h3>
        <p>Enter your child's information for comprehensive healthcare tracking</p>
    </div>

    <?php if(isset($message)) echo $message; ?>

    <form method="POST" action="">
        <div class="row">
            <!-- Child Name -->
            <div class="col-md-12">
                <div class="form-group">
                    <label class="form-label required-field">Child Name</label>
                    <input type="text" name="name" class="form-control" placeholder="Enter child's full name" required>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Birth Weight -->
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">Birth Weight</label>
                    <select name="birth_weight" class="form-select">
                        <option value="">Select weight</option>
                        <?php for($i = 1.0; $i <= 6.0; $i += 0.1): ?>
                            <option value="<?php echo number_format($i, 1); ?>"><?php echo number_format($i, 1); ?> kg</option>
                        <?php endfor; ?>
                    </select>
                </div>
            </div>

            <!-- Birth Date -->
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label required-field">Birth Date</label>
                    <input type="date" name="birth_date" class="form-control" required>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Delivery Type -->
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">Delivery Type</label>
                    <select name="delivery_type" class="form-select">
                        <option value="">Select delivery type</option>
                        <option value="Normal Vaginal Delivery">Normal Vaginal Delivery</option>
                        <option value="Assisted Vaginal Delivery">Assisted Vaginal Delivery (vacuum or forceps)</option>
                        <option value="C-section">C-section (Cesarean birth)</option>
                        <option value="VBAC">VBAC (vaginal birth after cesarean)</option>
                    </select>
                </div>
            </div>

            <!-- Ward No -->
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">Ward No</label>
                    <input type="number" name="ward_no" class="form-control" placeholder="Enter ward number">
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Mother Name -->
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label required-field">Mother Name</label>
                    <input type="text" name="mother_name" class="form-control" placeholder="Enter mother's name" required>
                </div>
            </div>

            <!-- Father Name -->
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label required-field">Father Name</label>
                    <input type="text" name="father_name" class="form-control" placeholder="Enter father's name" required>
                </div>
            </div>
        </div>

        <!-- Delivery Hospital -->
        <div class="form-group">
            <label class="form-label">Delivery Hospital</label>
            <input type="text" name="delivery_hospital" class="form-control" placeholder="Enter hospital name">
        </div>

        <button type="submit" class="btn btn-submit w-100">
            Save Child Details
        </button>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>