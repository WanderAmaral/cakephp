<fieldset>
    <legend>Dados do processo</legend>
    <?= $this->Form->control('cliente_id', [
        'options' => $clientes,
        'default' => $this->getRequest()->getQuery('cliente_id'),
        'empty' => 'Selecione um cliente',
    ]) ?>
    <?= $this->Form->control('numero', ['label' => 'Número do processo']) ?>
    <?= $this->Form->control('tipo', ['options' => [
        'trabalhista' => 'Trabalhista',
        'previdenciario' => 'Previdenciário',
    ], 'empty' => 'Selecione']) ?>
    <?= $this->Form->control('status', ['options' => [
        'novo' => 'Novo',
        'em_andamento' => 'Em andamento',
        'concluido' => 'Concluído',
    ]]) ?>
    <?= $this->Form->control('data_abertura', ['label' => 'Data de abertura']) ?>
    <?= $this->Form->control('descricao', ['label' => 'Descrição']) ?>
</fieldset>
