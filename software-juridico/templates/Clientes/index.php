<?php $this->assign('title', 'Clientes'); ?>
<div class="row">
    <div class="column"><h1>Clientes</h1></div>
    <div class="column text-right"><?= $this->Html->link('Novo cliente', ['action' => 'add'], ['class' => 'button']) ?></div>
</div>

<?= $this->Form->create(null, ['type' => 'get']) ?>
<div class="row">
    <div class="column column-80"><?= $this->Form->control('busca', ['label' => false, 'value' => $busca, 'placeholder' => 'Buscar por nome, CPF ou e-mail']) ?></div>
    <div class="column"><?= $this->Form->button('Buscar') ?></div>
</div>
<?= $this->Form->end() ?>

<div class="table-responsive"><table>
    <thead><tr><th>Nome</th><th>CPF</th><th>E-mail</th><th>Status</th><th>Ações</th></tr></thead>
    <tbody>
    <?php foreach ($clientes as $cliente): ?>
        <tr>
            <td><?= h($cliente->nome) ?></td><td><?= h($cliente->cpf) ?></td><td><?= h($cliente->email ?: '—') ?></td>
            <td><?= $cliente->ativo ? 'Ativo' : 'Inativo' ?></td>
            <td><?= $this->Html->link('Ver', ['action' => 'view', $cliente->id]) ?> · <?= $this->Html->link('Editar', ['action' => 'edit', $cliente->id]) ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table></div>
<div class="paginator"><?= $this->Paginator->prev('‹') ?> <?= $this->Paginator->numbers() ?> <?= $this->Paginator->next('›') ?></div>
