
<!DOCTYPE html>
<html>
<head><title>Registration Form</title></head>
<body>

<h2>Registration Form</h2>

<form method="POST">
    <input type="text" name="name" placeholder="Name" required><br>
    <input type="email" name="email" placeholder="Email" required><br>
    <input type="text" name="phone" placeholder="Phone" required><br>
    <input type="password" name="password" placeholder="Password" required><br>
    <input type="password" name="confirm" placeholder="Confirm Password" required><br>
    <input type="submit" name="submit" value="Register">
</form>

<?php
if(isset($_POST['submit'])) {
    $name=trim($_POST['name']);
    $email=trim($_POST['email']);
    $phone=$_POST['phone'];
    $pass=$_POST['password'];
    $confirm=$_POST['confirm'];
    $errors=[];

    if(empty($name)) $errors[]="Name is required";
    if(!filter_var($email,FILTER_VALIDATE_EMAIL)) $errors[]="Invalid email";
    if(!preg_match("/^[0-9]{10}$/",$phone)) $errors[]="Phone must have 10 digits";
    if(strlen($pass)<6) $errors[]="Password must have 6 characters";
    if($pass!=$confirm) $errors[]="Passwords do not match";

    if($errors)
        foreach($errors as $e) echo "<p>$e</p>";
    else echo "<h3>Registration Successful!</h3>";
}
?>

</body>
</html>
