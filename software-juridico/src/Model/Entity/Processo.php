<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

class Processo extends Entity
{
    protected $_accessible = [
        'cliente_id' => true,
        'numero' => true,
        'tipo' => true,
        'status' => true,
        'descricao' => true,
        'data_abertura' => true,
        'cliente' => true,
        'created' => true,
        'modified' => true,
    ];
}
