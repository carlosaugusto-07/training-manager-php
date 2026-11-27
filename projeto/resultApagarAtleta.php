<?php
    include 'functions.php';
    include 'db.php';
    $cadastro = $_POST["nameCadastro"];
    echo apagarCadastroAtleta($cadastro);
?>
<html>
    <a onclick="javascript:history.back()">Voltar</a>
    <br>
    <a href="index.php">Voltar a página inicial</a>
</html>