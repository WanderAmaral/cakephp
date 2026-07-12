<?php
declare(strict_types=1);

use Migrations\AbstractMigration;

class CreateProcessos extends AbstractMigration
{
    /** Cria a tabela de processos. */
    public function change(): void
    {
        $this->table('processos')
            ->addColumn('cliente_id', 'integer')
            ->addColumn('numero', 'string', ['limit' => 30])
            ->addColumn('tipo', 'string', [
                'limit' => 30,
            ])
            ->addColumn('status', 'string', [
                'limit' => 30,
                'default' => 'novo',
            ])
            ->addColumn('descricao', 'text', ['null' => true])
            ->addColumn('data_abertura', 'date')
            ->addColumn('created', 'datetime', ['null' => true])
            ->addColumn('modified', 'datetime', ['null' => true])
            ->addIndex(['numero'], ['unique' => true])
            ->addIndex(['cliente_id'])
            ->addForeignKey('cliente_id', 'clientes', 'id', [
                'delete' => 'CASCADE',
                'update' => 'NO_ACTION',
            ])
            ->create();
    }
}
