<?php $this->assign('title', 'Processo ' . $processo->numero); ?>
<div class="row">
    <div class="column">
        <h1>Processo <?= h($processo->numero) ?></h1>
    </div>
    <div class="column text-right"><?= $this->Html->link('Editar', ['action' => 'edit', $processo->id], ['class' => 'button']) ?> <?= $this->Form->postLink('Excluir', ['action' => 'delete', $processo->id], ['class' => 'button button-outline', 'confirm' => 'Excluir este processo?']) ?></div>
</div>
<table>
    <tr>
        <th>Cliente</th>
        <td><?= $this->Html->link($processo->cliente->nome, ['controller' => 'Clientes', 'action' => 'view', $processo->cliente->id]) ?></td>
    </tr>
    <tr>
        <th>Tipo</th>
        <td><?= h(ucfirst($processo->tipo)) ?></td>
    </tr>
    <tr>
        <th>Status</th>
        <td><?= h(str_replace('_', ' ', $processo->status)) ?></td>
    </tr>
    <tr>
        <th>Data de abertura</th>
        <td><?= h($processo->data_abertura->format('d/m/Y')) ?></td>
    </tr>
    <tr>
        <th>Descrição</th>
        <td><?= nl2br(h($processo->descricao ?: '—')) ?></td>
    </tr>
</table>