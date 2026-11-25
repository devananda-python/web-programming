
<html>
<head>
<title>Registration Form</title>
<style>
body {
    font-family: Arial;
    background-color: #e6f2ff;
}
form {
    background-color: white;
    width: 300px;
    margin: 50px auto;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 0 10px gray;
}
h2 {
    text-align: center;
    color: #0066cc;
}
input[type="text"],
input[type="password"],
input[type="tel"] {
    width: 100%;
    padding: 10px;
    margin-top: 8px;
    margin-bottom: 15px;
    border: 1px solid gray;
    border-radius: 5px;
    box-sizing: border-box;
}
input[type="submit"] {
    width: 100%;
    padding: 10px;
    background-color: #0066cc;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}
input[type="submit"]:hover {
    background-color: #004d99;
}
</style>
</head>
<body>
<form method="post">
<h2>Registration Form</h2>
Name:
<input type="text" name="name">
Email:
<input type="text" name="email">
Phone Number:
<input type="tel" name="phone">
Password:
<input type="password" name="pass">
<input type="submit" name="submit" value="Register">
</form>
<?php
if(isset($_POST['submit']))
{
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = $_POST['pass'];

    if(empty($name) || empty($email) || empty($phone) || empty($password))
    {
        echo "<h3 style='text-align:center; color:green;'>All fields are required</h3>";
    }
    elseif(!filter_var($email, FILTER_VALIDATE_EMAIL))
    {
        echo "Invalid email";
    }
    else
    {
        echo "<h3 style='text-align:center; color:green;'>Registration Successful</h3>";
    }
}
?>
</body>
</html>

