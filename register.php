<?php
include "config.php";
$error = "";
$success = "";
if (isset($_POST['register'])) 
{
    $name       = trim($_POST['name']);
    $student_id = trim($_POST['student_id']);
    $email      = strtolower(trim($_POST['email']));
    $password   = $_POST['password'];

    // JS bondho thakleo PHP te abar check kori
    $domain = "@uttarauniversity.edu.bd";
    $is_uni_email = (filter_var($email, FILTER_VALIDATE_EMAIL) && substr($email, -strlen($domain)) == $domain);

    $stmt = mysqli_prepare($conn, "SELECT id FROM students WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);

    if (!$is_uni_email)
    {
        $error = "Only university email (@uttarauniversity.edu.bd) is allowed.";
    }
    elseif (strlen($password) < 6)
    {
        $error = "Password must be at least 6 characters.";
    }
    elseif (mysqli_stmt_num_rows($stmt) > 0) 
    {
        $error = "This email is already registered.";
    } 
    else 
    {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt2 = mysqli_prepare($conn, "INSERT INTO students (name, student_id, email, password) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt2, "ssss", $name, $student_id, $email, $hashed);
        if (mysqli_stmt_execute($stmt2)) 
        {
            $success = "Registration successful! You can login now.";
        } 
        else 
        {
            $error = "Something went wrong. Try again.";
        }
    }
}
include "header.php";
?>
<div class="form-box">
    <h2>Student Registration</h2>
    <?php if ($error != "") echo "<p class='alert error'>$error</p>"; ?>
    <?php if ($success != "") echo "<p class='alert success'>$success</p>"; ?>
    <form method="POST" onsubmit="return validateRegister()">
        <label>Full Name</label>
        <input type="text" name="name" id="name">
        <label>Student ID</label>
        <input type="text" name="student_id" id="student_id">
        <label>Email</label>
        <input type="text" name="email" id="email" placeholder="name@uttarauniversity.edu.bd">
        <label>Password</label>
        <input type="password" name="password" id="password">
        <label>Confirm Password</label>
        <input type="password" id="confirm_password">
        <p id="js-error" class="alert error" style="display:none;"></p>
        <button type="submit" name="register" class="btn">Register</button>
    </form>
    <p class="small">Already have an account? <a href="login.php">Login</a></p>
</div>
<?php include "footer.php"; ?>