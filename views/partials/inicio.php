<h1>Início</h1>

<div class="cards-index-1">
    <div class="card-index-1">
        <h2><?php echo (int) $contagem['total']; ?></h2>
        <p>Instrumentos no acervo</p>
    </div>
    <div class="card-index-1 card-disponivel-index-1">
        <h2><?php echo (int) $contagem['disponiveis']; ?></h2>
        <p>Disponíveis</p>
    </div>
    <div class="card-index-1 card-emprestado-index-1">
        <h2><?php echo (int) $contagem['emprestados']; ?></h2>
        <p>Emprestados</p>
    </div>
    <div class="card-index-1 card-manutencao-index-1">
        <h2><?php echo (int) $contagem['manutencao']; ?></h2>
        <p>Em manutenção</p>
    </div>
</div>

<a class="botao-index-1" href="/musif/rote/rote.php?action=empListar">Registrar empréstimo</a>
