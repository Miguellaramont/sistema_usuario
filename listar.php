<?php
    include("conexao.php");
    $resultado = $conexao->query("SELECT * FROM usuario");
    
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="estilo.css">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Mozilla+Headline:wght@200..700&display=swap" rel="stylesheet">
    <title>Lista</title>
</head>
<body id="listagem">
    <footer>
        <h2>Lista de Usuários</h2>
    </footer>
    <div id="tabela">
        <div class="card">
            <?php
                while ($linha = $resultado->fetch_assoc()){
                    echo "<div class='registros' id='reg1'><strong id='dado1'>ID:</strong> {$linha['id']}</div>";
                    echo "<div class='registros' id='reg2'><strong id='dado2'>Nome:</strong> {$linha['nome']}</div>";
                    echo "<div class='registros' id='reg3'><strong id='dado3'>Email:</strong> {$linha['email']}</div>";
                    echo "<br><br>";
                    //echo "<a href='editar.php?id={$linha['id']}'>Editar</a> |"
                    //echo "<a href='excluir.php?id={$linha['id']}'>Excluir</a> |"
                }
            ?>
        </div>
    </div>    
</body>
</html>