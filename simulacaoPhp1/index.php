<?php
// ----------------------------
// Simulação de PHP 1
// ----------------------------

// PHP 1 não tinha $_POST, usava $HTTP_POST_VARS
// if ($_SERVER['REQUEST_METHOD'] == 'POST') { ... } não existia, mas vamos simular
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // PHP 1: pegaria a variável do formulário assim:
    // $nome = $HTTP_POST_VARS['nome'];
    $nome = isset($_POST['nome']) ? $_POST['nome'] : '';

    // Simulando escrita em arquivo (persistência)
    if ($nome != '') {
        // PHP 1 tinha fopen, fwrite, fclose, então isso é compatível
        $arquivo = fopen("data.txt", "a"); // abre para append
        fwrite($arquivo, $nome."\n");
        fclose($arquivo);
    }
}

// Lê todos os nomes do arquivo
$nomes = array();
if (file_exists("data.txt")) {
    $arquivo = fopen("data.txt", "r");
    while (!feof($arquivo)) {
        $linha = fgets($arquivo);
        if ($linha != '') {
            // PHP 1 não tinha array moderno, mas podia fazer push manual:
            // $nomes[count($nomes)] = trim($linha);
            $nomes[] = trim($linha);
        }
    }
    fclose($arquivo);
}

// Observações de PHP 1:
// - Não existia foreach, usamos for
// - Variáveis de formulário vinham de $HTTP_GET_VARS ou $HTTP_POST_VARS
// - Tudo era processado no servidor antes do HTML ser enviado
// - Não havia superglobais ($_POST, $_GET) oficiais
// - Funções modernas de array e filtros não existiam
?>


<!DOCTYPE html>
<html>
<head>
    <title>PHP 1 Simulado</title>
</head>
<body>
    <h1>Cadastro de Nomes</h1>

    <form method="post" action="">
        Nome: <input type="text" name="nome">
        <input type="submit" value="Cadastrar">
    </form>

    <h2>Lista de Nomes:</h2>
    <ul>
        <?php
        for ($i = 0; $i < count($nomes); $i++) {
            echo "<li>".$nomes[$i]."</li>";
        }
        ?>
    </ul>
</body>
</html>