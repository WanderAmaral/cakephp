<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

class Cliente extends Entity
{
    protected $_accessible = [
        'nome' => true,
        'cpf' => true,
        'email' => true,
        'telefone' => true,
        'ativo' => true,
        'processos' => true,
        'created' => true,
        'modified' => true,
    ];
}
