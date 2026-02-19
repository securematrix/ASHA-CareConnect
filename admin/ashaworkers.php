<?php
include("top.php"); // header
include("../shares/db/mydatabase.inc"); // DB connection


// Get filter values
$ward_no = isset($_POST['ward_no']) ? $_POST['ward_no'] : '';

$p=0;
// Fetch healthcare employees
$sql="select tbl_healthcare.*,tbl_login.* FROM tbl_healthcare join tbl_login on tbl_healthcare.email=tbl_login.username where tbl_login.status='1'";

if (!empty($ward_no)) {
    $sql .= " AND ward_no = '$ward_no'";
}
        $tbl=getDatas($sql);
            if($tbl==null){
                echo"<h1 style='text-align:center;margin-top:200px; color:red;'>NO VALUES ENTERED</h1>";
            }
            else{
?>

<html>
<head>
    <title>Healthcare Employees</title>
    <style>
       body {
    background: #f0f4f7 url('../temp/images/loginbg.jpg') no-repeat center center fixed;
    background-size: cover;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin: 0;
    padding: 0;
    color: #333;
}
    
    h2 {
        text-align: center;
        margin-top: 30px;
        color: #2c3e50;
        font-size: 28px;
        font-weight: 600;
    }
    
    .filter-box {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        width: 500px;
        margin: 20px auto;
        padding: 20px;
        text-align: center;
    }
    
    .filter-box form {
        display: flex;
        gap: 10px;
        justify-content: center;
        align-items: center;
        flex-wrap: wrap;
    }
    
    .filter-box input[type="number"] {
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 8px;
        font-size: 14px;
    }
    
    .filter-box input[type="submit"] {
        padding: 10px 20px;
        border: none;
        border-radius: 8px;
        background: #3498db;
        color: #fff;
        cursor: pointer;
        font-weight: bold;
        transition: background 0.3s ease;
    }
    
    .filter-box input[type="submit"]:hover {
        background: #2980b9;
    }
    
    table {
        border-collapse: collapse;
        width: 95%;
        margin: 40px auto;
        background: #fff;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        border-radius: 12px;
        overflow: hidden;
    }
    
    th, td {
        padding: 12px;
        border: 1px solid #ddd;
        text-align: center;
    }
    
    th {
        background: #3498db;
        color: #fff;
        font-weight: 600;
    }
    
    tr:nth-child(even) {
        background: #f9f9f9;
    }
    
    a {
        text-decoration: none;
        padding: 8px 16px;
        border-radius: 6px;
        font-weight: 500;
        transition: all 0.3s ease;
        display: inline-block;
    }
    
    .approve {
        background: #2ecc71;
        color: #fff;
    }
    
    .approve:hover {
        background: #27ae60;
        transform: translateY(-1px);
    }
    
    .reject {
        background: #e74c3c;
        color: #fff;
    }
    
    .reject:hover {
        background: #c0392b;
        transform: translateY(-1px);
    }
</style>
</head>
<body>
    <h2>Healthcare Employees</h2>
      <br>
        <br>
<div class="filter-box">
    <form method="post">
        <label>Ward No:</label>
        <input type="number" name="ward_no" value="<?php echo htmlspecialchars($ward_no); ?>">

        

        <input type="submit" value="Filter">
        <input type="submit" value="Clear" onclick="window.location='ashaworkers.php?mode=<?php echo $m;?>';return false;">
    </form>
</div>
    <table>
        <tr>
            <th>ID</th>
            <th>Employee No</th>
            <th>Name</th>
            <th>Email</th>
            <th>Contact No</th>
            <th>Ward No</th>
            <th>Place</th>
           
            <th>Action</th>
        </tr>
        <?php 
         for($i=0;$i<count($tbl);$i++){
                    for($j=0;$j<=count($tbl[$i]);$j++){
                } 
            $emp_email = $tbl[$i][4];

            // Get current status from tbl_login
           $p=$p+1;
        ?>
        <tr>
            
            <td><?php echo $p; ?></td>
            <td><?php echo $tbl[$i][1]; ?></td>
            <td><?php echo $tbl[$i][2]; ?></td>
            <td><?php echo $tbl[$i][4]; ?></td>
            
            <td><?php echo $tbl[$i][5]; ?></td>
               <td><?php echo $tbl[$i][9]; ?></td>
            <td><?php echo $tbl[$i][6]; ?></td>
         
            
           
            <td>
            
                    <a href="visit.php?id=<?php echo $tbl[$i][0];?>" class="approve">VISTS</a>
                
                  
            </td>
        </tr>
        <?php } 
            }
?>
    </table>
</body>
</html>
