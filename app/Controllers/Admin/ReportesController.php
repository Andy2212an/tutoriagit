<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class ReportesController extends BaseController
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
        $data['title'] = 'Reportes de Asistencia';
        
        // Obtener lista de grupos para el filtro
        $queryGrupos = $this->db->query("
            SELECT idgrupo, nivel, grado, seccion, alectivo 
            FROM grupos 
            WHERE activo = 1
            ORDER BY nivel, grado, seccion
        ");
        $data['grupos'] = $queryGrupos->getResultArray();
        
        return view('admin/reportes/index', $data);
    }
    
    public function generar()
    {
        // Obtener parámetros del formulario
        $periodo = $this->request->getGet('periodo') ?? 'dia';
        $fecha = $this->request->getGet('fecha') ?? date('Y-m-d');
        $nivel = $this->request->getGet('nivel') ?? null;
        $grado = $this->request->getGet('grado') ?? null;
        $seccion = $this->request->getGet('seccion') ?? null;
        
        // Calcular fechas según el período
        switch ($periodo) {
            case 'dia':
                $fecha_inicio = $fecha;
                $fecha_fin = $fecha;
                break;
            case 'semana':
                $fecha_inicio = date('Y-m-d', strtotime('monday this week', strtotime($fecha)));
                $fecha_fin = date('Y-m-d', strtotime('friday this week', strtotime($fecha)));
                break;
            case 'mes':
                $fecha_inicio = date('Y-m-01', strtotime($fecha));
                $fecha_fin = date('Y-m-t', strtotime($fecha));
                break;
            case 'anio':
                $fecha_inicio = date('Y-01-01', strtotime($fecha));
                $fecha_fin = date('Y-12-31', strtotime($fecha));
                break;
            default:
                $fecha_inicio = $fecha;
                $fecha_fin = $fecha;
        }
        
        // Construir consulta con filtros
        $sql = "
            SELECT 
                p.dni,
                CONCAT(p.apellidos, ', ', p.nombres) as estudiante,
                g.nivel,
                g.grado,
                g.seccion,
                COUNT(DISTINCT CASE WHEN ae.hora_entrada IS NOT NULL THEN ae.fecha END) as dias_asistidos,
                COUNT(CASE WHEN ae.estado = 'TARDANZA' THEN 1 END) as tardanzas,
                COUNT(CASE WHEN as2.tipo_salida = 'ANTICIPADA' THEN 1 END) as salidas_anticipadas,
                DATEDIFF(?, ?) + 1 as total_dias,
                ROUND((COUNT(DISTINCT CASE WHEN ae.hora_entrada IS NOT NULL THEN ae.fecha END) / (DATEDIFF(?, ?) + 1)) * 100, 2) as porcentaje_asistencia
            FROM estudiantes e
            INNER JOIN personas p ON e.idpersona = p.idpersona
            INNER JOIN matriculas m ON e.idestudiante = m.idestudiante
            INNER JOIN grupos g ON m.idgrupo = g.idgrupo
            LEFT JOIN asistencias ae ON e.idestudiante = ae.idestudiante 
                AND ae.tipo_registro = 'ENTRADA'
                AND ae.fecha BETWEEN ? AND ?
            LEFT JOIN asistencias as2 ON e.idestudiante = as2.idestudiante 
                AND as2.tipo_registro = 'SALIDA' 
                AND as2.fecha BETWEEN ? AND ?
            WHERE m.estado = 'ACTIVO'
        ";
        
        $params = [$fecha_fin, $fecha_inicio, $fecha_fin, $fecha_inicio, $fecha_inicio, $fecha_fin, $fecha_inicio, $fecha_fin];
        
        if ($nivel) {
            $sql .= " AND g.nivel = ?";
            $params[] = $nivel;
        }
        if ($grado) {
            $sql .= " AND g.grado = ?";
            $params[] = $grado;
        }
        if ($seccion) {
            $sql .= " AND g.seccion = ?";
            $params[] = $seccion;
        }
        
        $sql .= " GROUP BY e.idestudiante, p.nombres, p.apellidos, g.nivel, g.grado, g.seccion, p.dni";
        $sql .= " ORDER BY g.nivel, g.grado, g.seccion, p.apellidos";
        
        $query = $this->db->query($sql, $params);
        $data['asistencias'] = $query->getResultArray();
        
        // Datos para la vista
        $data['periodo'] = $periodo;
        $data['fecha_inicio'] = $fecha_inicio;
        $data['fecha_fin'] = $fecha_fin;
        $data['nivel'] = $nivel;
        $data['grado'] = $grado;
        $data['seccion'] = $seccion;
        $data['title'] = 'Reporte de Asistencia';
        
        // Obtener grupos nuevamente para el formulario
        $queryGrupos = $this->db->query("
            SELECT idgrupo, nivel, grado, seccion, alectivo 
            FROM grupos 
            WHERE activo = 1
            ORDER BY nivel, grado, seccion
        ");
        $data['grupos'] = $queryGrupos->getResultArray();
        
        return view('admin/reportes/resultado', $data);
    }
}
