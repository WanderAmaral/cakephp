<?php

use function PHPSTORM_META\type;
?>
<fieldset>
    <legend>Dados do cliente</legend>
    <?= $this->Form->control('nome', ['type' => 'text', 'placeholder' => 'Wander']) ?>
    <?= $this->Form->control('cpf', ['label' => 'CPF']) ?>
    <?= $this->Form->control('email', ['type' => 'email']) ?>
    <?= $this->Form->control('telefone') ?>
    <?= $this->Form->control('ativo', ['type' => 'checkbox']) ?>
</fieldset>