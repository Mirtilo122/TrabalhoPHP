<?php
include 'db.php';
session_start();

if (!isset($_SESSION['logado']) || $_SESSION['role'] != 'admin') {
    die("<p style='color:red;'>Acesso negado! Apenas administradores podem alterar senhas.</p>");
}

$id = $_POST['id'];
$nova_senha = $_POST['senha'];

mysql_query("UPDATE usuarios SET senha = '$nova_senha' WHERE id = $id");

echo "<p>Senha alterada com sucesso!</p>";
echo "<a href='dashboard.php'>Voltar</a>";
