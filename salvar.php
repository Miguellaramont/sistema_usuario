<?php
include ("conexao.php");
$nome = $_POST["nome"];
$email = $_POST["email"];
$smt = $conexao->prepare("INSERT INTO usuario (nome, email) VALUES (?,?)");
$smt->bind_param("ss", $nome, $email);
$smt->execute();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="estilo.css">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Mozilla+Headline:wght@200..700&display=swap" rel="stylesheet">
    <title>Cadastrado realizado</title>
</head>
<body class="padrao">
    <section class="resultado">
    <h1>Usuário cadastrado com sucesso!</h1>
    <div id="botoes">
        <button><a href="index.php">Novo cadastro</a></button>
        <button><a href="listar.php">Listagem</a></button>
    <div>
</section>
</body>
</html>