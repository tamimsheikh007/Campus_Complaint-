<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Campus Complaint System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<nav class="navbar">
    <a href="index.php" class="logo">Campus<span>Care</span></a>
    <div class="menu">
        <a href="index.php">Home</a>
        <?php 
        if (isset($_SESSION['student_id'])) 
        { ?>
            <a href="notices.php">Notices</a>
            <a href="submit_complaint.php">Submit Complaint</a>
            <a href="my_complaints.php">My Complaints</a>
            <a href="logout.php">Logout (<?php echo htmlspecialchars($_SESSION['student_name']); ?>)</a>
        <?php
        } 
        elseif (isset($_SESSION['admin_id']))
        { ?>
            <a href="admin_dashboard.php">Dashboard</a>
            <a href="admin_notices.php">Notices</a>
            <a href="report.php">Reports</a>
            <a href="inbox.php">Inbox</a>
            <a href="logout.php">Logout</a>
        <?php 
        }
        else 
        { ?>
            <a href="login.php">Student Login</a>
            <a href="register.php">Register</a>
            <a href="admin_login.php">Admin</a>
        <?php
        } ?>
    </div>
</nav>
<div class="container">
