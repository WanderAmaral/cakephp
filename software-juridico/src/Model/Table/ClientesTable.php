<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

class ClientesTable extends Table
{
    /** Configura tabela, behaviors e associações. */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('clientes');
        $this->setDisplayField('nome');
        $this->setPrimaryKey('id');
        $this->addBehavior('Timestamp');

        $this->hasMany('Processos', [
            'foreignKey' => 'cliente_id',
            'dependent' => true,
        ]);
    }

    /** Define validações de entrada. */
    public function validationDefault(Validator $validator): Validator
    {
        return $validator
            ->scalar('nome')->maxLength('nome', 150)
            ->requirePresence('nome', 'create')->notEmptyString('nome')
            ->scalar('cpf')->maxLength('cpf', 14)
            ->requirePresence('cpf', 'create')->notEmptyString('cpf')
            ->email('email')->allowEmptyString('email')
            ->scalar('telefone')->maxLength('telefone', 20)->allowEmptyString('telefone')
            ->boolean('ativo');
    }

    /** Define regras que consultam o banco. */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->isUnique(['cpf']), ['errorField' => 'cpf']);

        return $rules;
    }
}
