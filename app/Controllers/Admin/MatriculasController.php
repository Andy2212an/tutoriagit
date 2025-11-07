<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class MatriculasController extends BaseController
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
        // Obtener todas las matrículas con información completa
        $query = $this->db->query("
            SELECT 
                m.idmatricula,
                m.idestudiante,
                m.fecha_matricula,
                m.estado,
                m.observaciones,
                e.codigo_qr,
                p.dni,
                p.nombres,
                p.apellidos,
                CONCAT(p.apellidos, ', ', p.nombres) as nombre_completo,
                g.idgrupo,
                g.nivel,
                g.grado,
                g.seccion,
                g.alectivo,
                -- Contar apoderados
                (SELECT COUNT(*) FROM estudiante_apoderado ea WHERE ea.idestudiante = e.idestudiante) as num_apoderados
            FROM matriculas m
            INNER JOIN estudiantes e ON m.idestudiante = e.idestudiante
            INNER JOIN personas p ON e.idpersona = p.idpersona
            INNER JOIN grupos g ON m.idgrupo = g.idgrupo
            WHERE m.estado = 'ACTIVO'
            ORDER BY m.fecha_matricula DESC, g.nivel, g.grado, g.seccion, p.apellidos
        ");
        
        $data['matriculas'] = $query->getResultArray();
        $data['title'] = 'Gestión de Matrículas';
        
        return view('admin/matriculas/index', $data);
    }

    public function crear()
    {
        // Obtener grupos activos para el select
        $builder = $this->db->table('grupos');
        $builder->select('idgrupo, nivel, grado, seccion, alectivo, capacidad');
        $builder->where('activo', 1);
        $builder->orderBy('alectivo DESC, nivel, grado, seccion');
        
        $data['grupos'] = $builder->get()->getResultArray();
        
        // Obtener personas con tipo ESTUDIANTE que NO están matriculados aún
        // activo = 0 porque se registran inactivos y se activan al matricular
        $queryEstudiantes = $this->db->query("
            SELECT 
                p.idpersona,
                p.dni,
                CONCAT(p.apellidos, ', ', p.nombres) as nombre_completo,
                p.fecha_nacimiento,
                e.idestudiante,
                CASE 
                    WHEN m.idmatricula IS NOT NULL THEN 'Ya matriculado'
                    WHEN e.activo = 1 AND m.idmatricula IS NULL THEN 'Registrado pero sin matrícula actual'
                    ELSE 'Disponible para matricular'
                END as estado
            FROM personas p
            INNER JOIN estudiantes e ON p.idpersona = e.idpersona
            LEFT JOIN matriculas m ON e.idestudiante = m.idestudiante AND m.estado = 'ACTIVO'
            WHERE p.activo = 1 
                AND (e.activo = 0 OR (e.activo = 1 AND m.idmatricula IS NULL))
                AND m.idmatricula IS NULL
            ORDER BY p.apellidos, p.nombres
        ");
        
        $data['estudiantes_disponibles'] = $queryEstudiantes->getResultArray();
        
        // Obtener personas con tipo APODERADO
        // Se muestran todos los apoderados (activo 0 y 1) porque se registran inactivos
        // y se activan al vincular con un estudiante
        $queryApoderados = $this->db->query("
            SELECT 
                p.idpersona,
                p.dni,
                CONCAT(p.apellidos, ', ', p.nombres) as nombre_completo,
                p.telefono,
                p.email,
                a.idapoderado,
                a.relacion,
                a.activo as apoderado_activo
            FROM personas p
            INNER JOIN apoderados a ON p.idpersona = a.idpersona
            WHERE p.activo = 1
            ORDER BY p.apellidos, p.nombres
        ");
        
        $data['personas_apoderados'] = $queryApoderados->getResultArray();
        $data['title'] = 'Matricular Estudiante';
        
        return view('admin/matriculas/crear', $data);
    }

    public function guardar()
    {
        // Validar datos recibidos
        $idestudiante = $this->request->getPost('idestudiante');
        $idgrupo = $this->request->getPost('idgrupo');
        
        if (empty($idestudiante)) {
            session()->setFlashdata('error', 'Debe seleccionar un estudiante');
            return redirect()->back()->withInput();
        }
        
        if (empty($idgrupo)) {
            session()->setFlashdata('error', 'Debe seleccionar un grupo/aula');
            return redirect()->back()->withInput();
        }
        
        $this->db->transStart();
        
        try {
            // 1. OBTENER ESTUDIANTE SELECCIONADO (ya existe en tabla estudiantes)
            log_message('info', 'Iniciando matrícula para estudiante ID: ' . $idestudiante);
            
            // Obtener datos del estudiante y persona
            $estudiante = $this->db->table('estudiantes e')
                ->select('e.*, p.dni, p.apellidos, p.nombres, p.idpersona')
                ->join('personas p', 'e.idpersona = p.idpersona')
                ->where('e.idestudiante', $idestudiante)
                ->get()->getRowArray();
            
            if (!$estudiante) {
                session()->setFlashdata('error', 'Estudiante no encontrado');
                return redirect()->back()->withInput();
            }
            
            // 2. CREAR USUARIO PARA EL ESTUDIANTE (DNI@gmail.com / 123456)
            $nomusuario = $estudiante['dni'] . '@gmail.com';
            
            // Verificar si el usuario ya existe
            $usuarioExiste = $this->db->table('usuarios')->where('nomusuario', $nomusuario)->countAllResults();
            
            if ($usuarioExiste > 0) {
                // Si ya existe, obtener su ID
                $usuario = $this->db->table('usuarios')->where('nomusuario', $nomusuario)->get()->getRowArray();
                $idusuario = $usuario['id'];
            } else {
                // Crear usuario nuevo
                $claveacceso = '123456';
                
                $dataUsuario = [
                    'idpersona' => $estudiante['idpersona'],
                    'apellidos' => $estudiante['apellidos'],
                    'nombres' => $estudiante['nombres'],
                    'nomusuario' => $nomusuario,
                    'claveacceso' => password_hash($claveacceso, PASSWORD_DEFAULT),
                    'nivelacceso' => 'ESTUDIANTE',
                    'create_at' => date('Y-m-d H:i:s')
                ];
                
                $this->db->table('usuarios')->insert($dataUsuario);
                $idusuario = $this->db->insertID();
            }
            
            // 3. ACTUALIZAR ESTUDIANTE CON USUARIO, CÓDIGO QR Y ACTIVAR
            // El código QR es el DNI del estudiante
            $codigoQR = $estudiante['dni'];
            
            $this->db->table('estudiantes')
                ->where('idestudiante', $idestudiante)
                ->update([
                    'idusuario' => $idusuario,
                    'codigo_qr' => $codigoQR,
                    'activo' => 1,  // Activar estudiante al matricular
                    'updated_at' => date('Y-m-d H:i:s')
                ]);
            
            // 4. CREAR MATRÍCULA (AQUÍ SE GENERA EL CÓDIGO QR AUTOMÁTICAMENTE POR EL TRIGGER)
            $dataMatricula = [
                'idestudiante' => $idestudiante,
                'idgrupo' => $this->request->getPost('idgrupo'),
                'fecha_matricula' => $this->request->getPost('fecha_matricula') ?: date('Y-m-d'),
                'estado' => 'ACTIVO',
                'observaciones' => $this->request->getPost('observaciones'),
                'created_at' => date('Y-m-d H:i:s')
            ];
            
            $this->db->table('matriculas')->insert($dataMatricula);
            $idmatricula = $this->db->insertID();
            
            // 5. ASIGNAR APODERADO(S) - Vincular y activar apoderados
            $apoderados = $this->request->getPost('apoderados'); // Array de idapoderado
            
            if (!empty($apoderados)) {
                foreach ($apoderados as $idapoderado) {
                    if (empty($idapoderado)) continue;
                    
                    // Verificar que el apoderado existe (puede estar activo=0 o activo=1)
                    $apoderadoData = $this->db->table('apoderados')
                        ->where('idapoderado', $idapoderado)
                        ->get()->getRowArray();
                    
                    if ($apoderadoData) {
                        // Verificar que no esté ya vinculado
                        $vinculoExiste = $this->db->table('estudiante_apoderado')
                            ->where('idestudiante', $idestudiante)
                            ->where('idapoderado', $idapoderado)
                            ->countAllResults();
                        
                        if ($vinculoExiste == 0) {
                            // Activar apoderado si está inactivo
                            if ($apoderadoData['activo'] == 0) {
                                $this->db->table('apoderados')
                                    ->where('idapoderado', $idapoderado)
                                    ->update([
                                        'activo' => 1,
                                        'updated_at' => date('Y-m-d H:i:s')
                                    ]);
                            }
                            
                            // Vincular estudiante con apoderado
                            $dataRelacion = [
                                'idestudiante' => $idestudiante,
                                'idapoderado' => $idapoderado,
                                'created_at' => date('Y-m-d H:i:s')
                            ];
                            
                            $this->db->table('estudiante_apoderado')->insert($dataRelacion);
                        }
                    }
                }
            }
            
            $this->db->transComplete();
            
            if ($this->db->transStatus() === false) {
                // Log del error para debugging
                log_message('error', 'Error en transacción de matrícula');
                session()->setFlashdata('error', 'Error al realizar la matrícula. Por favor revise los datos.');
                return redirect()->back()->withInput();
            }
            
            session()->setFlashdata('success', 'Estudiante matriculado exitosamente.<br>' . 
                '<strong>Usuario creado:</strong> ' . $nomusuario . '<br>' .
                '<strong>Contraseña:</strong> 123456<br>' .
                '<strong>Código QR:</strong> ' . $codigoQR);
            return redirect()->to(base_url('index.php/admin/matriculas'));
            
        } catch (\Exception $e) {
            $this->db->transRollback();
            
            // Log del error completo
            log_message('error', 'Error al matricular estudiante: ' . $e->getMessage());
            log_message('error', 'Stack trace: ' . $e->getTraceAsString());
            
            session()->setFlashdata('error', 'Error al matricular: ' . $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    public function ver($id)
    {
        // Obtener datos completos de la matrícula
        $query = $this->db->query("
            SELECT 
                m.*,
                e.idestudiante,
                e.codigo_qr,
                p.idpersona,
                p.dni,
                p.nombres,
                p.apellidos,
                p.fecha_nacimiento,
                p.telefono,
                p.email,
                p.direccion,
                g.nivel,
                g.grado,
                g.seccion,
                g.alectivo,
                g.capacidad,
                u.nomusuario
            FROM matriculas m
            INNER JOIN estudiantes e ON m.idestudiante = e.idestudiante
            INNER JOIN personas p ON e.idpersona = p.idpersona
            INNER JOIN grupos g ON m.idgrupo = g.idgrupo
            INNER JOIN usuarios u ON e.idusuario = u.id
            WHERE m.idmatricula = ?
        ", [$id]);
        
        $data['matricula'] = $query->getRowArray();
        
        if (!$data['matricula']) {
            session()->setFlashdata('error', 'Matrícula no encontrada');
            return redirect()->to(base_url('index.php/admin/matriculas'));
        }
        
        // Obtener apoderados del estudiante
        $queryApoderados = $this->db->query("
            SELECT 
                a.idapoderado,
                a.relacion,
                a.es_principal,
                p.idpersona,
                p.dni,
                p.nombres,
                p.apellidos,
                p.telefono,
                p.email,
                CONCAT(p.apellidos, ', ', p.nombres) as nombre_completo
            FROM estudiante_apoderado ea
            INNER JOIN apoderados a ON ea.idapoderado = a.idapoderado
            INNER JOIN personas p ON a.idpersona = p.idpersona
            WHERE ea.idestudiante = ? AND a.activo = 1
            ORDER BY a.es_principal DESC, p.apellidos
        ", [$data['matricula']['idestudiante']]);
        
        $data['apoderados'] = $queryApoderados->getResultArray();
        $data['title'] = 'Detalle de Matrícula';
        
        return view('admin/matriculas/ver', $data);
    }

    public function editar($id)
    {
        // Obtener matrícula
        $query = $this->db->query("
            SELECT 
                m.*,
                e.idestudiante,
                e.codigo_qr,
                p.idpersona,
                p.dni,
                p.nombres,
                p.apellidos,
                CONCAT(p.apellidos, ', ', p.nombres) as nombre_completo
            FROM matriculas m
            INNER JOIN estudiantes e ON m.idestudiante = e.idestudiante
            INNER JOIN personas p ON e.idpersona = p.idpersona
            WHERE m.idmatricula = ?
        ", [$id]);
        
        $data['matricula'] = $query->getRowArray();
        
        if (!$data['matricula']) {
            session()->setFlashdata('error', 'Matrícula no encontrada');
            return redirect()->to(base_url('index.php/admin/matriculas'));
        }
        
        // Obtener grupos
        $builder = $this->db->table('grupos');
        $builder->select('idgrupo, nivel, grado, seccion, alectivo');
        $builder->where('activo', 1);
        $builder->orderBy('alectivo DESC, nivel, grado, seccion');
        
        $data['grupos'] = $builder->get()->getResultArray();
        $data['title'] = 'Editar Matrícula';
        
        return view('admin/matriculas/editar', $data);
    }

    public function actualizar($id)
    {
        $estadoNuevo = $this->request->getPost('estado');
        
        // Obtener datos de la matrícula y estudiante
        $query = $this->db->query("
            SELECT m.*, e.idestudiante, e.idusuario, p.nombres, p.apellidos
            FROM matriculas m
            INNER JOIN estudiantes e ON m.idestudiante = e.idestudiante
            INNER JOIN personas p ON e.idpersona = p.idpersona
            WHERE m.idmatricula = ?
        ", [$id]);
        
        $matricula = $query->getRowArray();
        
        if (!$matricula) {
            session()->setFlashdata('error', 'Matrícula no encontrada');
            return redirect()->to(base_url('index.php/admin/matriculas'));
        }
        
        $this->db->transStart();
        
        try {
            // 1. Actualizar datos de la matrícula
            $dataMatricula = [
                'idgrupo' => $this->request->getPost('idgrupo'),
                'fecha_matricula' => $this->request->getPost('fecha_matricula'),
                'estado' => $estadoNuevo,
                'observaciones' => $this->request->getPost('observaciones'),
                'updated_at' => date('Y-m-d H:i:s')
            ];
            
            $this->db->table('matriculas')->where('idmatricula', $id)->update($dataMatricula);
            
            // 2. Si el estado cambió a RETIRADO o TRASLADADO, desactivar estudiante y eliminar usuario
            if (($estadoNuevo === 'RETIRADO' || $estadoNuevo === 'TRASLADADO') && 
                $matricula['estado'] === 'ACTIVO') {
                
                // Desactivar vínculos con apoderados
                $this->db->table('estudiante_apoderado')
                    ->where('idestudiante', $matricula['idestudiante'])
                    ->update(['activo' => 0]);
                
                // Marcar estudiante como INACTIVO
                $this->db->table('estudiantes')
                    ->where('idestudiante', $matricula['idestudiante'])
                    ->update([
                        'idusuario' => null,
                        'codigo_qr' => null,
                        'activo' => 0,
                        'updated_at' => date('Y-m-d H:i:s')
                    ]);
                
                // Eliminar usuario del estudiante
                if (!empty($matricula['idusuario'])) {
                    $this->db->table('usuarios')->where('id', $matricula['idusuario'])->delete();
                }
            }
            
            // 3. Si el estado cambió de RETIRADO/TRASLADADO a ACTIVO, reactivar estudiante
            elseif ($estadoNuevo === 'ACTIVO' && 
                    ($matricula['estado'] === 'RETIRADO' || $matricula['estado'] === 'TRASLADADO')) {
                
                // Obtener DNI para crear usuario
                $personaQuery = $this->db->query("
                    SELECT p.dni, p.nombres, p.apellidos, p.idpersona
                    FROM estudiantes e
                    INNER JOIN personas p ON e.idpersona = p.idpersona
                    WHERE e.idestudiante = ?
                ", [$matricula['idestudiante']]);
                
                $persona = $personaQuery->getRowArray();
                
                if ($persona) {
                    // Crear nuevo usuario
                    $nomusuario = $persona['dni'] . '@gmail.com';
                    
                    $dataUsuario = [
                        'idpersona' => $persona['idpersona'],
                        'apellidos' => $persona['apellidos'],
                        'nombres' => $persona['nombres'],
                        'nomusuario' => $nomusuario,
                        'claveacceso' => password_hash('123456', PASSWORD_DEFAULT),
                        'nivelacceso' => 'ESTUDIANTE',
                        'create_at' => date('Y-m-d H:i:s')
                    ];
                    
                    $this->db->table('usuarios')->insert($dataUsuario);
                    $idusuario = $this->db->insertID();
                    
                    // Reactivar estudiante
                    $this->db->table('estudiantes')
                        ->where('idestudiante', $matricula['idestudiante'])
                        ->update([
                            'idusuario' => $idusuario,
                            'codigo_qr' => $persona['dni'],
                            'activo' => 1,
                            'updated_at' => date('Y-m-d H:i:s')
                        ]);
                    
                    // Reactivar vínculos con apoderados
                    $this->db->table('estudiante_apoderado')
                        ->where('idestudiante', $matricula['idestudiante'])
                        ->update(['activo' => 1]);
                }
            }
            
            $this->db->transComplete();
            
            if ($this->db->transStatus() === false) {
                session()->setFlashdata('error', 'Error al actualizar la matrícula');
            } else {
                $mensaje = 'Matrícula actualizada exitosamente.';
                
                if ($estadoNuevo === 'RETIRADO' || $estadoNuevo === 'TRASLADADO') {
                    $mensaje .= '<br><strong>Estado:</strong> Estudiante marcado como ' . $estadoNuevo . 
                               '. Puede ser rematriculado nuevamente desde la lista de estudiantes disponibles.';
                } elseif ($estadoNuevo === 'ACTIVO' && 
                         ($matricula['estado'] === 'RETIRADO' || $matricula['estado'] === 'TRASLADADO')) {
                    $mensaje .= '<br><strong>Estado:</strong> Estudiante reactivado. Usuario: ' . 
                               $persona['dni'] . '@gmail.com / Contraseña: 123456';
                }
                
                session()->setFlashdata('success', $mensaje);
            }
            
        } catch (\Exception $e) {
            $this->db->transRollback();
            session()->setFlashdata('error', 'Error al actualizar: ' . $e->getMessage());
        }
        
        return redirect()->to(base_url('index.php/admin/matriculas/ver/' . $id));
    }

    public function eliminar($id)
    {
        // Obtener matrícula con datos del estudiante y usuario
        $query = $this->db->query("
            SELECT m.idmatricula, m.idestudiante, e.idusuario, e.idpersona,
                   p.nombres, p.apellidos, p.dni
            FROM matriculas m
            INNER JOIN estudiantes e ON m.idestudiante = e.idestudiante
            INNER JOIN personas p ON e.idpersona = p.idpersona
            WHERE m.idmatricula = ?
        ", [$id]);
        
        $matricula = $query->getRowArray();
        
        if (!$matricula) {
            session()->setFlashdata('error', 'Matrícula no encontrada');
            return redirect()->to(base_url('index.php/admin/matriculas'));
        }
        
        // Iniciar transacción para asegurar integridad
        $this->db->transStart();
        
        try {
            // 1. Desactivar vínculos con apoderados
            $this->db->table('estudiante_apoderado')
                ->where('idestudiante', $matricula['idestudiante'])
                ->update(['activo' => 0]);
            
            // 2. Eliminar matrícula (esto eliminará asistencias por CASCADE)
            $this->db->table('matriculas')->where('idmatricula', $id)->delete();
            
            // 3. Marcar estudiante como INACTIVO (para que vuelva a aparecer en lista de disponibles)
            $this->db->table('estudiantes')
                ->where('idestudiante', $matricula['idestudiante'])
                ->update([
                    'idusuario' => null,
                    'codigo_qr' => null,
                    'activo' => 0,
                    'updated_at' => date('Y-m-d H:i:s')
                ]);
            
            // 4. Eliminar usuario del estudiante (si existe)
            if (!empty($matricula['idusuario'])) {
                $this->db->table('usuarios')->where('id', $matricula['idusuario'])->delete();
            }
            
            // Completar transacción
            $this->db->transComplete();
            
            if ($this->db->transStatus() === false) {
                session()->setFlashdata('error', 'Error al eliminar la matrícula del sistema');
            } else {
                session()->setFlashdata('success', 
                    'Matrícula eliminada exitosamente.<br>' .
                    '<strong>Estudiante:</strong> ' . $matricula['nombres'] . ' ' . $matricula['apellidos'] . 
                    ' (DNI: ' . $matricula['dni'] . ')<br>' .
                    '<strong>Estado:</strong> Puede ser rematriculado seleccionándolo nuevamente de la lista de estudiantes disponibles.'
                );
            }
            
        } catch (\Exception $e) {
            $this->db->transRollback();
            session()->setFlashdata('error', 'Error al eliminar la matrícula: ' . $e->getMessage());
        }
        
        return redirect()->to(base_url('index.php/admin/matriculas'));
    }

    public function carnet($id)
    {
        // Obtener datos completos para el carnet
        $query = $this->db->query("
            SELECT 
                e.idestudiante,
                e.codigo_qr,
                p.dni,
                p.nombres,
                p.apellidos,
                p.fecha_nacimiento,
                p.foto,
                g.nivel,
                g.grado,
                g.seccion,
                g.alectivo
            FROM matriculas m
            INNER JOIN estudiantes e ON m.idestudiante = e.idestudiante
            INNER JOIN personas p ON e.idpersona = p.idpersona
            INNER JOIN grupos g ON m.idgrupo = g.idgrupo
            WHERE m.idmatricula = ? AND m.estado = 'ACTIVO'
        ", [$id]);
        
        $estudiante = $query->getRowArray();
        
        if (!$estudiante) {
            session()->setFlashdata('error', 'No se encontraron datos para generar el carnet');
            return redirect()->to(base_url('index.php/admin/matriculas'));
        }
        
        $data['estudiante'] = $estudiante;
        return view('admin/matriculas/carnet', $data);
    }
}
