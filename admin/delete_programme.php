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

$conn->query("DELETE FROM programmes WHERE ProgrammeID = $id");

header("Location: dashboard.php");
?>