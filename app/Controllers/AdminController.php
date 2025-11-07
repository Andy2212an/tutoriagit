<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class AdminController extends Controller
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function dashboard()
    {
        $session = session();
        if (! $session->get('isLoggedIn') || $session->get('usuario_rol') !== 'ADMIN') {
            return redirect()->to(base_url('index.php/login?rol=ADMIN'));
        }

        // Obtener estadísticas reales
        $data = [];
        
        // Total de estudiantes activos
        $data['total_estudiantes'] = $this->db->query(
            "SELECT COUNT(*) as total FROM estudiantes WHERE activo = 1"
        )->getRow()->total;
        
        // Total de docentes activos
        $data['total_docentes'] = $this->db->query(
            "SELECT COUNT(*) as total FROM docentes WHERE activo = 1"
        )->getRow()->total;
        
        // Total de grupos activos
        $data['total_grupos'] = $this->db->query(
            "SELECT COUNT(*) as total FROM grupos WHERE activo = 1"
        )->getRow()->total;
        
        // Asistencias de hoy
        $hoy = date('Y-m-d');
        $asistenciasHoy = $this->db->query(
            "SELECT 
                COUNT(DISTINCT CASE WHEN tipo_registro = 'ENTRADA' THEN idestudiante END) as total_entradas,
                COUNT(DISTINCT CASE WHEN tipo_registro = 'ENTRADA' AND estado = 'TARDANZA' THEN idestudiante END) as tardanzas,
                COUNT(DISTINCT CASE WHEN tipo_registro = 'SALIDA' AND tipo_salida = 'ANTICIPADA' THEN idestudiante END) as salidas_anticipadas,
                COUNT(DISTINCT CASE WHEN tipo_registro = 'ENTRADA' AND estado = 'PRESENTE' THEN idestudiante END) as presentes
            FROM asistencias 
            WHERE fecha = ?",
            [$hoy]
        )->getRow();
        
        $data['asistencias_hoy'] = [
            'total_entradas' => $asistenciasHoy->total_entradas ?? 0,
            'tardanzas' => $asistenciasHoy->tardanzas ?? 0,
            'salidas_anticipadas' => $asistenciasHoy->salidas_anticipadas ?? 0,
            'presentes' => $asistenciasHoy->presentes ?? 0
        ];
        
        // Porcentaje de asistencia del día
        $total_estudiantes = $data['total_estudiantes'];
        $data['porcentaje_asistencia'] = $total_estudiantes > 0 
            ? round(($data['asistencias_hoy']['total_entradas'] / $total_estudiantes) * 100, 1)
            : 0;
        
        // Actividad reciente (últimas 10 asistencias)
        $data['actividad_reciente'] = $this->db->query(
            "SELECT 
                p.dni,
                CONCAT(p.apellidos, ', ', p.nombres) as estudiante,
                g.nivel, g.grado, g.seccion,
                a.fecha,
                a.hora_entrada,
                a.estado,
                a.tipo_registro,
                a.metodo_registro,
                a.created_at
            FROM asistencias a
            INNER JOIN estudiantes e ON a.idestudiante = e.idestudiante
            INNER JOIN personas p ON e.idpersona = p.idpersona
            INNER JOIN grupos g ON a.idgrupo = g.idgrupo
            WHERE a.tipo_registro = 'ENTRADA'
            ORDER BY a.created_at DESC
            LIMIT 10"
        )->getResultArray();
        
        // Estadísticas de los últimos 7 días
        $data['estadisticas_semana'] = $this->db->query(
            "SELECT 
                DATE(fecha) as fecha,
                DATE_FORMAT(fecha, '%d/%m') as fecha_corta,
                DAYNAME(fecha) as dia,
                COUNT(DISTINCT CASE WHEN tipo_registro = 'ENTRADA' THEN idestudiante END) as total_asistencias,
                COUNT(DISTINCT CASE WHEN tipo_registro = 'ENTRADA' AND estado = 'TARDANZA' THEN idestudiante END) as tardanzas
            FROM asistencias
            WHERE fecha >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
            GROUP BY DATE(fecha), DATE_FORMAT(fecha, '%d/%m'), DAYNAME(fecha)
            ORDER BY fecha ASC"
        )->getResultArray();
        
        // Salidas anticipadas recientes
        $data['salidas_anticipadas_recientes'] = $this->db->query(
            "SELECT 
                CONCAT(p.apellidos, ', ', p.nombres) as estudiante,
                g.nivel, g.grado, g.seccion,
                a.fecha,
                a.hora_salida,
                a.observaciones
            FROM asistencias a
            INNER JOIN estudiantes e ON a.idestudiante = e.idestudiante
            INNER JOIN personas p ON e.idpersona = p.idpersona
            INNER JOIN grupos g ON a.idgrupo = g.idgrupo
            WHERE a.tipo_registro = 'SALIDA' AND a.tipo_salida = 'ANTICIPADA'
            ORDER BY a.created_at DESC
            LIMIT 5"
        )->getResultArray();

        return view('admin/dashboard', $data);
    }

}
