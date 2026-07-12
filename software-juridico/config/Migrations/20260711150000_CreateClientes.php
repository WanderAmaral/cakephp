<?php
declare(strict_types=1);

use Migrations\AbstractMigration;

class CreateClientes extends AbstractMigration
{
    /** Cria a tabela de clientes. */
    public function change(): void
    {
        $this->table('clientes')
            ->addColumn('nome', 'string', ['limit' => 150])
            ->addColumn('cpf', 'string', ['limit' => 14])
            ->addColumn('email', 'string', ['limit' => 180, 'null' => true])
            ->addColumn('telefone', 'string', ['limit' => 20, 'null' => true])
            ->addColumn('ativo', 'boolean', ['default' => true])
            ->addColumn('created', 'datetime', ['null' => true])
            ->addColumn('modified', 'datetime', ['null' => true])
            ->addIndex(['cpf'], ['unique' => true])
            ->create();
    }
}
