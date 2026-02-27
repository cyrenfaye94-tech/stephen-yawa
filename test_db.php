<?php
include 'db_connect.php';

$result = $conn->query("SHOW TABLES");
if ($result->num_rows > 0) {
    echo "<h2>Connected successfully. Tables found:</h2>";
    while ($row = $result->fetch_array()) {
        echo $row[0] . "<br>";
    }
} else {
    echo "Connected, but no tables found.";
}
?>
