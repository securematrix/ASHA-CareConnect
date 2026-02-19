<?php
session_start();
$user=$_SESSION['userid'];
include('../shares/db/mydatabase.inc');
$sql="select user_type from tbl_login where username='$user'";
$tb=getDatas($sql);
$type=$tb[0][0];
if($type=='Pregnant Woman'){
 include("preg_top.php");

}
else if($type=='Lactating Mother')
{
    include("mother_top.php");
}
else if($type=='Elderly')
{
    include("elder_top.php");
}
else{
    
   include("disable_top.php"); 
}

    
    include("slider.php");
    include("body.php");
    include("activity.php");
    include("footer.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="ASHA CareConnect - Digital Healthcare Management Platform">
    <meta name="author" content="">
    <title>ASHA CareConnect - Healthcare Portal</title>

    <!-- CSS FILES -->        
    <link href="../temp/css/bootstrap.min.css" rel="stylesheet">
    <link href="../temp/css/bootstrap-icons.css" rel="stylesheet">
    <link href="../temp/css/templatemo-kind-heart-charity.css" rel="stylesheet">
    
    <style>
        body {
            padding-top: 0 !important;
            margin: 0;
        }
     
        .hero-section {
            margin-top: 0 !important;
            padding-top: 0 !important;
        }
        
        .hero-section-full-height {
            min-height: 100vh;
        }
        
        .container-fluid {
            padding: 0;
            margin: 0;
        }
        
        .row {
            margin: 0;
        }
        
        .col-lg-12.p-0 {
            padding: 0;
        }
        
        #hero-slide {
            margin-top: 0;
        }
        
        .carousel-item {
            height: 100vh;
        }
        
        .carousel-image {
            height: 100vh;
            object-fit: cover;
        }
        
        .navbar-scrolled {
            background: rgba(255, 255, 255, 0.98) !important;
            backdrop-filter: blur(10px);
        }
    </style>
</head>
<body>
</body>
</html>