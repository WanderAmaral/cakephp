<?php $this->assign('title', 'Editar processo'); ?>
<h1>Editar processo</h1>
<?= $this->Form->create($processo) ?>
<?= $this->element('processo_form', compact('processo', 'clientes')) ?>
<?= $this->Form->button('Salvar alterações') ?>
<?= $this->Form->end() ?>
