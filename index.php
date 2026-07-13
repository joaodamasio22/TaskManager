<?php
    require 'conexao.php';
    require 'autorizacao.php';
    $stmt = $conexao -> prepare("SELECT * FROM tarefas WHERE usuario_id = ? ORDER BY criado_em DESC");
    $stmt->bind_param("i", $_SESSION['usuario_id']);
    $stmt -> execute();

    $resultado = $stmt -> get_result();
    $tarefas = $resultado -> fetch_all(MYSQLI_ASSOC);

    

$nome_usuario = $_SESSION['usuario_nome'];


$contagem = ['pendente' => 0, 'em_andamento' => 0, 'concluida' => 0];
foreach ($tarefas as $t) {
    $contagem[$t['status']]++;
}

$label_status = [
    'pendente' => 'Pendente',
    'em_andamento' => 'Em_andamento',
    'concluida' => 'Concluida'
    ];

$label_prioridade = [
    'alta' => 'Alta',
    'media' => 'Média',
    'baixa' => 'Baixa'
];

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Minhas tarefas - Task Manager</title>
    <link rel="stylesheet" href="style/index.css">
</head>
<body>

<div class="topbar">
    <h1>Task Manager</h1>
    <div class="user-info">
        <span>Olá, <?= htmlspecialchars($nome_usuario) ?></span>
        <a href="logout.php">Sair</a>
    </div>
</div>

<div class="container">

    <div class="summary-grid">
        <div class="summary-card">
            <div class="num"><?= $contagem['pendente'] ?></div>
            <div class="label">Pendentes</div>
        </div>
        <div class="summary-card">
            <div class="num"><?= $contagem['em_andamento'] ?></div>
            <div class="label">Em andamento</div>
        </div>
        <div class="summary-card">
            <div class="num"><?= $contagem['concluida'] ?></div>
            <div class="label">Concluídas</div>
        </div>
    </div>

    <div class="filter-bar">
        <div class="filters">
            <button class="filter-btn active" data-filtro="todas">Todas</button>
            <button class="filter-btn" data-filtro="pendente">Pendente</button>
            <button class="filter-btn" data-filtro="em_andamento">Em andamento</button>
            <button class="filter-btn" data-filtro="concluida">Concluída</button>
        </div>
        <button class="btn btn-primary" style="width:auto" onclick="abrirModalNova()">+ Nova tarefa</button>
    </div>

    <div class="task-list" id="lista-tarefas">
        <?php if (empty($tarefas)): ?>
            <div class="empty-state">Nenhuma tarefa por aqui ainda.</div>
        <?php endif; ?>

        <?php foreach ($tarefas as $t): ?>
            <div class="task-card prioridade-<?= $t['prioridade'] ?>" data-status="<?= $t['status'] ?>">
                <div class="task-info">
                    <h3><?= htmlspecialchars($t['titulo']) ?></h3>
                    <p><?= htmlspecialchars($t['descricao']) ?></p>
                    <div class="task-meta">
                        <span class="badge badge-<?= str_replace('em_andamento', 'andamento', $t['status']) ?>">
                            <?= $label_status[$t['status']] ?>
                        </span>
                        <span class="badge badge-<?= $t['prioridade'] ?>">
                            <?= $label_prioridade[$t['prioridade']] ?>
                        </span>
                    </div>
                </div>
                <div class="task-actions">
                    <a href="editar.php?id=<?= $t['id'] ?>" onclick="abrirModalEditar(<?= htmlspecialchars($t['id']) ?>, '<?= htmlspecialchars($t['titulo']) ?>', '<?= htmlspecialchars($t['descricao']) ?>', '<?= $t['status'] ?>', '<?= $t['prioridade'] ?>'); return false;">Editar</a>
                    <a href="excluir.php?id=<?= $t['id'] ?>" class="btn-danger" style="padding:4px 10px;border-radius:6px" onclick="return confirm('Excluir esta tarefa?')">Excluir</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

</div>

<!-- Modal de edição/criação (front-end pronto, ligar no submit com o backend) -->
<div class="modal-overlay" id="modal-tarefa">
    <div class="modal-box">
        <h2 id="modal-titulo">Editar tarefa</h2>
        <form action="salvar.php" method="POST">
            <input type="hidden" name="id" id="tarefa-id">

            <div class="form-group">
                <label for="titulo">Título</label>
                <input type="text" id="titulo" name="titulo" required>
            </div>

            <div class="form-group">
                <label for="descricao">Descrição</label>
                <textarea id="descricao" name="descricao"></textarea>
            </div>

            <div class="form-group">
                <label for="status">Status</label>
                <select id="status" name="status">
                    <option value="pendente">Pendente</option>
                    <option value="em_andamento">Em andamento</option>
                    <option value="concluida">Concluída</option>
                </select>
            </div>

            <div class="form-group">
                <label for="prioridade">Prioridade</label>
                <select id="prioridade" name="prioridade">
                    <option value="alta">Alta</option>
                    <option value="media">Média</option>
                    <option value="baixa">Baixa</option>
                </select>
            </div>

            <div class="modal-actions">
                <button type="button" class="btn btn-secondary" onclick="fecharModal()">Cancelar</button>
                <button type="submit" class="btn btn-primary">Salvar</button>
            </div>
        </form>
    </div>
</div>

<script>
// Filtro de tarefas (só front-end, sem recarregar a página)
document.querySelectorAll('.filter-btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
        document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');

        const filtro = btn.dataset.filtro;
        document.querySelectorAll('.task-card').forEach(function (card) {
            if (filtro === 'todas' || card.dataset.status === filtro) {
                card.style.display = 'flex';
            } else {
                card.style.display = 'none';
            }
        });
    });
});

function abrirModalNova() {
    document.getElementById('modal-titulo').textContent = 'Nova tarefa';
    document.getElementById('tarefa-id').value = '';
    document.getElementById('titulo').value = '';
    document.getElementById('descricao').value = '';
    document.getElementById('modal-tarefa').classList.add('open');
}

function abrirModalEditar(
    id,
    titulo,
    descricao,
    status,
    prioridade
) {
    document.getElementById('modal-titulo').textContent = 'Editar tarefa';
    document.getElementById('tarefa-id').value = id;
    document.getElementById('titulo').value = titulo;
    document.getElementById('descricao').value = descricao;
    document.getElementById('status').value = status;
    document.getElementById('prioridade').value = prioridade;
    document.getElementById('modal-tarefa').classList.add('open');
}

function fecharModal() {
    document.getElementById('modal-tarefa').classList.remove('open');
}
</script>

</body>
</html>