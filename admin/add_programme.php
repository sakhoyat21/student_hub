<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

include("../config/db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $description = $_POST['description'];

    $sql = "INSERT INTO programmes (ProgrammeName, Description)
            VALUES ('$name', '$description')";

    $conn->query($sql);

    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Programme</title>
    <link rel="stylesheet" href="../public/style.css">
</head>

<body>

<div class="navbar">
    <h2 class="logo">UniHub</h2>
    <div class="nav-links">
        <a href="/student_hub/index.php">Home</a>
        <a href="dashboard.php">Dashboard</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div style="
    position: fixed;
    top: 70px;
    left: 0;
    width: 100%;
    height: calc(100vh - 70px);
    display: flex;
    justify-content: center;
    align-items: center;
">

    <div style="
        width: 600px;
        max-width: 90%;
        padding: 80px;
        
        border-radius: 20px;
        background: rgba(255,255,255,0.15);
        backdrop-filter: blur(10px);
    ">

        <h2 style="text-align:center; font-size:32px; margin-bottom:25px;">
    Add Programme
</h2>

        <form method="POST">

            <input type="text" name="name" placeholder="Programme Name" required
            style="width:100%; padding:15px; margin-bottom:20px; border-radius:10px; border:none;">

            <textarea name="description" placeholder="Description" required
            style="width:100%; padding:15px; margin-bottom:20px; border-radius:10px; border:none;"></textarea>

            <button type="submit"
            style="width:100%; padding:15px; border-radius:10px; border:none; background:black; color:white;">
                Add Programme
            </button>

        </form>

    </div>

</div>

</body>
</html>