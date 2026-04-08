<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateLicitacoes extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'numero_controle' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'unique'     => true,
            ],
            'orgao' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
            ],
            'objeto' => [
                'type' => 'TEXT',
            ],
            'valor_estimado' => [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
                'default'    => 0.00,
            ],
            'data_publicacao' => [
                'type' => 'TIMESTAMP',
                'null' => true,
            ],
            'uf' => [
                'type'       => 'VARCHAR',
                'constraint' => '2',
                'null'       => true,
            ],
            'municipio' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'null'       => true,
            ],
            'raw_json' => [
                'type' => 'JSONB',
                'null' => true,
            ],
            'created_at' => [
                'type'    => 'TIMESTAMP',
                'null'    => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('licitacoes');
    }

    public function down()
    {
        $this->forge->dropTable('licitacoes');
    }
}
