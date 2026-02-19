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
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="ASHA Care Connect - Contact Us">
    <meta name="author" content="">
    <title>Contact Us - ASHA Care Connect</title>

    <!-- CSS FILES -->        
    <link href="../temp/css/bootstrap.min.css" rel="stylesheet">
    <link href="../temp/css/bootstrap-icons.css" rel="stylesheet">
    
    <style>
        :root {
            --primary: #2c3e50;
            --secondary: #34495e;
            --accent: #e74c3c;
            --light: #f8f9fa;
            --dark: #2c3e50;
            --success: #27ae60;
        }

        
       body {
            background: #f0f4f7 url('../temp/images/loginbg.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            color: #333;
        }
        
        .contact-container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }
        
        .contact-content {
            display: flex;
            gap: 30px;
            flex-wrap: wrap;
        }
        
        .contact-info {
            flex: 1;
            min-width: 300px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            padding: 30px;
        }
        
        .contact-form {
            flex: 1;
            min-width: 300px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            padding: 30px;
        }
        
        .contact-info h2 {
            color: #000;
            font-weight: 700;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #eee;
        }
        
        .contact-method {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
        }
        
        .contact-icon {
            width: 40px;
            height: 40px;
            background: #2c3e50;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            color: white;
            font-size: 18px;
        }
        
        .contact-details h4 {
            margin: 0;
            font-size: 16px;
            color: #000;
            font-weight: 600;
        }
        
        .contact-details p {
            margin: 5px 0 0;
            color: #333;
        }
        
        .contact-details a {
            color: #333;
            text-decoration: none;
            transition: color 0.3s ease;
            font-weight: 500;
        }
        
        .contact-details a:hover {
            color: #000;
            text-decoration: underline;
        }
        
        .contact-form h2 {
            color: #000;
            font-weight: 700;
            margin-bottom: 15px;
        }
        
        .contact-form p {
            color: #333;
            margin-bottom: 20px;
            font-weight: 500;
        }
        
        .form-control {
            border: 2px solid #e9ecef;
            border-radius: 6px;
            padding: 12px 15px;
            font-size: 16px;
            transition: all 0.3s ease;
            margin-bottom: 15px;
            color: #333;
        }
        
        .form-control:focus {
            border-color: #2c3e50;
            box-shadow: 0 0 0 0.2rem rgba(44, 62, 80, 0.25);
            color: #000;
        }
        
        .form-control::placeholder {
            color: #666;
        }
        
        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }
        
        .btn-submit {
            background: #2c3e50;
            border: none;
            color: white;
            padding: 12px 25px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 16px;
            transition: all 0.3s ease;
            width: 100%;
        }
        
        .btn-submit:hover {
            background: #34495e;
            transform: translateY(-2px);
        }
        
        .alert {
            border-radius: 6px;
            padding: 12px 15px;
            margin-bottom: 20px;
            border: none;
            font-weight: 500;
        }
        
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border-left: 4px solid #27ae60;
        }
        
        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border-left: 4px solid #e74c3c;
        }
        
        .contact-header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .contact-header h1 {
            color: #000;
            font-weight: 700;
            margin-bottom: 10px;
        }
        
        .contact-header p {
            color: #333;
            font-size: 18px;
            max-width: 600px;
            margin: 0 auto;
            font-weight: 500;
        }
        
        @media (max-width: 768px) {
            .contact-content {
                flex-direction: column;
            }
            
            .contact-info, .contact-form {
                min-width: 100%;
            }
        }
    </style>
</head>
<body>
    
    <div class="contact-container">
        <div class="contact-header">
            <h1>Contact ASHA Care Connect</h1>
            <p>Get in touch with our healthcare team for support, questions, or assistance</p>
        </div>
        
        <div class="contact-content">
            <div class="contact-info">
                <h2>Our Contact Information</h2>
                
                <div class="contact-method">
                    <div class="contact-icon">
                        <i class="bi bi-geo-alt"></i>
                    </div>
                    <div class="contact-details">
                        <h4>Visit Us</h4>
                        <p>Akershusstranda 20, 0150 Oslo, Norway</p>
                    </div>
                </div>

                <div class="contact-method">
                    <div class="contact-icon">
                        <i class="bi bi-telephone"></i>
                    </div>
                    <div class="contact-details">
                        <h4>Call Us</h4>
                        <p><a href="tel:120-240-9600">120-240-9600</a></p>
                    </div>
                </div>

                <div class="contact-method">
                    <div class="contact-icon">
                        <i class="bi bi-envelope"></i>
                    </div>
                    <div class="contact-details">
                        <h4>Email Us</h4>
                        <p><a href="mailto:info@ashacare.org">info@ashacare.org</a></p>
                    </div>
                </div>
            </div>
            
            <div class="contact-form">
                <?php if (!empty($success)): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>

                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>

                <h2>Send us a Message</h2>
                <p>Have questions about our healthcare services? Fill out the form below and our team will get back to you.</p>
                
                <form action="" method="post" role="form">
                    <div class="row">
                        <div class="col-md-6">
                            <input type="text" name="first-name" id="first-name" class="form-control" placeholder="First Name" required>
                        </div>

                        <div class="col-md-6">
                            <input type="text" name="last-name" id="last-name" class="form-control" placeholder="Last Name" required>
                        </div>
                    </div>

                    <input type="email" name="email" id="email" pattern="[^ @]*@[^ @]*" class="form-control" placeholder="Your Email Address" required>

                    <textarea name="message" rows="5" class="form-control" id="message" placeholder="How can we help you today?" required></textarea>

                    <button type="submit" class="btn-submit">Send Message</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>