<?php
include "config/db.php"; // session already started here

$message = "";

if (isset($_POST['login'])) {

    $email = trim($_POST['email']);
    $pass  = $_POST['password'];

    // Check if email exists
    $q = $conn->query("SELECT * FROM applicants WHERE email='$email'");

    // ❌ Email NOT found → redirect to register
    if ($q->num_rows == 0) {
        header("Location: register.php?account=notfound");
        exit;
    }

    $u = $q->fetch_assoc();

    // ❌ Not verified
    if ($u['verified'] != 1) {
        $message = "Please verify your email before logging in.";
    }
    // ❌ Wrong password
    elseif (!password_verify($pass, $u['password'])) {
        $message = "Incorrect password. Try again.";
    }
    // ✅ Success
    else {
        $_SESSION['user'] = $u['id'];
        header("Location: dashboard.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login</title>
<link rel="stylesheet" href="css/styles.css">
</head>
<body>

<form method="POST">
<h2>Login</h2>

<?php if ($message): ?>
<p class="error"><?php echo $message; ?></p>
<?php endif; ?>

<input name="email" type="email" placeholder="Email" required>
<input name="password" type="password" placeholder="Password" required>

<button type="submit" name="login">Login</button>

<p>
Don’t have an account?
<a href="register.php">Create one</a>
</p>
</form>

</body>
</html>
