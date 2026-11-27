<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateMahasiswaTable extends Migration
{
    public function up()
    {
        if (! $this->db->tableExists('mahasiswa')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'nim' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 20,
                ],
                'nama' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                ],
                'email' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 150,
                ],
                'prodi' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                ],
                'angkatan' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 10,
                ],
                'ipk' => [
                    'type'       => 'DECIMAL',
                    'constraint' => '3,2',
                ],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->createTable('mahasiswa');

            return;
        }

        // Preserve existing records; add only fields missing from older schemas.
        $missingFields = [
            'nim' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'null'       => true,
            ],
            'nama' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
            ],
            'email' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
                'null'       => true,
            ],
            'prodi' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
            ],
            'angkatan' => [
                'type'       => 'VARCHAR',
                'constraint' => 10,
                'null'       => true,
            ],
            'ipk' => [
                'type'       => 'DECIMAL',
                'constraint' => '3,2',
                'null'       => true,
            ],
        ];

        foreach ($missingFields as $field => $definition) {
            if (! $this->db->fieldExists($field, 'mahasiswa')) {
                $this->forge->addColumn('mahasiswa', [$field => $definition]);
            }
        }
    }

    public function down()
    {
        // Intentionally retain the table and its data when rolling back.
    }
}