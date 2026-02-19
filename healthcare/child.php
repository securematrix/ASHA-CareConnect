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
            background: #f0f4f7 url('../temp/images/loginbg.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            color: #333;
        }

    .viewcontainer {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: 15px;
        width: 95%;
        max-width: 1300px;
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
        padding: 16px 12px;
        text-align: center;
        font-weight: 600;
        font-size: 0.95rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border: none;
    }

    td {
        padding: 14px 12px;
        text-align: center;
        color: #2c3e50;
        border-bottom: 1px solid #ecf0f1;
        background: white;
        font-size: 0.9rem;
    }

    tbody tr {
        transition: all 0.3s ease;
    }

    tbody tr:hover {
        background-color: #f8f9fa;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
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
        padding: 10px 20px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.85rem;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
        text-align: center;
        min-width: 100px;
        box-shadow: 0 2px 8px rgba(39, 174, 96, 0.3);
    }

    .bt:hover {
        background: linear-gradient(135deg, #219653, #27ae60);
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(39, 174, 96, 0.4);
        color: white;
    }

    .no-data {
        text-align: center;
        padding: 60px 20px;
        color: #7f8c8d;
        font-size: 1.3rem;
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        margin: 40px auto;
        max-width: 500px;
        font-weight: 500;
    }

    @media (max-width: 1200px) {
        .viewcontainer {
            width: 90%;
            margin: 30px auto;
            padding: 20px;
        }
        
        table {
            font-size: 0.85rem;
        }
    }

    @media (max-width: 768px) {
        h1 {
            font-size: 1.8rem;
            margin: 0 0 20px 0;
        }
        
        th, td {
            padding: 12px 8px;
            font-size: 0.8rem;
        }
        
        .bt {
            padding: 8px 16px;
            font-size: 0.8rem;
            min-width: 90px;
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
            font-size: 0.75rem;
        }
        
        th, td {
            padding: 10px 6px;
        }
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .viewcontainer, .no-data {
        animation: fadeIn 0.6s ease-out;
    }
</style>
</head>
<body>

	
    
    <?php
    
    
    $sql="select * from tbl_healthcare where email='$user'";
    $tb=getDatas($sql);
    $ward=$tb[0][9];
$sql="select * from tbl_child where  ward_no='$ward'"; 
 $tbl=getDatas($sql);
       if($tbl==null){
           echo "<div style='position:relative;top:150px;color:black;left:620px;font-size:25px;'>SEARCH RESULT NOT FOUND..</div>";
      }
      else{
          ?>
    <div class="viewcontainer">
        <h1>Child Information</h1>
        <br><Br><Br>
            <table border="1">
            <tr>
                
                <th>NAME</th>
                <th>BIRTH DATE</th>
                <th>BIRTH WEIGHT</th>
                <th>DELIVERY TYPE</th>
                <th>MOTHER NAME</th>
                <th>FATHER NAME</th>
                <th>HOSPITAL</th>
                <th>WARD - NO</th>              
                <th>ACTIONS</th>
                </tr>
            
            
            <?php
          
 for($i=0;$i<count($tbl);$i++)
		{
			
			for($j=0;$j<count($tbl[$i]);$j++)
			{
			
			}
			?>
			
			<tr>
            <td><?php echo $tbl[$i][2];?></td>
            
            <td><?php echo $tbl[$i][4];?></td>
                <td><?php echo $tbl[$i][3];?></td>
            <td><?php echo $tbl[$i][5];?></td>
            <td><?php echo $tbl[$i][6];?></td>
            <td><?php echo $tbl[$i][7];?></td>
            <td><?php echo $tbl[$i][8];?></td>
            <td><?php echo $tbl[$i][9];?></td>
               
                <td>
                    <a href="child_reminder.php?cid=<?php echo $tbl[$i][0];?>&pid=<?php echo $tbl[$i][1];?>"><button class="bt">REMINDER</button></a>
                </td>
               
            </tr>
				 
			
<?php
 	}
      }  
    
		?>
          </table> 
    </div>
</body>