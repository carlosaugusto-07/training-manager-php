<?php
session_start();
include 'functions.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Código chave</title>
</head>
<body>
    <form action="<?=$_SERVER['PHP_SELF']?>" method="post">
        <h1>Digite o código chave</h1>
        <input type="text" name="codigo" placeholder="Código" required>
        <button type="submit">Validar</button>
        <a href="index.php">Voltar</a>
    </form>
    <?php
        $codigo = $_POST['codigo'] ?? null;
        echo verificarAtleta($codigo);
    ?>
</body>
</html>