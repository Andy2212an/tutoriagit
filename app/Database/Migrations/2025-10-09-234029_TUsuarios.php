<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class TUsuarios extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true
            ],
            'idpersona' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true
            ],
            'apellidos' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'null'       => false
            ],
            'nombres' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'null'       => false
            ],
            'nomusuario' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'null'       => false
            ],
            'claveacceso' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
                'null'       => false
            ],
            'nivelacceso' => [
                'type'       => 'ENUM',
                'constraint' => ['ADMIN', 'DOCENTE', 'ESTUDIANTE', 'APODERADO'],
                'default'    => 'ESTUDIANTE'
            ],
            'avatar' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
                'null'       => true
            ],
            'create_at' => [
                'type' => 'DATETIME',
                'null' => false
            ],
            'update_at' => [
                'type' => 'DATETIME',
                'null' => true
            ]
        ]);

        // PK
        $this->forge->addKey('id', true);

        // índice único en nomusuario
        $this->forge->addKey('nomusuario', false, true);

        // índices
        $this->forge->addKey('nivelacceso');

        // crear tabla
        $this->forge->createTable('usuarios');
    }

    public function down()
    {
        $this->forge->dropTable('usuarios');
    }
}
