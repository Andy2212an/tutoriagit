<?php

namespace App\Controllers;

use App\Models\DiaNoLaborableModel;

class EstudianteController extends BaseController
{
    protected $db;
    protected $diaNoLaborableModel;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
        $this->diaNoLaborableModel = new DiaNoLaborableModel();
    }

    public function dashboard()
    {
        $session = session();
        if (! $session->get('isLoggedIn') || $session->get('usuario_rol') !== 'ESTUDIANTE') {
            return redirect()->to(base_url('index.php/login?rol=ESTUDIANTE'));
        }

        $usuario_id = session('usuario_id');
        
        // Obtener datos del estudiante
        $queryEst = $this->db->query("
            SELECT e.idestudiante, p.nombres, p.apellidos,
                   g.nivel, g.grado, g.seccion, g.alectivo,
                   c.nombre as calendarizacion_nombre,
                   c.horainicio, c.horafin, c.dias_semana,
                   g.turno
            FROM estudiantes e
            INNER JOIN personas p ON e.idpersona = p.idpersona
            INNER JOIN usuarios u ON e.idusuario = u.id
            LEFT JOIN matriculas m ON e.idestudiante = m.idestudiante AND m.estado = 'ACTIVO'
            LEFT JOIN grupos g ON m.idgrupo = g.idgrupo
            LEFT JOIN calendarizaciones c ON g.idcalendarizacion = c.idcalendarizacion
            WHERE u.id = ?
            LIMIT 1
        ", [$usuario_id]);
        
        $estudiante = $queryEst->getRowArray();
        
        // Obtener estadísticas de asistencias del mes actual
        if ($estudiante) {
            $queryAsist = $this->db->query("
                SELECT 
                    COUNT(*) as total,
                    SUM(CASE WHEN estado = 'PRESENTE' THEN 1 ELSE 0 END) as presente,
                    SUM(CASE WHEN estado = 'TARDANZA' THEN 1 ELSE 0 END) as tardanza,
                    SUM(CASE WHEN estado = 'AUSENTE' THEN 1 ELSE 0 END) as ausente,
                    SUM(CASE WHEN estado = 'JUSTIFICADO' THEN 1 ELSE 0 END) as justificado
                FROM asistencias
                WHERE idestudiante = ?
                  AND MONTH(fecha) = MONTH(CURDATE())
                  AND YEAR(fecha) = YEAR(CURDATE())
            ", [$estudiante['idestudiante']]);
            
            $stats = $queryAsist->getRowArray();
        } else {
            $stats = [
                'total' => 0,
                'presente' => 0,
                'tardanza' => 0,
                'ausente' => 0,
                'justificado' => 0
            ];
        }
        
        // Obtener próximos días no laborables (siguientes 30 días)
        $fecha_inicio = date('Y-m-d');
        $fecha_fin = date('Y-m-d', strtotime('+30 days'));
        
        $nivel_estudiante = $estudiante['nivel'] ?? 'TODOS';
        $diasNoLaborables = $this->diaNoLaborableModel
            ->where('fecha >=', $fecha_inicio)
            ->where('fecha <=', $fecha_fin)
            ->where('activo', 1)
            ->groupStart()
                ->where('afecta_a', 'TODOS')
                ->orWhere('afecta_a', $nivel_estudiante)
            ->groupEnd()
            ->orderBy('fecha', 'ASC')
            ->findAll(5); // Solo los próximos 5
        
        // Verificar si hoy es día no laborable
        $hoy = date('Y-m-d');
        $diaNoLaborableHoy = $this->diaNoLaborableModel->esDiaNoLaborable($hoy, $nivel_estudiante);
        
        $data = [
            'estudiante' => $estudiante,
            'stats' => $stats,
            'diasNoLaborables' => $diasNoLaborables,
            'diaNoLaborableHoy' => $diaNoLaborableHoy
        ];

        return view('estudiante/dashboard', $data);
    }

}

