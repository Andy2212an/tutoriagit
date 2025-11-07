<?php

namespace App\Controllers\Estudiante;

use App\Controllers\BaseController;
use App\Models\DiaNoLaborableModel;

class EstudianteController extends BaseController
{
    protected $db;
    protected $diaNoLaborableModel;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
        $this->diaNoLaborableModel = new DiaNoLaborableModel();
        
        if (!session()->get('logged_in') || session()->get('nivel_acceso') !== 'ESTUDIANTE') {
            return redirect()->to(base_url('index.php/login'))->send();
        }
    }

    public function carnet()
    {
        $usuario_id = session('usuario_id');
        
        // Obtener datos del estudiante con su grupo y foto
        $query = $this->db->query("
            SELECT e.idestudiante, e.codigo_qr, p.dni, p.fecha_nacimiento,
                   p.nombres, p.apellidos, p.foto, p.genero,
                   g.nivel, g.grado, g.seccion, g.alectivo, g.turno
            FROM estudiantes e
            INNER JOIN personas p ON e.idpersona = p.idpersona
            INNER JOIN usuarios u ON e.idusuario = u.id
            LEFT JOIN matriculas m ON e.idestudiante = m.idestudiante AND m.estado = 'ACTIVO'
            LEFT JOIN grupos g ON m.idgrupo = g.idgrupo
            WHERE u.id = ?
            LIMIT 1
        ", [$usuario_id]);

        $estudiante = $query->getRowArray();

        if (!$estudiante) {
            session()->setFlashdata('error', 'No se encontró información del estudiante');
            return redirect()->to(base_url('index.php/estudiante/dashboard'));
        }

        $data['estudiante'] = $estudiante;
        return view('estudiante/carnet', $data);
    }

    public function asistencias()
    {
        $usuario_id = session('usuario_id');
        
        // Obtener el ID del estudiante con su nivel
        $queryEst = $this->db->query("
            SELECT e.idestudiante, g.nivel
            FROM estudiantes e
            LEFT JOIN matriculas m ON e.idestudiante = m.idestudiante AND m.estado = 'ACTIVO'
            LEFT JOIN grupos g ON m.idgrupo = g.idgrupo
            WHERE e.idusuario = ?
        ", [$usuario_id]);
        
        $estudiante = $queryEst->getRowArray();
        
        if (!$estudiante) {
            session()->setFlashdata('error', 'No se encontró información del estudiante');
            return redirect()->to(base_url('index.php/estudiante/dashboard'));
        }
        
        // Obtener asistencias del estudiante
        $fecha_inicio = $this->request->getGet('fecha_inicio') ?? date('Y-m-01');
        $fecha_fin = $this->request->getGet('fecha_fin') ?? date('Y-m-d');
        
        $query = $this->db->query("
            SELECT a.idasistencia, a.fecha, a.hora_entrada, a.estado, a.metodo_registro,
                   g.nivel, g.grado, g.seccion
            FROM asistencias a
            INNER JOIN grupos g ON a.idgrupo = g.idgrupo
            WHERE a.idestudiante = ?
              AND a.fecha BETWEEN ? AND ?
            ORDER BY a.fecha DESC, a.hora_entrada DESC
        ", [$estudiante['idestudiante'], $fecha_inicio, $fecha_fin]);
        
        $data['asistencias'] = $query->getResultArray();
        $data['fecha_inicio'] = $fecha_inicio;
        $data['fecha_fin'] = $fecha_fin;
        $data['title'] = 'Mis Asistencias';
        
        // Calcular estadísticas
        $stats = [
            'total' => count($data['asistencias']),
            'presente' => 0,
            'tardanza' => 0,
            'ausente' => 0,
            'justificado' => 0
        ];
        
        foreach ($data['asistencias'] as $asist) {
            $estado = strtolower($asist['estado']);
            if (isset($stats[$estado])) {
                $stats[$estado]++;
            }
        }
        
        $data['stats'] = $stats;
        
        return view('estudiante/asistencias', $data);
    }

    public function perfil()
    {
        $usuario_id = session('usuario_id');
        
        // Obtener información completa del estudiante incluyendo matrícula
        $query = $this->db->query("
            SELECT e.idestudiante, e.codigo_qr, e.idpersona,
                   p.dni, p.fecha_nacimiento, p.direccion, p.telefono, p.email,
                   p.nombres, p.apellidos, p.foto, p.genero,
                   u.nomusuario,
                   g.nivel, g.grado, g.seccion, g.alectivo, g.turno,
                   m.idmatricula, m.fecha_matricula, m.estado as estado_matricula, m.observaciones
            FROM estudiantes e
            INNER JOIN personas p ON e.idpersona = p.idpersona
            INNER JOIN usuarios u ON e.idusuario = u.id
            LEFT JOIN matriculas m ON e.idestudiante = m.idestudiante AND m.estado = 'ACTIVO'
            LEFT JOIN grupos g ON m.idgrupo = g.idgrupo
            WHERE u.id = ?
            LIMIT 1
        ", [$usuario_id]);

        $estudiante = $query->getRowArray();

        if (!$estudiante) {
            session()->setFlashdata('error', 'No se encontró información del estudiante');
            return redirect()->to(base_url('index.php/estudiante/dashboard'));
        }

        // Obtener TODOS los apoderados del estudiante
        $apoderados = [];
        if ($estudiante['idestudiante']) {
            $queryApod = $this->db->query("
                SELECT 
                    apo.idapoderado, apo.relacion, apo.es_principal,
                    ap.dni, ap.nombres, ap.apellidos, ap.telefono, ap.email, ap.idpersona,
                    CONCAT(ap.nombres, ' ', ap.apellidos) as nombre_completo
                FROM estudiante_apoderado ea
                INNER JOIN apoderados apo ON ea.idapoderado = apo.idapoderado
                INNER JOIN personas ap ON apo.idpersona = ap.idpersona
                WHERE ea.idestudiante = ? AND ea.activo = 1
                ORDER BY apo.es_principal DESC, ap.apellidos ASC
            ", [$estudiante['idestudiante']]);
            
            $apoderados = $queryApod->getResultArray();
        }

        $data['estudiante'] = $estudiante;
        $data['apoderados'] = $apoderados;
        $data['title'] = 'Mi Perfil';
        
        return view('estudiante/perfil', $data);
    }
}
