<?php
session_start();
 
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}
?>
 
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Painel do Administrador</title>
</head>
<body>
    <h1>Bem-vindo ao Painel do Administrador, <?php echo $_SESSION['username']; ?>!</h1>
    
    <h2>Escolha uma das opções abaixo:</h2>
    <ul>
        <li><a href="gerenciar_usuarios.php">Gerenciar Usuários</a></li>
        <li><a href="modalidades.php">Gerenciar Modalidades</a></li>
        <li><a href="relatorios.php">Visualizar Relatórios</a></li>
        <li><a href="configuracoes.php">Configurações</a></li>
        <li><a href="logout.php">Sair</a></li>
    </ul>
</body>
</html>