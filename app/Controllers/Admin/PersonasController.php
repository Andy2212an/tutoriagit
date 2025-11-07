<?php

namespace App\Controllers\Admin;

use CodeIgniter\Controller;

class PersonasController extends Controller
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
        
        $session = session();
        if (!$session->get('isLoggedIn') || $session->get('usuario_rol') !== 'ADMIN') {
            return redirect()->to(base_url('index.php/login?rol=ADMIN'))->send();
        }
    }

    public function index()
    {
        // Obtener todas las personas con información adicional
        $query = $this->db->query("
            SELECT 
                p.*,
                CASE 
                    WHEN e.idestudiante IS NOT NULL THEN 'Estudiante'
                    WHEN a.idapoderado IS NOT NULL THEN 'Apoderado'
                    WHEN d.iddocente IS NOT NULL THEN 'Docente'
                    ELSE 'Sin rol'
                END as tipo_persona,
                e.codigo_qr as estudiante_qr,
                a.relacion as apoderado_relacion
            FROM personas p
            LEFT JOIN estudiantes e ON p.idpersona = e.idpersona
            LEFT JOIN apoderados a ON p.idpersona = a.idpersona
            LEFT JOIN docentes d ON p.idpersona = d.idpersona
            WHERE p.activo = 1
            ORDER BY p.apellidos, p.nombres
        ");

        $data['personas'] = $query->getResultArray();
        $data['title'] = 'Gestión de Personas';
        
        return view('admin/personas/index', $data);
    }

    public function crear()
    {
        $data['title'] = 'Nueva Persona';
        return view('admin/personas/crear', $data);
    }

    public function guardar()
    {
        $validation = \Config\Services::validation();
        
        $rules = [
            'dni' => 'required|is_unique[personas.dni]',
            'apellidos' => 'required|min_length[2]',
            'nombres' => 'required|min_length[2]',
            'tipo_documento' => 'required|in_list[DNI,PASAPORTE,CARNET_EXTRANJERIA,OTRO]',
            'genero' => 'required|in_list[MASCULINO,FEMENINO]',
            'fecha_nacimiento' => 'required|valid_date',
            'tipo_persona' => 'required|in_list[NINGUNO,ESTUDIANTE,APODERADO]',
            'telefono' => 'permit_empty',
            'email' => 'permit_empty|valid_email'
        ];
        
        // Si es apoderado, validar email y teléfono como obligatorios
        if ($this->request->getPost('tipo_persona') === 'APODERADO') {
            $rules['telefono'] = 'required';
            $rules['email'] = 'required|valid_email';
        }
        
        $validation->setRules($rules);

        if (!$validation->withRequest($this->request)->run()) {
            session()->setFlashdata('error', 'Por favor corrige los errores en el formulario');
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $this->db->transStart();
        
        try {
            // 1. CREAR PERSONA
            $dataPersona = [
                'dni' => $this->request->getPost('dni'),
                'tipo_documento' => $this->request->getPost('tipo_documento'),
                'apellidos' => strtoupper($this->request->getPost('apellidos')),
                'nombres' => strtoupper($this->request->getPost('nombres')),
                'genero' => $this->request->getPost('genero'),
                'fecha_nacimiento' => $this->request->getPost('fecha_nacimiento'),
                'direccion' => $this->request->getPost('direccion'),
                'telefono' => $this->request->getPost('telefono') ?: null,
                'email' => $this->request->getPost('email') ?: null,
                'activo' => 1,
                'created_at' => date('Y-m-d H:i:s')
            ];
            
            // Manejar subida de foto
            $foto = $this->request->getFile('foto');
            if ($foto && $foto->isValid() && !$foto->hasMoved()) {
                $nuevoNombre = $foto->getRandomName();
                $foto->move(WRITEPATH . '../public/uploads/fotos', $nuevoNombre);
                $dataPersona['foto'] = 'uploads/fotos/' . $nuevoNombre;
            }

            $this->db->table('personas')->insert($dataPersona);
            $idpersona = $this->db->insertID();
            
            $tipoPersona = $this->request->getPost('tipo_persona');
            
            // NOTA: El módulo de personas NO crea usuarios automáticamente
            // Solo guarda el tipo para identificación
            // Los usuarios se crean en:
            // - Módulo Docentes: al crear un docente
            // - Módulo Matrículas: al matricular un estudiante
            // - Módulo Usuarios: creación manual
            
            if ($tipoPersona === 'ESTUDIANTE') {
                // Guardar registro temporal de estudiante sin usuario
                $dataEstudiante = [
                    'idpersona' => $idpersona,
                    'idusuario' => null, // Se asignará al matricular
                    'codigo_qr' => null, // Se generará al matricular
                    'activo' => 0, // Inactivo hasta matricular
                    'created_at' => date('Y-m-d H:i:s')
                ];
                $this->db->table('estudiantes')->insert($dataEstudiante);
                $mensaje = 'Persona registrada exitosamente como ESTUDIANTE. Debe matricularse para activar el usuario.';
                
            } elseif ($tipoPersona === 'APODERADO') {
                // Guardar registro temporal de apoderado sin usuario
                $dataApoderado = [
                    'idpersona' => $idpersona,
                    'idusuario' => null, // Se asignará al vincular con estudiante
                    'relacion' => $this->request->getPost('relacion') ?: 'TUTOR',
                    'es_principal' => 0,
                    'activo' => 0, // Inactivo hasta vincular con estudiante
                    'created_at' => date('Y-m-d H:i:s')
                ];
                $this->db->table('apoderados')->insert($dataApoderado);
                $mensaje = 'Persona registrada exitosamente como APODERADO. Se activará al vincularlo con un estudiante en la matrícula.';
                
            } else {
                $mensaje = 'Persona registrada exitosamente.';
            }
            
            $this->db->transComplete();
            
            if ($this->db->transStatus() === false) {
                session()->setFlashdata('error', 'Error al registrar la persona');
                return redirect()->back()->withInput();
            }
            
            session()->setFlashdata('success', $mensaje);
            return redirect()->to(base_url('index.php/admin/personas'));
            
        } catch (\Exception $e) {
            $this->db->transRollback();
            session()->setFlashdata('error', 'Error: ' . $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    public function editar($id)
    {
        // Obtener datos de la persona con información de roles
        $query = $this->db->query("
            SELECT 
                p.*,
                e.idestudiante,
                a.idapoderado,
                a.relacion as apoderado_relacion,
                d.iddocente
            FROM personas p
            LEFT JOIN estudiantes e ON p.idpersona = e.idpersona
            LEFT JOIN apoderados a ON p.idpersona = a.idpersona
            LEFT JOIN docentes d ON p.idpersona = d.idpersona
            WHERE p.idpersona = ?
        ", [$id]);
        
        $data['persona'] = $query->getRowArray();

        if (!$data['persona']) {
            session()->setFlashdata('error', 'Persona no encontrada');
            return redirect()->to(base_url('index.php/admin/personas'));
        }

        // Determinar tipo de persona
        if ($data['persona']['idestudiante']) {
            $data['persona']['tipo_persona'] = 'ESTUDIANTE';
        } elseif ($data['persona']['idapoderado']) {
            $data['persona']['tipo_persona'] = 'APODERADO';
        } else {
            $data['persona']['tipo_persona'] = 'NINGUNO';
        }

        $data['title'] = 'Editar Persona';
        return view('admin/personas/editar', $data);
    }

    public function actualizar($id)
    {
        $validation = \Config\Services::validation();
        
        $rules = [
            'dni' => "required|min_length[8]|is_unique[personas.dni,idpersona,{$id}]",
            'tipo_documento' => 'required',
            'apellidos' => 'required|min_length[3]',
            'nombres' => 'required|min_length[3]',
            'genero' => 'required|in_list[MASCULINO,FEMENINO]',
            'fecha_nacimiento' => 'required|valid_date',
            'telefono' => 'permit_empty',
            'email' => 'permit_empty|valid_email',
            'foto' => 'permit_empty|is_image[foto]|max_size[foto,2048]|ext_in[foto,jpg,jpeg,png,gif]'
        ];
        
        // Si es apoderado, validar email y teléfono como obligatorios
        if ($this->request->getPost('tipo_persona') === 'APODERADO') {
            $rules['telefono'] = 'required';
            $rules['email'] = 'required|valid_email';
        }
        
        $validation->setRules($rules);

        if (!$validation->withRequest($this->request)->run()) {
            session()->setFlashdata('error', 'Por favor corrige los errores en el formulario');
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $this->db->transStart();
        
        try {
            $data = [
                'dni' => $this->request->getPost('dni'),
                'tipo_documento' => $this->request->getPost('tipo_documento'),
                'apellidos' => strtoupper($this->request->getPost('apellidos')),
                'nombres' => strtoupper($this->request->getPost('nombres')),
                'genero' => $this->request->getPost('genero'),
                'fecha_nacimiento' => $this->request->getPost('fecha_nacimiento'),
                'direccion' => $this->request->getPost('direccion'),
                'telefono' => $this->request->getPost('telefono'),
                'email' => $this->request->getPost('email'),
                'updated_at' => date('Y-m-d H:i:s')
            ];

            // Manejo de foto (opcional)
            $foto = $this->request->getFile('foto');
            if ($foto && $foto->isValid() && !$foto->hasMoved()) {
                $newName = $foto->getRandomName();
                $foto->move(WRITEPATH . '../public/uploads/fotos', $newName);
                $data['foto'] = 'uploads/fotos/' . $newName;
            }

            $this->db->table('personas')->where('idpersona', $id)->update($data);
            
            // Si es apoderado, actualizar la relación
            if ($this->request->getPost('tipo_persona') === 'APODERADO') {
                $relacion = $this->request->getPost('relacion');
                $apoderado = $this->db->table('apoderados')->where('idpersona', $id)->get()->getRowArray();
                if ($apoderado) {
                    $this->db->table('apoderados')->where('idpersona', $id)->update([
                        'relacion' => $relacion,
                        'updated_at' => date('Y-m-d H:i:s')
                    ]);
                }
            }
            
            // Actualizar también los datos en la tabla usuarios si existe
            $usuario = $this->db->table('usuarios')->where('idpersona', $id)->get()->getRowArray();
            if ($usuario) {
                $this->db->table('usuarios')->where('idpersona', $id)->update([
                    'apellidos' => $data['apellidos'],
                    'nombres' => $data['nombres'],
                    'update_at' => date('Y-m-d H:i:s')
                ]);
            }
            
            $this->db->transComplete();
            
            if ($this->db->transStatus() === false) {
                session()->setFlashdata('error', 'Error al actualizar la persona');
                return redirect()->back()->withInput();
            }
            
            session()->setFlashdata('success', 'Persona actualizada exitosamente');
            return redirect()->to(base_url('index.php/admin/personas'));
            
        } catch (\Exception $e) {
            $this->db->transRollback();
            session()->setFlashdata('error', 'Error: ' . $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    public function eliminar($id)
    {
        // Verificar si la persona está vinculada a estudiantes, docentes o apoderados
        $estudiante = $this->db->table('estudiantes')->where('idpersona', $id)->get()->getRowArray();
        $docente = $this->db->table('docentes')->where('idpersona', $id)->get()->getRowArray();
        $apoderado = $this->db->table('apoderados')->where('idpersona', $id)->get()->getRowArray();

        if ($estudiante || $docente || $apoderado) {
            session()->setFlashdata('error', 'No se puede eliminar esta persona porque está vinculada como estudiante, docente o apoderado');
            return redirect()->to(base_url('index.php/admin/personas'));
        }

        if ($this->db->table('personas')->where('idpersona', $id)->delete()) {
            session()->setFlashdata('success', 'Persona eliminada exitosamente');
        } else {
            session()->setFlashdata('error', 'Error al eliminar la persona');
        }

        return redirect()->to(base_url('index.php/admin/personas'));
    }

    public function ver($id)
    {
        // Información completa de la persona
        $query = $this->db->query("
            SELECT 
                p.*,
                e.idestudiante, e.codigo_qr,
                a.idapoderado, a.relacion, a.es_principal,
                d.iddocente, d.especialidad,
                u.nomusuario, u.nivelacceso
            FROM personas p
            LEFT JOIN estudiantes e ON p.idpersona = e.idpersona
            LEFT JOIN apoderados a ON p.idpersona = a.idpersona
            LEFT JOIN docentes d ON p.idpersona = d.idpersona
            LEFT JOIN usuarios u ON p.idpersona = u.idpersona
            WHERE p.idpersona = ?
        ", [$id]);

        $data['persona'] = $query->getRowArray();

        if (!$data['persona']) {
            session()->setFlashdata('error', 'Persona no encontrada');
            return redirect()->to(base_url('index.php/admin/personas'));
        }

        // Si es estudiante, obtener sus apoderados
        if ($data['persona']['idestudiante']) {
            $apoderados = $this->db->query("
                SELECT 
                    p.idpersona, p.dni, p.nombres, p.apellidos, p.telefono,
                    a.relacion, a.es_principal
                FROM estudiante_apoderado ea
                INNER JOIN apoderados a ON ea.idapoderado = a.idapoderado
                INNER JOIN personas p ON a.idpersona = p.idpersona
                WHERE ea.idestudiante = ?
            ", [$data['persona']['idestudiante']]);
            
            $data['apoderados'] = $apoderados->getResultArray();
        }

        // Si es apoderado, obtener sus estudiantes
        if ($data['persona']['idapoderado']) {
            $estudiantes = $this->db->query("
                SELECT 
                    p.idpersona, p.dni, p.nombres, p.apellidos,
                    e.codigo_qr,
                    g.nivel, g.grado, g.seccion
                FROM estudiante_apoderado ea
                INNER JOIN estudiantes e ON ea.idestudiante = e.idestudiante
                INNER JOIN personas p ON e.idpersona = p.idpersona
                LEFT JOIN matriculas m ON e.idestudiante = m.idestudiante AND m.estado = 'ACTIVO'
                LEFT JOIN grupos g ON m.idgrupo = g.idgrupo
                WHERE ea.idapoderado = ?
            ", [$data['persona']['idapoderado']]);
            
            $data['estudiantes'] = $estudiantes->getResultArray();
        }

        $data['title'] = 'Detalle de Persona';
        return view('admin/personas/ver', $data);
    }
}
