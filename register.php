<?php
include "config/db.php";

$message = ""; // default empty

if (isset($_POST['register'])) {

    $name  = trim($_POST['name']);
    $email = trim($_POST['email']);
    $pass  = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $code  = rand(100000, 999999);

    // Check if email already exists
    $check = $conn->query("SELECT id FROM applicants WHERE email='$email'");
    if ($check->num_rows > 0) {
        // Only display message if duplicate found
        $message = "exist";
    } else {
        // Insert new applicant
        $sql = "INSERT INTO applicants (fullname, email, password, verification_code)
                VALUES ('$name', '$email', '$pass', '$code')";

        if ($conn->query($sql)) {
            // Send verification email
            mail($email, "Verification Code", "Your OTP is: $code");

            // Redirect to login or verification page
            header("Location: verify.php?email=$email&registered=success");
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register</title>
<link rel="stylesheet" href="css/styles.css">
</head>
<body>

<form method="POST">
<h2>Applicant Registration</h2>

<!-- Display message only if email exists -->
<?php if ($message === "exist"): ?>
<p style="color:red;">Email already registered!</p>
<?php endif; ?>

<input type="text" name="name" required placeholder="Full Name">
<input type="email" name="email" required placeholder="Email">
<input type="password" name="password" required placeholder="Password">

<button type="submit" name="register">Register</button>

<p>Already registered? <a href="login.php">Login</a></p>
</form>

</body>
</html>
