<?php
$conexao = "localhost";
$usuario = "root";
$senha = "";
$db = "mvc_biblioteca";

$conn = new mysqli($conexao, $usuario, $senha, $db);

if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");