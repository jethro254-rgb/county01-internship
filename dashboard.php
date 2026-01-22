<?php
include "config/db.php";
if(!isset($_SESSION['user'])) header("Location: login.php");
?>
<head><link rel="stylesheet" href="css/styles.css"></head>
<h2>Applicant Dashboard</h2>
<a href="apply.php">Apply for Internship</a> |
