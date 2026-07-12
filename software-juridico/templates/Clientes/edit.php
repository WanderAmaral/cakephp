<?php $this->assign('title', 'Editar cliente'); ?>
<h1>Editar cliente</h1>
<?= $this->Form->create($cliente) ?>
<?= $this->element('cliente_form', ['cliente' => $cliente]) ?>
<?= $this->Form->button('Salvar alterações') ?>
<?= $this->Form->end() ?>
