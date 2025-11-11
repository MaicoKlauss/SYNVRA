<?php
// conexão integrada (conforme seu pedido)
$host = 'sql305.byetcluster.com';
$user = 'if0_40344859';
$pass = 'aXWxGxmjJd';
$db   = 'if0_40344859_synvra';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_errno) {
  header('Content-Type: application/json; charset=utf-8');
  echo json_encode(["erro" => "Falha de conexão: " . $conn->connect_error]);
  exit;
}
$conn->set_charset('utf8mb4');

header('Content-Type: application/json; charset=utf-8');

$action = $_GET['action'] ?? '';

if ($action === 'listar') {
  $res = $conn->query("SELECT * FROM tarefas ORDER BY data, hora");
  $arr = [];
  while ($row = $res->fetch_assoc()) $arr[] = $row;
  echo json_encode($arr);
  exit;
}

if ($action === 'adicionar') {
  $titulo = $_POST['titulo'] ?? '';
  $data = $_POST['data'] ?? '';
  $hora = $_POST['hora'] ?? '';
  $stmt = $conn->prepare("INSERT INTO tarefas (titulo, data, hora) VALUES (?, ?, ?)");
  $stmt->bind_param("sss", $titulo, $data, $hora);
  $ok = $stmt->execute();
  echo json_encode(["ok" => $ok, "id" => $stmt->insert_id]);
  exit;
}

if ($action === 'atualizar') {
  // pode receber 'concluida' ou 'alerta_enviado'
  $id = (int)($_POST['id'] ?? 0);
  if (isset($_POST['concluida'])) {
    $concluida = (int)$_POST['concluida'];
    $stmt = $conn->prepare("UPDATE tarefas SET concluida=? WHERE id=?");
    $stmt->bind_param("ii", $concluida, $id);
    $ok = $stmt->execute();
    echo json_encode(["ok" => $ok]);
    exit;
  }
  if (isset($_POST['alerta_enviado'])) {
    $alert = (int)$_POST['alerta_enviado'];
    $stmt = $conn->prepare("UPDATE tarefas SET alerta_enviado=? WHERE id=?");
    $stmt->bind_param("ii", $alert, $id);
    $ok = $stmt->execute();
    echo json_encode(["ok" => $ok]);
    exit;
  }
  echo json_encode(["erro" => "Parâmetro inválido"]);
  exit;
}

if ($action === 'excluir') {
  $id = (int)($_POST['id'] ?? 0);
  $stmt = $conn->prepare("DELETE FROM tarefas WHERE id=?");
  $stmt->bind_param("i", $id);
  $ok = $stmt->execute();
  echo json_encode(["ok" => $ok]);
  exit;
}

echo json_encode(["erro" => "Ação inválida"]);
exit;
?>
