<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="estilo.css">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Mozilla+Headline:wght@200..700&display=swap" rel="stylesheet">
    <title>Cadastrar</title>
</head>
<body class="padrao">
    <form action="salvar.php" method="POST">
    <h2>Cadastrar Usuário</h2>
    <p>Nome:</p>
    <input type="text" name="nome" class="campo"><br><br>
    <p>Email:</p>
    <input type="email" name="email" class="campo"><br><br>
    <input type="submit" value="Salvar" id="botao"> 
</form>
</body>
</html>