<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Class CarruselModel
 *
 * Modelo encargado de gestionar los registros del carrusel de imágenes o slides
 * utilizados en la página de inicio según el tipo de rol (ESTUDIANTE, DOCENTE o ADMIN).
 *
 * Este modelo permite obtener, validar y manejar los datos del carrusel
 * almacenados en la base de datos.
 *
 * @package App\Models
 */
class CarruselModel extends Model
{
    /**
     * Nombre de la tabla asociada al modelo.
     * @var string
     */
    protected $table = 'carrusel';

    /**
     * Clave primaria de la tabla.
     * @var string
     */
    protected $primaryKey = 'id';

    /**
     * Indica si la clave primaria es autoincrementable.
     * @var bool
     */
    protected $useAutoIncrement = true;

    /**
     * Tipo de retorno de los resultados (array u objeto).
     * @var string
     */
    protected $returnType = 'array';

    /**
     * Indica si se usa eliminación lógica.
     * @var bool
     */
    protected $useSoftDeletes = false;

    /**
     * Si es true, protege los campos que no estén definidos en $allowedFields.
     * @var bool
     */
    protected $protectFields = true;

    /**
     * Campos permitidos para inserción y actualización.
     * @var array
     */
    protected $allowedFields = [
        'tipo_rol',
        'titulo',
        'descripcion',
        'imagen',
        'activo',
        'orden'
    ];

    // Dates

    // --------------------------------------------------------------------
    // Configuración de Fechas
    // --------------------------------------------------------------------

    /**
     * Si es true, usa timestamps automáticos (created_at, updated_at).
     * @var bool
     */
    protected $useTimestamps = true;

    /**
     * Formato de fecha utilizado.
     * @var string
     */
    protected $dateFormat = 'datetime';

    /**
     * Campo de creación.
     * @var string
     */
    protected $createdField = 'created_at';

    /**
     * Campo de actualización.
     * @var string
     */
    protected $updatedField = 'updated_at';

    // --------------------------------------------------------------------
    // Validación
    // --------------------------------------------------------------------

    /**
     * Reglas de validación de los campos del modelo.
     * @var array
     */
    protected $validationRules = [
        'tipo_rol' => 'required|in_list[ESTUDIANTE,DOCENTE,ADMIN]',
        'titulo' => 'required|max_length[100]',
        'descripcion' => 'permit_empty|max_length[500]',
        'imagen' => 'required|max_length[255]',
        'activo' => 'permit_empty|in_list[0,1]',
        'orden' => 'permit_empty|integer'
    ];

    /**
     * Mensajes personalizados para errores de validación.
     * @var array
     */
    protected $validationMessages = [
        'tipo_rol' => [
            'required' => 'El tipo de rol es requerido',
            'in_list' => 'El tipo de rol debe ser ESTUDIANTE, DOCENTE o ADMIN'
        ],
        'titulo' => [
            'required' => 'El título es requerido',
            'max_length' => 'El título no puede exceder 100 caracteres'
        ],
        'imagen' => [
            'required' => 'La imagen es requerida'
        ]
    ];

    /**
     * Si es true, salta la validación antes de guardar.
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
     * Obtiene todos los slides activos del carrusel ordenados por el campo 'orden'.
     *
     * @return array Lista de slides activos ordenados.
     */
    public function getSlidesActivos()
    {
        return $this->where('activo', 1)
                    ->orderBy('orden', 'ASC')
                    ->findAll();
    }

    /**
     * Obtiene un slide activo según el tipo de rol especificado.
     *
     * @param string $tipo_rol Tipo de rol (ESTUDIANTE, DOCENTE o ADMIN).
     * @return array|null Retorna el slide correspondiente o null si no existe.
     */
    public function getSlideByRol($tipo_rol)
    {
        return $this->where('tipo_rol', $tipo_rol)
                    ->where('activo', 1)
                    ->first();
    }
}
