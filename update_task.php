<?php
include 'db.php';
$data = json_decode(file_get_contents("php://input"), true);

$id = $data['id'];
$title = $data['title'];
$date = $data['date'];
$time = $data['time'];

$sql = "UPDATE tasks SET title=?, date=?, time=? WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sssi", $title, $date, $time, $id);
$stmt->execute();

echo json_encode(["success" => true]);
?>
