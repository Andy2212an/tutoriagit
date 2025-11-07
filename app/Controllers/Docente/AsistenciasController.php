<?php

namespace App\Controllers\Docente;

use App\Controllers\BaseController;
use App\Models\DiaNoLaborableModel;

class AsistenciasController extends BaseController
{
    protected $db;
    protected $diaNoLaborableModel;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
        $this->diaNoLaborableModel = new DiaNoLaborableModel();
        
        if (!session()->get('logged_in') || session()->get('nivel_acceso') !== 'DOCENTE') {
            return redirect()->to(base_url('index.php/login'))->send();
        }
    }

    public function index()
    {
        // Obtener asistencias de hoy
        $fecha = $this->request->getGet('fecha') ?? date('Y-m-d');
        $idgrupo = $this->request->getGet('grupo') ?? null;
        
        // Obtener lista de grupos para el filtro
        $queryGrupos = $this->db->query("
            SELECT idgrupo, nivel, grado, seccion, alectivo 
            FROM grupos 
            ORDER BY nivel, grado, seccion
        ");
        $data['grupos'] = $queryGrupos->getResultArray();
        
        // Construir consulta con filtro opcional de grupo
        // Agrupa entrada y salida en una sola fila por estudiante
        if ($idgrupo) {
            $query = $this->db->query("
                SELECT 
                    e.idestudiante,
                    p.dni, 
                    p.nombres, 
                    p.apellidos,
                    g.nivel, 
                    g.grado, 
                    g.seccion,
                    MAX(CASE WHEN a.tipo_registro = 'ENTRADA' THEN a.hora_entrada END) as hora_entrada,
                    MAX(CASE WHEN a.tipo_registro = 'SALIDA' THEN a.hora_salida END) as hora_salida,
                    MAX(CASE WHEN a.tipo_registro = 'ENTRADA' THEN a.estado END) as estado,
                    MAX(CASE WHEN a.tipo_registro = 'ENTRADA' THEN a.metodo_registro END) as metodo_registro,
                    MAX(a.fecha) as fecha
                FROM estudiantes e
                INNER JOIN personas p ON e.idpersona = p.idpersona
                INNER JOIN matriculas m ON e.idestudiante = m.idestudiante
                INNER JOIN grupos g ON m.idgrupo = g.idgrupo
                LEFT JOIN asistencias a ON e.idestudiante = a.idestudiante 
                    AND a.fecha = ? 
                    AND a.idgrupo = ?
                WHERE m.estado = 'ACTIVO' AND g.idgrupo = ?
                GROUP BY e.idestudiante, p.dni, p.nombres, p.apellidos, g.nivel, g.grado, g.seccion
                HAVING hora_entrada IS NOT NULL OR hora_salida IS NOT NULL
                ORDER BY g.nivel, g.grado, g.seccion, p.apellidos
            ", [$fecha, $idgrupo, $idgrupo]);
        } else {
            $query = $this->db->query("
                SELECT 
                    e.idestudiante,
                    p.dni, 
                    p.nombres, 
                    p.apellidos,
                    g.nivel, 
                    g.grado, 
                    g.seccion,
                    MAX(CASE WHEN a.tipo_registro = 'ENTRADA' THEN a.hora_entrada END) as hora_entrada,
                    MAX(CASE WHEN a.tipo_registro = 'SALIDA' THEN a.hora_salida END) as hora_salida,
                    MAX(CASE WHEN a.tipo_registro = 'ENTRADA' THEN a.estado END) as estado,
                    MAX(CASE WHEN a.tipo_registro = 'ENTRADA' THEN a.metodo_registro END) as metodo_registro,
                    MAX(a.fecha) as fecha
                FROM estudiantes e
                INNER JOIN personas p ON e.idpersona = p.idpersona
                INNER JOIN matriculas m ON e.idestudiante = m.idestudiante
                INNER JOIN grupos g ON m.idgrupo = g.idgrupo
                LEFT JOIN asistencias a ON e.idestudiante = a.idestudiante AND a.fecha = ?
                WHERE m.estado = 'ACTIVO'
                GROUP BY e.idestudiante, p.dni, p.nombres, p.apellidos, g.nivel, g.grado, g.seccion
                HAVING hora_entrada IS NOT NULL OR hora_salida IS NOT NULL
                ORDER BY g.nivel, g.grado, g.seccion, p.apellidos
            ", [$fecha]);
        }
        
        $data['asistencias'] = $query->getResultArray();
        $data['fecha'] = $fecha;
        $data['idgrupo'] = $idgrupo;
        $data['title'] = 'Control de Asistencias';
        
        return view('docente/asistencias/index', $data);
    }

    public function scanner()
    {
        $data['title'] = 'Escanear Código QR';
        return view('docente/asistencias/scanner', $data);
    }

    public function registrar()
    {
        try {
            $json = $this->request->getJSON();
            $codigo_qr = $json->codigo_qr ?? null;

            if (!$codigo_qr) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Código QR no proporcionado'
                ]);
            }

            // Buscar estudiante por código QR
            $query = $this->db->query("
            SELECT e.idestudiante, e.codigo_qr, p.dni, p.nombres, p.apellidos,
                   m.idgrupo, g.nivel, g.grado, g.seccion
            FROM estudiantes e
            INNER JOIN personas p ON e.idpersona = p.idpersona
            LEFT JOIN matriculas m ON e.idestudiante = m.idestudiante AND m.estado = 'ACTIVO'
            LEFT JOIN grupos g ON m.idgrupo = g.idgrupo
            WHERE e.codigo_qr = ?
            LIMIT 1
            ", [$codigo_qr]);

            $estudiante = $query->getRowArray();

            if (!$estudiante) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Estudiante no encontrado con el código QR: ' . $codigo_qr
                ]);
            }

            if (!$estudiante['idgrupo']) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'El estudiante no tiene matrícula activa'
                ]);
            }

            // Verificar si hoy es un día no laborable (feriado, vacaciones, etc.)
            $fecha_actual = date('Y-m-d');
            if ($this->diaNoLaborableModel->esDiaNoLaborable($fecha_actual, $estudiante['nivel'])) {
                $diaInfo = $this->diaNoLaborableModel->where('fecha', $fecha_actual)
                                                     ->where('activo', 1)
                                                     ->first();
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Hoy es día no laborable: ' . ($diaInfo['descripcion'] ?? 'Día feriado'),
                    'tipo_dia' => $diaInfo['tipo'] ?? 'NO_LABORABLE'
                ]);
            }

            // Verificar estado de asistencia hoy
            
            // Verificar si ya registró entrada
            $checkEntrada = $this->db->query("
                SELECT idasistencia, hora_entrada FROM asistencias 
                WHERE idestudiante = ? AND idgrupo = ? AND fecha = ? AND tipo_registro = 'ENTRADA'
            ", [$estudiante['idestudiante'], $estudiante['idgrupo'], $fecha_actual]);
            
            $entradaRegistrada = $checkEntrada->getRowArray();
            
            // Verificar si ya registró salida
            $checkSalida = $this->db->query("
                SELECT idasistencia FROM asistencias 
                WHERE idestudiante = ? AND idgrupo = ? AND fecha = ? AND tipo_registro = 'SALIDA'
            ", [$estudiante['idestudiante'], $estudiante['idgrupo'], $fecha_actual]);
            
            $salidaRegistrada = $checkSalida->getNumRows() > 0;

            // Obtener horario del grupo desde calendarización
            $horarioQuery = $this->db->query("
                SELECT 
                    c.horainicio,
                    c.horafin,
                    c.tolerancia_minutos,
                    c.dias_semana
                FROM grupos g
                LEFT JOIN calendarizaciones c ON g.idcalendarizacion = c.idcalendarizacion
                WHERE g.idgrupo = ?
                LIMIT 1
            ", [$estudiante['idgrupo']]);
            
            $horario = $horarioQuery->getRowArray();
            
            // Verificar que hoy sea un día válido según la calendarización
            $diasSemana = ['', 'DOMINGO', 'LUNES', 'MARTES', 'MIERCOLES', 'JUEVES', 'VIERNES', 'SABADO'];
            $diaHoy = $diasSemana[date('w') + 1];
            $diasPermitidos = explode(',', $horario['dias_semana'] ?? '');
            
            if (!in_array($diaHoy, $diasPermitidos)) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => "Hoy $diaHoy no es un día de clases según el horario del grupo."
                ]);
            }
            
            // Obtener hora de entrada y tolerancia desde calendarización
            $hora_entrada_esperada = $horario['horainicio'] ?? '07:30:00';
            $tolerancia = $horario['tolerancia_minutos'] ?? 15;
            
            // Calcular hora límite con tolerancia
            $hora_limite = date('H:i:s', strtotime($hora_entrada_esperada . " + {$tolerancia} minutes"));
            
            // Registrar asistencia
            $hora_actual = date('H:i:s');
            $builder = $this->db->table('asistencias');
            
            // Si no ha registrado entrada, registrar entrada
            if (!$entradaRegistrada) {
                $estado = ($hora_actual <= $hora_limite) ? 'PRESENTE' : 'TARDANZA';

                $dataAsistencia = [
                    'idestudiante' => $estudiante['idestudiante'],
                    'idgrupo' => $estudiante['idgrupo'],
                    'fecha' => $fecha_actual,
                    'hora_entrada' => $hora_actual,
                    'estado' => $estado,
                    'metodo_registro' => 'QR',
                    'tipo_registro' => 'ENTRADA',
                    'registrado_por' => session('usuario_id'),
                    'created_at' => date('Y-m-d H:i:s')
                ];

                if ($builder->insert($dataAsistencia)) {
                    return $this->response->setJSON([
                        'success' => true,
                        'message' => '✓ ENTRADA registrada correctamente',
                        'tipo' => 'ENTRADA',
                        'estudiante' => [
                            'nombres' => $estudiante['nombres'] . ' ' . $estudiante['apellidos'],
                            'dni' => $estudiante['dni'],
                            'grupo' => $estudiante['nivel'] . ' ' . $estudiante['grado'] . $estudiante['seccion'],
                            'hora' => date('h:i A', strtotime($hora_actual)),
                            'estado' => $estado
                        ]
                    ]);
                }
            }
            // Si ya registró entrada pero no salida, registrar salida
            elseif (!$salidaRegistrada) {
                $dataAsistencia = [
                    'idestudiante' => $estudiante['idestudiante'],
                    'idgrupo' => $estudiante['idgrupo'],
                    'fecha' => $fecha_actual,
                    'hora_salida' => $hora_actual,
                    'estado' => 'PRESENTE',
                    'metodo_registro' => 'QR',
                    'tipo_registro' => 'SALIDA',
                    'registrado_por' => session('usuario_id'),
                    'created_at' => date('Y-m-d H:i:s')
                ];

                if ($builder->insert($dataAsistencia)) {
                    return $this->response->setJSON([
                        'success' => true,
                        'message' => '✓ SALIDA registrada correctamente',
                        'tipo' => 'SALIDA',
                        'estudiante' => [
                            'nombres' => $estudiante['nombres'] . ' ' . $estudiante['apellidos'],
                            'dni' => $estudiante['dni'],
                            'grupo' => $estudiante['nivel'] . ' ' . $estudiante['grado'] . $estudiante['seccion'],
                            'hora_entrada' => date('h:i A', strtotime($entradaRegistrada['hora_entrada'])),
                            'hora_salida' => date('h:i A', strtotime($hora_actual))
                        ]
                    ]);
                }
            }
            // Si ya registró entrada y salida
            else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'El estudiante ya completó su registro de hoy (Entrada y Salida)',
                    'estudiante' => $estudiante['nombres'] . ' ' . $estudiante['apellidos']
                ]);
            }
            
            // Si llegó aquí, hubo un error al insertar
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error al registrar la asistencia'
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Error en registrar asistencia: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error en el servidor: ' . $e->getMessage()
            ]);
        }
    }
}
