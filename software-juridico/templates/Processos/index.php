<?php $this->assign('title', 'Processos'); ?>
<div class="row">
    <div class="column">
        <h1>Processos</h1>
    </div>
    <div class="column text-right"><?= $this->Html->link('Novo processo', ['action' => 'add'], ['class' => 'button']) ?></div>
</div>
<?= $this->Form->create(null, ['type' => 'get']) ?>
<div class="row">
    <div class="column column-80"><?= $this->Form->control('status', ['label' => false, 'value' => $status, 'options' => ['' => 'Todos os status', 'novo' => 'Novo', 'em_andamento' => 'Em andamento', 'concluido' => 'Concluído']]) ?></div>
    <div class="column"><?= $this->Form->button('Filtrar') ?></div>
</div>
<?= $this->Form->end() ?>
<div class="table-responsive">
    <table>
        <thead>
            <tr>
                <th>Número</th>
                <th>Cliente</th>
                <th>Tipo</th>
                <th>Status</th>
                <th>Abertura</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($processos as $processo): ?><tr>
                    <td><?= h($processo->numero) ?></td>
                    <td><?= $this->Html->link($processo->cliente->nome, ['controller' => 'Clientes', 'action' => 'view', $processo->cliente->id]) ?></td>
                    <td><?= h(ucfirst($processo->tipo)) ?></td>
                    <td><?= h(str_replace('_', ' ', $processo->status)) ?></td>
                    <td><?= h($processo->data_abertura->format('d/m/Y')) ?></td>
                    <td><?= $this->Html->link('Ver', ['action' => 'view', $processo->id]) ?> · <?= $this->Html->link('Editar', ['action' => 'edit', $processo->id]) ?></td>
                </tr><?php endforeach; ?>
        </tbody>
    </table>
</div>
<div class="paginator"><?= $this->Paginator->prev('‹') ?> <?= $this->Paginator->numbers() ?> <?= $this->Paginator->next('›') ?></div>