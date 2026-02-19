<?php
session_start();
if (!isset($_SESSION['userid'])) {
    header("Location: ../common/login.php");
    exit();
}

include('../shares/db/mydatabase.inc'); // DB connection
date_default_timezone_set('Asia/Calcutta');

$asha_id = $_SESSION['userid'];
$message = "";

// Get health worker id
$sql="SELECT * FROM tbl_healthcare WHERE email='$asha_id'";
$tb=getDatas($sql);
$healthid=$tb[0][0];

/* --------------------------------------------------------
   1️⃣  Add New Visit Record
-------------------------------------------------------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_visit'])) {
    $area_name  = trim($_POST['area_name']);
    $visit_date = trim($_POST['visit_date']);
    $purpose    = trim($_POST['purpose']);
    $notes      = trim($_POST['notes']);

    if ($area_name && $visit_date && $purpose) {
        $sql = "INSERT INTO `tbl_visit`
                (`health_id`, `visited_area`, `purpose`, `note`, `visited_date`)
                VALUES  ('$healthid', '$area_name', '$purpose', '$notes', '$visit_date')";
        if (setDatas($sql)) {
            $message = "<div class='alert alert-success text-center'>Visit details added successfully!</div>";
        } else {
           // $message = "<div class='alert alert-danger text-center'>Error adding visit details.</div>";
        }
    } else {
        $message = "<div class='alert alert-warning text-center'>All required fields must be filled.</div>";
    }
}

/* --------------------------------------------------------
   2️⃣  Filter Conditions
-------------------------------------------------------- */
$where = "WHERE health_id='$healthid' ";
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
    body {
        background: #f8f9fa url('../temp/images/loginbg.jpg') no-repeat center center fixed;
        background-size: cover;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        margin: 0;
        padding: 0;
        min-height: 100vh;
    }

    .page-container {
        max-width: 1300px;
        margin: 40px auto;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.25);
        border: 1px solid rgba(255, 255, 255, 0.3);
    }

    h3 {
        color: #2c3e50;
        font-weight: 700;
        margin-bottom: 25px;
        text-align: center;
        text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
    }

    .left-col {
        border-right: 2px solid #e9ecef;
        padding-right: 30px;
    }

    .filter-box {
        background: linear-gradient(135deg, #e3f2fd, #f0f8ff);
        padding: 20px;
        border-radius: 12px;
        margin-bottom: 25px;
        border: 1px solid rgba(52, 152, 219, 0.2);
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    .form-label {
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 8px;
    }

    .form-control {
        border: 2px solid #e9ecef;
        border-radius: 8px;
        padding: 10px 15px;
        font-size: 0.95rem;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        border-color: #3498db;
        box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
    }

    .btn {
        border-radius: 8px;
        padding: 10px 20px;
        font-weight: 600;
        transition: all 0.3s ease;
        border: none;
    }

    .btn-success {
        background: linear-gradient(135deg, #27ae60, #219653);
        box-shadow: 0 4px 15px rgba(39, 174, 96, 0.3);
    }

    .btn-success:hover {
        background: linear-gradient(135deg, #219653, #27ae60);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(39, 174, 96, 0.4);
    }

    .btn-primary {
        background: linear-gradient(135deg, #3498db, #2980b9);
        box-shadow: 0 4px 15px rgba(52, 152, 219, 0.3);
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #2980b9, #3498db);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(52, 152, 219, 0.4);
    }

    .btn-secondary {
        background: linear-gradient(135deg, #6c757d, #5a6268);
        box-shadow: 0 4px 15px rgba(108, 117, 125, 0.3);
    }

    .btn-secondary:hover {
        background: linear-gradient(135deg, #5a6268, #6c757d);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(108, 117, 125, 0.4);
    }

    table {
        width: 100%;
        border-collapse: collapse;
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
    }

    .table thead {
        background: linear-gradient(135deg, #3498db, #2980b9);
    }

    .table th {
        color: white;
        padding: 16px 12px;
        text-align: center;
        font-weight: 600;
        font-size: 0.9rem;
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
        vertical-align: middle;
    }

    .table tbody tr {
        transition: all 0.3s ease;
    }

    .table tbody tr:hover {
        background-color: #f8f9fa;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .table tbody tr:nth-child(even) {
        background-color: #fafbfc;
    }

    .table tbody tr:nth-child(even):hover {
        background-color: #f1f8ff;
    }

    .alert {
        border-radius: 10px;
        padding: 15px 20px;
        font-weight: 500;
        border: none;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    .alert-success {
        background: linear-gradient(135deg, #d4edda, #c3e6cb);
        color: #155724;
    }

    .alert-warning {
        background: linear-gradient(135deg, #fff3cd, #ffeaa7);
        color: #856404;
    }

    .alert-info {
        background: linear-gradient(135deg, #d1ecf1, #bee5eb);
        color: #0c5460;
    }

    .alert-danger {
        background: linear-gradient(135deg, #f8d7da, #f5c6cb);
        color: #721c24;
    }

    textarea.form-control {
        resize: vertical;
        min-height: 100px;
    }

    @media (max-width: 1200px) {
        .page-container {
            margin: 30px 20px;
            padding: 25px;
        }
        
        .left-col {
            padding-right: 25px;
        }
    }

    @media (max-width: 768px) {
        .page-container {
            margin: 20px 15px;
            padding: 20px;
        }
        
        .left-col {
            border-right: none;
            border-bottom: 2px solid #e9ecef;
            padding-right: 0;
            padding-bottom: 30px;
            margin-bottom: 30px;
        }
        
        .table {
            font-size: 0.85rem;
        }
        
        .table th, .table td {
            padding: 12px 8px;
        }
        
        .filter-box {
            padding: 15px;
        }
    }

    @media (max-width: 480px) {
        .page-container {
            margin: 15px 10px;
            padding: 15px;
        }
        
        h3 {
            font-size: 1.5rem;
        }
        
        .table {
            font-size: 0.8rem;
        }
        
        .table th, .table td {
            padding: 10px 6px;
        }
        
        .btn {
            padding: 8px 16px;
            font-size: 0.9rem;
        }
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .page-container {
        animation: fadeIn 0.6s ease-out;
    }
</style>
</head>
<body>
<? include("../healthcare/top.php"); ?>
<div class="page-container">
    <?php echo $message; ?>
    <div class="row">
        <!-- Left Column : Add Visit -->
        <div class="col-md-4 left-col">
            <h3 class="text-center mb-4">Add Visited Area</h3>
            <form method="POST" action="">
                <input type="hidden" name="add_visit" value="1">

                <div class="mb-3">
                    <label class="form-label">Area / Village Name</label>
                    <input type="text" name="area_name" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Visit Date</label>
                    <input type="date" name="visit_date" class="form-control"
                           value="<?php echo date('Y-m-d'); ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Purpose of Visit</label>
                    <input type="text" name="purpose" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Notes</label>
                    <textarea name="notes" class="form-control" rows="3"></textarea>
                </div>

                <button type="submit" class="btn btn-success w-100">Save Details</button>
            </form>
        </div>

        <!-- Right Column : View & Update -->
        <div class="col-md-8">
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
                                <th>#</th>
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
