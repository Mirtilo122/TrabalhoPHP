<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = $_POST['usuario'];
    $pass = $_POST['senha'];

    $query = "SELECT * FROM usuarios WHERE nome = '$user' AND senha = '$pass'";
    $result = mysql_query($query);

    if ($row = mysql_fetch_assoc($result)) {
        session_start();
        $_SESSION['logado'] = true;
        $_SESSION['role'] = $row['role'];
        header("Location: dashboard.php");
        exit;
    } else {
        echo "<div style='color: red; font-weight: bold; text-align:center;'>Usuário ou senha inválidos!</div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - Sistema Antigo</title>
    <style>
        body {
            background-color: #dfe6f0;
            font-family: Verdana, Arial, sans-serif;
            font-size: 12px;
        }
        .container {
            width: 400px;
            margin: 100px auto;
            border: 1px solid #999;
            background: #fff;
            padding: 20px;
            box-shadow: 2px 2px 5px #aaa;
        }
        h2 {
            background: #336699;
            color: white;
            padding: 5px;
            font-size: 14px;
            margin: -20px -20px 20px -20px;
            text-align: center;
        }
        table {
            width: 100%;
        }
        td {
            padding: 5px;
        }
        input[type="text"], input[type="password"] {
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
    <h2>Login</h2>
    <form method="post">
        <table>
            <tr>
                <td>Usuário:</td>
                <td><input type="text" name="usuario"></td>
            </tr>
            <tr>
                <td>Senha:</td>
                <td><input type="password" name="senha"></td>
            </tr>
            <tr>
                <td colspan="2" align="center">
                    <button type="submit" class="btn">Entrar</button>
                </td>
            </tr>
        </table>
    </form>
</div>
</body>
</html>
