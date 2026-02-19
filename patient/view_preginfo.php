<?php
session_start();
if (!isset($_SESSION['userid'])) {
    header("Location: ../common/login.php");
    exit();
}

$user = $_SESSION['userid'];
include('../shares/db/mydatabase.inc'); // DB connection
               

// Handle deletion request
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    $del_sql = "DELETE FROM tbl_pregnancy WHERE preg_id='$delete_id'";
    if (setDatas($del_sql)) {
        echo "<div class='alert alert-success text-center'>Record deleted successfully.</div>";
    } 
}
// Fetch patient id for the logged-in user
$sql = "SELECT patient_id FROM tbl_patients WHERE email='$user'"; // ensure correct table name
$tb  = getDatas($sql);

if (!$tb || count($tb) == 0) {
    die("<p style='color:red;text-align:center;'>No patient record found for this account.</p>");
}

$pid = $tb[0][0];

// Fetch pregnancy records for that patient

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Pregnancy Details</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body {
            background: #f0f4f7 url('../temp/images/loginbg.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
        }
    .table-container{
        max-width: 900px;
        margin: 50px auto;
        background: #ffffffcc;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0,0,0,0.2);
    }
    h3{
        text-align: center;
        margin-bottom: 20px;
        color: #0b5a8d;
    }
</style>
</head>
<body>
    <?php
    include('preg_top.php');   
    ?>
<?php
    
   $sql = "SELECT current_month, due_date, preg_status,preg_id
        FROM tbl_pregnancy
        WHERE patient_id='$pid'
        ORDER BY due_date ASC";
$tbl= getDatas($sql);
if($tbl==null)
{
echo "<div style='position:relative;top:250px;color:black;left:720px;font-size:20px;'>RECORDS NOT UPDATED.........</div>";
}
else
{
	?>

    
<div class="table-container">
    <h3>My Pregnancy Records</h3>

        <table class='table table-bordered table-striped'>
                <thead class='table-primary'>
                    <tr>
                        <th>ID</th>
                        <th>Current Month</th>
                        <th>Due Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                   
       <?php
		for($i=0;$i<count($tbl);$i++)
	{
for($j=0;$j<count($tbl[$i]);$j++)
{
}
      
	?>
            
            <tr>
                    <td></td>
                    <td><?php echo $tbl[$i][0];?></td>
                    <td><?php echo $tbl[$i][1];?></td>
                    <td><?php echo $tbl[$i][2];?></td>
                 <td>
                    <a href="?delete_id=<?php echo $tbl[$i][3]; ?>"
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Are you sure you want to delete this record?');">
                       Delete
                    </a>
                </td>
                  </tr>
          
        
 <?php
        
    }
}
    
    ?>
                    </tbody></table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
