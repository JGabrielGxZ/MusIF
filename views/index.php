<?php
    require_once __DIR__ . "/../config/config.php";
    if (!isset($_SESSION['matricula'])) {
        header('Location: /musif/views/login.php');
        exit;
    }

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MusIF - Home</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="/musif/assets/css/index.css">
</head>
<body>
    <header>
        <div class="logo-index-1">
            <i class="bi bi-music-note-list" class="icone_logo-index-1"></i>
            <h1 class="titulo-index-1">MusIF</h1>
        </div>
        <p class="usuario-index-1">Olá, <?php echo htmlspecialchars($_SESSION['nome'] ?? ''); ?></p>
    </header>

    <main class="principal-index-1">

    
    <aside class="aside-index-1">
        <nav class="nav-index-1">
            <div class="links_top-index-1">
                <a href="/musif/rote/rote.php?action=inicio"><i class="bi bi-house-fill"></i>Início</a>
                <a href="/musif/rote/rote.php?action=intListar"><i class="bi bi-music-note-beamed"></i>Instrumentos</a>
                <a href="/musif/rote/rote.php?action=empListar"><i class="bi bi-repeat"></i>Empréstimos</a>
                <a href="index.php?sec=configuracoes"><i class="bi bi-gear-fill"></i>Configurações</a>
            </div>

            <div class="links_down-index">
                <form action="/musif/controllers/logout.php" method="post">
                    <button type="submit"><i class="bi bi-door-closed"></i></button>
                </form>
            </div>
            <script>
            
            </script>
        </nav>
    </aside>

    <article class="article-index-1">
        <section class="section-index-1">
            <?php
                if (isset($contagem)) {
                    require __DIR__ . '/partials/inicio.php';
                }
                if (isset($instrumentos)) {
                    require __DIR__ . '/partials/instruments_crud.php';
                }
                if (isset($emprestimos)) {
                    require __DIR__ . '/partials/emprestimos_crud.php';
                }
            ?>
        </section>
    </article>

    </main>

    <footer>
        
    </footer>
</body>
<script src="/musif/assets/js/index.js"></script>
</html>

    

