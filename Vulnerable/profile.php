<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}

$name = $_GET['name'];   // No sanitization (intentional)
?>

<!DOCTYPE html>
<html>
<head>
    <title>Profile</title>
</head>
<body>

<h2>Welcome <?php echo $name; ?></h2>

<a href="dashboard.php">Back</a>

</body>
</html>