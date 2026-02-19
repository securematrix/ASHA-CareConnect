<?php
session_start();
include("../shares/db/mydatabase.inc"); // adjust path if needed
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Forgot Password</title>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
   /* ========== Modern Reset & Body Layout ========== */
body {
    margin: 0;
    padding: 0;
    min-height: 100vh;
    background: #f0f4f7 url('../temp/images/loginbg.jpg') no-repeat center center fixed;
    background-size: cover;
    font-family: 'Inter', 'Segoe UI', sans-serif;
    display: flex;
    justify-content: center;
    align-items: flex-start;
    padding-top: 130px; /* Space for top navbar */
}

/* ========== Modern Card ========== */
.regcontainer {
    width: 420px;
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    padding: 40px 35px;
    border-radius: 18px;
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.12);
    text-align: center;
    animation: fadeIn 0.4s ease-in-out;
}

/* ========== Heading ========== */
.regcontainer h1 {
    font-size: 32px;
    color: #0d2a3f;
    font-weight: 800;
    margin-bottom: 10px;
}

.regcontainer p {
    font-size: 15px;
    color: #5a6b7b;
    margin-bottom: 20px;
    line-height: 1.5;
}

/* ========== Input Field ========== */
input[type=text] {
    width: 100%;
    height: 45px;
    border-radius: 10px;
    border: 1px solid #cbd6e2;
    padding: 0 12px;
    font-size: 15px;
    outline: none;
    transition: 0.25s ease;
}

input[type=text]:focus {
    border-color: #48c6ff;
    box-shadow: 0 0 5px rgba(72,198,255,0.35);
}

/* ========== Submit Button ========== */
input[type=submit] {
    width: 100%;
    height: 45px;
    border-radius: 10px;
    background: #0ea5e9;
    border: none;
    color: white;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    transition: transform 0.2s, background 0.3s;
}

input[type=submit]:hover {
    background: #0284c7;
    transform: translateY(-2px);
}

/* ========== Back Link ========== */
a.back {
    display: inline-block;
    margin-top: 18px;
    font-size: 15px;
    color: #0d2a3f;
    text-decoration: none;
    font-weight: 500;
    transition: 0.2s;
}

a.back:hover {
    color: #0284c7;
    text-decoration: underline;
}

/* ========== Password Result Box ========== */
.result {
    margin-top: 20px;
    padding: 12px;
    background: #eef8ff;
    font-size: 15px;
    border-radius: 10px;
    border-left: 4px solid #0ea5e9;
    text-align: left;
}

/* ========== Animation ========== */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}

  
</style>

</head>
<center>
<body>
  
  
  <div class="regcontainer">
    <h1>Forgot Password</h1>
    <p>Enter your username and we will show your current password.</p>
    <form method="post">
      <input type="text" name="username" placeholder="Username" required><br><br>
      <input type="submit" name="send" value="Show Password">
    </form>
    <a class="back" href="login.php">← Back to login</a>

    <!-- area to display password fallback -->
    <div id="pw_area" style="margin-top:15px;"></div>
  </div>

<?php
if (isset($_POST['send'])) {
    $username = trim($_POST['username']);
    if ($username === "") {
        echo "<script>Swal.fire('Error','Please enter username','error');</script>";
        exit;
    }

    // sanitize using mysql_real_escape_string (connections.inc should have DB connection)
    if (function_exists('mysql_real_escape_string')) {
        $u = mysql_real_escape_string($username);
    } else {
        $u = addslashes($username);
    }

    // fetch password
    $sql = "SELECT username,password FROM tbl_login WHERE username = '$u' LIMIT 1";
    $tbl = getDatas($sql);

    if (is_array($tbl) && count($tbl) > 0) {
        $db_username = $tbl[0][0];
        $db_password = $tbl[0][1];

        // Show password in modal and also render into the page (fallback)
        $pw_escaped_js = addslashes($db_password);
        $user_escaped_js = addslashes($db_username);

        echo "<script>
            Swal.fire({
              icon: 'success',
              title: 'Password found',
              html: '<strong>Username:</strong> ' + '".htmlspecialchars($user_escaped_js, ENT_QUOTES)."' + '<br><strong>Password:</strong> ' + '<code>' + '".htmlspecialchars($pw_escaped_js, ENT_QUOTES)."' + '</code>',
              confirmButtonText: 'OK'
            });
            // also write into pw_area as fallback
            document.addEventListener('DOMContentLoaded', function(){
                var area = document.getElementById('pw_area');
                if(area){
                    area.innerHTML = '<div class=\"result\"><strong>Username:</strong> ' + '".htmlspecialchars($user_escaped_js, ENT_QUOTES)."' + '<br><strong>Password:</strong> <code>' + '".htmlspecialchars($pw_escaped_js, ENT_QUOTES)."' + '</code></div>';
                }
            });
        </script>";
    } else {
        echo "<script>
            Swal.fire({
              icon: 'error',
              title: 'No account found',
              text: 'No account matches that username.'
            });
        </script>";
    }
}
?>
</body>
</center>
</html>
