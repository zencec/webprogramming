
<!DOCTYPE html>
<html>
<head>
    <title>Registration Form</title>

</head>

<body>

<div class="container">

    <h2>Registration Form</h2>

    <form method="POST">

        <input type="text" name="name"
               placeholder="Enter Name" required>

        <input type="email" name="email"
               placeholder="Enter Email" required>

        <input type="text" name="phone"
               placeholder="Enter Phone Number" required>

        <input type="password" name="password"
               placeholder="Enter Password" required>

        <input type="password" name="confirm"
               placeholder="Confirm Password" required>

        <input type="submit" name="submit"
               value="Register">

    </form>

    <?php

    if (isset($_POST['submit'])) {

        $name = trim($_POST['name']);
        $email = trim($_POST['email']);
        $phone = trim($_POST['phone']);
        $password = $_POST['password'];
        $confirm = $_POST['confirm'];

        $errors = [];

        // Name validation
        if (empty($name)) {
            $errors[] = "Name is required";
        }

        // Email validation
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Invalid email address";
        }

        // Phone validation
        if (!preg_match("/^[0-9]{10}$/", $phone)) {
            $errors[] = "Phone number must contain 10 digits";
        }

        // Password validation
        if (strlen($password) < 6) {
            $errors[] = "Password must contain at least 6 characters";
        }

        // Confirm password validation
        if ($password !== $confirm) {
            $errors[] = "Passwords do not match";
        }

        // Display result
        if (count($errors) > 0) {

            foreach ($errors as $error) {
                echo "<p class='error'>$error</p>";
            }

        } else {

            echo "<h3 class='success'>Registration Successful!</h3>";

        }
    }

    ?>

</div>

</body>
</html>
