<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SCarrusel extends Seeder
{
    public function run()
    {
        $data = [
            [
                'tipo_rol' => 'ESTUDIANTE',
                'titulo' => 'Estudiante',
                'descripcion' => 'Accede a tus cursos, materiales y progreso académico.',
                'imagen' => 'assets/img/estudiante.png',
                'activo' => 1,
                'orden' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => null
            ],
            [
                'tipo_rol' => 'DOCENTE',
                'titulo' => 'Docente',
                'descripcion' => 'Administra tus clases y evalúa fácilmente.',
                'imagen' => 'assets/img/docente.png',
                'activo' => 1,
                'orden' => 2,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => null
            ],
            [
                'tipo_rol' => 'ADMIN',
                'titulo' => 'Administrador',
                'descripcion' => 'Gestiona toda la plataforma desde un solo lugar.',
                'imagen' => 'assets/img/administrador.png',
                'activo' => 1,
                'orden' => 3,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => null
            ]
        ];

        $this->db->table('carrusel')->insertBatch($data);
    }
}
