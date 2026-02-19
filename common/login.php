<?php
session_start();
include('../common/top.php');
include('../shares/db/mydatabase.inc');
?>
<!DOCTYPE html>
<html>
<head>
    <title>LOGIN FORM</title>
    <style>
       body {
            background: #f0f4f7 url('../temp/images/loginbg.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
        }

        .main-container {
            display: flex;
            justify-content: center;
            align-items: center;
            height: calc(100vh - 100px);
        }

        .login-container {
            background: #ffffff;
            padding: 30px 40px;
            border-radius: 10px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
        }

        .login-container h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #333;
        }

        .error-message {
            color: #dc3545;
            text-align: center;
            margin-bottom: 15px;
        }

        label {
            font-weight: bold;
            display: block;
            margin-bottom: 5px;
            color: #333;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            margin-bottom: 18px;
            border: 1px solid #ccc;
            border-radius: 6px;
            transition: 0.3s;
            box-sizing: border-box;
        }

        input[type="text"]:focus,
        input[type="password"]:focus {
            border-color: #007bff;
            outline: none;
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.3);
        }

        .btn-group {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin-top: 10px;
        }

        .btn-login,
        .btn-reset {
            flex: 1;
            padding: 10px;
            font-weight: 600;
            font-size: 15px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .btn-login {
            background-color: #004080;
            color: white;
        }

        .btn-login:hover {
            background-color: #002f5f;
        }

        .btn-reset {
            background-color: #6c757d;
            color: white;
        }

        .btn-reset:hover {
            background-color: #545b62;
        }

        .register-link {
            text-align: center;
            margin-top: 20px;
        }

        .register-title {
            font-weight: 600;
            color: #333;
            margin-bottom: 12px;
            font-size: 14px;
        }

        .register-buttons {
            display: flex;
            gap: 8px;
            justify-content: center;
        }

        .reg-btn {
            flex: 1;
            padding: 10px 8px;
            background-color: #f8f9fa;
            color: #004080;
            text-decoration: none;
            font-weight: 600;
            font-size: 13px;
            border: 2px solid #004080;
            border-radius: 6px;
            text-align: center;
            transition: all 0.3s ease;
            min-height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .reg-btn:hover {
            background-color: #004080;
            color: white;
            text-decoration: none;
        }
        .password-container {
    position: relative;
    width: 100%;
}

.password-container input[type="password"],
.password-container input[type="text"] {
    width: 100%;
    padding-right: 40px; /* Space for the eye icon */
}

.eye-icon {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    cursor: pointer;
    color: #666;
    font-size: 18px;
    transition: color 0.3s ease;
    user-select: none;
    background: none;
    border: none;
    padding: 5px;
}

.eye-icon:hover {
    color: #004080;
}

.eye-icon:active {
    color: #002f5f;
}
    </style>
</head>
<body>

<div class="main-container">
    <div class="login-container">
        <h2>Login</h2>
        
        <form action="" method="post">
            <label for="login_username">USERNAME</label>
            <input type="text" name="username" id="login_username" required>

            <label for="login_password">PASSWORD</label>
            <input type="password" name="password" id="login_password" required>

            <div class="btn-group">
                <button type="submit" class="btn-login">Login</button>
                <button type="reset" class="btn-reset">Reset</button>
            </div>
        </form>
        <a href="forgot_password.php" class="register-title" style="display: block; text-align: center;">Forgot Password</a>
        
        <div class="register-link">
            <div class="register-title">Don't have an account?</div>
            <div class="register-buttons">
                <a href="../common/patient_reg.php" class="reg-btn">Register as Patient</a>
                <a href="../common/healthcare_reg.php" class="reg-btn">Register as Healthcare</a>
                
            </div>
        </div>
    </div>
</div>

</body>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const passwordInput = document.getElementById('login_password');
    const eyeIcon = document.createElement('button');
    eyeIcon.type = 'button';
    eyeIcon.className = 'eye-icon';
    eyeIcon.innerHTML = '👁️'; // Eye emoji
    eyeIcon.setAttribute('aria-label', 'Show password');
    
    // Wrap password input in a container
    const passwordContainer = document.createElement('div');
    passwordContainer.className = 'password-container';
    passwordInput.parentNode.insertBefore(passwordContainer, passwordInput);
    passwordContainer.appendChild(passwordInput);
    passwordContainer.appendChild(eyeIcon);
    
    let holdTimer;
    let isHolding = false;
    
    // Mouse events
    eyeIcon.addEventListener('mousedown', function() {
        isHolding = true;
        passwordInput.type = 'text';
        eyeIcon.innerHTML = '👁️‍🗨️'; // Open eye emoji
        eyeIcon.style.color = '#004080';
    });
    
    eyeIcon.addEventListener('mouseup', function() {
        if (isHolding) {
            isHolding = false;
            passwordInput.type = 'password';
            eyeIcon.innerHTML = '👁️'; // Closed eye emoji
            eyeIcon.style.color = '#666';
        }
    });
    
    eyeIcon.addEventListener('mouseleave', function() {
        if (isHolding) {
            isHolding = false;
            passwordInput.type = 'password';
            eyeIcon.innerHTML = '👁️'; // Closed eye emoji
            eyeIcon.style.color = '#666';
        }
    });
    
    // Touch events for mobile devices
    eyeIcon.addEventListener('touchstart', function(e) {
        e.preventDefault();
        isHolding = true;
        passwordInput.type = 'text';
        eyeIcon.innerHTML = '👁️‍🗨️'; // Open eye emoji
        eyeIcon.style.color = '#004080';
    });
    
    eyeIcon.addEventListener('touchend', function(e) {
        e.preventDefault();
        if (isHolding) {
            isHolding = false;
            passwordInput.type = 'password';
            eyeIcon.innerHTML = '👁️'; // Closed eye emoji
            eyeIcon.style.color = '#666';
        }
    });
    
    // Prevent context menu on long press
    eyeIcon.addEventListener('contextmenu', function(e) {
        e.preventDefault();
        return false;
    });
});
</script>
</html>

<?php
		if(isset($_POST['username']))
		{
		   $a=$_POST['username'];
		   $b=$_POST['password'];
		   
		   $sql="select user_type,status from tbl_login where username='$a' and password='$b'";
		   $tbl=getDatas($sql);
		   $msg=mysql_error();
		   if($tbl<0)
		   {
			   $msg="inavlid login";
			   echo "<font color='white'>".$msg."</font>";	
		   }
		   if($msg=="")
		   {
			   if(count($tbl)>0)
			   {
				   if($tbl[0][0]=='Pregnant Woman')
				   {
                   $_SESSION['userid']=$a;
				  nextPage( '../patient/index.php');
			   
				   }
				   else if($tbl[0][0]=='Lactating Mother')
				   {
                   $_SESSION['userid']=$a;
				  nextPage( '../patient/index.php');
			   
				   }
                    else if($tbl[0][0]==Elderly)
				   {
                   $_SESSION['userid']=$a;
				  nextPage( '../patient/index.php');
			   
				   }
                    else if($tbl[0][0]=='Special Needs / Disabled')
				   {
                   $_SESSION['userid']=$a;
				  nextPage( '../patient/index.php');
			   
				   }
				  else if($tbl[0][0]==healthcare)
				   {
					   if($tbl[0][1]==1)
				   {
				   $_SESSION['userid']=$a;
				  nextPage( '../'.$tbl[0][0].'/index.php');
			   }
			   else
			   {
				   $msg="Sorry!!! You are not eligible for login!!";
				   echo"<script>alert('Sorry!!! You are not eligible for login!!');</script>";
				echo "<script> parent.location.href='../common/login.php'; </script>";
			   }
				   }
				   
                  
				   else{
					 $_SESSION['userid']=$a;
				  nextPage( '../'.$tbl[0][0].'/index.php');
			   }
			   
			   }
			   else{
				   
				   $msg="invalid";
				   echo"<script>alert('Invalid login !!!');</script>";
				echo "<script> parent.location.href='../common/login.php'; </script>";
			   }
				
		   
		}
		}
		
		?>



