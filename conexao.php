<?php
$dbhost     = 'localhost';
$dbusername = 'root';
$dbpassword = '';
$dbname     = 'cadastro_produtos';

// Conecta sem selecionar o banco primeiro
$conexao = mysqli_connect($dbhost, $dbusername, $dbpassword);

if (!$conexao) {
    die('Erro na conexão: ' . mysqli_connect_error());
}
$sql_cria_bd = "CREATE DATABASE IF NOT EXISTS $dbname";
// Cria o banco de dados se não existir
mysqli_query($conexao, $sql_cria_bd);

// Seleciona o banco
mysqli_select_db($conexao, $dbname);

// Cria a tabela se não existir
$sql_cria_tabela = "CREATE TABLE IF NOT EXISTS produtos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    preco DECIMAL(10,2) NOT NULL,
    quantidade INT NOT NULL
)";

mysqli_query($conexao, $sql_cria_tabela);
?>
