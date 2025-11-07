<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Class UsuarioModel
 *
 * Modelo encargado de gestionar los datos de los usuarios del sistema.
 * Permite realizar operaciones de consulta sobre la tabla `usuarios`,
 * incluyendo la obtención de información por nombre de usuario.
 *
 * @package App\Models
 */
class UsuarioModel extends Model
{
    /**
     * Nombre de la tabla asociada al modelo.
     * 
     * @var string
     */
    protected $table = 'usuarios';

    /**
     * Clave primaria de la tabla.
     * 
     * @var string
     */
    protected $primaryKey = 'id';

    /**
     * Campos permitidos para inserción y actualización en la base de datos.
     * 
     * @var array
     */

    protected $allowedFields = [
        'apellidos', 'nombres', 'nomusuario',
        'claveacceso', 'nivelacceso', 'create_at', 'update_at'
    ];

    // --------------------------------------------------------------------
    // Métodos Personalizados
    // --------------------------------------------------------------------

    /**
     * Obtiene la información de un usuario a partir de su nombre de usuario.
     *
     * Este método busca en la base de datos el primer registro que coincida
     * con el nombre de usuario proporcionado.
     *
     * @param string $username Nombre de usuario a buscar.
     * @return array|null Devuelve los datos del usuario o null si no existe.
     */
    public function getUserByUsername($username)
    {
        return $this->where('nomusuario', $username)->first();
    }
}
