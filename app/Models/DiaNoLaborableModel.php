<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Class DiaNoLaborableModel
 *
 * Modelo que gestiona los días no laborables del sistema
 * (feriados, vacaciones, suspensiones) donde no se registran asistencias
 *
 * @package App\Models
 */
class DiaNoLaborableModel extends Model
{
    /**
     * @var string $table Nombre de la tabla en la base de datos.
     */
    protected $table = 'dias_no_laborables';

    /**
     * @var string $primaryKey Clave primaria de la tabla.
     */
    protected $primaryKey = 'id';

    /**
     * @var bool $useAutoIncrement Indica si la clave primaria es auto-incremental.
     */
    protected $useAutoIncrement = true;

    /**
     * @var string $returnType Tipo de dato que retorna el modelo.
     */
    protected $returnType = 'array';

    /**
     * @var bool $useSoftDeletes No usa eliminación suave.
     */
    protected $useSoftDeletes = false;

    /**
     * @var bool $protectFields Protege los campos de asignación masiva.
     */
    protected $protectFields = true;

    /**
     * @var array $allowedFields Campos permitidos para inserción y actualización.
     */
    protected $allowedFields = [
        'fecha',
        'tipo',
        'descripcion',
        'afecta_a',
        'activo'
    ];

    /**
     * Configuración de fechas
     */
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    /**
     * Reglas de validación
     */
    protected $validationRules = [
        'fecha' => 'required|valid_date',
        'tipo' => 'required|in_list[FERIADO,VACACIONES,SUSPENSION,OTRO]',
        'descripcion' => 'required|max_length[255]',
        'afecta_a' => 'required|in_list[TODOS,PRIMARIA,SECUNDARIA]'
    ];

    /**
     * Mensajes de validación personalizados
     */
    protected $validationMessages = [
        'fecha' => [
            'required' => 'La fecha es obligatoria',
            'valid_date' => 'Debe proporcionar una fecha válida'
        ],
        'tipo' => [
            'required' => 'El tipo es obligatorio',
            'in_list' => 'El tipo debe ser: FERIADO, VACACIONES, SUSPENSION u OTRO'
        ],
        'descripcion' => [
            'required' => 'La descripción es obligatoria',
            'max_length' => 'La descripción no puede superar los 255 caracteres'
        ],
        'afecta_a' => [
            'required' => 'Debe especificar a quién afecta',
            'in_list' => 'Debe ser: TODOS, PRIMARIA o SECUNDARIA'
        ]
    ];

    /**
     * @var bool $skipValidation Omitir validación.
     */
    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    /**
     * Verifica si una fecha es un día no laborable
     *
     * @param string $fecha Fecha en formato Y-m-d
     * @param string $nivel 'PRIMARIA', 'SECUNDARIA' o null para cualquiera
     * @return bool True si es día no laborable, false si es día normal
     */
    public function esDiaNoLaborable($fecha, $nivel = null)
    {
        $builder = $this->where('fecha', $fecha)
                       ->where('activo', 1);
        
        // Si se especifica nivel, verificar si afecta a ese nivel
        if ($nivel) {
            $builder->groupStart()
                   ->where('afecta_a', 'TODOS')
                   ->orWhere('afecta_a', $nivel)
                   ->groupEnd();
        }
        
        return $builder->countAllResults() > 0;
    }

    /**
     * Obtiene todos los días no laborables de un mes específico
     *
     * @param int $anio Año (ej: 2025)
     * @param int $mes Mes (1-12)
     * @return array Lista de días no laborables del mes
     */
    public function getDiasDelMes($anio, $mes)
    {
        $inicioMes = sprintf('%04d-%02d-01', $anio, $mes);
        $finMes = date('Y-m-t', strtotime($inicioMes));
        
        return $this->where('fecha >=', $inicioMes)
                   ->where('fecha <=', $finMes)
                   ->where('activo', 1)
                   ->orderBy('fecha', 'ASC')
                   ->findAll();
    }

    /**
     * Obtiene todos los días no laborables de un rango de fechas
     *
     * @param string $fechaInicio Fecha inicial (Y-m-d)
     * @param string $fechaFin Fecha final (Y-m-d)
     * @return array Lista de días no laborables en el rango
     */
    public function getDiasEnRango($fechaInicio, $fechaFin)
    {
        return $this->where('fecha >=', $fechaInicio)
                   ->where('fecha <=', $fechaFin)
                   ->where('activo', 1)
                   ->orderBy('fecha', 'ASC')
                   ->findAll();
    }

    /**
     * Obtiene el próximo día no laborable desde hoy
     *
     * @return array|null Datos del próximo día no laborable o null
     */
    public function getProximoDiaNoLaborable()
    {
        return $this->where('fecha >', date('Y-m-d'))
                   ->where('activo', 1)
                   ->orderBy('fecha', 'ASC')
                   ->first();
    }

    /**
     * Cuenta días no laborables por tipo en un rango de fechas
     *
     * @param string $fechaInicio Fecha inicial (Y-m-d)
     * @param string $fechaFin Fecha final (Y-m-d)
     * @return array Conteo por tipo
     */
    public function contarPorTipo($fechaInicio, $fechaFin)
    {
        return $this->select('tipo, COUNT(*) as total')
                   ->where('fecha >=', $fechaInicio)
                   ->where('fecha <=', $fechaFin)
                   ->where('activo', 1)
                   ->groupBy('tipo')
                   ->findAll();
    }
}
