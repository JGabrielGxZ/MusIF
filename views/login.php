<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MusIF - Login</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="/musif/assets/css/index.css">
</head>
<body class="body-login-index-1">
    <main class="login-index-1">
        <div class="logo-login-index-1">
            <i class="bi bi-music-note-list"></i>
            <h1>MusIF</h1>
        </div>
        <p class="subtitulo-login-index-1">Gestão de instrumentos musicais</p>

        <?php
            $erro = $_GET['erro'] ?? null;
            if ($erro == 1) : ?>
                <p class="erro-index-1">Preencha todos os campos!</p>
            <?php endif;
            if ($erro == 2) : ?>
                <p class="erro-index-1">Usuário não encontrado!</p>
            <?php endif;
            if ($erro == 3) : ?>
                <p class="erro-index-1">Senha incorreta!</p>
            <?php endif;
        ?>

        <form action="../controllers/loginController.php" method="POST">
            <label for="mat-input">Matrícula</label>
            <input type="text" name="mat" id="mat-input" placeholder="Digite sua matrícula" required>
            <label for="pass-input">Senha</label>
            <input type="password" name="pass" id="pass-input" placeholder="Digite sua senha" required>
            <button type="submit" class="botao-index-1">Entrar</button>
        </form>
    </main>
</body>
</html>
