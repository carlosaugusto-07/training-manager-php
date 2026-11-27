<?php
    function apagarCadastroUser($nameCadastro){
        include 'db.php';

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        
            $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
            $stmt->execute([$nameCadastro]);
            $user = $stmt->fetch();
        
            if ($user) {
                echo "<h2>Registro apagado com sucesso</h2>";
            } else {
                echo "<h2>Erro ao apagar o registro, usuário não encontrado<!/h2><br>"; 
            }
        }
        $stmt = $pdo->prepare("DELETE from users where username = ?");
        $stmt->execute(["$nameCadastro"]);  
    }

    function apagarCadastroAdm($nameCadastro){
        include 'db.php';

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        
            $stmt = $pdo->prepare("SELECT * FROM adm WHERE username = ?");
            $stmt->execute([$nameCadastro]);
            $user = $stmt->fetch();
        
            if ($user) {
                echo "<h2>Registro apagado com sucesso</h2>";
            } else {
                echo "<h2>Erro ao apagar o registro, usuário não encontrado<!/h2><br>"; 
            }
        }
        $stmt = $pdo->prepare("DELETE from adm where username = ?");
        $stmt->execute(["$nameCadastro"]);  
    }

    function apagarCadastroAtleta($nameCadastro){
        include 'db.php';

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        
            $stmt = $pdo->prepare("SELECT * FROM atleta WHERE username = ?");
            $stmt->execute([$nameCadastro]);
            $user = $stmt->fetch();
        
            if ($user) {
                echo "<h2>Registro apagado com sucesso</h2>";
            } else {
                echo "<h2>Erro ao apagar o registro, usuário não encontrado<!/h2><br>"; 
            }
        }
        $stmt = $pdo->prepare("DELETE from atleta where username = ?");
        $stmt->execute(["$nameCadastro"]);  
    }

    function verificarAdm($codigo){
        if ($codigo == "123") {
            header("Location: log-in_adm.php");
            exit();
        }elseif ($codigo == null) {
            echo '<script>';  
            echo 'alert("Digite o código correto para acessar!")';  
            echo '</script>';
        }else{
            echo '<script>';  
            echo 'alert("Código inválido!")';  
            echo '</script>';  
        }
    }

    function verificarAtleta($codigo){
        if ($codigo == "123") {
            header("Location: log-in_atleta.php");
            exit();
        }elseif ($codigo == null) {
            echo '<script>';  
            echo 'alert("Digite o código correto para acessar!")';  
            echo '</script>';
        }else{
            echo '<script>';  
            echo 'alert("Código inválido!")';  
            echo '</script>';  
        }
    }

    function contTable() {
        include 'db.php';
    
        try {
            $stmt = $pdo->prepare("SELECT count(*) FROM modalidades");
            $stmt->execute();
            $count = $stmt->fetchColumn();
            return $count;
        } catch (PDOException $e) {
            echo "Erro: " . $e->getMessage();
            return 0;
        }
    }
    
?>