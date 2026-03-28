<?php
include("../config/db.php");

if (!isset($_GET['id'])) {
    die("Invalid access");
}

$programme_id = $_GET['id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $email = $_POST['email'];

    $stmt = $conn->prepare("
        INSERT INTO InterestedStudents (ProgrammeID, StudentName, Email)
        VALUES (?, ?, ?)
    ");

    $stmt->bind_param("iss", $programme_id, $name, $email);

    if ($stmt->execute()) {

        
        header("Location: ../home.php");
        exit();

    } else {
        echo "Error occurred.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register Interest</title>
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


<div class="form-wrapper">

    <form class="form-card" method="POST">
        <h2>Register Interest</h2>

        <label>Name</label>
        <input type="text" name="name" placeholder="Enter your name" required>

        <label>Email</label>
        <input type="email" name="email" placeholder="Enter your email" required>

        <button type="submit">Submit</button>
    </form>

</div>




</body>
</html>