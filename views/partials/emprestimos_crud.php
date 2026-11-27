<?php
    $ok = $_GET['ok'] ?? '';
    $erro = $_GET['erro'] ?? '';
?>

<h1>Empréstimos</h1>

<?php if ($ok == 1) : ?><p class="ok-index-1">Empréstimo registrado!</p><?php endif; ?>
<?php if ($ok == 2) : ?><p class="ok-index-1">Devolução registrada!</p><?php endif; ?>
<?php if ($erro == 1) : ?><p class="erro-index-1">Escolha o instrumento e preencha nome e matrícula!</p><?php endif; ?>
<?php if ($erro == 2) : ?><p class="erro-index-1">A matrícula deve ter apenas números!</p><?php endif; ?>
<?php if ($erro == 3) : ?><p class="erro-index-1">Esse instrumento não está disponível!</p><?php endif; ?>
<?php if ($erro == 4) : ?><p class="erro-index-1">Não foi possível registrar a devolução!</p><?php endif; ?>

<h2>Novo empréstimo</h2>

<?php if (!empty($disponiveis)) : ?>
    <form action="/musif/rote/rote.php?action=empCriar" method="post" class="form-index-1">
        <input type="hidden" name="token" value="<?php echo $_SESSION['token']; ?>">

        <label for="instrumento">Instrumento</label>
        <select id="instrumento" name="instrumento" required>
            <option value="">Escolha um instrumento</option>
            <?php foreach ($disponiveis as $disponivel) : ?>
                <option value="<?php echo (int) $disponivel['id']; ?>"><?php echo htmlspecialchars($disponivel['nome'] . ' - ' . ($disponivel['modelo'] ?? '') . (!empty($disponivel['cor']) ? ' - ' . $disponivel['cor'] : '') . ' (cód. ' . ($disponivel['cod'] ?? '') . ')'); ?></option>
            <?php endforeach; ?>
        </select>

        <label for="name">Nome</label>
        <input type="text" id="name" name="name" placeholder="Nome de quem vai pegar" required>

        <label for="mat">Matrícula</label>
        <input type="text" id="mat" name="mat" placeholder="Matrícula (só números)" required>

        <button type="submit" class="botao-index-1">Emprestar</button>
    </form>
<?php else : ?>
    <p>Nenhum instrumento disponível no momento.</p>
<?php endif; ?>

<h2>Em aberto</h2>

<?php if (!empty($emprestimos)) : ?>
    <div class="rolagem-index-1"><table class="tabela-index-1">
        <tr>
            <th>Instrumento</th>
            <th>Quem pegou</th>
            <th>Retirada</th>
            <th>Devolução</th>
        </tr>
        <?php foreach ($emprestimos as $emprestimo) : ?>
            <tr>
                <td><?php echo htmlspecialchars($emprestimo['instrumento']); ?> (cód. <?php echo htmlspecialchars($emprestimo['cod'] ?? ''); ?>)</td>
                <td><?php echo htmlspecialchars($emprestimo['solicitante']); ?> - <?php echo htmlspecialchars($emprestimo['matricula']); ?></td>
                <td>
                    <?php echo date('d/m/Y H:i', strtotime($emprestimo['data_retirada'])); ?>
                    <?php if ($emprestimo['atrasado']) : ?><span class="status-index-1 status-atrasado-index-1">Atrasado</span><?php endif; ?>
                </td>
                <td>
                    <form action="/musif/rote/rote.php?action=empDevolver" method="post">
                        <input type="hidden" name="token" value="<?php echo $_SESSION['token']; ?>">
                        <input type="hidden" name="id" value="<?php echo (int) $emprestimo['id']; ?>">
                        <input type="text" name="obs" placeholder="Observação (opcional)" maxlength="255">
                        <button type="submit" class="botao-index-1">Devolver</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table></div>
<?php else : ?>
    <p>Nenhum empréstimo em aberto.</p>
<?php endif; ?>

<h2>Histórico (últimos 20)</h2>

<?php if (!empty($historico)) : ?>
    <div class="rolagem-index-1"><table class="tabela-index-1">
        <tr>
            <th>Instrumento</th>
            <th>Quem pegou</th>
            <th>Retirada</th>
            <th>Devolução</th>
            <th>Observação</th>
        </tr>
        <?php foreach ($historico as $item) : ?>
            <tr>
                <td><?php echo htmlspecialchars($item['instrumento']); ?> (cód. <?php echo htmlspecialchars($item['cod'] ?? ''); ?>)</td>
                <td><?php echo htmlspecialchars($item['solicitante']); ?> - <?php echo htmlspecialchars($item['matricula']); ?></td>
                <td><?php echo date('d/m/Y H:i', strtotime($item['data_retirada'])); ?></td>
                <td><?php echo date('d/m/Y H:i', strtotime($item['data_devolucao'])); ?></td>
                <td><?php echo htmlspecialchars($item['observacao'] ?? '-'); ?></td>
            </tr>
        <?php endforeach; ?>
    </table></div>
<?php else : ?>
    <p>Nenhuma devolução registrada ainda.</p>
<?php endif; ?>
