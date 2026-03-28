<?php
include("../config/db.php");

if (!isset($_GET['id'])) {
    die("No programme selected.");
}

$id = $_GET['id'];

/* Get programme details */
$sql = "SELECT * FROM Programmes WHERE ProgrammeID = $id";
$result = $conn->query($sql);
$programme = $result->fetch_assoc();

/* Get modules with year */
$modules_sql = "
SELECT Modules.ModuleName, ProgrammeModules.Year
FROM ProgrammeModules
JOIN Modules ON ProgrammeModules.ModuleID = Modules.ModuleID
WHERE ProgrammeModules.ProgrammeID = $id
ORDER BY Year
";

$modules_result = $conn->query($modules_sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title><?php echo $programme['ProgrammeName']; ?></title>
    <link rel="stylesheet" href="../public/style.css">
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



<h1 class="title"><?php echo $programme['ProgrammeName']; ?></h1>

<div class="programme-container">

    <div class="programme-card">

        <p class="desc"><?php echo $programme['Description']; ?></p>

        <h2>Modules</h2>

        <?php
        $currentYear = 0;
        while($row = $modules_result->fetch_assoc()):
            if ($currentYear != $row['Year']):
                if ($currentYear != 0) echo "</ul>";
                $currentYear = $row['Year'];
                echo "<h3>Year $currentYear</h3><ul>";
            endif;
        ?>
            <li><?php echo $row['ModuleName']; ?></li>
        <?php endwhile; ?>
        </ul>

        <a href="register.php?id=<?php echo $id; ?>" class="btn">
            Register Interest
        </a>

    </div>

</div>
<footer class="footer">

<footer class="footer">
    <div class="footer-content">
        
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