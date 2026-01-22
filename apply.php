<?php
session_start();
include "config/db.php";

/* 🚨 Protect page */
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

/* ✅ Logged-in applicant ID */
$applicant_id = $_SESSION['user'];

$message = "";

if (isset($_POST['apply'])) {

    $course = trim($_POST['course']);
    $inst   = trim($_POST['institution']);

    /* 📂 Upload paths */
    $uploadDir = "uploads/documents/";
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $cv  = $uploadDir . time() . "_cv_" . basename($_FILES['cv']['name']);
    $idc = $uploadDir . time() . "_id_" . basename($_FILES['id_copy']['name']);

    move_uploaded_file($_FILES['cv']['tmp_name'], $cv);
    move_uploaded_file($_FILES['id_copy']['tmp_name'], $idc);

    /* ✅ Correct applicant_id used */
    $sql = "INSERT INTO applications 
            (applicant_id, course, institution, cv, id_copy)
            VALUES ('$applicant_id', '$course', '$inst', '$cv', '$idc')";

    if ($conn->query($sql)) {
        $message = "Application submitted successfully.";
    } else {
        $message = "Application failed. Try again.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>

<form method="POST" enctype="multipart/form-data">
    <h2>Internship Application</h2>

    <?php if ($message): ?>
        <p class="success"><?php echo $message; ?></p>
    <?php endif; ?>

    <input name="course" placeholder="Course" required>
    <input name="institution" placeholder="Institution" required>

    <input type="file" name="cv" required>
    <input type="file" name="id_copy" required>

    <button name="apply">Submit</button>

    <p>
        <a href="dashboard.php">Dashboard</a> |
        <a href="logout.php">Logout</a>
    </p>
</form>

</body>
</html>
