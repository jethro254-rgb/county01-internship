<?php
include "config/db.php";

$message = "";

// Get email safely
$email = $_GET['email'] ?? '';

if ($email === '')
    die("Invalid access. Please register again.");

// Registration success message
if (isset($_GET['registered']) && $_GET['registered'] === 'success') {
    $message = "Registration successful! Please verify your email.";
}

// OTP error message
if (isset($_SESSION['otp_error'])) {
    $message = $_SESSION['otp_error'];
    unset($_SESSION['otp_error']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Verify Email</title>
<link rel="stylesheet" href="css/styles.css">
</head>
<body>

<form method="POST" action="verify_action.php">
<h2>Email Verification</h2>

<?php if ($message): ?>
<p class="error"><?php echo $message; ?></p>
<?php endif; ?>

<?php if ($email): ?>
    <input type="hidden" name="email" value="<?php echo htmlspecialchars($email); ?>">
<?php else: ?>
    <p class="error">Missing email. Please register again.</p>
<?php endif; ?>

<input type="text" name="otp" placeholder="Enter Verification Code" required>
<button type="submit" name="verify">Verify</button>

</form>

</body>
</html>
