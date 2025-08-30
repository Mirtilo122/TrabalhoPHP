<?php
include 'db.php';
session_start();

if (!isset($_SESSION['logado'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $novo_nome  = $_POST['nome'];
    $nova_senha = $_POST['senha'];
    mysql_query("INSERT INTO usuarios (nome, senha) VALUES ('$novo_nome', '$nova_senha')");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <style>
        body {
            background-color: #f0f0f0;
            font-family: Verdana, Arial, sans-serif;
            font-size: 12px;
        }
        .container {
            width: 700px;
            margin: 30px auto;
            border: 1px solid #999;
            background: #fff;
            padding: 20px;
        }
        h2 {
            background: #336699;
            color: white;
            padding: 5px;
            font-size: 14px;
            margin: -20px -20px 20px -20px;
            text-align: center;
        }
        h3 {
            color: #336699;
            border-bottom: 1px solid #999;
            font-size: 13px;
            padding-bottom: 3px;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            margin-bottom: 15px;
        }
        table, td, th {
            border: 1px solid #999;
            padding: 5px;
        }
        input[type="text"] {
            width: 95%;
            padding: 3px;
            border: 1px solid #999;
        }
        .btn {
            background: #336699;
            color: white;
            border: 1px solid #003366;
            padding: 5px 15px;
            cursor: pointer;
        }
        .btn:hover {
            background: #003366;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Bem-vindo ao Dashboard</h2>

    <h3>Usuários cadastrados:</h3>
    <table>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Ações</th>
        </tr>
        <?php
        $result = mysql_query("SELECT * FROM usuarios");
        while ($row = mysql_fetch_assoc($result)) {
            echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['nome']}</td>
                    <td><a href='user.php?id={$row['id']}'>Ver detalhes</a></td>
                </tr>";
        }
        ?>
    </table>

    <h3>Cadastrar novo usuário</h3>
    <form method="post">
        <table>
            <tr>
                <td>Nome:</td>
                <td><input type="text" name="nome"></td>
            </tr>
            <tr>
                <td>Senha:</td>
                <td><input type="text" name="senha"></td>
            </tr>
            <tr>
                <td colspan="2" align="center">
                    <button type="submit" class="btn">Cadastrar</button>
                </td>
            </tr>
        </table>
    </form>
</div>
</body>
</html>
