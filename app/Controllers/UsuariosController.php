<?php

namespace App\Controllers;

use App\Models\UsuarioModel;
use CodeIgniter\Controller;

/**
 * Controlador UsuariosController
 *
 * Gestiona las operaciones CRUD de los usuarios dentro del panel de administración.
 * Solo los usuarios con rol ADMIN pueden acceder a sus métodos.
 *
 * @package App\Controllers
 */

class UsuariosController extends Controller
{
    /**
     * Instancia del modelo UsuarioModel.
     *
     * @var UsuarioModel
     */
    protected $usuarioModel;

    /**
     * Constructor del controlador.
     *
     * Inicializa el modelo UsuarioModel.
     *
     * @return void
     */

    public function __construct()
    {
        $this->usuarioModel = new UsuarioModel();
    }


    /**
     * Verifica que el usuario actual tenga rol ADMIN.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|null Redirige al login si no tiene permisos; null si el usuario es válido.
     */
    private function verificarAdmin()
    {
        $session = session();
        if (!$session->get('isLoggedIn') || $session->get('usuario_rol') !== 'ADMIN') {
            return redirect()->to(base_url('index.php/login?rol=ADMIN'))->with('error', 'Acceso denegado. Solo administradores.');
        }
        return null;
    }

    /**
     * Lista todos los usuarios registrados.
     *
     * @return string|\CodeIgniter\HTTP\RedirectResponse Vista con la lista de usuarios o redirección si no es ADMIN.
     */
    public function index()
    {
        $verificacion = $this->verificarAdmin();
        if ($verificacion) return $verificacion;

        $data['usuarios'] = $this->usuarioModel->findAll();
        return view('admin/usuarios/index', $data);
    }

    /**
     * Muestra el formulario para crear un nuevo usuario.
     *
     * @return string|\CodeIgniter\HTTP\RedirectResponse Vista del formulario o redirección si no es ADMIN.
     */
    public function create()
    {
        $verificacion = $this->verificarAdmin();
        if ($verificacion) return $verificacion;

        return view('admin/usuarios/create');
    }

    /**
     * Procesa y guarda un nuevo usuario en la base de datos.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse Redirección al listado de usuarios con mensaje de éxito o error.
     */
    public function store()
    {
        $verificacion = $this->verificarAdmin();
        if ($verificacion) return $verificacion;

        $rules = [
            'apellidos' => 'required|max_length[100]',
            'nombres' => 'required|max_length[100]',
            'nomusuario' => 'required|max_length[100]|is_unique[usuarios.nomusuario]',
            'claveacceso' => 'required|min_length[6]',
            'nivelacceso' => 'required|in_list[ADMIN,DOCENTE,ESTUDIANTE]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'apellidos' => $this->request->getPost('apellidos'),
            'nombres' => $this->request->getPost('nombres'),
            'nomusuario' => $this->request->getPost('nomusuario'),
            'claveacceso' => password_hash($this->request->getPost('claveacceso'), PASSWORD_DEFAULT),
            'nivelacceso' => $this->request->getPost('nivelacceso'),
            'create_at' => date('Y-m-d H:i:s')
        ];

        if ($this->usuarioModel->insert($data)) {
            session()->setFlashdata('success', 'Usuario creado correctamente');
        } else {
            session()->setFlashdata('error', 'Error al crear el usuario');
        }

        return redirect()->to(base_url('index.php/admin/usuarios'));
    }

    /**
     * Muestra el formulario de edición para un usuario específico.
     *
     * @param int $id ID del usuario a editar.
     *
     * @throws \CodeIgniter\Exceptions\PageNotFoundException Si el usuario no existe.
     *
     * @return string|\CodeIgniter\HTTP\RedirectResponse Vista del formulario o redirección si no es ADMIN.
     */
    public function edit($id)
    {
        $verificacion = $this->verificarAdmin();
        if ($verificacion) return $verificacion;

        $data['usuario'] = $this->usuarioModel->find($id);
        
        if (!$data['usuario']) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Usuario no encontrado');
        }

        return view('admin/usuarios/edit', $data);
    }

    /**
     * Actualiza los datos de un usuario existente.
     *
     * Solo valida y actualiza la contraseña si el campo se ha proporcionado.
     *
     * @param int $id ID del usuario a actualizar.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse Redirección al listado con mensaje de éxito o error.
     */
    public function update($id)
    {
        $verificacion = $this->verificarAdmin();
        if ($verificacion) return $verificacion;

        $rules = [
            'apellidos' => 'required|max_length[100]',
            'nombres' => 'required|max_length[100]',
            'nomusuario' => 'required|max_length[100]|is_unique[usuarios.nomusuario,id,' . $id . ']',
            'nivelacceso' => 'required|in_list[ADMIN,DOCENTE,ESTUDIANTE]'
        ];

        // Solo validar contraseña si se proporciona una nueva
        if ($this->request->getPost('claveacceso')) {
            $rules['claveacceso'] = 'min_length[6]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'apellidos' => $this->request->getPost('apellidos'),
            'nombres' => $this->request->getPost('nombres'),
            'nomusuario' => $this->request->getPost('nomusuario'),
            'nivelacceso' => $this->request->getPost('nivelacceso'),
            'update_at' => date('Y-m-d H:i:s')
        ];

        // Solo actualizar contraseña si se proporciona una nueva
        if ($this->request->getPost('claveacceso')) {
            $data['claveacceso'] = password_hash($this->request->getPost('claveacceso'), PASSWORD_DEFAULT);
        }

        if ($this->usuarioModel->update($id, $data)) {
            session()->setFlashdata('success', 'Usuario actualizado correctamente');
        } else {
            session()->setFlashdata('error', 'Error al actualizar el usuario');
        }

        return redirect()->to(base_url('index.php/admin/usuarios'));
    }

    /**
     * Elimina un usuario de la base de datos.
     *
     * No se permite eliminar la cuenta del usuario actualmente autenticado.
     *
     * @param int $id ID del usuario a eliminar.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse Redirección al listado con mensaje de éxito o error.
     */
    public function delete($id)
    {
        $verificacion = $this->verificarAdmin();
        if ($verificacion) return $verificacion;

        // No permitir eliminar al usuario actual
        if ($id == session()->get('usuario_id')) {
            session()->setFlashdata('error', 'No puedes eliminar tu propia cuenta');
            return redirect()->to(base_url('index.php/admin/usuarios'));
        }

        $usuario = $this->usuarioModel->find($id);
        
        if ($usuario) {
            if ($this->usuarioModel->delete($id)) {
                session()->setFlashdata('success', 'Usuario eliminado correctamente');
            } else {
                session()->setFlashdata('error', 'Error al eliminar el usuario');
            }
        } else {
            session()->setFlashdata('error', 'Usuario no encontrado');
        }

        return redirect()->to(base_url('index.php/admin/usuarios'));
    }
}
