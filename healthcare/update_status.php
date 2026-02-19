<?php
session_start();
$user=$_SESSION['userid'];
include("top.php");
include("../shares/db/mydatabase.inc");
?>
<html>
<head>
<style>
    body {
        background: #f8f9fa url('../temp/images/loginbg.jpg') no-repeat center center fixed;
        background-size: cover;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        margin: 0;
        padding: 0;
        min-height: 100vh;
    }

    .form-container {
        max-width: 600px;
        margin: 60px auto;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        padding: 40px;
        border-radius: 15px;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.25);
        border: 1px solid rgba(255, 255, 255, 0.3);
        animation: fadeIn 0.6s ease-out;
    }

    h1 {
        color: #2c3e50;
        font-weight: 700;
        margin-bottom: 30px;
        text-align: center;
        text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
        font-size: 2.2rem;
    }

    .status-info {
        background: linear-gradient(135deg, #e3f2fd, #f0f8ff);
        padding: 20px;
        border-radius: 12px;
        margin-bottom: 25px;
        border: 1px solid rgba(52, 152, 219, 0.2);
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    .status-info p {
        margin: 8px 0;
        color: #2c3e50;
        font-weight: 500;
    }

    .form-label {
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 8px;
        display: block;
    }

    .form-control, .form-select {
        border: 2px solid #e9ecef;
        border-radius: 8px;
        padding: 12px 15px;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        width: 100%;
        box-sizing: border-box;
    }

    .form-control:focus, .form-select:focus {
        border-color: #3498db;
        box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
        outline: none;
    }

    .form-control[readonly] {
        background-color: #f8f9fa;
        color: #6c757d;
        border-color: #dee2e6;
        cursor: not-allowed;
    }

    .form-select {
        cursor: pointer;
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='%23333' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 15px center;
        background-size: 12px;
    }

    .btn-group {
        display: flex;
        gap: 15px;
        justify-content: center;
        margin-top: 30px;
    }

    .btn {
        border-radius: 8px;
        padding: 12px 25px;
        font-weight: 600;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
        flex: 1;
        font-size: 1rem;
    }

    .btn-success {
        background: linear-gradient(135deg, #27ae60, #219653);
        color: white;
        box-shadow: 0 4px 15px rgba(39, 174, 96, 0.3);
    }

    .btn-success:hover {
        background: linear-gradient(135deg, #219653, #27ae60);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(39, 174, 96, 0.4);
    }

    .btn-secondary {
        background: linear-gradient(135deg, #6c757d, #5a6268);
        color: white;
        box-shadow: 0 4px 15px rgba(108, 117, 125, 0.3);
    }

    .btn-secondary:hover {
        background: linear-gradient(135deg, #5a6268, #6c757d);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(108, 117, 125, 0.4);
    }

    .form-group {
        margin-bottom: 25px;
    }

    .alert {
        border-radius: 10px;
        padding: 15px 20px;
        font-weight: 500;
        border: none;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        margin-bottom: 25px;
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

    @media (max-width: 768px) {
        .form-container {
            margin: 30px 20px;
            padding: 30px;
        }
        
        h1 {
            font-size: 1.8rem;
            margin-bottom: 25px;
        }
        
        .btn-group {
            flex-direction: column;
        }
        
        .btn {
            width: 100%;
        }
        
        .status-info {
            padding: 15px;
        }
    }

    @media (max-width: 480px) {
        .form-container {
            margin: 20px 15px;
            padding: 25px;
        }
        
        h1 {
            font-size: 1.6rem;
        }
        
        .form-control, .form-select {
            padding: 10px 12px;
        }
        
        .btn {
            padding: 10px 20px;
        }
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
    
    </head>
<body>
    <?php
    if(isset($_GET['pid'])){
        $pid=$_GET['pid'];
    }
    $sql="SELECT category,email FROM tbl_patients WHERE patient_id='$pid'";
    $tbl=getDatas($sql);
    $stat=$tbl[0][0];
    $em=$tbl[0][1];
    ?>
    <center>
         <br><br><br>
       <div class="form-container">
    <h1>Update Patient Status</h1>
    
    

    <form action="" method="post" enctype="multipart/form-data">
        <div class="form-group">
            <label class="form-label">Current Status</label>
            <input type="text" name="old" class="form-control" value="<?php echo $stat; ?>" readonly>
            <input type="hidden" name="email" value="<?php echo $em; ?>">
        </div>

        <div class="form-group">
            <label class="form-label">New Status</label>
            <select name="status" class="form-select" required>
                <option value="" disabled selected>-- Select New Status --</option>
                <option value="Lactating Mother">Lactating Mother</option>
            </select>
        </div>

        <div class="btn-group">
            <button type="submit" class="btn btn-success">Update Status</button>
            <button type="reset" class="btn btn-secondary">Cancel</button>
        </div>
    </form>
</div>
    </center>
    </body>
</html>
<?php
    
    if(isset($_POST["old"])){
        
    $dold=$_POST["old"]; //to get values from input boxes,disease_name= name of input box
    $new=$_POST["status"]; //to get values from input boxes,disease_name= name of input box
    $email=$_POST["email"]; //to get values from input boxes,disease_name= name of input box
       
       
  $sql="update tbl_patients set category='$new' where patient_id='$pid'";
    setDatas($sql);
         $sql="update tbl_login set user_type='$new' where username='$email'";
    setDatas($sql);
    
      msgbox("successfully added");  
        nextpage("patients.php?mode=Lactating Mother");
    }

?>
