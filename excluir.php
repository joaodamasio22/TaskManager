<?php
    include('conexao.php');
    require 'autorizacao.php';
    
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

    if(!$id){
        header("Location: index.php");
        exit();
    }

    $stmt = $conexao -> prepare("DELETE FROM tarefas WHERE id = ? AND usuario_id = ?");
    if(!$stmt){
        die("Erro na preparação da consulta: ");
    }
    $stmt -> bind_param("ii", $id, $_SESSION['usuario_id']);    
    $stmt -> execute();

    if($stmt -> error){
        header("Location: index.php?msg=Erro ao excluir a tarefa.");
        exit(); 
    }

    if($stmt -> affected_rows > 0){
        header("Location: index.php?msg=Tarefa excluída com sucesso.");
        exit();
    }
    else{
        header("Location: index.php?msg=Erro, Tarefa não encontrada.");
        exit();
    }   
?>  