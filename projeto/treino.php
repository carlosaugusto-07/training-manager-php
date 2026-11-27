<?php
session_start();
include 'db.php';

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: treinos.php");
    exit();
}

$treino_id = $_GET['id'];


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_atleta'])) {
    $nome = $_POST['nome'];
    $numeracao = $_POST['numeracao'];
    $tipo = $_POST['tipo'];

    $stmt = $pdo->prepare("INSERT INTO atletas_treino (treino_id, nome, numeracao, tipo) VALUES (?, ?, ?, ?)");
    $stmt->execute([$treino_id, $nome, $numeracao, $tipo]);

    header("Location: treino.php?id=$treino_id");
    exit();
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['alterar_frequencia'])) {
    $atleta_id = $_POST['atleta_id'];
    $frequencia = $_POST['frequencia'];

    $stmt = $pdo->prepare("UPDATE atletas_treino SET frequencia = ? WHERE id = ?");
    $stmt->execute([$frequencia, $atleta_id]);

    header("Location: treino.php?id=$treino_id");
    exit();
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_atleta'])) {
    $atleta_id = $_POST['atleta_id'];

    $stmt = $pdo->prepare("DELETE FROM atletas_treino WHERE id = ?");
    $stmt->execute([$atleta_id]);

    header("Location: treino.php?id=$treino_id");
    exit();
}


$stmt = $pdo->prepare("SELECT * FROM atletas_treino WHERE treino_id = ?");
$stmt->execute([$treino_id]);
$atletas = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gerenciar Atletas</title>
</head>
<body>
    <h1>Gerenciar Atletas</h1>

    <h2>Adicionar Atleta</h2>
    <form method="POST">
        <label>Nome:</label>
        <input type="text" name="nome" required>
        <br>
        <label>Numeração:</label>
        <input type="number" name="numeracao" required>
        <br>
        <label>Tipo:</label>
        <input type="text" name="tipo" required>
        <br>
        <button type="submit" name="add_atleta">Adicionar Atleta</button>
    </form>

    <h2>Atletas</h2>
    <ul>
        <?php foreach ($atletas as $atleta): ?>
            <li>
                <?php echo htmlspecialchars($atleta['nome'] . " - " . $atleta['numeracao'] . " - " . $atleta['tipo'] . " - " . $atleta['frequencia']); ?>
                <form method="POST" style="display:inline;">
                    <input type="hidden" name="atleta_id" value="<?php echo $atleta['id']; ?>">
                    <select name="frequencia">
                        <option value="Presente">Presente</option>
                        <option value="Ausente">Ausente</option>
                    </select>
                    <button type="submit" name="alterar_frequencia">Alterar</button>
                </form>
                <form method="POST" style="display:inline;">
                    <input type="hidden" name="atleta_id" value="<?php echo $atleta['id']; ?>">
                    <button type="submit" name="delete_atleta">Excluir</button>
                </form>
            </li>
        <?php endforeach; ?>
    </ul>

    <a href="treinos.php">Voltar</a>
</body>
</html>
