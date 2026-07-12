<?php $this->assign('title', 'Novo processo'); ?>
<h1>Novo processo</h1>
<?= $this->Form->create($processo) ?>
<?= $this->element('processo_form', compact('processo', 'clientes')) ?>
<?= $this->Form->button('Salvar processo') ?>
<?= $this->Form->end() ?>
