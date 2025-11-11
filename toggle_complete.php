<?php
include 'db.php';
$data = json_decode(file_get_contents("php://input"), true);

$id = $data['id'];
$completed = $data['completed'];

$sql = "UPDATE tasks SET completed=? WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $completed, $id);
$stmt->execute();

echo json_encode(["success" => true]);
?>
