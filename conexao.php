<?php
    $host = 'localhost';
    $banco_dados = 'gerenciador_tarefas';
    $usuario = 'root';
    $senha = '';

    $conexao = mysqli_connect($host, $usuario, $senha, $banco_dados);

    if(!$conexao) {
        die ("Falha na conexão com o banco de dados: " . mysqli_connect_error());
    }

?>