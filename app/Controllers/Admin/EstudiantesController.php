<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class EstudiantesController extends BaseController
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
        
        // Verificar si el usuario está autenticado y es admin
        if (!session()->get('logged_in') || session()->get('nivel_acceso') !== 'ADMIN') {
            return redirect()->to(base_url('index.php/login'))->send();
        }
    }

    public function index()
    {
        // Usar la vista creada en la BD
        $query = $this->db->query("SELECT * FROM vista_estudiantes_grupos ORDER BY nivel, grado, seccion, apellidos");
        $data['estudiantes'] = $query->getResultArray();
        $data['title'] = 'Gestión de Estudiantes';
        
        return view('admin/estudiantes/index', $data);
    }

    public function create()
    {
        // Obtener grupos para el formulario
        $builder = $this->db->table('grupos');
        $builder->select('idgrupo, nivel, grado, seccion, alectivo');
        $builder->where('activo', 1);
        $builder->orderBy('nivel, grado, seccion');
        
        $data['grupos'] = $builder->get()->getResultArray();
        $data['title'] = 'Registrar Estudiante';
        
        return view('admin/estudiantes/create', $data);
    }

    public function store()
    {
        // Insertar usuario primero
        $dataUsuario = [
            'apellidos' => $this->request->getPost('apellidos'),
            'nombres' => $this->request->getPost('nombres'),
            'nomusuario' => $this->request->getPost('nomusuario'),
            'claveacceso' => password_hash($this->request->getPost('claveacceso'), PASSWORD_DEFAULT),
            'nivelacceso' => 'ESTUDIANTE',
            'create_at' => date('Y-m-d H:i:s')
        ];

        $builderUsuario = $this->db->table('usuarios');
        
        if ($builderUsuario->insert($dataUsuario)) {
            $idusuario = $this->db->insertID();
            
            // Generar código QR usando el DNI del estudiante
            $dni = $this->request->getPost('dni');
            $codigo_qr = $dni; // Usar el DNI como código QR
            
            // Insertar estudiante
            $dataEstudiante = [
                'idusuario' => $idusuario,
                'dni' => $dni,
                'fecha_nacimiento' => $this->request->getPost('fecha_nacimiento'),
                'direccion' => $this->request->getPost('direccion'),
                'telefono' => $this->request->getPost('telefono'),
                'email' => $this->request->getPost('email'),
                'nombre_apoderado' => $this->request->getPost('nombre_apoderado'),
                'telefono_apoderado' => $this->request->getPost('telefono_apoderado'),
                'codigo_qr' => $codigo_qr,
                'activo' => 1,
                'created_at' => date('Y-m-d H:i:s')
            ];

            $builderEstudiante = $this->db->table('estudiantes');
            
            if ($builderEstudiante->insert($dataEstudiante)) {
                $idestudiante = $this->db->insertID();
                
                // Si se seleccionó un grupo, crear matrícula
                if ($this->request->getPost('idgrupo')) {
                    $dataMatricula = [
                        'idestudiante' => $idestudiante,
                        'idgrupo' => $this->request->getPost('idgrupo'),
                        'fecha_matricula' => date('Y-m-d'),
                        'estado' => 'ACTIVO',
                        'created_at' => date('Y-m-d H:i:s')
                    ];
                    
                    $builderMatricula = $this->db->table('matriculas');
                    $builderMatricula->insert($dataMatricula);
                }
                
                session()->setFlashdata('success', 'Estudiante registrado exitosamente. Código QR: ' . $codigo_qr);
            } else {
                session()->setFlashdata('error', 'Error al registrar el estudiante');
            }
        } else {
            session()->setFlashdata('error', 'Error al crear el usuario');
        }

        return redirect()->to(base_url('index.php/admin/estudiantes'));
    }

    public function view($id)
    {
        $builder = $this->db->table('estudiantes e');
        $builder->select('e.*, u.nombres, u.apellidos, u.nomusuario');
        $builder->join('usuarios u', 'e.idusuario = u.id', 'left');
        $builder->where('e.idestudiante', $id);
        
        $data['estudiante'] = $builder->get()->getRowArray();
        
        // Obtener matrícula actual
        $builderMatricula = $this->db->table('matriculas m');
        $builderMatricula->select('m.*, g.nivel, g.grado, g.seccion, g.alectivo');
        $builderMatricula->join('grupos g', 'm.idgrupo = g.idgrupo', 'left');
        $builderMatricula->where('m.idestudiante', $id);
        $builderMatricula->where('m.estado', 'ACTIVO');
        
        $data['matricula'] = $builderMatricula->get()->getRowArray();
        $data['title'] = 'Detalle del Estudiante';
        
        return view('admin/estudiantes/view', $data);
    }

    public function edit($id)
    {
        $builder = $this->db->table('estudiantes e');
        $builder->select('e.*, u.nombres, u.apellidos, u.nomusuario');
        $builder->join('usuarios u', 'e.idusuario = u.id', 'left');
        $builder->where('e.idestudiante', $id);
        
        $data['estudiante'] = $builder->get()->getRowArray();
        $data['title'] = 'Editar Estudiante';
        
        return view('admin/estudiantes/edit', $data);
    }

    public function update($id)
    {
        $builder = $this->db->table('estudiantes');
        $estudiante = $builder->where('idestudiante', $id)->get()->getRowArray();
        
        // Actualizar usuario
        $dataUsuario = [
            'apellidos' => $this->request->getPost('apellidos'),
            'nombres' => $this->request->getPost('nombres'),
            'nomusuario' => $this->request->getPost('nomusuario'),
            'update_at' => date('Y-m-d H:i:s')
        ];
        
        $builderUsuario = $this->db->table('usuarios');
        $builderUsuario->where('id', $estudiante['idusuario'])->update($dataUsuario);
        
        // Actualizar estudiante
        $dataEstudiante = [
            'codigo_qr' => $this->request->getPost('codigo_qr'),
            'dni' => $this->request->getPost('dni'),
            'fecha_nacimiento' => $this->request->getPost('fecha_nacimiento'),
            'direccion' => $this->request->getPost('direccion'),
            'telefono' => $this->request->getPost('telefono'),
            'email' => $this->request->getPost('email'),
            'nombre_apoderado' => $this->request->getPost('nombre_apoderado'),
            'telefono_apoderado' => $this->request->getPost('telefono_apoderado'),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        if ($builder->where('idestudiante', $id)->update($dataEstudiante)) {
            session()->setFlashdata('success', 'Estudiante actualizado exitosamente');
        } else {
            session()->setFlashdata('error', 'Error al actualizar el estudiante');
        }

        return redirect()->to(base_url('index.php/admin/estudiantes'));
    }

    public function delete($id)
    {
        $builder = $this->db->table('estudiantes');
        
        if ($builder->where('idestudiante', $id)->delete()) {
            session()->setFlashdata('success', 'Estudiante eliminado exitosamente');
        } else {
            session()->setFlashdata('error', 'Error al eliminar el estudiante');
        }

        return redirect()->to(base_url('index.php/admin/estudiantes'));
    }

    public function carnet($id)
    {
        // Obtener datos del estudiante con su grupo
        $query = $this->db->query("
            SELECT e.idestudiante, e.codigo_qr, p.dni, p.fecha_nacimiento,
                   p.nombres, p.apellidos,
                   g.nivel, g.grado, g.seccion, g.alectivo
            FROM estudiantes e
            INNER JOIN personas p ON e.idpersona = p.idpersona
            LEFT JOIN matriculas m ON e.idestudiante = m.idestudiante AND m.estado = 'ACTIVO'
            LEFT JOIN grupos g ON m.idgrupo = g.idgrupo
            WHERE e.idestudiante = ?
            LIMIT 1
        ", [$id]);

        $estudiante = $query->getRowArray();

        if (!$estudiante) {
            session()->setFlashdata('error', 'Estudiante no encontrado');
            return redirect()->to(base_url('index.php/admin/estudiantes'));
        }

        $data['estudiante'] = $estudiante;
        return view('admin/estudiantes/carnet', $data);
    }
}
