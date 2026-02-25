<?php
include "db.php";

if (isset($_GET['search'])) {
    $search = $_GET['search'];

    $query = "SELECT * FROM products WHERE name LIKE '%$search%'";
    $result = mysqli_query($conn, $query);

    while ($row = mysqli_fetch_assoc($result)) {
        echo $row['name'] . " - " . $row['price'] . "<br>";
    }
}
?>

<form method="GET">
    <input type="text" name="search">
    <input type="submit" value="Search">
</form>