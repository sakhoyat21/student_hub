<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
?>

<?php
include("../config/db.php");

$id = $_GET['id'];

/* STEP 1: FETCH EXISTING DATA */
$result = $conn->query("SELECT * FROM programmes WHERE ProgrammeID = $id");
$programme = $result->fetch_assoc();

/* STEP 2: UPDATE WHEN FORM SUBMITTED */
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $desc = $_POST['description'];

    $sql = "UPDATE programmes 
            SET ProgrammeName='$name', Description='$desc' 
            WHERE ProgrammeID=$id";

    $conn->query($sql);

    header("Location: dashboard.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Programme</title>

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
            display: flex;
            justify-content: space-between;
        }

        .container {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 80vh;
        }

        .card {
            background: rgba(255,255,255,0.15);
            padding: 40px;
            border-radius: 15px;
            width: 400px;
        }

        h2 {
            margin-bottom: 25px;
            text-align: center;
        }

        input, textarea {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 8px;
            border: none;
            outline: none;
        }

        textarea {
            resize: none;
            height: 100px;
        }

        button {
            width: 100%;
            padding: 12px;
            background: black;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }

        button:hover {
            background: #222;
        }
    </style>
</head>

<body>

<div class="navbar">
    <h2>UniHub</h2>
</div>

<div class="container">

<form class="card" method="POST">
    <h2>Edit Programme</h2>

    <input type="text" name="name" placeholder="Enter new programme name" required>

    <textarea name="description" placeholder="Enter new description" required></textarea>

    <button type="submit">Update</button>
</form>

</div>


</body>
</html>