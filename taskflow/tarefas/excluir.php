<?php require '../config/database.php';
$id = (int)($_GET['id'] ?? 0);
if ($id) {
    $q = $pdo->prepare('DELETE FROM tarefas WHERE id=?');
    $q->execute([$id]);
}
    if ($id && !isset($_GET['ok'])) {
        exit('<script>alert("Tem certeza que deseja excluir esta tarefa?"); window.location.href="?id=' . $id . '&ok=1";</script>');
    }
header('Location: index.php');
exit;
