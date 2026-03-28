<?php
session_start();
include("../config/db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $result = $conn->query("SELECT * FROM adminusers WHERE email='$email' AND password='$password'");

    if ($result->num_rows > 0) {
        $_SESSION['admin'] = $email;
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid login credentials";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <link rel="stylesheet" href="/student_hub/public/style.css">
</head>
<body>
<div class="navbar">
    <h2 class="logo">UniHub</h2>

    <div class="nav-links">

        <a href="../index.php">Home</a>
        <a href="#">About</a>
        <a href="#">Admissions</a>
        <a href="#">Academics</a>
        <a href="#">Contact</a>
    </div>

    
</div>


<div class="login-container">
    <div class="login-card">
        <h2>Admin Login</h2>

        <?php if(isset($error)): ?>
            <p class="error"><?php echo $error; ?></p>
        <?php endif; ?>

        <form method="POST">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>

            <button type="submit">Login</button>
        </form>
    </div>
</div>

</body>
</html>