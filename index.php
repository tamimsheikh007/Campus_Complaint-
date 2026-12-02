<?php
include "config.php";
include "notice_functions.php";
include "header.php";
?>
<div class="hero">
    <h1>Report Campus Problems Easily</h1>
    <?php 
    if (!isset($_SESSION['student_id']) && !isset($_SESSION['admin_id'])) 
    { ?>
        <a href="register.php" class="btn">Get Started</a>
        <a href="login.php" class="btn btn-light">Login</a>
    <?php 
    } 
    elseif (isset($_SESSION['student_id'])) 
    { ?>
        <a href="submit_complaint.php" class="btn">Submit a Complaint</a>
    <?php 
    }
    else 
    { ?>
        <a href="admin_dashboard.php" class="btn">Go to Dashboard</a>
    <?php 
    } ?>
</div>
<?php
// student login thakle latest notice dekhabo
if (isset($_SESSION['student_id']))
{
    echo "<div class='home-notice'>";
    show_notice_box(get_latest_notice($conn));
    echo "</div>";
}
?>
<div class="cards">
    <div class="card"><h3>1. Register</h3><p>Create your student account.</p></div>
    <div class="card"><h3>2. Submit</h3><p>Write your complaint with location.</p></div>
    <div class="card"><h3>3. Track</h3><p>See Pending, Under Review, Resolved or Rejected status.</p></div>
</div>
<div class="guidelines">
    <h3>Complaint Guidelines</h3>
    <ul>
        <li>Register with your university email (name@uttarauniversity.edu.bd).</li>
        <li>Write a clear title and choose the correct category.</li>
        <li>Describe the problem with the exact location (building, room number).</li>
        <li>When the admin replies, you will get an email on your university email address.</li>
        <li>You can download your complaint report as PDF from My Complaints page.</li>
    </ul>
</div>
<?php include "footer.php"; ?>