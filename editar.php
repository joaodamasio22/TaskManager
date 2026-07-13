    <?php
        include('conexao.php');
        require 'autorizacao.php';

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        
        if(!$id){
            header("Location: index.php");
            exit();
        }
        
    if (empty($_POST['titulo']) ||
        empty($_POST['status']) ||
        empty($_POST['prioridade'])
    ) {
        header("Location: index.php?msg=Preencha os campos obrigatórios.");
        exit();
    }
        
        $stmt = $conexao -> prepare("UPDATE tarefas SET titulo = ?, descricao = ?, status = ?, prioridade = ? WHERE id = ? AND usuario_id = ?");
        if(!$stmt){
            header("Location: index.php?msg=Erro na preparação da consulta.");
            exit();
        }

        $stmt->bind_param('ssssii', $_POST['titulo'], $_POST['descricao'], $_POST['status'], $_POST['prioridade'], $id, $_SESSION['usuario_id']);

        if(!$stmt -> execute()){
            header("Location: index.php?msg=Erro ao editar a tarefa.");
            exit(); 
        }

        if($stmt -> affected_rows > 0){
            header("Location: index.php?msg=Tarefa editada com sucesso.");
            exit();
        }

        else{
            header("Location: index.php?msg=Nenhuma alteração foi feita na tarefa.");
            exit();
        }
        
    ?>