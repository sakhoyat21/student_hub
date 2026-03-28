<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
?>

<?php
include("../config/db.php");

$result = $conn->query("SELECT * FROM interestedstudents");

while($row = $result->fetch_assoc()):
?>

<div>
    <?php echo $row['StudentName']; ?> - <?php echo $row['Email']; ?>
</div>

<?php endwhile; ?>