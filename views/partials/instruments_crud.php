<?php
    $ok = $_GET['ok'] ?? '';
    $erro = $_GET['erro'] ?? '';
    $qtd = (int) ($_GET['qtd'] ?? 1);
    $editando = isset($instrumentoEditar);
?>

<h1>Instrumentos</h1>

<?php if ($ok == 1) : ?><p class="ok-index-1"><?php echo $qtd > 1 ? $qtd . ' instrumentos cadastrados!' : 'Instrumento cadastrado!'; ?></p><?php endif; ?>
<?php if ($ok == 2) : ?><p class="ok-index-1">Instrumento atualizado!</p><?php endif; ?>
<?php if ($ok == 3) : ?><p class="ok-index-1">Instrumento excluído!</p><?php endif; ?>
<?php if ($ok == 4) : ?><p class="ok-index-1">Situação alterada!</p><?php endif; ?>
<?php if ($erro == 1) : ?><p class="erro-index-1">Preencha nome, modelo e estado!</p><?php endif; ?>
<?php if ($erro == 2) : ?><p class="erro-index-1">Esse patrimônio já está cadastrado!</p><?php endif; ?>
<?php if ($erro == 3) : ?><p class="erro-index-1">Esse instrumento tem empréstimos no histórico e não pode ser excluído!</p><?php endif; ?>
<?php if ($erro == 4) : ?><p class="erro-index-1">Não foi possível alterar a situação (instrumento emprestado?)</p><?php endif; ?>
<?php if ($erro == 5) : ?><p class="erro-index-1">O patrimônio é único: deixe em branco ao cadastrar mais de uma unidade!</p><?php endif; ?>
<?php if ($erro == 6) : ?><p class="erro-index-1">A quantidade deve ficar entre 1 e 100!</p><?php endif; ?>

<button id="btn-novo" class="botao-index-1">+ Novo</button>

<div id="form-instrumento" class="<?php echo $editando ? 'form-index-1' : 'form-index-1 escondido-index-1'; ?>">
    <h2><?php echo $editando ? 'Editar instrumento' : 'Novo instrumento'; ?></h2>
    <form action="/musif/rote/rote.php?action=<?php echo $editando ? 'intAtualizar' : 'intCriar'; ?>" method="post">
        <input type="hidden" name="token" value="<?php echo $_SESSION['token']; ?>">
        <?php if ($editando) : ?>
            <input type="hidden" name="id" value="<?php echo (int) $instrumentoEditar['id']; ?>">
        <?php endif; ?>

        <div class="grade-index-1">
            <div>
                <label for="name">Nome</label>
                <input type="text" id="name" name="name" placeholder="Ex.: Flauta doce" value="<?php echo $editando ? htmlspecialchars($instrumentoEditar['nome']) : ''; ?>" required>
            </div>

            <div>
                <label for="modelo">Modelo</label>
                <input type="text" id="modelo" name="modelo" placeholder="Ex.: Soprano" value="<?php echo $editando ? htmlspecialchars($instrumentoEditar['modelo'] ?? '') : ''; ?>" required>
            </div>

            <div>
                <label for="marca">Marca</label>
                <input type="text" id="marca" name="marca" placeholder="Opcional" value="<?php echo $editando ? htmlspecialchars($instrumentoEditar['marca'] ?? '') : ''; ?>">
            </div>

            <div>
                <label for="cor">Cor</label>
                <input type="text" id="cor" name="cor" placeholder="Opcional" value="<?php echo $editando ? htmlspecialchars($instrumentoEditar['cor'] ?? '') : ''; ?>">
            </div>

            <div>
                <label for="estado">Estado</label>
                <select id="estado" name="estado">
                    <?php foreach (['bom' => 'Bom', 'regular' => 'Regular', 'ruim' => 'Ruim'] as $valor => $texto) : ?>
                        <option value="<?php echo $valor; ?>" <?php echo ($editando && $instrumentoEditar['estado'] === $valor) ? 'selected' : ''; ?>><?php echo $texto; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label for="patrimonio">Patrimônio</label>
                <input type="text" id="patrimonio" name="patrimonio" placeholder="Opcional (só para 1 unidade)" value="<?php echo $editando ? htmlspecialchars($instrumentoEditar['patrimonio'] ?? '') : ''; ?>">
            </div>

            <?php if (!$editando) : ?>
                <div>
                    <label for="quantidade">Quantidade</label>
                    <input type="number" id="quantidade" name="quantidade" value="1" min="1" max="100" required>
                </div>
            <?php endif; ?>
        </div>

        <?php if (!$editando) : ?>
            <p class="dica-index-1">Cada unidade recebe o seu próprio código. Para cadastrar vários iguais de uma vez (ex.: 50 flautas), use a quantidade.</p>
        <?php endif; ?>

        <button type="submit" name="opcao" value="C" class="botao-index-1"><?php echo $editando ? 'Salvar' : 'Cadastrar'; ?></button>
        <?php if ($editando) : ?>
            <a href="/musif/rote/rote.php?action=intListar" class="link-index-1">Cancelar</a>
        <?php endif; ?>
    </form>
</div>

<?php if (!empty($resumo)) : ?>
    <details class="resumo-index-1">
        <summary>Resumo do acervo (unidades iguais agrupadas)</summary>
        <table class="tabela-index-1">
            <tr>
                <th>Instrumento</th>
                <th>Modelo</th>
                <th>Marca</th>
                <th>Cor</th>
                <th>Total</th>
                <th>Disponíveis</th>
            </tr>
            <?php foreach ($resumo as $grupo) : ?>
                <tr>
                    <td><?php echo htmlspecialchars($grupo['nome']); ?></td>
                    <td><?php echo htmlspecialchars($grupo['modelo'] ?? '-'); ?></td>
                    <td><?php echo htmlspecialchars($grupo['marca'] ?? '-'); ?></td>
                    <td><?php echo htmlspecialchars($grupo['cor'] ?? '-'); ?></td>
                    <td><?php echo (int) $grupo['total']; ?></td>
                    <td><?php echo (int) $grupo['disponiveis']; ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </details>
<?php endif; ?>

<form action="/musif/rote/rote.php" method="get" class="busca-index-1">
    <input type="hidden" name="action" value="intListar">
    <input type="text" name="busca" placeholder="Buscar por nome, modelo, marca, cor, código ou patrimônio" value="<?php echo htmlspecialchars($busca ?? ''); ?>">
    <select name="status">
        <option value="">Todas as situações</option>
        <option value="disponivel" <?php echo ($status ?? '') === 'disponivel' ? 'selected' : ''; ?>>Disponível</option>
        <option value="emprestado" <?php echo ($status ?? '') === 'emprestado' ? 'selected' : ''; ?>>Emprestado</option>
        <option value="manutencao" <?php echo ($status ?? '') === 'manutencao' ? 'selected' : ''; ?>>Em manutenção</option>
    </select>
    <button type="submit" class="botao-index-1"><i class="bi bi-search"></i></button>
</form>

<?php if (!empty($instrumentos)) : ?>
    <div class="rolagem-index-1">
        <table class="tabela-index-1">
            <tr>
                <th>Código</th>
                <th>Nome</th>
                <th>Modelo</th>
                <th>Marca</th>
                <th>Cor</th>
                <th>Estado</th>
                <th>Patrimônio</th>
                <th>Situação</th>
                <th>Ações</th>
            </tr>
            <?php foreach ($instrumentos as $instrumento) : ?>
                <tr>
                    <td><?php echo htmlspecialchars($instrumento['cod'] ?? ''); ?></td>
                    <td><?php echo htmlspecialchars($instrumento['nome']); ?></td>
                    <td><?php echo htmlspecialchars($instrumento['modelo'] ?? ''); ?></td>
                    <td><?php echo htmlspecialchars($instrumento['marca'] ?? '-'); ?></td>
                    <td><?php echo htmlspecialchars($instrumento['cor'] ?? '-'); ?></td>
                    <td><?php echo htmlspecialchars($instrumento['estado']); ?></td>
                    <td><?php echo htmlspecialchars($instrumento['patrimonio'] ?? '-'); ?></td>
                    <td><span class="status-index-1 status-<?php echo htmlspecialchars($instrumento['status']); ?>-index-1"><?php echo ['disponivel' => 'Disponível', 'emprestado' => 'Emprestado', 'manutencao' => 'Em manutenção'][$instrumento['status']] ?? htmlspecialchars($instrumento['status']); ?></span></td>
                    <td class="acoes-index-1">
                        <a href="/musif/rote/rote.php?action=intEditar&id=<?php echo (int) $instrumento['id']; ?>" class="link-index-1">Editar</a>

                        <?php if ($instrumento['status'] !== 'emprestado') : ?>
                            <form action="/musif/rote/rote.php?action=intStatus" method="post">
                                <input type="hidden" name="token" value="<?php echo $_SESSION['token']; ?>">
                                <input type="hidden" name="id" value="<?php echo (int) $instrumento['id']; ?>">
                                <input type="hidden" name="status" value="<?php echo $instrumento['status'] === 'manutencao' ? 'disponivel' : 'manutencao'; ?>">
                                <button type="submit" class="botao-sec-index-1"><?php echo $instrumento['status'] === 'manutencao' ? 'Disponibilizar' : 'Manutenção'; ?></button>
                            </form>
                        <?php endif; ?>

                        <form action="/musif/rote/rote.php?action=intExcluir" method="post" onsubmit="return confirm('Excluir este instrumento?');">
                            <input type="hidden" name="token" value="<?php echo $_SESSION['token']; ?>">
                            <input type="hidden" name="id" value="<?php echo (int) $instrumento['id']; ?>">
                            <button type="submit" class="botao-perigo-index-1">Excluir</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
<?php else : ?>
    <p>Nenhum instrumento encontrado.</p>
<?php endif; ?>
