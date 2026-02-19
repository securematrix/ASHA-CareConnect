<?php
session_start();

// Only allow admin access
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../common/login.php");
    exit;
}

// Database connection
$host = "localhost";
$user = "root";  // update if needed
$pass = "rootroot";      // update if needed
$db   = "asha_careconnect";

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die("Database Connection Failed: " . mysqli_connect_error());
}

// Get counts for dashboard
$patientsCount    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM tbl_patients"))['count'];
$healthcareCount  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM tbl_healthcare"))['count'];
$pregnancyCount   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM tbl_pregnancy"))['count'];
$vaccinationCount = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM tbl_vaccination"))['count'];

// Recent activities: last 5 from patients + healthcare
$activities = mysqli_query($conn, "
    SELECT 'Patient' AS type, name, created_at 
    FROM tbl_patients 
    ORDER BY created_at DESC LIMIT 5
    UNION
    SELECT 'Healthcare' AS type, name, created_at 
    FROM tbl_healthcare 
    ORDER BY created_at DESC LIMIT 5
    ORDER BY created_at DESC LIMIT 5
");
?>

<?php include('../common/top.php'); ?>

<body>
    <div class="container mt-5">
        <h2 class="mb-4">Admin Dashboard</h2>
        
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card dashboard-card text-white bg-primary">
                    <div class="card-body">
                        <h5 class="card-title">Patients</h5>
                        <h1 class="display-4"><?php echo $patientsCount; ?></h1>
                        <a href="manage_patients.php" class="text-white">View Patients</a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card dashboard-card text-white bg-success">
                    <div class="card-body">
                        <h5 class="card-title">Healthcare Workers</h5>
                        <h1 class="display-4"><?php echo $healthcareCount; ?></h1>
                        <a href="manage_healthcare.php" class="text-white">View Workers</a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card dashboard-card text-white bg-info">
                    <div class="card-body">
                        <h5 class="card-title">Pregnancies</h5>
                        <h1 class="display-4"><?php echo $pregnancyCount; ?></h1>
                        <a href="view_pregnancy.php" class="text-white">View Records</a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card dashboard-card text-white bg-warning">
                    <div class="card-body">
                        <h5 class="card-title">Vaccinations</h5>
                        <h1 class="display-4"><?php echo $vaccinationCount; ?></h1>
                        <a href="view_vaccination.php" class="text-white">View Records</a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                Recent Activities
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Activity</th>
                                <th>User</th>
                                <th>Details</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if ($activities && mysqli_num_rows($activities) > 0) {
                                while ($activity = mysqli_fetch_assoc($activities)) {
                                    echo "<tr>
                                        <td>" . date('d M Y', strtotime($activity['created_at'])) . "</td>
                                        <td>New " . $activity['type'] . " Registered</td>
                                        <td>" . htmlspecialchars($activity['name']) . "</td>
                                        <td><a href='#' class='btn btn-sm btn-outline-primary'>View</a></td>
                                    </tr>";
                                }
                            } else {
                                echo "<tr><td colspan='4'>No recent activity found.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <?php include('../common/footer.php'); ?>
</body>
</html>
