<?php
require __DIR__ . '/includes/init.php';
exigir_login();

$movimentacoes = $pdo->query(
    'SELECT m.criado_em, m.tipo, m.quantidade, p.nome AS produto, u.usuario
       FROM movimentacoes m
       JOIN produtos p ON p.id = m.produto_id
       JOIN usuarios u ON u.id = m.usuario_id
      ORDER BY m.id DESC
      LIMIT 100'
)->fetchAll();

$titulo = 'Histórico';
require __DIR__ . '/includes/header.php';
?>

<?php if (!$movimentacoes): ?>
    <p>Nenhuma movimentação registrada.</p>
<?php else: ?>
    <p>Últimas 100 movimentações.</p>
    <table>
        <tr>
            <th>Data</th>
            <th>Produto</th>
            <th>Tipo</th>
            <th>Quantidade</th>
            <th>Usuário</th>
        </tr>
        <?php foreach ($movimentacoes as $m): ?>
            <tr>
                <td><?= date('d/m/Y H:i', strtotime($m['criado_em'])) ?></td>
                <td><?= e($m['produto']) ?></td>
                <td><?= $m['tipo'] === 'entrada' ? 'Entrada' : 'Saída' ?></td>
                <td><?= e($m['quantidade']) ?></td>
                <td><?= e($m['usuario']) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>