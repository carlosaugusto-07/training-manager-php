<?php
session_start();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Bem-vindo</title>
</head>
<body>
    <h1>Bem-vindo, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>
    <nav>
        <ul>
            <li><a href="modalidades.php">Gerenciar Modalidades</a></li>
            <li><a href="treinos.php">Gerenciar Treinos</a></li>
            <li><a href="apagarContaAdm.php">Apagar meu login</a></li>
            <li><a href="logout.php">Sair</a></li>
        </ul>
    </nav>
</body>
</html>