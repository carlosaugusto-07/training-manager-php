<?php
// Copie este arquivo para db.php e preencha com os seus dados.
// O db.php está no .gitignore e não deve ser enviado ao GitHub.
$host = 'localhost';
$dbname = 'sistema_login';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erro ao conectar ao banco de dados.");
}
?>
