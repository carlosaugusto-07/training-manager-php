<?php
session_start();
 
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}
 
include 'db.php';
 
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_modalidade'])) {
    $modalidade = $_POST['modalidade'];
    
    $stmt = $pdo->prepare("INSERT INTO modalidades (nome) VALUES (?)");
    $stmt->execute([$modalidade]);
    
    header("Location: modalidades.php");
    exit();
}
 
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_modalidade'])) {
    $modalidade_id = $_POST['modalidade_id'];
    
    $stmt = $pdo->prepare("DELETE FROM modalidades WHERE id = ?");
    $stmt->execute([$modalidade_id]);
    
    header("Location: modalidades.php");
    exit();
}
 
$stmt = $pdo->query("SELECT * FROM modalidades");
$modalidades = $stmt->fetchAll();
?>
 
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gerenciar Modalidades</title>
</head>
<body>
    <h1>Gerenciar Modalidades</h1>
    
    <h2>Adicionar Nova Modalidade</h2>
    <form method="post">
        <input type="text" name="modalidade" placeholder="Nome da Modalidade" required>
        <button type="submit" name="add_modalidade">Adicionar</button>
    </form>
    
    <h2>Modalidades Existentes</h2>
    <ul>
        <?php foreach ($modalidades as $modalidade): ?>
            <li>
                <a href="modalidade.php?id=<?php echo $modalidade['id']; ?>"><?php echo $modalidade['nome']; ?></a>
                <form method="post" style="display:inline;">
                    <input type="hidden" name="modalidade_id" value="<?php echo $modalidade['id']; ?>">
                    <button type="submit" name="delete_modalidade">Excluir</button>
                </form>
            </li>
        <?php endforeach; ?>
    </ul>
    <p>Voltar a página principal: <a href="dashboardAdm.php">Voltar</a></p>
 
</body>
</html>