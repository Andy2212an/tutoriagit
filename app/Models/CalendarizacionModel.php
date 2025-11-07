<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Class CalendarizacionModel
 *
 * Modelo que gestiona las operaciones relacionadas con las calendarizaciones
 * del sistema (fechas y horarios utilizados en grupos o eventos).
 *
 * @package App\Models
 */
class CalendarizacionModel extends Model
{
    /**
     * Nombre de la tabla asociada en la base de datos.
     * @var string
     */
    protected $table = 'calendarizaciones';

    /**
     * Nombre de la clave primaria de la tabla.
     * @var string
     */
    protected $primaryKey = 'idcalendarizacion';

    /**
     * Indica si la clave primaria se incrementa automáticamente.
     * @var bool
     */
    protected $useAutoIncrement = true;

    /**
     * Tipo de retorno de los resultados.
     * @var string
     */
    protected $returnType = 'array';

    /**
     * Indica si se usa eliminación lógica.
     * @var bool
     */
    protected $useSoftDeletes = false;

    /**
     * Si es true, protege los campos no permitidos.
     * @var bool
     */
    protected $protectFields = true;

    /**
     * Campos permitidos para inserción y actualización.
     * @var array
     */
    protected $allowedFields = [
        'nombre',
        'fechainicio',
        'fechafin',
        'horainicio',
        'horafin',
        'dias_semana',
        'tolerancia_minutos',
        'activo'
    ];

    // Dates

    /**
     * Si es true, registra automáticamente las fechas de creación y actualización.
     * @var bool
     */
    protected $useTimestamps = true;

    /**
     * Formato de fecha utilizado.
     * @var string
     */
    protected $dateFormat = 'datetime';

    /**
     * Campo que almacena la fecha de creación.
     * @var string
     */
    protected $createdField = 'created_at';

    /**
     * Campo que almacena la fecha de actualización.
     * @var string
     */
    protected $updatedField = 'updated_at';

    // --------------------------------------------------------------------
    // Validación
    // --------------------------------------------------------------------

    /**
     * Reglas de validación de campos.
     * @var array
     */
    protected $validationRules = [
        'nombre' => 'required|max_length[100]',
        'fechainicio' => 'required|valid_date',
        'fechafin' => 'required|valid_date',
        'horainicio' => 'required',
        'horafin' => 'required',
        'dias_semana' => 'required'
    ];

    /**
     * Mensajes personalizados de validación.
     * @var array
     */
    protected $validationMessages = [
        'nombre' => [
            'required' => 'El nombre es requerido',
            'max_length' => 'El nombre no debe exceder los 100 caracteres'
        ],
        'fechainicio' => [
            'required' => 'La fecha de inicio es requerida',
            'valid_date' => 'La fecha de inicio no es válida'
        ],
        'fechafin' => [
            'required' => 'La fecha de fin es requerida',
            'valid_date' => 'La fecha de fin no es válida'
        ],
        'horainicio' => [
            'required' => 'La hora de inicio es requerida'
        ],
        'horafin' => [
            'required' => 'La hora de fin es requerida'
        ],
        'dias_semana' => [
            'required' => 'Debe seleccionar al menos un día de la semana'
        ]
    ];

    /**
     * Si es true, salta la validación.
     * @var bool
     */
    protected $skipValidation = false;

    /**
     * Si es true, limpia las reglas de validación antes de aplicarlas.
     * @var bool
     */
    protected $cleanValidationRules = true;

    // --------------------------------------------------------------------
    // Métodos Personalizados
    // --------------------------------------------------------------------

    /**
     * Obtiene todas las calendarizaciones ordenadas por fecha de inicio descendente.
     *
     * @return array Lista de calendarizaciones.
     */
    public function getAllCalendarizaciones()
    {
        return $this->orderBy('fechainicio', 'DESC')->findAll();
    }

    /**
     * Verifica si una calendarización está siendo usada por algún grupo.
     *
     * @param int $idcalendarizacion ID de la calendarización a verificar.
     * @return bool True si está en uso, False en caso contrario.
     */
    public function isUsedByGroups($idcalendarizacion)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('grupos');
        $builder->where('idcalendarizacion', $idcalendarizacion);
        return $builder->countAllResults() > 0;
    }
}
