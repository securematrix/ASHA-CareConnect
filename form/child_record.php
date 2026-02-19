<?php
session_start();
include('../common/top.php');
include('../shares/db/mydatabase.inc'); // db functions

// Only logged-in patient or healthcare worker can add child
if (!isset($_SESSION['patient_id'])) {
    msgBox("Please login as a patient first.");
    nextPage("login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $birth_weight  = isset($_POST['birth_weight']) ? trim($_POST['birth_weight']) : '';
    $birth_date    = isset($_POST['birth_date']) ? trim($_POST['birth_date']) : '';
    $delivery_type = isset($_POST['delivery_type']) ? trim($_POST['delivery_type']) : '';
    $mother_name   = isset($_POST['mother_name']) ? trim($_POST['mother_name']) : '';

    $patient_id = (int)$_SESSION['patient_id']; // logged-in patient

    if ($birth_weight === '' || $birth_date === '' || $delivery_type === '' || $mother_name === '') {
        msgBox("Please fill all fields!");
    } else {
        $sql = "
            INSERT INTO tbl_child (patient_id, birth_weight, birth_date, delivery_type, mother_name)
            VALUES ($patient_id, '$birth_weight', '$birth_date', '$delivery_type', '$mother_name')
        ";

        if (setDatas($sql)) {
            msgBox("Child record added successfully!");
            nextPage("dashboard.php");
            exit;
        } else {
            msgBox("Failed to save record. Try again.");
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>CHILD RECORD</title>
    <style>
        body { font-family: 'Arial', sans-serif; background-color: #f0f8ff; margin: 0; padding: 20px; color: #333; }
        h1 { color: #2c6b9e; margin-bottom: 25px; text-align: center; text-shadow: 1px 1px 2px rgba(0,0,0,0.1); }
        form { background-color: white; padding: 25px; border-radius: 10px; box-shadow: 0 0 15px rgba(0, 0, 0, 0.1); max-width: 500px; margin: 0 auto; }
        table { width: 100%; }
        td { padding: 8px 0; }
        label { display: block; font-weight: bold; color: #2c6b9e; }
        input[type="text"], input[type="date"], input[type="number"] {
            width: 100%; padding: 10px; border: 2px solid #cde0f0; border-radius: 5px; font-size: 16px; transition: border-color 0.3s;
        }
        input[type="submit"], input[type="reset"] {
            padding: 12px 25px; border: none; border-radius: 5px; font-size: 16px; cursor: pointer; transition: background-color 0.3s; margin-top: 15px;
        }
        input[type="submit"] { background-color: #2c6b9e; color: white; }
        input[type="submit"]:hover { background-color: #1f4e77; }
        input[type="reset"] { background-color: #f2f2f2; color: #333; margin-left: 10px; }
        input[type="reset"]:hover { background-color: #e6e6e6; }
    </style>
</head>
<body>
    <h1>CHILD RECORD</h1>
    <form action="" method="post">
        <table>
            <tr><td><label>BIRTH WEIGHT</label></td><td><input type="number" name="birth_weight" required></td></tr>
            <tr><td><label>BIRTH DATE</label></td><td><input type="date" name="birth_date" required></td></tr>
            <tr><td><label>DELIVERY TYPE</label></td><td><input type="text" name="delivery_type" required></td></tr>
            <tr><td><label>MOTHER NAME</label></td><td><input type="text" name="mother_name" required></td></tr>
            <tr><td><input type="submit" value="Submit"></td><td><input type="reset" value="Reset"></td></tr>
        </table>
    </form>
</body>
</html>
