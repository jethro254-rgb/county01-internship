<?php
include "config/db.php";

if (isset($_POST['verify'])) {

    $email = trim($_POST['email'] ?? '');
    $otp   = trim($_POST['otp'] ?? '');

    if ($email === '' || $otp === '') {
        $_SESSION['otp_error'] = "Invalid verification request.";
        header("Location: verify.php");
        exit;
    }
    $q = $conn->query("SELECT * FROM applicants WHERE email='$email'");

    if ($q->num_rows == 0) {
        $_SESSION['otp_error'] = "Account not found.";
        header("Location: verify.php");
        exit;
    }

    $user = $q->fetch_assoc();

    if ($user['verification_code'] != $otp) {
        $_SESSION['otp_error'] = "Incorrect verification code.";
        header("Location: verify.php?email=$email");
        exit;
    }

    // ✅ Verify user
    $conn->query("UPDATE applicants 
                  SET verified=1, verification_code=NULL 
                  WHERE email='$email'");

    header("Location: login.php?verified=success");
    exit;
}