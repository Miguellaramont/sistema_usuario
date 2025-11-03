<?php
    $host = "localhost";
    $usuario = "root";
    $senha = "root";
    $banco = "sistema_usuarios";
    $conexao = new mysqli($host, $usuario, $senha, $banco);
    if ($conexao->connect_error) {
        die ("Erro na conexão: ". $coneaxo->connect_error);
    }
?>