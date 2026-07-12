<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

class ProcessosTable extends Table
{
    /** Configura tabela, behaviors e associações. */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('processos');
        $this->setDisplayField('numero');
        $this->setPrimaryKey('id');
        $this->addBehavior('Timestamp');

        $this->belongsTo('Clientes', [
            'foreignKey' => 'cliente_id',
            'joinType' => 'INNER',
        ]);
    }

    /** Define validações de entrada. */
    public function validationDefault(Validator $validator): Validator
    {
        return $validator
            ->integer('cliente_id')->requirePresence('cliente_id', 'create')->notEmptyString('cliente_id')
            ->scalar('numero')->maxLength('numero', 30)
            ->requirePresence('numero', 'create')->notEmptyString('numero')
            ->inList('tipo', ['trabalhista', 'previdenciario'])
            ->requirePresence('tipo', 'create')->notEmptyString('tipo')
            ->inList('status', ['novo', 'em_andamento', 'concluido'])
            ->date('data_abertura')->requirePresence('data_abertura', 'create')->notEmptyDate('data_abertura')
            ->scalar('descricao')->allowEmptyString('descricao');
    }

    /** Define regras que consultam o banco. */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->isUnique(['numero']), ['errorField' => 'numero']);
        $rules->add($rules->existsIn(['cliente_id'], 'Clientes'), ['errorField' => 'cliente_id']);

        return $rules;
    }
}
