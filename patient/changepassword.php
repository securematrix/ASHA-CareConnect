<?php session_start();
$user=$_SESSION['userid'];

include_once('../shares/db/mydatabase.inc');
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
<html><head>
<style>
body {
    background: #f0f4f7 url('../temp/images/loginbg.jpg') no-repeat center center fixed;
    background-size: cover;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin: 0;
    padding: 0;
    color: #333;
}
.password-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    border-radius: 20px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
    padding: 50px 40px;
    width: 100%;
    max-width: 480px;
    border: 1px solid rgba(255, 255, 255, 0.3);
    margin: 80px auto 40px auto;
    animation: fadeInUp 0.6s ease-out;
}

.card-header {
    text-align: center;
    margin-bottom: 40px;
}

.card-title {
    color: #2c3e50;
    font-size: 28px;
    font-weight: 700;
    margin-bottom: 15px;
}

.card-subtitle {
    color: #7f8c8d;
    font-size: 16px;
    font-weight: 400;
    line-height: 1.5;
}

.form-group {
    margin-bottom: 25px;
    position: relative;
}

.form-label {
    display: block;
    color: #2c3e50;
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 8px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.input-wrapper {
    position: relative;
    width: 100%;
}

.form-input {
    width: 100%;
    padding: 16px 50px 16px 20px;
    border: 2px solid #e8ecef;
    border-radius: 12px;
    font-size: 16px;
    font-weight: 500;
    color: #2c3e50;
    background: #ffffff;
    transition: all 0.3s ease;
    outline: none;
}

.form-input:focus {
    border-color: #3498db;
    box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
}

.password-toggle {
    position: absolute;
    right: 20px;
    top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    color: #95a5a6;
    cursor: pointer;
    padding: 5px;
    transition: color 0.3s ease;
    font-size: 18px;
}

.password-toggle:hover {
    color: #3498db;
}

.submit-btn {
    width: 100%;
    background: linear-gradient(135deg, #ff6b00, #ff8c00);
    color: white;
    border: none;
    border-radius: 12px;
    padding: 18px 30px;
    font-size: 16px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
    cursor: pointer;
    transition: all 0.3s ease;
    margin-top: 10px;
    box-shadow: 0 8px 25px rgba(255, 107, 0, 0.3);
}

.submit-btn:hover {
    background: linear-gradient(135deg, #ff8c00, #ff6b00);
    transform: translateY(-2px);
    box-shadow: 0 12px 30px rgba(255, 107, 0, 0.4);
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@media (max-width: 768px) {
    .password-card {
        padding: 40px 30px;
        margin: 60px auto 20px auto;
    }
    
    .card-title {
        font-size: 24px;
    }
}

@media (max-width: 480px) {
    .password-card {
        padding: 30px 25px;
        margin: 50px auto 15px auto;
    }
    
    .card-title {
        font-size: 22px;
    }
}
</style>
</head>

<body>
    <div class="password-card">
        <div class="card-header">
            <h1 class="card-title">Change your password</h1>
            <p class="card-subtitle">Update your password to keep your account secure</p>
        </div>
        
        <form method="post" action="" class="form-container">
            <!-- Old Password Field -->
            <div class="form-group">
                <label class="form-label">Current Password</label>
                <div class="input-wrapper">
                    <input type="password" name="t1" class="form-input" placeholder="Enter your current password" required>
                    <button type="button" class="password-toggle" onclick="togglePassword(this)">
                        👁️
                    </button>
                </div>
            </div>
            
            <!-- New Password Field -->
            <div class="form-group">
                <label class="form-label">New Password</label>
                <div class="input-wrapper">
                    <input type="password" name="t2" class="form-input" placeholder="Enter your new password" required>
                    <button type="button" class="password-toggle" onclick="togglePassword(this)">
                        👁️
                    </button>
                </div>
            </div>
            
            <!-- Confirm Password Field -->
            <div class="form-group">
                <label class="form-label">Confirm New Password</label>
                <div class="input-wrapper">
                    <input type="password" name="t3" class="form-input" placeholder="Confirm your new password" required>
                    <button type="button" class="password-toggle" onclick="togglePassword(this)">
                        👁️
                    </button>
                </div>
            </div>
            
            <!-- Submit Button -->
            <button type="submit" class="submit-btn">Set Password</button>
        </form>
    </div>

<script>
// Password toggle functionality
function togglePassword(button) {
    const input = button.parentElement.querySelector('.form-input');
    const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
    input.setAttribute('type', type);
    
    // Update eye icon
    button.textContent = type === 'password' ? '👁️' : '👁️‍🗨️';
}

// Add form submission handling
document.querySelector('form').addEventListener('submit', function(e) {
    const newPassword = document.querySelector('input[name="t2"]').value;
    const confirmPassword = document.querySelector('input[name="t3"]').value;
    
    if (newPassword !== confirmPassword) {
        e.preventDefault();
        alert('New password and confirm password do not match!');
        return false;
    }
});
</script>


<?php
if(isset($_POST["t1"])){
	$oldpwd=$_POST["t1"];
	
	$newpwd=$_POST["t2"];
$cpwd=$_POST["t3"];	
$sql="select password from tbl_login where password='$oldpwd' and username='$user'";
$tbl=getDatas($sql);
echo $dt[0][0];

if($tbl!=null)
{
	if($newpwd==$cpwd)
	{
$sql2="update tbl_login set password='$newpwd' where username='$user' and user_type='$type'";

setDatas($sql2);
echo"<script>alert('Success');</script>"; 
	}
	else{
		msgbox('password mismatch');
	}
}
}

?>
<!-- Bootstrap Core JavaScript -->
<script src="../temp/js/bootstrap.min.js"></script>
<script>
$(document).ready(function(){
    $(".dropdown").hover(            
        function() {
            $('.dropdown-menu', this).stop( true, true ).slideDown("fast");
            $(this).toggleClass('open');        
        },
        function() {
            $('.dropdown-menu', this).stop( true, true ).slideUp("fast");
            $(this).toggleClass('open');       
        }
    );
});
</script>
<!-- here stars scrolling icon -->
	<script type="text/javascript">
		$(document).ready(function() {
			/*
				var defaults = {
				containerID: 'toTop', // fading element id
				containerHoverID: 'toTopHover', // fading element hover id
				scrollSpeed: 1200,
				easingType: 'linear' 
				};
			*/
								
			$().UItoTop({ easingType: 'easeOutQuart' });
								
			});
	</script>
<!-- //here ends scrolling icon -->
<script src="../temp/js/minicart.js"></script>
<script>
		paypal.minicart.render();

		paypal.minicart.cart.on('checkout', function (evt) {
			var items = this.items(),
				len = items.length,
				total = 0,
				i;

			// Count the number of each item in the cart
			for (i = 0; i < len; i++) {
				total += items[i].get('quantity');
			}

			if (total < 3) {
				alert('The minimum order quantity is 3. Please add more to your shopping cart before checking out');
				evt.preventDefault();
			}
		});

	</script>
</body>
</html>
 
