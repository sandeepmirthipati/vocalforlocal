<?php
include 'includes/db.php';

$query = "SHOW TABLES";
$result = mysqli_query($conn, $query);

echo "<h1 style='color:green;'>Database Connected!</h1>";
echo "<h3>Tables found in database:</h3>";

while($row = mysqli_fetch_array($result)) {
    echo "-> " . $row[0] . "<br>";
}
?>