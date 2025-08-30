<?php
require 'vendor/autoload.php';

use MongoDB\Client;

$client = new Client("mongodb://localhost:27017");
$collection = $client->meu_banco->usuarios;

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'] ?? '';
    $email = $_POST['email'] ?? '';
    $senha = $_POST['senha'] ?? '';

    $jaExiste = $collection->findOne(['email' => $email]);

    if ($jaExiste) {
        $msg = "<div class='alert alert-danger'>E-mail já cadastrado!</div>";
    } else {
        $collection->insertOne([
            'nome' => $nome,
            'email' => $email,
            'senha' => password_hash($senha, PASSWORD_DEFAULT)
        ]);
        $msg = "<div class='alert alert-success'>Cadastro realizado com sucesso! <a href='index.php'>Fazer login</a></div>";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center vh-100">

<div class="card shadow p-4" style="max-width: 450px; width: 100%; border-radius: 1rem;">
    <h3 class="text-center mb-3">Cadastro</h3>

    <?= $msg ?>

    <form method="post">
        <div class="mb-3">
            <label class="form-label">Nome</label>
            <input type="text" name="nome" class="form-control" required placeholder="Digite seu nome">
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required placeholder="Digite seu email">
        </div>

        <div class="mb-3">
            <label class="form-label">Senha</label>
            <input type="password" name="senha" class="form-control" required placeholder="Crie uma senha">
        </div>

        <button type="submit" class="btn btn-success w-100">Cadastrar</button>
    </form>

    <p class="text-center mt-3 mb-0">
        Já tem conta? <a href="index.php">Fazer login</a>
    </p>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
