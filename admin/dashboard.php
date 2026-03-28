<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

include("../config/db.php");

$result = $conn->query("SELECT * FROM programmes");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../public/style.css">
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


<div class="dashboard">
    <h1>Admin Dashboard</h1>

    <a href="add_programme.php" class="add-btn">+ Add Programme</a>

    <div class="programme-list">

        <?php while($row = $result->fetch_assoc()): ?>

            <div class="programme-card">
                <h2><?php echo $row['ProgrammeName']; ?></h2>

                <div class="actions">
                    <a href="edit_programme.php?id=<?php echo $row['ProgrammeID']; ?>" class="edit-btn">Edit</a>
                    <a href="delete_programme.php?id=<?php echo $row['ProgrammeID']; ?>" class="delete-btn">Delete</a>
                </div>
            </div>

        <?php endwhile; ?>

    </div>
</div>

</body>
</html>