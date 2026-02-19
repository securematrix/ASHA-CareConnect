<head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <meta name="description" content="">
        <meta name="author" content="">

        <title>Asha Care</title>

        <!-- CSS FILES -->        
        <link href="../temp/css/bootstrap.min.css" rel="stylesheet">

        <link href="../temp/css/bootstrap-icons.css" rel="stylesheet">

        <link href="../temp/css/templatemo-kind-heart-charity.css" rel="stylesheet">
      <style>
  
.dropdown-menu {
    min-width: 230px !important;
    border: 1px solid rgba(0,0,0,0.15) !important;
    border-radius: 8px !important;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1) !important;
    padding: 8px 0 !important;
}

.dropdown-item {
    padding: 10px 20px !important;
    font-size: 14px;
    display: flex;
    align-items: center;
    transition: all 0.2s ease;
    margin: 2px 8px;
    border-radius: 5px;
    width: auto;
}

.dropdown-item:hover {
    background-color: #e3f2fd !important;
    color: #1565c0 !important;
    transform: translateX(5px);
}

/* Ensure dropdown doesn't break navbar */
.navbar-nav {
    flex-wrap: nowrap;
}

.nav-item {
    white-space: nowrap;
}
</style>

    </head>
    <nav class="navbar navbar-expand-lg bg-light shadow-lg">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <img src="../temp/images/logo.png" class="logo img-fluid" alt="Kind Heart Charity">
                <span>
                  ASHA CARE CONNECT
                    <small>Non-profit Organization</small>
                </span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link click-scroll" href="index.php">Home</a>
                    </li>
                   <li class="nav-item dropdown">
                        <a class="nav-link click-scroll dropdown-toggle" href="#section_5" id="navbarLightDropdownMenuLink" role="button" data-bs-toggle="dropdown" aria-expanded="false">Patients</a>

                        <ul class="dropdown-menu dropdown-menu-light" aria-labelledby="navbarLightDropdownMenuLink">
                            <li><a class="dropdown-item" href="child.php">Child</a></li>
                            <li><a class="dropdown-item" href="patients.php?mode=Pregnant Woman">Pregnant Woman</a></li>

                            <li><a class="dropdown-item" href="patients.php?mode=Lactating Mother">Lactating Mother</a></li>
                             <li><a class="dropdown-item" href="patients.php?mode=Elderly">Elderly (60+ years)</a></li>
                             <li><a class="dropdown-item" href="patients.php?mode=Special Needs / Disabled">Special Needs / Disabled</a></li>
                        </ul>
                    </li>

                 
                  
                 <li class="nav-item dropdown">
                        <a class="nav-link click-scroll dropdown-toggle" href="#section_5" id="navbarLightDropdownMenuLink" role="button" data-bs-toggle="dropdown" aria-expanded="false">Healthcare</a>

                        <ul class="dropdown-menu dropdown-menu-light" aria-labelledby="navbarLightDropdownMenuLink">
                            <li><a class="dropdown-item" href="healthcare.php">new </a></li>

                            <li><a class="dropdown-item" href="app_healthcare.php">Approved</a></li>
                           
                        </ul>
                    </li>
  <li class="nav-item">
                        <a class="nav-link click-scroll" href="ashaworkers.php">Visit</a>
                    </li>
                   
                     <li class="nav-item dropdown">
                        <a class="nav-link click-scroll dropdown-toggle" href="#section_5" id="navbarLightDropdownMenuLink" role="button" data-bs-toggle="dropdown" aria-expanded="false">My Account</a>

                        <ul class="dropdown-menu dropdown-menu-light" aria-labelledby="navbarLightDropdownMenuLink">

                            <li><a class="dropdown-item" href="changepassword.php">Change Password</a></li>
                             <li><a class="dropdown-item" href="../common/login.php">Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

