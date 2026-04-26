<?php
include "db.php";

$msg = "";

if (isset($_POST['register'])) {

    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Check if email already exists
    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

    if (mysqli_num_rows($check) > 0) {
        $msg = "Email already registered!";
    } else {

        // Save user
        $sql = "INSERT INTO users(fullname,email,password)
                VALUES('$fullname','$email','$password')";

        if (mysqli_query($conn, $sql)) {
            $msg = "Registration successful! You can login now.";
        } else {
            $msg = "Registration failed!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register - Family Cloud Storage</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="auth-container">
    <div class="auth-box">
        <h2>Create Account</h2>
        <p>Family Cloud Storage</p>

        <?php if($msg != "") { ?>
            <div class="message"><?php echo $msg; ?></div>
        <?php } ?>

        <form method="POST">
            <input type="text" name="fullname" placeholder="Full Name" required>

            <input type="email" name="email" placeholder="Email Address" required>

            <input type="password" name="password" placeholder="Password" required>

            <button type="submit" name="register">Register</button>
        </form>

        <p class="bottom-text">
            Already have account?
            <a href="login.php">Login</a>
        </p>
    </div>
</div>

</body>
</html>