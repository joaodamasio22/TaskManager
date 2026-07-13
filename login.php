<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Entrar - Task Manager</title>
    <link rel="stylesheet" href="style/index.css">
</head>
<body>

<div class="auth-wrapper">
    <div class="auth-box">
        <h2>Entrar</h2>

        <?php if (!empty($erro)): ?>
            <div class="alert alert-error"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <div class="form-group">
                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" placeholder="voce@email.com" required>
            </div>

            <div class="form-group">
                <label for="senha">Senha</label>
                <input type="password" id="senha" name="senha" placeholder="Sua senha" required>
            </div>

            <button type="submit" class="btn btn-primary">Entrar</button>
        </form>

        <p class="subtext">Não tem conta? <a href="cadastro.php">Cadastre-se</a></p>
    </div>
</div>

</body>
</html>

<?php
    include ('conexao.php');
    session_start();
    
    $user = trim($_POST['email'] ?? '');
    $senha = trim($_POST['senha'] ?? '');

    $stmt = $conexao->prepare("SELECT id, nome, senha FROM usuarios WHERE email = ?");
    $stmt->bind_param("s", $user);
    $stmt->execute();

    $resultado = $stmt->get_result();

    if($resultado -> num_rows === 1){
        $data = $resultado -> fetch_assoc();

        if(password_verify($senha, $data['senha'])){
            $_SESSION['usuario_id'] = $data['id'];
            $_SESSION['usuario_nome'] = $data['nome'];
            header('Location: index.php');
            exit;
        }
    }






$erro = ''; 
?>