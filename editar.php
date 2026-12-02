
<?php
require __DIR__ . '/config/database.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
}

if (!$id) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT id, titulo, descricao, status FROM tarefas WHERE id = :id');

$stmt->execute([':id' => $id]);

$tarefa = $stmt->fetch();

if (!$tarefa) {
    header('Location: index.php');
    exit;
}

$erros = [];

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Editar tarefa</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <main class="container">
        <h1>Editar tarefa</h1>

        <?php foreach ($erros as $erro): ?>
            <p><?= htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endforeach; ?>

        <form method="post" action="editar.php">
            <input type="hidden" name="id" value="<?= $tarefa['id'] ?>">

            <label for="titulo">Título</label>
            <input type="text" id="titulo" name="titulo" maxlength="100" required
                   value="<?= htmlspecialchars($tarefa['titulo'], ENT_QUOTES, 'UTF-8') ?>">

            <label for="descricao">Descrição</label>
            <textarea id="descricao" name="descricao" rows="4"><?= htmlspecialchars($tarefa['descricao'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>

            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="pendente" <?= $tarefa['status'] === 'pendente' ? 'selected' : '' ?>>Pendente</option>
                <option value="em_andamento" <?= $tarefa['status'] === 'em_andamento' ? 'selected' : '' ?>>Em andamento</option>
                <option value="concluida" <?= $tarefa['status'] === 'concluida' ? 'selected' : '' ?>>Concluída</option>
            </select>

            <button type="submit">Salvar alterações</button>
            <a href="index.php">Cancelar</a>
        </form>
    </main>
</body>
</html>
