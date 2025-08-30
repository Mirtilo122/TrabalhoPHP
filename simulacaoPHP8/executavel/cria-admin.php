<?php
require 'vendor/autoload.php';
use MongoDB\Client;

$client = new Client("mongodb://localhost:27017");
$collection = $client->meu_banco->usuarios;

$collection->insertOne([
    'nome'  => 'Administrador',
    'email' => 'admin@example.com',
    'senha' => password_hash('123456', PASSWORD_DEFAULT),
    'role'  => 'admin'
]);

echo "Usuário admin criado com sucesso!";