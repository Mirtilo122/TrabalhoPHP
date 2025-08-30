<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
    <h1>Bem-vindo, <?= htmlspecialchars($user['username']) ?>!</h1>
    <p>Seu perfil: <b><?= $user['role'] ?></b></p>

    <?php if ($user['role'] === 'admin'): ?>
        <a href="usuarios/index.php" class="btn btn-primary">Gerenciar Usuários</a>
        <a href="produtos/index.php" class="btn btn-success">Gerenciar Produtos</a>
    <?php else: ?>
        <a href="produtos/index.php" class="btn btn-success">Ver Produtos</a>
        <a href="carrinho/index.php" class="btn btn-warning">Meu Carrinho</a>
    <?php endif; ?>

    <a href="logout.php" class="btn btn-danger">Sair</a>
</body>
</html>
