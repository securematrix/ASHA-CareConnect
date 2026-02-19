<?php
include('../common/top.php');
include('../shares/db/mydatabase.inc');
$error = '';
?>
<!DOCTYPE html>
<html>
<head>
    <title>HEALTHCARE WORKER REGISTRATION</title>
    <style>
       body {
            background: #f0f4f7 url('../temp/images/back.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
        }
        .form-container {
            background: #ffffff;
            padding: 30px 40px;
            margin: 40px auto;
            max-width: 650px;
            border-radius: 10px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
        }
        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 25px;
        }
        table {
            width: 100%;
        }
        td {
            padding: 10px;
        }
        label {
            font-weight: bold;
        }
        input[type="text"],
        input[type="email"],
        input[type="number"],
        input[type="date"],
        input[type="password"],
        textarea, select {
            width: 100%;
            padding: 10px;
            margin-top: 4px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        .err {
            color: red;
            font-size: 13px;
        }
        .btn-group {
            display: flex;
            justify-content: space-between;
            gap: 10px;
        }
        input[type="submit"],
        input[type="reset"] {
            flex: 1;
            padding: 12px;
            font-weight: 600;
            font-size: 15px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: 0.3s;
        }
        input[type="submit"] {
            background-color: #0077cc;
            color: white;
        }
        input[type="submit"]:hover {
            background-color: #005fa3;
        }
        input[type="reset"] {
            background-color: #6c757d;
            color: white;
        }
        input[type="reset"]:hover {
            background-color: #545b62;
        }
        .experience-container {
            position: relative;
        }
        .experience-hint {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            color: #999;
            font-size: 12px;
            pointer-events: none;
        }
    </style>
    <script>
        function validatePhoneNumber(input) {
            const value = input.value.trim();
            const errorElement = document.getElementById('err_contact');
            input.value = value.replace(/\D/g, '');
            if (input.value.length > 10) input.value = input.value.slice(0, 10);
            errorElement.innerText = input.value.length !== 10 ? "Phone number must be exactly 10 digits" : "";
        }

        function validateEmail(input) {
            const email = input.value.trim();
            const errElement = document.getElementById("err_email");
            const pattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            errElement.innerText = !pattern.test(email) ? "Enter a valid email address." :
                (!email.endsWith(".com") ? "Email must end with '.com'" : "");
        }

        function verifyText(e, err) {
            document.getElementById(err).innerHTML = "";
            var code = e.keyCode || e.which;
            var character = String.fromCharCode(code);
            var AllowRegex = /^[\ba-zA-Z\s-]$/;
            if (!AllowRegex.test(character)) {
                document.getElementById(err).innerHTML = "Only Text Values";
                return false;
            }
            return true;
        }

        function validatePassword(input) {
            const password = input.value;
            const errElement = document.getElementById('err_pwd');
            if (password.length < 8) {
                errElement.innerText = "Password must be at least 8 characters.";
                return;
            }
            const hasUpper = /[A-Z]/.test(password);
            const hasLower = /[a-z]/.test(password);
            const hasDigit = /\d/.test(password);
            const hasSpecial = /[\W_]/.test(password);
            errElement.innerText = (hasUpper + hasLower + hasDigit + hasSpecial) < 3 ?
                "Password must contain 3 of: uppercase, lowercase, number, special char." : "";
        }

        function confirmPasswordMatch() {
            const pwd = document.getElementById("std_password").value;
            const cpwd = document.getElementById("std_cpassword").value;
            const errElement = document.getElementById('err_cpwd');
            errElement.innerText = pwd !== cpwd ? "Passwords do not match." : "";
        }

        function validateWardNo(input) {
            const value = input.value.trim();
            const err = document.getElementById("err_ward");
            input.value = value.replace(/\D/g, '').slice(0, 3);
            err.innerText = value === "" || isNaN(value) ? "Enter a valid Ward No" : "";
        }

        function validateEmployeeNo(input) {
            const value = input.value.trim();
            const err = document.getElementById("err_empid");
            input.value = value.replace(/\D/g, '').slice(0, 11);
            err.innerText = input.value.length !== 11 ? "Employee No must be exactly 11 digits." : "";
        }

        function validatePlace(input) {
            const err = document.getElementById("err_place");
            err.innerText = /^[a-zA-Z\s]+$/.test(input.value.trim()) ? "" : "Only letters allowed in Place.";
        }

        function validateDistrict() {
            const district = document.getElementById("health_district").value;
            const errElement = document.getElementById('err_district');
            errElement.innerText = district === "" ? "Please select a district" : "";
        }

        function validateExperience(input) {
            const value = input.value.trim();
            const err = document.getElementById("err_exp");
            
            // Clear non-digits
            input.value = value.replace(/\D/g, '');
            
            if (input.value === "") {
                err.innerText = "Please enter years of experience";
            } else if (parseInt(input.value) > 50) {
                err.innerText = "Experience cannot exceed 50 years";
            } else {
                err.innerText = "";
            }
        }

        function validateForm() {
            const fields = ['err_contact', 'err_email', 'err_name', 'err_ward', 'err_empid', 'err_place', 'err_district', 'err_exp'];
            for (let i = 0; i < fields.length; i++) {
                if (document.getElementById(fields[i])?.innerText !== '') {
                    alert("Please fix the errors before submitting.");
                    return false;
                }
            }
            return true;
        }
    </script>
</head>

<body>
    <div class="form-container">
        <h1>HEALTHCARE WORKER REGISTRATION</h1>
        <form action="" method="post" enctype="multipart/form-data" onsubmit="return validateForm();">
            <table>
                <tr>
                    <td><label>Employee No</label></td>
                    <td>
                        <input type="text" name="employee_no" oninput="validateEmployeeNo(this);" required>
                        <span id="err_empid" class="err"></span>
                    </td>
                </tr>
                <tr>
                    <td><label>NAME</label></td>
                    <td>
                        <input type="text" name="health_name" required onkeypress="return verifyText(event,'err_name');">
                        <span id="err_name" class="err"></span>
                    </td>
                </tr>
                <tr>
                    <td><label>DOB</label></td>
                    <td><input type="date" name="health_dob" required></td>
                </tr>
                <tr>
                    <td><label>EMAIL</label></td>
                    <td>
                        <input type="email" name="health_email" id="email" oninput="validateEmail(this);" required>
                        <div id="err_email" class="err"></div>
                    </td>
                </tr>
                <tr>
                    <td><label>CONTACT NO</label></td>
                    <td>
                        <input type="text" name="health_contact" id="std_contact" oninput="validatePhoneNumber(this);" required>
                        <div id="err_contact" class="err"></div>
                    </td>
                </tr>
                <tr>
                    <td><label>PLACE</label></td>
                    <td>
                        <input type="text" name="health_place" oninput="validatePlace(this);" required>
                        <span id="err_place" class="err"></span>
                    </td>
                </tr>
                <tr>
                    <td><label>DISTRICT</label></td>
                    <td>
                        <select name="health_district" id="health_district" onchange="validateDistrict();" required>
                            <option value="">Select District</option>
                            <option value="Thiruvananthapuram">Thiruvananthapuram</option>
                            <option value="Kollam">Kollam</option>
                            <option value="Pathanamthitta">Pathanamthitta</option>
                            <option value="Alappuzha">Alappuzha</option>
                            <option value="Kottayam">Kottayam</option>
                            <option value="Idukki">Idukki</option>
                            <option value="Ernakulam">Ernakulam</option>
                            <option value="Thrissur">Thrissur</option>
                            <option value="Palakkad">Palakkad</option>
                            <option value="Malappuram">Malappuram</option>
                            <option value="Kozhikode">Kozhikode</option>
                            <option value="Wayanad">Wayanad</option>
                            <option value="Kannur">Kannur</option>
                            <option value="Kasaragod">Kasaragod</option>
                        </select>
                        <span id="err_district" class="err"></span>
                    </td>
                </tr>
                <tr>
                    <td><label>EXPERIENCE</label></td>
                    <td>
                        <div class="experience-container">
                            <input type="text" name="health_experience" oninput="validateExperience(this);" placeholder="Enter years of experience" required>
                            <span class="experience-hint">year(s)</span>
                        </div>
                        <span id="err_exp" class="err"></span>
                    </td>
                </tr>
                <tr>
                    <td><label>WARD NO</label></td>
                    <td>
                        <input type="text" name="ward_no" oninput="validateWardNo(this);" required>
                        <span id="err_ward" class="err"></span>
                    </td>
                </tr>
                <tr>
                    <td><label>ADDRESS</label></td>
                    <td><textarea name="health_address" required></textarea></td>
                </tr>
                <tr>
                    <td><label>PASSWORD:</label></td>
                    <td>
                        <input type="password" name="health_password" id="std_password" oninput="validatePassword(this);" required>
                        <div id="err_pwd" class="err"></div>
                    </td>
                </tr>
                <tr>
                    <td><label>CONFIRM PASSWORD:</label></td>
                    <td>
                        <input type="password" id="std_cpassword" oninput="confirmPasswordMatch();" required>
                        <div id="err_cpwd" class="err"></div>
                    </td>
                </tr>
                <tr>
                    <td><label>Profile Photo:</label></td>
                    <td><input type="file" name="health_image" required></td>
                </tr>
                <tr>
                    <td colspan="2" class="btn-group">
                        <input type="submit" value="Submit">
                        <input type="reset" value="Reset">
                    </td>
                </tr>
            </table>
        </form>
    </div>
</body>
</html>


<?php
$fldr = "../uploads";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fldr = "../uploads";
    $allowedExts = array("jpg", "jpeg", "png", "gif");
    $extension = pathinfo($_FILES['health_image']['name'], PATHINFO_EXTENSION);
    $size = $_FILES["health_image"]["size"];

    if ($size > 5000000) {
        die("File Size is " . ($size / 1000000) . "MB. Max allowed is 5MB");
    }

    if ((($_FILES["health_image"]["type"] == "image/jpg")
        || ($_FILES["health_image"]["type"] == "image/jpeg")
        || ($_FILES["health_image"]["type"] == "image/png")
        || ($_FILES["health_image"]["type"] == "image/gif"))
        && in_array($extension, $allowedExts)) {

        if ($_FILES["health_image"]["error"] > 0) {
            echo "File Upload Error: " . $_FILES["health_image"]["error"];
        } else {
            $img_name = time() . "_" . $_FILES["health_image"]["name"]; // Unique name
            move_uploaded_file($_FILES["health_image"]["tmp_name"], "$fldr/$img_name");

            // Get Form Data
            $employeeno = $_POST["employee_no"];
            $name = $_POST["health_name"];
            $dob = $_POST["health_dob"];
            $email = $_POST["health_email"];
            $contact = $_POST["health_contact"];
            $place = $_POST["health_place"];
            $district = $_POST["health_district"];
            $experience = $_POST["health_experience"];
            $wardno = $_POST["ward_no"];
            $address = $_POST["health_address"];
            $password = $_POST["health_password"]; // This is now used below
            $image = $_POST["health_image"];

            // Insert into tbl_healthcare (added password column)
            $sql = "INSERT INTO tbl_healthcare 
                (employee_no, name, dob, email, phone_no, place_area, district, experience, ward_no, address, health_image)
                VALUES 
                ('$employeeno', '$name', '$dob', '$email', '$contact', '$place', '$district', '$experience', '$wardno', '$address', '$img_name')";
            setDatas($sql);

            // Insert into tbl_login
            $sql2 = "INSERT INTO tbl_login(username, password, user_type, status)
                    VALUES('$email', '$password', 'healthcare', 1)";
            setDatas($sql2);

            msgBox("Successfully Registered!");
            nextPage("login.php");
        }
    } else {
        echo "Invalid File Type";
    }
}
?>