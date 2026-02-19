<?php
session_start();
include('../common/top.php');
include('../shares/db/mydatabase.inc');
$error = '';
?>
<!DOCTYPE html>
<html>
<head>
    <title>PATIENT REGISTRATION</title>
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
        table { width: 100%; }
        td { padding: 10px; }
        label { font-weight: bold; }
        input[type="text"],
        input[type="email"],
        input[type="date"],
        input[type="password"],
        textarea,select {
            width: 100%;
            padding: 10px;
            margin-top: 4px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        .err { color: red; font-size: 13px; }
        .btn-group {
            display: flex;
            justify-content: space-between;
            gap: 10px;
        }
        input[type="submit"], input[type="reset"] {
            flex: 1;
            padding: 12px;
            font-weight: 600;
            font-size: 15px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: 0.3s;
        }
        input[type="submit"] { background-color: #0077cc; color: white; }
        input[type="submit"]:hover { background-color: #005fa3; }
        input[type="reset"] { background-color: #6c757d; color: white; }
        input[type="reset"]:hover { background-color: #545b62; }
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

        function validatePlace(input) {
            const err = document.getElementById("err_place");
            err.innerText = /^[a-zA-Z\s]+$/.test(input.value.trim()) ? "" : "Only letters allowed in Place.";
        }

        function validateWardNo(input) {
            const value = input.value.trim();
            const err = document.getElementById("err_ward");
            input.value = value.replace(/\D/g, '').slice(0, 3);
            err.innerText = value === "" || isNaN(value) ? "Enter a valid Ward No" : "";
        }

        function validatePincode(input) {
            const value = input.value.trim();
            const err = document.getElementById("err_pincode");
            input.value = value.replace(/\D/g, '').slice(0, 6);
            err.innerText = input.value.length !== 6 ? "Pincode must be exactly 6 digits." : "";
        }

        function validateDistrict() {
            const district = document.getElementById("district").value;
            const errElement = document.getElementById('err_district');
            errElement.innerText = district === "" ? "Please select a district" : "";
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

        function validateName(input) {
            const err = document.getElementById("err_name");
            err.innerText = /^[a-zA-Z\s]+$/.test(input.value.trim()) ? "" : "Only letters and spaces allowed in Name.";
        }

        function validateCategory() {
            const category = document.getElementById("category").value;
            const errElement = document.getElementById('err_category');
            errElement.innerText = category === "" ? "Please select a category" : "";
        }

        function validateDOB(input) {
            const dob = new Date(input.value);
            const today = new Date();
            const age = today.getFullYear() - dob.getFullYear();
            const errElement = document.getElementById('err_dob');
            
            if (dob > today) {
                errElement.innerText = "Date of birth cannot be in the future.";
            } else if (age > 120) {
                errElement.innerText = "Age cannot exceed 120 years.";
            } else {
                errElement.innerText = "";
            }
        }

        function validateAddress(input) {
            const address = input.value.trim();
            const errElement = document.getElementById('err_address');
            errElement.innerText = address.length < 10 ? "Address must be at least 10 characters long." : "";
        }

        function validateForm() {
            // Validate all fields
            validateName(document.querySelector('input[name="patient_name"]'));
            validateDOB(document.querySelector('input[name="dob"]'));
            validateWardNo(document.querySelector('input[name="ward_no"]'));
            validatePlace(document.querySelector('input[name="place"]'));
            validateDistrict();
            validatePincode(document.querySelector('input[name="pincode"]'));
            validateAddress(document.querySelector('textarea[name="address"]'));
            validateCategory();
            validatePhoneNumber(document.querySelector('input[name="contact"]'));
            validateEmail(document.querySelector('input[name="email"]'));
            validatePassword(document.querySelector('input[name="password"]'));
            confirmPasswordMatch();

            // Check for any errors
            const errors = document.querySelectorAll('.err');
            for (let i = 0; i < errors.length; i++) {
                if (errors[i].innerText !== "") {
                    alert("Please fix all errors before submitting.");
                    return false;
                }
            }
            
            return true;
        }

        // Real-time validation triggers
        document.addEventListener('DOMContentLoaded', function() {
            // Add event listeners for real-time validation
            document.querySelector('input[name="patient_name"]').addEventListener('input', function() {
                validateName(this);
            });
            
            document.querySelector('input[name="dob"]').addEventListener('change', function() {
                validateDOB(this);
            });
            
            document.querySelector('textarea[name="address"]').addEventListener('input', function() {
                validateAddress(this);
            });
            
            document.getElementById('category').addEventListener('change', function() {
                validateCategory();
            });
        });
    </script>
</head>

<body>
    <div class="form-container">
        <h1>PATIENT REGISTRATION</h1>
        <form action="" method="post" enctype="multipart/form-data" onsubmit="return validateForm();">
            <table>
                <tr>
                    <td><label>NAME</label></td>
                    <td>
                        <input type="text" name="patient_name" required onkeypress="return verifyText(event,'err_name');">
                        <span id="err_name" class="err"></span>
                    </td>
                </tr>
                <tr>
                    <td><label>DOB</label></td>
                    <td><input type="date" name="dob" required></td>
                </tr>
                <tr>
                    <td><label>WARD NO</label></td>
                    <td>
                        <input type="text" name="ward_no" oninput="validateWardNo(this);" required>
                        <span id="err_ward" class="err"></span>
                    </td>
                </tr>
                <tr>
                    <td><label>PLACE</label></td>
                    <td>
                        <input type="text" name="place" oninput="validatePlace(this);" onkeypress="return verifyText(event,'err_place');" required>
                        <span id="err_place" class="err"></span>
                    </td>
                </tr>
                <tr>
                    <td><label>DISTRICT</label></td>
                    <td>
                        <select name="district" id="district" onchange="validateDistrict();" required>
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
                    <td><label>PINCODE</label></td>
                    <td>
                        <input type="text" name="pincode" oninput="validatePincode(this);" required>
                        <span id="err_pincode" class="err"></span>
                    </td>
                </tr>
                <tr>
                    <td><label>ADDRESS</label></td>
                    <td><textarea name="address" required></textarea></td>
                </tr>
                <tr>
                    <td><label>CATEGORY</label></td>
                    <td><select name="category" required>
                        <option value="Pregnant Woman">Pregnant Woman</option>
                        <option value="Lactating Mother">Lactating Mother</option>
                        <option value="Elderly">Elderly (60+ years)</option>
                        <option value="Special Needs / Disabled">Special Needs / Disabled</option>
                        </select></td>
                </tr>
                <tr>
                    <td><label>CONTACT NO</label></td>
                    <td>
                        <input type="text" name="contact" id="std_contact" oninput="validatePhoneNumber(this);" required>
                        <div id="err_contact" class="err"></div>
                    </td>
                </tr>
                <tr>
                    <td><label>EMAIL</label></td>
                    <td>
                        <input type="email" name="email" oninput="validateEmail(this);" required>
                        <div id="err_email" class="err"></div>
                    </td>
                </tr>
                <tr>
                    <td><label>PASSWORD:</label></td>
                    <td>
                        <input type="password" name="password" id="std_password" oninput="validatePassword(this);" required>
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
                    <td><input type="file" name="patient_image" required></td>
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
    $allowedExts = array("jpg", "jpeg", "png", "gif");
    $extension = pathinfo($_FILES['patient_image']['name'], PATHINFO_EXTENSION);
    $size = $_FILES["patient_image"]["size"];

    if ($size > 5000000) {
        die("File Size is " . ($size / 1000000) . "MB. Max allowed is 5MB");
    }

    if ((($_FILES["patient_image"]["type"] == "image/jpg")
        || ($_FILES["patient_image"]["type"] == "image/jpeg")
        || ($_FILES["patient_image"]["type"] == "image/png")
        || ($_FILES["patient_image"]["type"] == "image/gif"))
        && in_array($extension, $allowedExts)) {

        if ($_FILES["patient_image"]["error"] > 0) {
            echo "File Upload Error: " . $_FILES["patient_image"]["error"];
        } else {
            $img_name = time() . "_" . $_FILES["patient_image"]["name"];
            move_uploaded_file($_FILES["patient_image"]["tmp_name"], "$fldr/$img_name");

            // Get Form Data
            $name     = $_POST["patient_name"];
            $dob      = $_POST["dob"];
            $ward     = $_POST["ward_no"];
            $place    = $_POST["place"];
            $district = $_POST["district"];
            $pincode  = $_POST["pincode"];
            $address  = $_POST["address"];
            $category = $_POST["category"];
            $contact  = $_POST["contact"];
            $email    = $_POST["email"];
            $password = $_POST["password"];

          
            $sql = "INSERT INTO tbl_patients 
                (name, dob, ward_no, place, district, pincode, address, category, contact, email, patient_image)
                VALUES 
                ('$name', '$dob', '$ward', '$place', '$district', '$pincode', '$address', '$category', '$contact', '$email', '$img_name')";
            setDatas($sql);

            // Insert into tbl_login (for login only)
            $sql2 = "INSERT INTO tbl_login(username, password, user_type, status)
                    VALUES('$email', '$password', '$category', 1)";
            setDatas($sql2);

            msgBox("Successfully Registered!");
            nextPage("login.php");
        }
    } else {
        echo "Invalid File Type";
    }
}
?>
