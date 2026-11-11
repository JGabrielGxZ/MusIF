<button>+Novo</button>

<form action="/musif/rote/rote.php?action=intCriar" method="post">
    <label for="name">Nome</label>
    <input type="text" id="name" name="name" placeholder="Nome do Instrumento" required>

    <label for="modelo">Modelo</label>
    <input type="text" id="modelo" name="modelo" placeholder="Modelo do Instrumento" required>

    <button type="submit" name="opcao" value="C">Criar</button>
</form>

<?php 
    $erro = $_GET['erro'] ?? '';
    if ($erro === 1) : ?>
<h1>PREENCHA ALGO NOS CAMPOS!</h1>
<?php endif;?>
<?php 
if (!empty($instrumentos)) : ?>
    <ul>
    <?php foreach ($instrumentos as $instrumento) : ?>
        <li>
            <h1>Nome: <?php echo $instrumento['nome'];?></h1>
            <h2>Modelo: <?php echo $instrumento['modelo'];?></h2>
            <h3>Código: <?php echo $instrumento['cod'];?></h3>
            <button type="submit">Editar</button>
            <button type="submit">Excluir</button>
            <hr>
        </li>
    <?php endforeach;?>
</ul>
<?php endif; ?>