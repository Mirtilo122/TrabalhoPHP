<?php
include 'db.php';
session_start();

if (!isset($_SESSION['logado'])) {
    die("<p style='color:red; font-weight:bold; text-align:center;'>Acesso negado! Faça login.</p>");
}

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    die( "<p style='color:red; font-weight:bold; text-align:center;'>NÃO PERMITIDO!</p>");
}

$id = $_GET['id'];

$result = mysql_query("SELECT * FROM usuarios WHERE id = $id");

?>

<!DOCTYPE html>
<html>
<head>
    <title>Get User By ID - Sistema Antigo</title>
    <style>
        body {
            font-family: Verdana, Arial, sans-serif;
            font-size: 12px;
            background-color: #e0e0e0;
        }
        .container {
            width: 500px;
            margin: 50px auto;
            border: 1px solid #999;
            background: #fff;
            padding: 20px;
            box-shadow: 2px 2px 5px #aaa;
        }
        h2 {
            background-color: #336699;
            color: white;
            padding: 5px;
            margin: -20px -20px 20px -20px;
            text-align: center;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        td, th {
            padding: 5px;
            border: 1px solid #999;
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
        .center {
            text-align: center;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Dados do Usuário</h2>

    <?php
    if ($row = mysql_fetch_assoc($result)) {
        echo "<table>";
        echo "<tr><th>ID</th><td>{$row['id']}</td></tr>";
        echo "<tr><th>Nome</th><td>{$row['nome']}</td></tr>";
        echo "<tr><th>Senha</th><td>{$row['senha']}</td></tr>";
        echo "<tr><th>Role</th><td>{$row['role']}</td></tr>";
        echo "</table>";
    } else {
        echo "<p class='center'>Usuário não encontrado.</p>";
    }
    ?>

    <!-- <h3>Alterar Senha</h3>
    <form method="post" action="alterar_senha.php">
        <input type="hidden" name="id" value="<?php echo $id; ?>">
        Nova senha: <input type="text" name="senha"><br><br>
        <div class="center">
            <button type="submit" class="btn">Alterar Senha</button>
        </div>
    </form> -->

    <br>
    <div class="center">
        <a href="dashboard.php">Voltar</a>
    </div>
</div>
</body>
</html>
