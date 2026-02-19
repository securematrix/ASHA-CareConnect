<?php
session_start();
if (!isset($_SESSION['userid'])) {
    header("Location: ../common/login.php");
    exit();
}

include("top.php");
include('../shares/db/mydatabase.inc'); // DB connection
date_default_timezone_set('Asia/Calcutta');

//$asha_id = $_SESSION['userid'];
$message = "";

if(isset($_GET['id'])){
    $asha_id=$_GET['id'];
}
// Get health worker id
$sql="SELECT * FROM tbl_healthcare WHERE health_id='$asha_id'";
$tb=getDatas($sql);
//$healthid=$tb[0][0];
$todayDate = date('Y-m-d'); 
/* --------------------------------------------------------
   2️⃣  Filter Conditions
-------------------------------------------------------- */
$where = "WHERE health_id='$asha_id' ";
$filter_date  = isset($_POST['filter_date']) ? trim($_POST['filter_date']) : '';
$filter_month = isset($_POST['filter_month']) ? trim($_POST['filter_month']) : '';

if (!empty($filter_date)) {
    // exact date filter
    $where .= "AND visited_date = '$filter_date' ";
}
if (!empty($filter_month)) {
    // month filter (YYYY-MM)
    $where .= "AND DATE_FORMAT(visited_date,'%Y-%m') = '$filter_month' ";
}

/* --------------------------------------------------------
   3️⃣  Fetch Existing Records
-------------------------------------------------------- */
$sql = "SELECT visit_id, visited_area, visited_date, purpose, note
        FROM tbl_visit
        $where 
        ORDER BY visited_date DESC";
$records = getDatas($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Visited Area Details</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{
    background: #f8f9fa url("../common/image/bg6.jpg") no-repeat center center/cover;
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
.left-col{ border-right: 2px solid #dee2e6; }
.filter-box{
    background:#e9f5ff;
    padding:15px;
    border-radius:8px;
    margin-bottom:20px;
}
</style>
</head>
<body>
<div class="page-container">
    <?php echo $message; ?>
    <div class="row">
   

        <!-- Right Column : View & Update -->
        <div class="col-md-12">
            <h3 class="text-center mb-4">Visited Areas</h3>

            <!-- 🔎 Filter Box -->
            <div class="filter-box">
                <form method="POST" action="">
                    <div class="row g-3 align-items-end">
                        <div class="col-md-5">
                            <label class="form-label">Filter by Date</label>
                            <input type="date" name="filter_date" value="<?php echo htmlspecialchars($filter_date); ?>" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Filter by Month</label>
                            <input type="month" name="filter_month" value="<?php echo htmlspecialchars($filter_month); ?>" class="form-control">
                        </div>
                        <div class="col-md-3 d-flex">
                            <button type="submit" class="btn btn-primary w-100 me-2">Apply</button>
                            <a href="" class="btn btn-secondary w-100">Clear</a>
                        </div>
                    </div>
                </form>
            </div>

            <?php
            if (!$records || count($records) == 0) {
                echo "<div class='alert alert-info text-center'>No visit records found.</div>";
            } else {
                echo "<table class='table table-bordered table-striped align-middle'>
                        <thead class='table-primary'>
                            <tr>
                                <th>ID</th>
                                <th>Area Name</th>
                                <th>Date</th>
                                <th>Purpose</th>
                                <th>Notes</th>
                            </tr>
                        </thead>
                        <tbody>";
                $p = 1;
                for($i=0;$i<count($records);$i++) {
                    $vid    =  $records[$i][0];
                    $area   =  $records[$i][1];
                    $date   = !empty($records[$i][2]) ? date('d-m-Y', strtotime($records[$i][2])) : '';
                    $purpose=  $records[$i][3];
                    $note   =  $records[$i][4];

                    echo "<tr>
                            <td>$p</td>
                            <td>$area</td>
                            <td>$date</td>
                            <td>$purpose</td>
                            <td>$note</td>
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
