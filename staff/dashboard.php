<?php
include("../config/db.php");


$staff_id = 14;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Staff Dashboard</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(to bottom, #6a0dad, #b565a7);
            color: white;
        }

        .navbar {
            background: rgba(255,255,255,0.1);
            padding: 15px 30px;
        }

        .logo {
            margin: 0;
        }

        .container {
            padding: 40px;
        }

        h1 {
            margin-bottom: 10px;
        }

        h2 {
            margin-top: 30px;
        }

        .card {
            background: rgba(255, 255, 255, 0.15);
            padding: 20px;
            margin: 15px 0;
            border-radius: 12px;
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
            background: rgba(255, 255, 255, 0.25);
        }

        a {
            text-decoration: none;
            color: white;
            display: block;
        }
    </style>

</head>
<body>

<div class="navbar">
    <h2 class="logo">UniHub</h2>
</div>

<div class="container">

    <h1>Staff Dashboard</h1>

    
    <h2>My Modules</h2>

    <?php
    $result = $conn->query("
        SELECT * FROM modules 
        WHERE ModuleLeaderID = $staff_id
    ");

    if ($result->num_rows > 0):
        while($row = $result->fetch_assoc()):
    ?>

        <a href="../pages/programme.php?id=<?php echo $row['ModuleID']; ?>">
            <div class="card">
                <h3><?php echo $row['ModuleName']; ?></h3>
            </div>
        </a>

    <?php 
        endwhile;
    else:
        echo "<p>No modules assigned.</p>";
    endif;
    ?>


    
    <h2>Programmes Using My Modules</h2>

    <?php
    $result = $conn->query("
        SELECT DISTINCT p.ProgrammeID, p.ProgrammeName
        FROM programmes p
        JOIN programmemodules pm ON p.ProgrammeID = pm.ProgrammeID
        JOIN modules m ON pm.ModuleID = m.ModuleID
        WHERE m.ModuleLeaderID = $staff_id
    ");

    if ($result->num_rows > 0):
        while($row = $result->fetch_assoc()):
    ?>

        <a href="../pages/programme.php?id=<?php echo $row['ProgrammeID']; ?>">
            <div class="card">
                <h3><?php echo $row['ProgrammeName']; ?></h3>
            </div>
        </a>

    <?php 
        endwhile;
    else:
        echo "<p>No programmes found.</p>";
    endif;
    ?>

</div>

</body>
</html>