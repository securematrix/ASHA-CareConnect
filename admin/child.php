<?php
session_start();
include("top.php"); 
include("../shares/db/mydatabase.inc"); 

// Get filter values
$ward_no = isset($_POST['ward_no']) ? $_POST['ward_no'] : '';
$birth_year = isset($_POST['birth_year']) ? $_POST['birth_year'] : '';

// Base query
$sql = "SELECT * FROM tbl_child WHERE 1";

// Apply filters
if (!empty($ward_no)) {
    $sql .= " AND ward_no = '$ward_no'";
}
if (!empty($birth_year)) {
    $sql .= " AND YEAR(birth_date) = '$birth_year'";
}

$tbl = getDatas($sql);
?>
<html>
<head>
    <title>Child Records</title>
    <style>
       body {
    background: #f0f4f7 url('../temp/images/loginbg.jpg') no-repeat center center fixed;
    background-size: cover;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin: 0;
    padding: 0;
    color: #333;
}
    h3 {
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
        width: 600px;
        margin: 20px auto;
        padding: 25px;
        text-align: center;
    }
    
    .filter-box form {
        display: flex;
        gap: 15px;
        justify-content: center;
        align-items: center;
        flex-wrap: wrap;
    }
    
    .filter-box label {
        font-weight: 600;
        color: #2c3e50;
    }
    
    .filter-box input[type="number"] {
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 8px;
        font-size: 14px;
        width: 120px;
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
    
    .filter-box input[type="submit"][value="Clear"] {
        background: #e74c3c;
    }
    
    .filter-box input[type="submit"][value="Clear"]:hover {
        background: #c0392b;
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
    
    tr:hover {
        background-color: #f0f8ff;
    }
</style>
</head>
<body>
    <br><br><br>
<center><h3>CHILD INFORMATION</h3></center>
    <br>
<div class="filter-box">
    <form method="post">
        <label>Ward No:</label>
        <input type="number" name="ward_no" value="<?php echo htmlspecialchars($ward_no); ?>">

        <label>Birth Year:</label>
        <input type="number" name="birth_year" value="<?php echo htmlspecialchars($birth_year); ?>">

        <input type="submit" value="Filter">
        <input type="submit" value="Clear" onclick="window.location='child.php';return false;">
    </form>
</div>
<table>
    <tr>
        <th>Child ID</th>
        <th>Name</th>
        <th>Birth Weight</th>
        <th>Birth Date</th>
        <th>Delivery Type</th>
        <th>Mother Name</th>
        <th>Father Name</th>
        <th>Delivery Hospital</th>
        <th>Ward No</th>
    </tr>
    <?php
     for($i=0;$i<count($tbl);$i++){
                    for($j=0;$j<=count($tbl[$i]);$j++){
                } 
            echo "<tr>";
            echo "<td>".$tbl[$i][0]."</td>";
            echo "<td>".$tbl[$i][2]."</td>";
            echo "<td>".$tbl[$i][3]."</td>";
            echo "<td>".$tbl[$i][4]."</td>";
            echo "<td>".$tbl[$i][5]."</td>";
            echo "<td>".$tbl[$i][6]."</td>";
            echo "<td>".$tbl[$i][7]."</td>";
            echo "<td>".$tbl[$i][8]."</td>";
            echo "<td>".$tbl[$i][9]."</td>";
            echo "</tr>";
        }
     
    ?>
</table>
</body>
</html>
