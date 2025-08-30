<?php
session_start();
require 'vendor/autoload.php';
use MongoDB\Client;
use MongoDB\BSON\ObjectId;

if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

$client = new Client("mongodb://localhost:27017");
$collection = $client->meu_banco->produtos;

$id = $_GET['id'] ?? null;
$produto = null;
$msg = '';

if ($id) {
    $produto = $collection->findOne(['_id' => new ObjectId($id)]);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'] ?? '';
    $preco = (float) ($_POST['preco'] ?? 0);

    if ($id) {
        $collection->updateOne(
            ['_id' => new ObjectId($id)],
            ['$set' => ['nome' => $nome, 'preco' => $preco]]
        );
        $msg = "<div class='alert alert-success'>Produto atualizado com sucesso!</div>";
    } else {
        $collection->insertOne(['nome' => $nome, 'preco' => $preco]);
        $msg = "<div class='alert alert-success'>Produto cadastrado com sucesso!</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title><?= $id ? 'Editar Produto' : 'Cadastrar Produto' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">
<div class="container">
    <div class="card shadow p-4" style="max-width: 500px; margin:auto;">
        <h3 class="mb-3"><?= $id ? 'Editar Produto' : 'Cadastrar Produto' ?></h3>
        <?= $msg ?>
        <form method="post">
            <div class="mb-3">
                <label class="form-label">Nome</label>
                <input type="text" name="nome" class="form-control" required 
                       value="<?= $produto['nome'] ?? '' ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Preço</label>
                <input type="number" step="0.01" name="preco" class="form-control" required 
                       value="<?= $produto['preco'] ?? '' ?>">
            </div>
            <button type="submit" class="btn btn-primary w-100">
                <?= $id ? 'Atualizar' : 'Cadastrar' ?>
            </button>
        </form>
        <a href="produtos_index.php" class="btn btn-secondary w-100 mt-3">Voltar</a>
    </div>
</div>
</body>
</html>
