<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'comum') {
    header("Location: login.php");
    exit;
}
$carrinho = $_SESSION['carrinho'] ?? [];
$total = array_sum(array_column($carrinho, 'preco'));
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Meu Carrinho</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
    <h1>Meu Carrinho</h1>
    <?php if (empty($carrinho)): ?>
        <p>Seu carrinho está vazio.</p>
    <?php else: ?>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Preço</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($carrinho as $item): ?>
                    <tr>
                        <td><?= htmlspecialchars($item['nome']) ?></td>
                        <td>R$ <?= number_format($item['preco'], 2, ',', '.') ?></td>
                    </tr>
                <?php endforeach; ?>
                <tr>
                    <th>Total</th>
                    <th>R$ <?= number_format($total, 2, ',', '.') ?></th>
                </tr>
            </tbody>
        </table>
    <?php endif; ?>

    <a href="produtos.php" class="btn btn-success">Continuar Comprando</a>
    <a href="dashboard.php" class="btn btn-secondary">Voltar</a>
</body>
</html>
