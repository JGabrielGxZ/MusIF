<?php
    require_once __DIR__ ."/../config/config.php";
    require_once __DIR__ . "/../models/usuarioModel.php";

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $mat = $_POST['mat'];
        $pass = $_POST['pass'];

        if (!empty($mat) && !empty($pass)) {
            $database = new db();
            $conn = $database->conectar();
            $usuario = new UsuarioModel($conn);

            $resultado = $usuario->login($mat, $pass);
            

            if ($resultado !== false) {
                if (password_verify($pass, $resultado['senha'])) {
                    // Gera um novo id de sessão ao logar (evita fixação de sessão)
                    session_regenerate_id(true);

                    $_SESSION['usuario_id'] = $resultado['id'];
                    $_SESSION['matricula'] = $resultado['matricula'];
                    $_SESSION['nome'] = $resultado['nome'];
                
                    header('Location: /musif/rote/rote.php?action=inicio');
                    exit;
                } else {
                    header('Location: /musif/views/login.php?erro=3');
                    exit;
                }
                
            } else {
                header('Location: /musif/views/login.php?erro=2');
                exit;
            }
        } else {
            header('Location: /musif/views/login.php?erro=1');
            exit;
        }
    }
    
?>