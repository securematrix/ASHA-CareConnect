<?php
session_start();
include('../shares/db/mydatabase.inc'); // your DB connection file

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $due_date = trim($_POST['due_date']);
    $preg_status = trim($_POST['preg_status']);

    // Insert query (patient_id and health_id remain NULL)
    $sql = "INSERT INTO tbl_pregnancy (due_date, preg_status)
            VALUES ('$due_date', '$preg_status')";

    if (setDatas($sql)) { // assuming setDatas executes query from your mydatabase.inc
        echo "<p style='color:green;'>Pregnancy record added successfully!</p>";
    } else {
        echo "<p style='color:red;'>Error inserting pregnancy record!</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Pregnancy Record</title>
</head>
<body>
    <h2>Add Pregnancy Record</h2>
    <form method="POST" action="">
        <label>Due Date:</label><br>
        <input type="date" name="due_date" required><br><br>

        <label>Pregnancy Status:</label><br>
        <input type="text" name="preg_status" maxlength="100" required><br><br>

        <button type="submit">Save Pregnancy Record</button>
    </form>
</body>
</html>
