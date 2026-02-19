<?php 
session_start();
$user=$_SESSION['userid'];
include_once("../shares/db/mydatabase.inc");?>
<?php
include("top.php")
    ;?>
<head>
    <style>
    body {
        background-image: url('../temp/images/loginbg.jpg');
        background-repeat: no-repeat;
        background-size: cover;
        background-attachment: fixed;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        margin: 0;
        padding: 0;
        min-height: 100vh;
    }

    .viewcontainer {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: 15px;
        width: 95%;
        max-width: 1400px;
        margin: 40px auto;
        padding: 25px 30px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        border: 1px solid rgba(255, 255, 255, 0.3);
    }

    h1 {
        text-align: center;
        color: #2c3e50;
        font-size: 2.2rem;
        font-weight: 600;
        margin: 0 0 25px 0;
        padding: 0;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin: 0;
        background: white;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    th {
        background: linear-gradient(135deg, #3498db, #2980b9);
        color: white;
        padding: 16px 8px;
        text-align: center;
        font-weight: 600;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border: none;
    }

    td {
        padding: 12px 8px;
        text-align: center;
        color: #2c3e50;
        border-bottom: 1px solid #ecf0f1;
        background: white;
        font-size: 0.85rem;
        vertical-align: middle;
    }

    tbody tr {
        transition: all 0.3s ease;
    }

    tbody tr:hover {
        background-color: #f8f9fa;
        transform: translateY(-1px);
    }

    tbody tr:nth-child(even) {
        background-color: #fafbfc;
    }

    tbody tr:nth-child(even):hover {
        background-color: #f1f8ff;
    }

    .bt {
        background: linear-gradient(135deg, #27ae60, #219653);
        color: white;
        border: none;
        padding: 8px 12px;
        border-radius: 6px;
        font-weight: 600;
        font-size: 0.8rem;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
        text-align: center;
        min-width: 90px;
        margin: 2px;
        box-shadow: 0 2px 6px rgba(39, 174, 96, 0.3);
    }

    .bt:hover {
        background: linear-gradient(135deg, #219653, #27ae60);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(39, 174, 96, 0.4);
    }

    .btt {
        background: linear-gradient(135deg, #3498db, #2980b9);
        color: white;
        border: none;
        padding: 8px 12px;
        border-radius: 6px;
        font-weight: 600;
        font-size: 0.8rem;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
        text-align: center;
        min-width: 90px;
        margin: 2px;
        box-shadow: 0 2px 6px rgba(52, 152, 219, 0.3);
    }

    .btt:hover {
        background: linear-gradient(135deg, #2980b9, #3498db);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(52, 152, 219, 0.4);
    }

    img {
        border-radius: 8px;
        border: 2px solid #e0e0e0;
        object-fit: cover;
    }

    div[style*="SEARCH RESULT NOT FOUND"] {
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        padding: 60px 20px;
        text-align: center;
        color: #7f8c8d;
        font-size: 1.3rem;
        margin: 40px auto;
        max-width: 500px;
        position: relative !important;
        top: 0 !important;
        left: 50% !important;
        transform: translateX(-50%) !important;
        font-weight: 500;
    }

    @media (max-width: 1200px) {
        .viewcontainer {
            width: 90%;
            margin: 30px auto;
            padding: 20px;
        }
        
        table {
            font-size: 0.8rem;
        }
        
        th, td {
            padding: 10px 6px;
        }
    }

    @media (max-width: 768px) {
        h1 {
            font-size: 1.8rem;
            margin: 0 0 20px 0;
        }
        
        th, td {
            padding: 8px 4px;
            font-size: 0.75rem;
        }
        
        .bt, .btt {
            padding: 6px 10px;
            font-size: 0.75rem;
            min-width: 80px;
        }
        
        .viewcontainer {
            margin: 20px auto;
            padding: 15px;
        }
    }

    @media (max-width: 480px) {
        .viewcontainer {
            margin: 15px auto;
            padding: 12px;
        }
        
        h1 {
            font-size: 1.6rem;
        }
        
        table {
            font-size: 0.7rem;
        }
        
        th, td {
            padding: 6px 3px;
        }
        
        .bt, .btt {
            padding: 5px 8px;
            font-size: 0.7rem;
            min-width: 70px;
        }
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .viewcontainer, div[style*="SEARCH RESULT NOT FOUND"] {
        animation: fadeIn 0.6s ease-out;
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
    
    $sql="select * from tbl_healthcare where email='$user'";
    $tb=getDatas($sql);
    $ward=$tb[0][9];
$sql="select * from tbl_patients where category='$m' and ward_no='$ward'"; 
 $tbl=getDatas($sql);
       if($tbl==null){
           
      }
      else{
          ?>
    <div class="viewcontainer">
        <h1><?php echo $m;?> Information</h1>
        <br><Br><Br>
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
                    <a href="update_status.php?pid=<?php echo $tbl[$i][0];?>"><button class="bt">STATUS</button></a>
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