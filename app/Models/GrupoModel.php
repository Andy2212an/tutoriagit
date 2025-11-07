<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Modelo GrupoModel
 *
 * Este modelo gestiona la interacción con la tabla `grupos` en la base de datos.
 * Permite registrar, validar y obtener información sobre los grupos académicos, 
 * así como vincularlos con la calendarización correspondiente.
 *
 * @package App\Models
 */
class GrupoModel extends Model
{
    /**
     * @var string $table Nombre de la tabla en la base de datos.
     */
    protected $table = 'grupos';

    /**
     * @var string $primaryKey Clave primaria de la tabla.
     */
    protected $primaryKey = 'idgrupo';

    /**
     * @var bool $useAutoIncrement Indica si la clave primaria es autoincremental.
     */
    protected $useAutoIncrement = true;

    /**
     * @var string $returnType Tipo de dato retornado por las consultas.
     */
    protected $returnType = 'array';

    /**
     * @var bool $useSoftDeletes Indica si se usarán eliminaciones lógicas.
     */
    protected $useSoftDeletes = false;

    /**
     * @var bool $protectFields Protege los campos de asignación masiva no permitida.
     */
    protected $protectFields = true;

    /**
     * @var array $allowedFields Campos permitidos para inserción y actualización.
     */
    protected $allowedFields = [
        'alectivo',
        'nivel',
        'grado',
        'seccion',
        'capacidad',
        'idcalendarizacion',
        'turno',
        'idusuario_tutor',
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
        'alectivo' => 'required|max_length[20]',
        'nivel' => 'required|max_length[20]',
        'grado' => 'required|max_length[20]',
        'seccion' => 'required|max_length[10]'
    ];

    /**
     * Mensajes personalizados de validación
     */
    protected $validationMessages = [
        'alectivo' => [
            'required' => 'El año lectivo es requerido',
            'max_length' => 'El año lectivo no puede exceder 20 caracteres'
        ],
        'nivel' => [
            'required' => 'El nivel es requerido',
            'max_length' => 'El nivel no puede exceder 20 caracteres'
        ],
        'grado' => [
            'required' => 'El grado es requerido',
            'max_length' => 'El grado no puede exceder 20 caracteres'
        ],
        'seccion' => [
            'required' => 'La sección es requerida',
            'max_length' => 'La sección no puede exceder 10 caracteres'
        ]
    ];

    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    /**
     * Obtiene todos los grupos junto con los datos de calendarización asociados.
     *
     * @return array Lista de grupos con información de calendarización (fechas y horarios).
     */
    public function getGruposWithCalendarizacion()
    {
        return $this->select('grupos.*, calendarizaciones.nombre as cal_nombre, calendarizaciones.fechainicio, calendarizaciones.fechafin, calendarizaciones.horainicio, calendarizaciones.horafin, calendarizaciones.dias_semana, calendarizaciones.tolerancia_minutos')
                    ->join('calendarizaciones', 'calendarizaciones.idcalendarizacion = grupos.idcalendarizacion', 'left')
                    ->orderBy('grupos.alectivo', 'DESC')
                    ->orderBy('grupos.nivel', 'ASC')
                    ->orderBy('grupos.grado', 'ASC')
                    ->orderBy('grupos.seccion', 'ASC')
                    ->findAll();
    }

    /**
     * Obtiene un grupo específico junto con su información de calendarización.
     *
     * @param int $idgrupo ID del grupo a consultar.
     * @return array|null Datos del grupo con información de calendarización o null si no existe.
     */
    public function getGrupoWithCalendarizacion($idgrupo)
    {
        return $this->select('grupos.*, calendarizaciones.nombre as cal_nombre, calendarizaciones.fechainicio, calendarizaciones.fechafin, calendarizaciones.horainicio, calendarizaciones.horafin, calendarizaciones.dias_semana, calendarizaciones.tolerancia_minutos')
                    ->join('calendarizaciones', 'calendarizaciones.idcalendarizacion = grupos.idcalendarizacion', 'left')
                    ->where('grupos.idgrupo', $idgrupo)
                    ->first();
    }

    /**
     * Determina el turno según la hora de inicio de la calendarización
     * 
     * @param string $horainicio Hora de inicio en formato HH:MM:SS
     * @return string 'MAÑANA', 'TARDE' o 'NOCHE'
     */
    public function determinarTurno($horainicio)
    {
        if (empty($horainicio)) {
            return null;
        }
        
        $hora = (int)substr($horainicio, 0, 2);
        
        if ($hora >= 6 && $hora < 12) {
            return 'MAÑANA';
        } elseif ($hora >= 12 && $hora < 18) {
            return 'TARDE';
        } else {
            return 'NOCHE';
        }
    }

    /**
     * Actualiza el turno de un grupo basándose en su calendarización
     * 
     * @param int $idgrupo ID del grupo
     * @return bool True si se actualizó correctamente
     */
    public function actualizarTurno($idgrupo)
    {
        $grupo = $this->getGrupoWithCalendarizacion($idgrupo);
        
        if ($grupo && isset($grupo['horainicio'])) {
            $turno = $this->determinarTurno($grupo['horainicio']);
            return $this->update($idgrupo, ['turno' => $turno]);
        }
        
        return false;
    }
}
