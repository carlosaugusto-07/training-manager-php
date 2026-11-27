<?php
session_start();
include 'db.php';
include 'functions.php';

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $titulo = $_POST['titulo'];
    $modalidade = $_POST['modalidade'];
    $local = $_POST['local'];
    $horario = $_POST['horario'];

    $stmt = $pdo->prepare("INSERT INTO treinos (titulo, modalidade, local, horario) VALUES (?, ?, ?, ?)");
    $stmt->execute([$titulo, $modalidade, $local, $horario]);

    header("Location: treinos.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Adicionar Novo Treino.</title>
</head>
<body>
    <h1>Adicionar Novo Treino</h1>
    <form method="post">
        <input type="text" name="titulo" placeholder="Título do Treino" required>
        <select name="modalidade" required>
            <option value=""></option>
            <?php
                $modalidades = $pdo->query("SELECT id, nome FROM modalidades ORDER BY nome")->fetchAll(PDO::FETCH_ASSOC);
                foreach ($modalidades as $m) {
                    echo '<option value="' . htmlspecialchars($m['nome']) . '">' . htmlspecialchars($m['nome']) . '</option>';
                }
            ?>
        </select>
        <select name="local" required>
            <option value="CT CEFET">CT CEFET</option>
            <option value="Ninho do Urubu">Ninho do Urubu</option>
            <option value="CT do Almirante">CT do Almirante</option>
        </select>
        <input type="datetime-local" name="horario" required>
        <button type="submit">Salvar</button>
    </form>
</body>
</html>
