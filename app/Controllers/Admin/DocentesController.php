<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class DocentesController extends BaseController
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
        
        if (!session()->get('logged_in') || session()->get('nivel_acceso') !== 'ADMIN') {
            return redirect()->to(base_url('index.php/login'))->send();
        }
    }

    public function index()
    {
        $builder = $this->db->table('docentes d');
        $builder->select('d.*, u.nomusuario, p.dni, p.apellidos, p.nombres, p.telefono, p.email, p.direccion');
        $builder->join('usuarios u', 'd.idusuario = u.id', 'left');
        $builder->join('personas p', 'd.idpersona = p.idpersona', 'left');
        $builder->where('d.activo', 1);
        $builder->orderBy('p.apellidos, p.nombres');
        
        $data['docentes'] = $builder->get()->getResultArray();
        $data['title'] = 'Gestión de Docentes';
        
        return view('admin/docentes/index', $data);
    }

    public function create()
    {
        $data['title'] = 'Registrar Docente';
        return view('admin/docentes/create', $data);
    }

    public function store()
    {
        $this->db->transStart();
        
        try {
            $dni = $this->request->getPost('dni');
            $apellidos = strtoupper($this->request->getPost('apellidos'));
            $nombres = strtoupper($this->request->getPost('nombres'));
            
            // Generar usuario y contraseña automáticamente
            $nomusuario = $dni . '@gmail.com';  // Formato: DNI@gmail.com
            $claveacceso = '123456';  // Contraseña por defecto
            
            // Validar que el usuario no exista
            $builderUsuarios = $this->db->table('usuarios');
            $usuarioExiste = $builderUsuarios->where('nomusuario', $nomusuario)->countAllResults();
            
            if ($usuarioExiste > 0) {
                session()->setFlashdata('error', 'El usuario ' . $nomusuario . ' ya existe en el sistema');
                return redirect()->back()->withInput();
            }
            
            // 1. Buscar o crear persona
            $persona = $this->db->table('personas')->where('dni', $dni)->get()->getRowArray();
            
            if ($persona) {
                $idpersona = $persona['idpersona'];
                
                // Validar que esta persona no sea ya un docente
                $docenteExiste = $this->db->table('docentes')->where('idpersona', $idpersona)->countAllResults();
                if ($docenteExiste > 0) {
                    session()->setFlashdata('error', 'Esta persona ya está registrada como docente');
                    return redirect()->back()->withInput();
                }
            } else {
                // Crear nueva persona
                $dataPersona = [
                    'dni' => $dni,
                    'tipo_documento' => 'DNI',
                    'apellidos' => $apellidos,
                    'nombres' => $nombres,
                    'genero' => 'MASCULINO', // Por defecto, se puede cambiar después
                    'fecha_nacimiento' => $this->request->getPost('fecha_nacimiento') ?: null,
                    'direccion' => $this->request->getPost('direccion'),
                    'telefono' => $this->request->getPost('telefono'),
                    'email' => $this->request->getPost('email'),
                    'activo' => 1,
                    'created_at' => date('Y-m-d H:i:s')
                ];
                
                $this->db->table('personas')->insert($dataPersona);
                $idpersona = $this->db->insertID();
            }
            
            // 2. Crear usuario
            $dataUsuario = [
                'idpersona' => $idpersona,
                'apellidos' => $apellidos,
                'nombres' => $nombres,
                'nomusuario' => $nomusuario,
                'claveacceso' => password_hash($claveacceso, PASSWORD_DEFAULT),
                'nivelacceso' => 'DOCENTE',
                'create_at' => date('Y-m-d H:i:s')
            ];
            
            $this->db->table('usuarios')->insert($dataUsuario);
            $idusuario = $this->db->insertID();
            
            // 3. Crear docente (solo campos de la tabla docentes)
            $dataDocente = [
                'idpersona' => $idpersona,
                'idusuario' => $idusuario,
                'especialidad' => $this->request->getPost('especialidad'),
                'fecha_ingreso' => $this->request->getPost('fecha_ingreso') ?: date('Y-m-d'),
                'activo' => 1,
                'created_at' => date('Y-m-d H:i:s')
            ];
            
            $this->db->table('docentes')->insert($dataDocente);
            
            $this->db->transComplete();
            
            if ($this->db->transStatus() === false) {
                session()->setFlashdata('error', 'Error al registrar el docente');
                return redirect()->back()->withInput();
            }
            
            session()->setFlashdata('success', 'Docente registrado exitosamente. Usuario: ' . $nomusuario . ' | Contraseña: ' . $claveacceso);
            return redirect()->to(base_url('index.php/admin/docentes'));
            
        } catch (\Exception $e) {
            $this->db->transRollback();
            
            // Log del error para debugging
            log_message('error', 'Error al crear docente: ' . $e->getMessage());
            log_message('error', 'Stack trace: ' . $e->getTraceAsString());
            
            session()->setFlashdata('error', 'Error al registrar el docente: ' . $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    public function edit($id)
    {
        $builder = $this->db->table('docentes d');
        $builder->select('d.*, u.nomusuario, p.dni, p.apellidos, p.nombres, p.telefono, p.email, p.direccion, p.fecha_nacimiento');
        $builder->join('usuarios u', 'd.idusuario = u.id', 'left');
        $builder->join('personas p', 'd.idpersona = p.idpersona', 'left');
        $builder->where('d.iddocente', $id);
        
        $data['docente'] = $builder->get()->getRowArray();
        $data['title'] = 'Editar Docente';
        
        return view('admin/docentes/edit', $data);
    }

    public function update($id)
    {
        $builder = $this->db->table('docentes');
        $docente = $builder->where('iddocente', $id)->get()->getRowArray();
        
        $apellidos = strtoupper($this->request->getPost('apellidos'));
        $nombres = strtoupper($this->request->getPost('nombres'));
        
        // Actualizar datos de la persona
        $dataPersona = [
            'apellidos' => $apellidos,
            'nombres' => $nombres,
            'fecha_nacimiento' => $this->request->getPost('fecha_nacimiento'),
            'direccion' => $this->request->getPost('direccion'),
            'telefono' => $this->request->getPost('telefono'),
            'email' => $this->request->getPost('email'),
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        $this->db->table('personas')->where('idpersona', $docente['idpersona'])->update($dataPersona);
        
        // Actualizar apellidos y nombres en usuarios
        $dataUsuario = [
            'apellidos' => $apellidos,
            'nombres' => $nombres,
            'update_at' => date('Y-m-d H:i:s')
        ];
        
        $this->db->table('usuarios')->where('id', $docente['idusuario'])->update($dataUsuario);
        
        // Actualizar datos del docente (solo campos de tabla docentes)
        $dataDocente = [
            'especialidad' => $this->request->getPost('especialidad'),
            'fecha_ingreso' => $this->request->getPost('fecha_ingreso'),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        if ($builder->where('iddocente', $id)->update($dataDocente)) {
            session()->setFlashdata('success', 'Docente actualizado exitosamente');
        } else {
            session()->setFlashdata('error', 'Error al actualizar el docente');
        }

        return redirect()->to(base_url('index.php/admin/docentes'));
    }

    public function delete($id)
    {
        $this->db->transStart();
        
        try {
            // Obtener información del docente
            $builder = $this->db->table('docentes');
            $docente = $builder->where('iddocente', $id)->get()->getRowArray();
            
            if (!$docente) {
                session()->setFlashdata('error', 'Docente no encontrado');
                return redirect()->to(base_url('index.php/admin/docentes'));
            }
            
            // Opción 1: Borrado lógico (recomendado)
            // Desactivar docente
            $builder->where('iddocente', $id)->update(['activo' => 0, 'updated_at' => date('Y-m-d H:i:s')]);
            
            // Desactivar usuario asociado
            if ($docente['idusuario']) {
                $this->db->table('usuarios')->where('id', $docente['idusuario'])->update(['activo' => 0]);
            }
            
            $this->db->transComplete();
            
            if ($this->db->transStatus() === false) {
                session()->setFlashdata('error', 'Error al desactivar el docente');
            } else {
                session()->setFlashdata('success', 'Docente desactivado exitosamente');
            }
            
        } catch (\Exception $e) {
            $this->db->transRollback();
            session()->setFlashdata('error', 'Error: ' . $e->getMessage());
        }

        return redirect()->to(base_url('index.php/admin/docentes'));
    }
}
