<?php
session_start();
$user=$_SESSION['userid'];
include_once("../shares/db/mydatabase.inc");
$sql="select category from tbl_patients where email='$user'";
$tb=getDatas($sql);
$type=$tb[0][0];
if($type=='Pregnant Woman'){
    include("preg_top.php");
}
else if($type=='Lactating Mother')
{
    include("mother_top.php");
    
}else if($type=='Elderly'){
    
  include("elder_top.php");  
    
}
else
{
    include("disable_top.php");
}

?>


<head>
    <style>
      body {
            background: #f0f4f7 url('../temp/images/loginbg.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
        }
    .card {
        max-width: 650px;
        background-color: rgba(255, 255, 255, 0.95);
        margin: 40px auto;
        border-radius: 15px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
        padding: 30px;
        text-align: center;
    }

    .img1 {
        width: 160px;
        height: 160px;
        border-radius: 50%;
        object-fit: cover;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
        margin-bottom: 20px;
    }

    table {
        width: 100%;
        margin-top: 10px;
        border-collapse: collapse;
    }

    td {
        padding: 10px;
        text-align: left;
        font-size: 16px;
        color: #333;
    }

    label {
        font-weight: bold;
        color: #1abc9c;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    b {
        color: #2c3e50;
        font-weight: 600;
        text-transform: capitalize;
    }

    .aa {
        display: inline-block;
        margin-top: 25px;
        padding: 12px 20px;
        background-color: #1abc9c;
        color: white;
        border-radius: 8px;
        text-decoration: none;
        font-weight: bold;
        font-size: 16px;
        transition: background-color 0.3s ease;
    }

    .aa:hover {
        background-color: #16a085;
    }

    .page-header {
        text-align: center;
        padding: 50px 20px 20px;
        color: white;
        background-color: rgba(0, 0, 0, 0.5);
    }

    .page-header h4 {
        font-size: 36px;
        margin-bottom: 10px;
        text-shadow: 2px 2px 4px #000;
    }

    .breadcrumb a {
        color: white;
        text-decoration: underline;
    }

    .breadcrumb {
        font-size: 16px;
        color: white;
    }
</style>

 </head>
<body>

<?php
$sql="select * from tbl_patients where email='$user'";
$tbl=getDatas($sql);
$name=$tbl[0][1];
//$gen=$tbl[0][3];
$add=$tbl[0][7];	
$cat=$tbl[0][8];	
$ward=$tbl[0][3];	
$dob=$tbl[0][2];
$city=$tbl[0][4];

$dis=$tbl[0][5];
$pin=$tbl[0][6];

$email=$tbl[0][10];
$mob=$tbl[0][9];
$img=$tbl[0][11];


?><div class="card">
    <img src="../uploads/<?php echo $img;?>" class="img1" alt="Doctor Image">
    <table>
        <tr><td><label>Name:</label></td><td><b><?php echo $name;?></b></td></tr>
        <tr><td><label>Dob:</label></td><td><b><?php echo $dob;?></b></td></tr>
<!--        <tr><td><label>Gender:</label></td><td><b><?php echo $gen;?></b></td></tr>-->
        <tr><td><label>City:</label></td><td><b><?php echo $city;?></b></td></tr>
        <tr><td><label>District:</label></td><td><b><?php echo $dis;?></b></td></tr>
        <tr><td><label>Pincode:</label></td><td><b><?php echo $pin;?></b></td></tr>
      <tr><td><label>Address:</label></td><td><b><?php echo $add;?></b></td></tr>

        <tr><td><label>Mobile No:</label></td><td><b><?php echo $mob;?></b></td></tr>
        <tr><td><label>Email:</label></td><td><b><?php echo $email;?></b></td></tr>
        <tr><td><label>Category:</label></td><td><b><?php echo $cat;?></b></td></tr>
        <tr><td><label>Ward - No:</label></td><td><b><?php echo $ward;?></b></td></tr>
    </table>
    <a class="aa" href="edit_profile.php"><b>Edit Profile</b></a>
</div>
