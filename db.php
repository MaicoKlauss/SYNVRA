<?php
$host = "sql305.byetcluster.com";
$user = "if0_40344859";
$pass = "aXWxGxmjJd";
$dbname = "if0_40344859_synvra";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}
?>
