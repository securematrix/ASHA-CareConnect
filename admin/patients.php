<?php 
session_start();
//$user=$_SESSION['userid'];
include_once("../shares/db/mydatabase.inc");?>
<?php
include("top.php")
    ;?>
<head>
<style>
    /* ======== GLOBAL PAGE STYLES ======== */
   body {
    background: #f0f4f7 url('../temp/images/loginbg.jpg') no-repeat center center fixed;
    background-size: cover;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin: 0;
    padding: 0;
    color: #333;
}

/* ======== MAIN PAGE TITLE ======== */
.page-title {
    text-align: center;
    margin-top: 40px;
    color: #2c3e50;
    font-size: 32px;
    font-weight: 700;
}

/* ======== FILTER BOX ======== */
.filter-box {
    background: #ffffff;
    width: 600px;
    margin: 25px auto;
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
    text-align: center;
}

.filter-box form {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
}

.filter-box label {
    font-size: 15px;
    font-weight: 600;
    color: #2c3e50;
}

.filter-box input[type="number"] {
    width: 120px;
    padding: 10px;
    border: 1px solid #cbd6e2;
    border-radius: 8px;
    font-size: 14px;
    outline: none;
    transition: 0.3s ease;
}

.filter-box input[type="number"]:focus {
    border-color: #3498db;
    box-shadow: 0px 0px 6px rgba(52,152,219,0.45);
}

/* ======== FILTER & CLEAR BUTTONS ======== */
.filter-box input[type="submit"] {
    padding: 10px 22px;
    border: none;
    border-radius: 8px;
    font-size: 14px;
    cursor: pointer;
    font-weight: 600;
    color: #fff;
    transition: 0.3s;
}

.filter-box input[value="Filter"] {
    background: #3498db;
}

.filter-box input[value="Filter"]:hover {
    background: #2980b9;
}

.filter-box input[value="Clear"] {
    background: #e74c3c;
}

.filter-box input[value="Clear"]:hover {
    background: #c0392b;
}

/* ======== TABLE STYLING ======== */
table {
    width: 95%;
    margin: 40px auto;
    border-collapse: collapse;
    background: #ffffff;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
}

th, td {
    padding: 12px;
    border: 1px solid #e1e1e1;
    text-align: center;
    font-size: 14px;
}

th {
    background: #3498db;
    color: #fff;
    font-size: 15px;
    font-weight: 600;
}

tr:nth-child(even) {
    background: #f9fbfd;
}

tr:hover {
    background: #eef7ff;
}

/* ======== TABLE IMAGE ======== */
img {
    border-radius: 8px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.2);
}

/* ======== BUTTONS (Actions) ======== */
.bt, .btt {
    padding: 8px 16px;
    border-radius: 6px;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    border: none;
    display: inline-block;
    color: #ffffff;
    transition: 0.25s;
}

.bt {
    background: #2ecc71;
}

.bt:hover {
    background: #27ae60;
}

.btt {
    background: #3498db;
}

.btt:hover {
    background: #2980b9;
}

/* ======== NO DATA MESSAGE ======== */
.no-data {
    text-align: center;
    margin-top: 40px;
    color: #e74c3c;
    font-size: 18px;
    font-weight: 600;
}
</style>
</head>
<body >

	
    
    <?php
    if(isset($_GET['mode']))
    {
        $m=$_GET['mode'];
        //echo $m;
    }
    
// Get filter values
$ward_no = isset($_POST['ward_no']) ? $_POST['ward_no'] : '';

//    $sql="select * from tbl_healthcare where email='$user'";
//    $tb=getDatas($sql);
//    $ward=$tb[0][9];
$sql="select * from tbl_patients where category='$m'"; 
    
if (!empty($ward_no)) {
    $sql .= " AND ward_no = '$ward_no'";
}
 $tbl=getDatas($sql);
       if($tbl==null){
           echo "<div style='position:relative;top:150px;color:black;left:620px;font-size:25px;'>SEARCH RESULT NOT FOUND..</div>";
      }
      else{
          ?>
      
    <div class="viewcontainer">
       <h1 class="page-title"><?php echo $m; ?> Information</h1>

        <br>
         <br>
        <br>
        <br>
<div class="filter-box">
    <form method="post">
        <label>Ward No:</label>
        <input type="number" name="ward_no" value="<?php echo htmlspecialchars($ward_no); ?>">

        

        <input type="submit" value="Filter">
        <input type="submit" value="Clear" onclick="window.location='patients.php?mode=<?php echo $m;?>';return false;">
    </form>
</div>
            <table border="1">
            <tr>
                <th>IMAGE</th>
                <th>NAME</th>
                <th>DOB</th>
                <th>WARD NO</th>
                <th>PLACE</th>
                <th>DISTRICT</th>
                <th>PINCODE</th>
                <th>ADDRESS</th>
                <th>CONTACT</th>
                <th>EMAIL</th>
                <th colspan="3">ACTIONS</th>
                </tr>
            
            
            <?php
          
 for($i=0;$i<count($tbl);$i++)
		{
			
			for($j=0;$j<count($tbl[$i]);$j++)
			{
			
			}
			?>
			
			<tr>
            <td><img src="../uploads/<?php echo $tbl[$i][11];?>" width="100" height="100"></td>
            <td><?php echo $tbl[$i][1];?></td>
            <td><?php echo $tbl[$i][2];?></td>
            <td><?php echo $tbl[$i][3];?></td>
            <td><?php echo $tbl[$i][4];?></td>
            <td><?php echo $tbl[$i][5];?></td>
            <td><?php echo $tbl[$i][6];?></td>
            <td><?php echo $tbl[$i][7];?></td>
            <td><?php echo $tbl[$i][9];?></td>
            <td><?php echo $tbl[$i][10];?></td>
                <?php
                $cat= $tbl[$i][8];
            if($cat=='Pregnant Woman'){
                
                        ?>
                <td>
                    <a href="preg_reminder.php?pid=<?php echo $tbl[$i][0];?>"><button class="bt">REMINDER</button></a>
                    <a href="preg_info.php?pid=<?php echo $tbl[$i][0];?>"><button class="bt">INFO</button></a>
                  
                </td>
                <?php
            }
            else if($cat=='Lactating Mother')
            {
             ?>
                   <td>
                    <a href="lact_reminder.php?pid=<?php echo $tbl[$i][0];?>"><button class="bt">REMINDER</button></a>
                </td>
                <?php
            }
            else if($cat=='Elderly')
               {
             ?>
                   <td>
                    <a href="elder_reminder.php?pid=<?php echo $tbl[$i][0];?>"><button class="bt">REMINDER</button></a>
                </td>
                <?php
            }
            else if($cat=='child'){
                ?>
                   <td>
                    <a href="child_reminder.php?pid=<?php echo $tbl[$i][0];?>"><button class="bt">REMINDER</button></a>
                       <a href="vaccination_record_form.php?pid=<?php echo $tbl[$i][0];?>"><button class="btt">VACCINE</button></a>
                </td>
                <?php
                
            }
            else
            {
                ?>
                  <td>
                    <a href="spl_reminder.php?pid=<?php echo $tbl[$i][0];?>"><button class="bt">REMINDER</button></a>
                </td>
                <?php
            }
                ?>
            </tr>
				 
			
<?php
 	}
      }
    
    
		?>
          </table> 
    </div>
</body>