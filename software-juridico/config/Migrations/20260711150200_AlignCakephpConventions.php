<?php
declare(strict_types=1);

use Migrations\AbstractMigration;

class AlignCakephpConventions extends AbstractMigration
{
    /** Alinha um banco já criado às convenções do CakePHP. */
    public function up(): void
    {
        foreach (['clientes', 'processos'] as $tableName) {
            $table = $this->table($tableName);
            if ($table->hasColumn('created_at')) {
                $table->changeColumn('created_at', 'datetime', ['null' => true])->update();
                $table = $this->table($tableName);
                $table->renameColumn('created_at', 'created')->update();
            }
            $table = $this->table($tableName);
            if ($table->hasColumn('updated_at')) {
                $table->changeColumn('updated_at', 'datetime', ['null' => true])->update();
                $table = $this->table($tableName);
                $table->renameColumn('updated_at', 'modified')->update();
            }
        }

        $this->table('processos')
            ->changeColumn('tipo', 'string', ['limit' => 30])
            ->changeColumn('status', 'string', ['limit' => 30, 'default' => 'novo'])
            ->update();
    }

    /** Reversão não destrutiva: mantém nomes convencionais. */
    public function down(): void
    {
    }
}
