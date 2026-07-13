<?php
include('conexao.php');

$erro = '';
$sucesso = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome  = $_POST['nome']  ?? '';
    $email = $_POST['email'] ?? '';
    $senha = $_POST['senha'] ?? '';

    if ($nome === '' || $email === '' || $senha === '') {
        $erro = 'Preencha todos os campos.';
    } else {
        $hash_senha = password_hash($senha, PASSWORD_DEFAULT);

        $stmt = $conexao->prepare("INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $nome, $email, $hash_senha);

        if ($stmt->execute()) {
            $sucesso = 'Cadastro realizado! Faça login.';
            header('Location: login.php?sucesso=' . urlencode($sucesso));
            exit;
        } else {
            if ($conexao->errno === 1062) {
                $erro = 'Este e-mail já está cadastrado.';
            } else {
                $erro = 'Não foi possível cadastrar. Tente novamente.';
            }
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Criar conta - Task Manager</title>
    <link rel="stylesheet" href="style/index.css">
</head>
<body>
    

    <div class="auth-wrapper">
        <div class="auth-box">
            <h2>Criar conta</h2>

            <?php if (!empty($erro)): ?>
                <div class="alert alert-error"><?= htmlspecialchars($erro) ?></div>
            <?php endif; ?>
            <?php if (!empty($sucesso)): ?>
                <div class="alert alert-success"><?= htmlspecialchars($sucesso) ?></div>
            <?php endif; ?>

            <form action="cadastro.php" method="POST">
                <div class="form-group">
                    <label for="nome">Nome</label>
                    <input type="text" id="nome" name="nome" placeholder="Seu nome completo" required>
                </div>

                <div class="form-group">
                    <label for="email">E-mail</label>
                    <input type="email" id="email" name="email" placeholder="voce@email.com" required>
                </div>

                <div class="form-group">
                    <label for="senha">Senha</label>
                    <input type="password" id="senha" name="senha" placeholder="Mínimo 6 caracteres" minlength="6" required>
                </div>

                <button type="submit" class="btn btn-primary">Criar conta</button>
            </form>

            <p class="subtext">Já tem conta? <a href="login.php">Entrar</a></p>
        </div>
    </div>

    </body>
    </html>

    