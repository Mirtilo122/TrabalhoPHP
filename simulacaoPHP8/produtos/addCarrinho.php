<?php
session_start();
require 'vendor/autoload.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'comum') {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'] ?? null;

if ($id) {
    $client = new MongoDB\Client("mongodb://localhost:27017");
    $produto = $client->loja->produtos->findOne(['_id' => new MongoDB\BSON\ObjectId($id)]);

    if ($produto) {
        $_SESSION['carrinho'][] = [
            'id' => (string)$produto['_id'],
            'nome' => $produto['nome'],
            'preco' => $produto['preco']
        ];
    }
}

header("Location: carrinho.php");
exit;
