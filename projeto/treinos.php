<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_treino'])) {
    $treino_id = $_POST['treino_id'];
    $stmt = $pdo->prepare("DELETE FROM treinos WHERE id = ?");
    $stmt->execute([$treino_id]);

    header("Location: treinos.php");
    exit();
}

$stmt = $pdo->query("SELECT * FROM treinos");
$treinos = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gerenciar Treinos</title>
</head>
<body>
    <h1>Gerenciar Treinos</h1>
    <a href="novoTreino.php">Adicionar Novo Treino</a>
    <ul>
        <?php foreach ($treinos as $treino): ?>
            <li>
                <strong><?php echo htmlspecialchars($treino['titulo']); ?></strong>
                (<?php echo htmlspecialchars($treino['modalidade']); ?>)
                <form method="post" style="display:inline;">
                    <input type="hidden" name="treino_id" value="<?php echo $treino['id']; ?>">
                    <button type="submit" name="delete_treino">Excluir</button>
                </form>
                <a href="editar_treino.php?id=<?php echo $treino['id']; ?>">Editar</a>
            </li>
        <?php endforeach; ?>
    </ul>
</body>
</html>
