<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>

<h2>Welcome <?php echo $_SESSION['user']; ?></h2>

<br>
<a href="profile.php?name=<?php echo $_SESSION['user']; ?>">View Profile</a>

<br><br>
<a href="search.php">Search Products</a>
<br><br>
<a href="logout.php">Logout</a>

</body>
</html>