<?php
include "config.php";
$error = "";
if (isset($_POST['login']))
    {
    $email    = trim($_POST['email']);
    $password = $_POST['password'];
    $stmt = mysqli_prepare($conn, "SELECT id, name, password FROM students WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    if ($row && password_verify($password, $row['password'])) 
    {
        $_SESSION['student_id'] = $row['id'];
        $_SESSION['student_name'] = $row['name'];
        header("Location: my_complaints.php");
        exit();
    } 
    else 
    {
        $error = "Wrong email or password.";
    }
}
include "header.php";
?>
<div class="form-box">
    <h2>Student Login</h2>
    <?php if ($error != "") echo "<p class='alert error'>$error</p>"; ?>
    <form method="POST">
        <label>Email</label>
        <input type="text" name="email" required>
        <label>Password</label>
        <input type="password" name="password" required>
        <button type="submit" name="login" class="btn">Login</button>
    </form>
    <p class="small">No account? <a href="register.php">Register here</a></p>
</div>
<?php include "footer.php"; ?>