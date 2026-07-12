<?php $this->assign('title', 'Novo cliente'); ?>
<h1>Novo cliente</h1>
<?= $this->Form->create($cliente) ?>
<?= $this->element('cliente_form', ['cliente' => $cliente]) ?>
<?= $this->Form->button('Salvar cliente') ?>
<?= $this->Form->end() ?>
