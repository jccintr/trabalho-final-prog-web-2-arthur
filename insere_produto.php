<?php
include "conexao.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    
    $nome = trim($_POST["nome"]);
    $preco = $_POST["preco"];
    $quantidade = $_POST["quantidade"];

    // Validações
    if (empty($nome)){
         $mensagem = "Erro: O nome é de preenchimento obrigatório.";
         $classe   = "erro";
    } elseif ($preco <= 0) {
       $mensagem = "Erro: O preço deve ser maior que zero.";
        $classe   = "erro";
    } elseif ($quantidade < 0) {
        $mensagem = "Erro: A quantidade não pode ser negativa.";
        $classe   = "erro";
    } else {
        // Se passou nas validações, cadastra
        $sql = "INSERT INTO produtos (nome, preco, quantidade) VALUES ('$nome', '$preco', '$quantidade')";
       
        $resultado = mysqli_query($conexao, $sql);

        if ($resultado) {
            $mensagem = "Produto cadastrado com sucesso!";
            $classe   = "sucesso";
        } else {
            $mensagem = "Erro ao cadastrar o produto: " . mysqli_error($conexao);
            $classe   = "erro";
        }
    }
} else {
    $mensagem = "Acesso inválido.";
    $classe   = "erro";
}

mysqli_close($conexao);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado do Cadastro</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Resultado</h1>
        <div class="mensagem <?php echo $classe; ?>">
            <?= $mensagem ?>
        </div>
        <br>
        <a href="index.html" style="display:block; text-align:center; color:#4a90e2; text-decoration:none; font-weight:bold;">
            ← Voltar ao formulário
        </a>
    </div>
</body>
</html>
