<html>
<head>
    <title>VACCINATION RECORD</title>
</head>
<style>
/* General Styles */
body {
    font-family: 'Arial', sans-serif;
    background-color: #f0f8ff;
    margin: 0;
    padding: 20px;
    color: #333;
}

center {
    display: block;
    text-align: center;
}

h1 {
    color: #2c6b9e;
    margin-bottom: 25px;
    text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
}

/* Form Styles */
form {
    background-color: white;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
    max-width: 500px;
    margin: 0 auto;
}

table {
    width: 100%;
    border-collapse: collapse;
}

tr {
    margin-bottom: 15px;
    display: block;
}

td {
    padding: 8px 0;
}

label {
    display: block;
    text-align: right;
    padding-right: 15px;
    font-weight: bold;
    color: #2c6b9e;
}

/* Input Styles */
input[type="text"],
input[type="date"],
input[type="number"] {
    width: 100%;
    padding: 10px;
    border: 2px solid #cde0f0;
    border-radius: 5px;
    font-size: 16px;
    transition: border-color 0.3s;
    box-sizing: border-box;
}

input[type="text"]:focus,
input[type="date"]:focus,
input[type="number"]:focus {
    border-color: #2c6b9e;
    outline: none;
}

/* Button Styles */
input[type="submit"],
input[type="reset"] {
    padding: 12px 25px;
    border: none;
    border-radius: 5px;
    font-size: 16px;
    cursor: pointer;
    transition: background-color 0.3s;
    margin-top: 15px;
}

input[type="submit"] {
    background-color: #2c6b9e;
    color: white;
}

input[type="submit"]:hover {
    background-color: #1f4e77;
}

input[type="reset"] {
    background-color: #f2f2f2;
    color: #333;
    margin-left: 10px;
}

input[type="reset"]:hover {
    background-color: #e6e6e6;
}

/* Responsive Design */
@media (max-width: 600px) {
    form {
        padding: 15px;
    }
    
    label {
        text-align: left;
        padding-right: 0;
        padding-bottom: 5px;
    }
    
    tr {
        margin-bottom: 10px;
    }
}
</style>
<body>
    <center>
<h1>VACCINATION RECORD</h1>

<form action="" method="post">

<table>



<tr><td><label>VACCINE NAME</label></td><td><input type="text" name="vaccine_name" required></td></tr>

<tr><td><label>TIME OF VACCINE</label></td><td><input type="text" name="time_of_vaccine" required></td></tr>

<tr><td><label>SCHEDULED DATE</label></td><td><input type="date" name="scheduled_date" required></td></tr>

<tr><td><label>STATUS</label></td><td><input type="number" name="status" required></td></tr>

<tr><td><input type="submit"></td><td><input type="reset" value="Reset"></td></tr>

</table>
</form>
</center>
</body>
</html>
