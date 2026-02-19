<?php
session_start();
if (!isset($_SESSION['userid'])) {
    header("Location: ../common/login.php");
    exit();
}

include('../shares/db/mydatabase.inc');
date_default_timezone_set('Asia/Calcutta');

$message = "";
$user=$_SESSION['userid'];
$sql="SELECT * FROM tbl_patients WHERE email='$user'";
$tb=getDatas($sql);
$pid=$tb[0][0];
/* --------------------------------------------------------
   1️⃣  Update Child Details
-------------------------------------------------------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_child'])) {
    $child_id         = intval($_POST['child_id']);
    $patient_id       = trim($_POST['patient_id']);
    $name             = trim($_POST['name']);
    $birth_weight     = trim($_POST['birth_weight']);
    $birth_date       = trim($_POST['birth_date']);
    $delivery_type    = trim($_POST['delivery_type']);
    $mother_name      = trim($_POST['mother_name']);
    $father_name      = trim($_POST['father_name']);
    $delivery_hospital= trim($_POST['delivery_hospital']);
    $ward_no          = trim($_POST['ward_no']);

    $sql = "UPDATE tbl_child SET 
                patient_id='$patient_id',
                name='$name',
                birth_weight='$birth_weight',
                birth_date='$birth_date',
                delivery_type='$delivery_type',
                mother_name='$mother_name',
                father_name='$father_name',
                delivery_hospital='$delivery_hospital'               
            WHERE child_id='$child_id'";
    setDatas($sql);
        $message = "<div class='alert alert-success text-center'>Child details updated successfully!</div>";
  
}

/* --------------------------------------------------------
   2️⃣  Fetch all child records
-------------------------------------------------------- */
$sql = "SELECT child_id, patient_id, name, birth_weight, birth_date,
               delivery_type, mother_name, father_name, delivery_hospital, ward_no
        FROM tbl_child where patient_id='$pid'
        ORDER BY child_id DESC";
$children = getDatas($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Child Records</title>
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
    max-width: 1200px;
    margin: 40px auto;
    background: #ffffffcc;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 4px 8px rgba(0,0,0,0.2);
}
h3{ color:#0b5a8d; }
</style>
</head>
<body>
  <?php
  include("mother_top.php");
  ?>
<div class="page-container">
    <h3 class="text-center mb-4">Child Records</h3>
    <?php echo $message; ?>

<?php
if (!$children || count($children) == 0) {
    echo "<div class='alert alert-info text-center'>No child records found.</div>";
} else {
    echo "<table class='table table-bordered table-striped align-middle'>
            <thead class='table-primary'>
                <tr>
                    <th>No</th>
                    <th>Name</th>
                    <th>Birth Date</th>
                    <th>Birth Weight(kg)</th>
                    <th>Delivery Type</th>
                    <th>Hospital</th>
                    <th>Mother</th>
                    <th>Father</th>
                                        <th>Ward No</th>

                    <th>Action</th>
                </tr>
            </thead>
            <tbody>";
    $p = 1;
    foreach ($children as $row) {
        $child_id  = $row[0];
        $patient   = $row[1];
        $wt     = htmlspecialchars($row[3]);
        $name      = htmlspecialchars($row[2]);
        $birthdate = !empty($row[4]) ? date('d-m-Y', strtotime($row[4])) : '';
        $mother    = htmlspecialchars($row[6]);
        $father    = htmlspecialchars($row[7]);
        $hosp   = htmlspecialchars($row[5]);
        $type    = htmlspecialchars($row[8]);
        $ward    = htmlspecialchars($row[9]);

        echo "<tr>
                <td>$p</td>
                <td>$name</td>
                <td>$birthdate</td>
                <td>$wt</td>
               
                <td>$hosp</td>
                 <td>$type</td>
                <td>$mother</td>
                <td>$father</td>
                <td>$ward</td>
                <td>
                  <button class='btn btn-sm btn-outline-primary' data-bs-toggle='modal' data-bs-target='#editModal$child_id'>Edit</button>
                </td>
              </tr>";
        $p++;

        /* -------- Modal Form for Editing -------- */
        ?>
        <div class="modal fade" id="editModal<?php echo $child_id; ?>" tabindex="-1">
          <div class="modal-dialog modal-lg">
            <div class="modal-content">
              <form method="POST" action="">
              <div class="modal-header">
                <h5 class="modal-title">Edit Child #<?php echo $child_id; ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
              </div>
              <div class="modal-body">
                <input type="hidden" name="update_child" value="1">
                <input type="hidden" name="child_id" value="<?php echo $child_id; ?>">

                <div class="row g-3">
                  <div class="col-md-6">
                    <label class="form-label">Patient ID</label>
                    <input type="number" name="patient_id" class="form-control" value="<?php echo $row[1]; ?>" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label">Child Name</label>
                    <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($row[2]); ?>" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label">Birth Weight (kg)</label>
                    <input type="text"  name="birth_weight" class="form-control" value="<?php echo $row[3]; ?>">
                  </div>
                  <div class="col-md-6">
                    <label class="form-label">Birth Date</label>
                    <input type="date" name="birth_date" class="form-control"
                           value="<?php echo $row[4]; ?>" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label">Delivery Type</label>
                    <input type="text" name="delivery_type" class="form-control" value="<?php echo htmlspecialchars($row[5]); ?>">
                  </div>
                  <div class="col-md-6">
                    <label class="form-label">Mother Name</label>
                    <input type="text" name="mother_name" class="form-control" value="<?php echo htmlspecialchars($row[6]); ?>" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label">Father Name</label>
                    <input type="text" name="father_name" class="form-control" value="<?php echo htmlspecialchars($row[7]); ?>" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label">Delivery Hospital</label>
                    <input type="text" name="delivery_hospital" class="form-control" value="<?php echo htmlspecialchars($row[8]); ?>">
                  </div>
                  
                </div>
              </div>
              <div class="modal-footer">
                <button type="submit" class="btn btn-success">Save Changes</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
              </div>
              </form>
            </div>
          </div>
        </div>
        <?php
    }
    echo "</tbody></table>";
}
?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
