<?php
    require_once __DIR__ . "/../../config/config.php";
    if (!isset($_SESSION['matricula'])) {
        header('Location: /../login.php');
        exit;
    }
?>

    <button>+Novo</button>

    <form action="/musif/rote/rote.php?action=criar" method="post">
        <label for="name">Nome</label>
        <input type="text" id="name" name="name" placeholder="Nome do Instrumento">

        <label for="modelo">Modelo</label>
        <input type="text" id="modelo" name="modelo" placeholder="Modelo do Instrumento">

        <button type="submit" name="opcao" value="C">Criar</button>
    </form>

    <?php if (!empty($instrumentos)) : ?>
        <ul>
        <?php foreach ($instrumentos as $instrumento) : ?>
            <li>
                <h1>Nome: <?php echo $instrumento['nome'];?></h1>
                <h2>Modelo: <?php echo $instrumento['modelo'];?></h2>
                <h3>Código: <?php echo $instrumento['cod'];?></h3>
            </li>
        <?php endforeach;?>
    </ul>
    <?php endif; ?>

