<?php
include 'db.php';
$data = json_decode(file_get_contents("php://input"), true);

$title = $data['title'];
$date = $data['date'];
$time = $data['time'];

$sql = "INSERT INTO tasks (title, date, time) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $title, $date, $time);
$stmt->execute();

echo json_encode(["success" => true, "id" => $conn->insert_id]);
?>
