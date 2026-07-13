<?php
    include('conexao.php');
    session_start();

    $stmt = $conexao -> prepare("INSERT INTO tarefas(usuario_id, titulo, descricao, status, prioridade) VALUES (?, ?, ?, ?, ?)");
    $stmt -> bind_param("issss", $_SESSION['usuario_id'], $_POST['titulo'], $_POST['descricao'], $_POST['status'], $_POST['prioridade']);
    $stmt -> execute();

    header("Location: index.php");

?>