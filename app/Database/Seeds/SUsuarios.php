<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SUsuarios extends Seeder
{
    public function run()
    {
        $data = [
            [
                'apellidos'   => '22',
                'nombres'     => 'Admin',
                'nomusuario'  => 'admin',
                'claveacceso' => password_hash('Admin123', PASSWORD_DEFAULT),
                'nivelacceso' => 'ADMIN',
                'create_at'   => date('Y-m-d H:i:s'),
                'update_at'   => null
            ],
            [
                'apellidos'   => 'Fajardo Torres',
                'nombres'     => 'Monica',
                'nomusuario'  => 'docente1',
                'claveacceso' => password_hash('Docente123', PASSWORD_DEFAULT),
                'nivelacceso' => 'DOCENTE',
                'create_at'   => date('Y-m-d H:i:s'),
                'update_at'   => null
            ],
            [
                'apellidos'   => 'Acuña Ramos',
                'nombres'     => 'Carlos',
                'nomusuario'  => 'estudiante1',
                'claveacceso' => password_hash('Estudiante123', PASSWORD_DEFAULT),
                'nivelacceso' => 'ESTUDIANTE',
                'create_at'   => date('Y-m-d H:i:s'),
                'update_at'   => null
            ]
        ];

        $this->db->table('usuarios')->insertBatch($data);
    }
}
