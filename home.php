


<?php
include("config/db.php");

$sql = "SELECT * FROM Programmes";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Course Hub</title>
    <link rel="stylesheet" href="public/style.css">
</head>
<body>

<div class="navbar">
    <h2 class="logo">UniHub</h2>

    <div class="nav-links">

        <a href="index.php">Home</a>
        <a href="#">About</a>
        <a href="#">Admissions</a>
        <a href="#">Academics</a>
        <a href="#">Contact</a>
    </div>

    
</div>


<h1 class="title">Available Programmes</h1>

<div class="programmes">

<?php while($row = $result->fetch_assoc()): ?>

    <div class="card">
        <h2><?php echo $row['ProgrammeName']; ?></h2>
        <p><?php echo $row['Description']; ?></p>

        <a href="pages/programme.php?id=<?php echo $row['ProgrammeID']; ?>" class="view-btn">
    View Details
</a>
    </div>

<?php endwhile; ?>

</div>
<footer class="footer">
    <div class="footer-content">
        <h3>UniHub</h3>
        <p>Explore your future with the best programmes and opportunities.</p>

        <div class="footer-links">
            <a href="#">About</a>
            <a href="#">Admissions</a>
            <a href="#">Academics</a>
            <a href="#">Contact</a>
        </div>

        <p class="copy">© 2026 UniHub. All rights reserved.</p>
    </div>
</footer>

</body>
</html>