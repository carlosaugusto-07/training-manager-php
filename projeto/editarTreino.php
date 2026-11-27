<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

include 'db.php';

if (!isset($_GET['id'])) {
    header("Location: treinos.php");
    exit();
}

$treino_id = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $titulo = $_POST['titulo'];
    $modalidade = $_POST['modalidade'];
    $local = $_POST['local'];
    $horario = $_POST['horario'];

    $stmt = $pdo->prepare("UPDATE treinos SET titulo = ?, modalidade = ?, local = ?, horario = ? WHERE id = ?");
    $stmt->execute([$titulo, $modalidade, $local, $horario, $treino_id]);

    header("Location: treinos.php");
    exit();
}

$stmt = $pdo->prepare("SELECT * FROM treinos WHERE id = ?");
$stmt->execute([$treino_id]);
$treino = $stmt->fetch();

if (!$treino) {
    header("Location: treinos.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Treino</title>
</head>
<body>
    <h1>Editar Treino</h1>
    <form method="post">
        <input type="text" name="titulo" value="<?php echo htmlspecialchars($treino['titulo']); ?>" required>
        <select name="modalidade" required>
            <option value="Futebol" <?php echo $treino['modalidade'] == 'Futebol' ? 'selected' : ''; ?>>Futebol</option>
            <option value="Natação" <?php echo $treino['modalidade'] == 'Natação' ? 'selected' : ''; ?>>Natação</option>
        </select>
        <select name="local" required>
            <option value="CT CEFET" <?php echo $treino['local'] == 'CT CEFET' ? 'selected' : ''; ?>>CT CEFET</option>
            <option value="Ninho do Urubu" <?php echo $treino['local'] == 'Ninho do Urubu' ? 'selected' : ''; ?>>Ninho do Urubu</option>
            <option value="CT do Almirante" <?php echo $treino['local'] == 'CT do Almirante' ? 'selected' : ''; ?>>CT do Almirante</option>
        </select>
        <input type="datetime-local" name="horario" value="<?php echo $treino['horario']; ?>" required>
        <button type="submit">Salvar Alterações</button>
    </form>
</body>
</html>
