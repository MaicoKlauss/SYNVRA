<?php
include 'db.php';
$sql = "SELECT * FROM tasks ORDER BY date, time";
$result = $conn->query($sql);
$tasks = [];

while ($row = $result->fetch_assoc()) {
    $tasks[] = $row;
}
echo json_encode($tasks);
?>
