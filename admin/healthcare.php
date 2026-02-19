<?php
include("top.php"); // header
include("../shares/db/mydatabase.inc"); // DB connection

// Handle status change
if (isset($_GET['action']) && isset($_GET['id'])) {
    $email  = $_GET['id'];       // email used as login username
    $action = $_GET['action'];   // approve or reject

    if ($action == 'approve') {
        $status = '1'; // active
    } else {
        $status = '0'; // inactive / rejected
    }

    // Update tbl_login
    $updateLogin = "UPDATE tbl_login SET status='$status' WHERE username='$email'";
   setDatas($updateLogin);

    echo "<script>alert('Status updated successfully');</script>";
    echo "<script>window.location.href='app_healthcare.php';</script>"; // reload page
    exit();
}

// Fetch healthcare employees
$sql="select tbl_healthcare.*,tbl_login.* FROM tbl_healthcare join tbl_login on tbl_healthcare.email=tbl_login.username where tbl_login.status='0'";
        $tbl=getDatas($sql);
            if($tbl==null){
                echo"<h1 style='text-align:center;margin-top:200px; color:black;'>NO VALUES ENTERED</h1>";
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
        font-size: 2.2rem;
        font-weight: 600;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
    }

    table {
        border-collapse: collapse;
        width: 95%;
        margin: 40px auto;
        background: #fff;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        border-radius: 15px;
        overflow: hidden;
        animation: fadeIn 0.6s ease-out;
    }

    th, td {
        padding: 16px 12px;
        text-align: center;
        border: 1px solid #ecf0f1;
        transition: all 0.3s ease;
    }

    th {
        background: linear-gradient(135deg, #3498db, #2980b9);
        color: #fff;
        font-weight: 600;
        font-size: 0.95rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border: none;
    }

    td {
        color: #2c3e50;
        font-size: 0.9rem;
        background: white;
    }

    tr:nth-child(even) {
        background: #fafbfc;
    }

    tr:hover {
        background-color: #f8f9fa;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    tr:nth-child(even):hover {
        background-color: #f1f8ff;
    }

    a {
        text-decoration: none;
        padding: 10px 20px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.85rem;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-block;
        text-align: center;
        min-width: 100px;
        border: none;
    }

    .approve {
        background: linear-gradient(135deg, #27ae60, #219653);
        color: #fff;
        box-shadow: 0 2px 8px rgba(39, 174, 96, 0.3);
    }

    .approve:hover {
        background: linear-gradient(135deg, #219653, #27ae60);
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(39, 174, 96, 0.4);
        color: #fff;
    }

    .reject {
        background: linear-gradient(135deg, #e74c3c, #c0392b);
        color: #fff;
        box-shadow: 0 2px 8px rgba(231, 76, 60, 0.3);
    }

    .reject:hover {
        background: linear-gradient(135deg, #c0392b, #e74c3c);
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(231, 76, 60, 0.4);
        color: #fff;
    }

    @keyframes fadeIn {
        from { 
            opacity: 0; 
            transform: translateY(20px); 
        }
        to { 
            opacity: 1; 
            transform: translateY(0); 
        }
    }

    @media (max-width: 1200px) {
        table {
            width: 90%;
            margin: 30px auto;
        }
        
        th, td {
            font-size: 0.85rem;
        }
    }

    @media (max-width: 768px) {
        h2 {
            font-size: 1.8rem;
            margin: 20px 0;
        }
        
        th, td {
            padding: 12px 8px;
            font-size: 0.8rem;
        }
        
        a {
            padding: 8px 16px;
            font-size: 0.8rem;
            min-width: 90px;
        }
        
        table {
            margin: 20px auto;
        }
    }

    @media (max-width: 480px) {
        table {
            margin: 15px auto;
        }
        
        h2 {
            font-size: 1.6rem;
        }
        
        th, td {
            padding: 10px 6px;
            font-size: 0.75rem;
        }
    }
</style>
</head>
<body>
    <h2>New Healthcare Employees</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Employee No</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Place/Area</th>
            <th>District</th>
            <th>Experience<br>(in years)</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
        <?php 
         for($i=0;$i<count($tbl);$i++){
                    for($j=0;$j<=count($tbl[$i]);$j++){
                } 
            $emp_email = $tbl[$i][4];

            // Get current status from tbl_login
           
        ?>
        <tr>
            <td><?php echo $tbl[$i][0]; ?></td>
            <td><?php echo $tbl[$i][1]; ?></td>
            <td><?php echo $tbl[$i][2]; ?></td>
            <td><?php echo $tbl[$i][4]; ?></td>
            <td><?php echo $tbl[$i][5]; ?></td>
            <td><?php echo $tbl[$i][6]; ?></td>
            <td><?php echo $tbl[$i][7]; ?></td>
            <td><?php echo $tbl[$i][8]; ?></td>
            
            <td>
                <?php 
                if ($tbl[$i][7] == 1) {
                    echo "<span style='color:green;font-weight:bold;'>Approved</span>";
                } else {
                    echo "<span style='color:orange;font-weight:bold;'>Pending</span>";
                }
                ?>
            </td>
            <td>
                <?php if($status == 0){ ?>
                    <a href="?action=approve&id=<?php echo $tbl[$i][4];?>" class="approve">Approve</a>
                <?php } else { ?>
                    <a href="?action=reject&id=<?php echo $tbl[$i][4]; ?>" class="reject">Reject</a>
                <?php } ?>
            </td>
        </tr>
        <?php } 
            }
?>
    </table>
</body>
</html>
