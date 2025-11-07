<?php

namespace App\Controllers;

use App\Models\GrupoModel;
use App\Models\CalendarizacionModel;
use CodeIgniter\Controller;

/**
 * Controlador GrupoController
 *
 * Gestiona las operaciones CRUD (crear, leer, actualizar y eliminar)
 * sobre los grupos académicos del sistema.
 *
 * Solo los usuarios con rol ADMIN pueden acceder a estas acciones.
 *
 * @package Application
 */

class GrupoController extends Controller
{
    /**
     * Instancia del modelo de grupos.
     *
     * @var GrupoModel
     */
    protected $grupoModel;

    /**
     * Instancia del modelo de calendarización.
     *
     * @var CalendarizacionModel
     */
    protected $calendarizacionModel;

    /**
     * Constructor: inicializa los modelos usados por el controlador.
     *
     * @return void
     */

    public function __construct()
    {
        $this->grupoModel = new GrupoModel();
        $this->calendarizacionModel = new CalendarizacionModel();
    }

    /**
     * Verifica que el usuario esté autenticado y tenga rol ADMIN.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|null
     * Redirige al login si no tiene permisos; null si el acceso es válido.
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
     * Muestra la lista completa de grupos junto con su calendarización.
     *
     * @return string|\CodeIgniter\HTTP\RedirectResponse
     * Vista con todos los grupos o redirección si no es ADMIN.
     */
    public function index()
    {
        $verificacion = $this->verificarAdmin();
        if ($verificacion) return $verificacion;

        $data['grupos'] = $this->grupoModel->getGruposWithCalendarizacion();
        return view('admin/grupos/index', $data);
    }

    /**
     * Muestra el formulario para crear un nuevo grupo.
     *
     * @return string|\CodeIgniter\HTTP\RedirectResponse
     * Vista del formulario o redirección si no es ADMIN.
     */
    public function create()
    {
        $verificacion = $this->verificarAdmin();
        if ($verificacion) return $verificacion;

        $data['calendarizaciones'] = $this->calendarizacionModel->findAll();
        return view('admin/grupos/create', $data);
    }

    /**
     * Procesa y guarda un nuevo grupo en la base de datos.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse
     * Redirección con mensaje de éxito o error tras intentar guardar.
     */
    public function store()
    {
        $verificacion = $this->verificarAdmin();
        if ($verificacion) return $verificacion;

        $rules = [
            'alectivo' => 'required|max_length[20]',
            'nivel' => 'required|max_length[20]',
            'grado' => 'required|max_length[20]',
            'seccion' => 'required|max_length[10]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'alectivo' => $this->request->getPost('alectivo'),
            'nivel' => $this->request->getPost('nivel'),
            'grado' => $this->request->getPost('grado'),
            'seccion' => $this->request->getPost('seccion'),
            'idcalendarizacion' => $this->request->getPost('idcalendarizacion') ?: null
        ];

        if ($this->grupoModel->insert($data)) {
            session()->setFlashdata('success', 'Grupo creado correctamente');
        } else {
            session()->setFlashdata('error', 'Error al crear el grupo');
        }

        return redirect()->to(base_url('index.php/admin/grupos'));
    }

    /**
     * Muestra el formulario de edición para un grupo específico.
     *
     * @param int $id ID del grupo a editar.
     *
     * @throws \CodeIgniter\Exceptions\PageNotFoundException
     * Si el grupo no existe.
     *
     * @return string|\CodeIgniter\HTTP\RedirectResponse
     * Vista del formulario o redirección si no es ADMIN.
     */

    public function edit($id)
    {
        $verificacion = $this->verificarAdmin();
        if ($verificacion) return $verificacion;

        $data['grupo'] = $this->grupoModel->find($id);
        
        if (!$data['grupo']) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Grupo no encontrado');
        }

        $data['calendarizaciones'] = $this->calendarizacionModel->findAll();
        return view('admin/grupos/edit', $data);
    }

    /**
     * Actualiza los datos de un grupo existente.
     *
     * @param int $id ID del grupo a actualizar.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse
     * Redirección con mensaje de éxito o error tras intentar actualizar.
     */
    public function update($id)
    {
        $verificacion = $this->verificarAdmin();
        if ($verificacion) return $verificacion;

        $rules = [
            'alectivo' => 'required|max_length[20]',
            'nivel' => 'required|max_length[20]',
            'grado' => 'required|max_length[20]',
            'seccion' => 'required|max_length[10]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'alectivo' => $this->request->getPost('alectivo'),
            'nivel' => $this->request->getPost('nivel'),
            'grado' => $this->request->getPost('grado'),
            'seccion' => $this->request->getPost('seccion'),
            'idcalendarizacion' => $this->request->getPost('idcalendarizacion') ?: null
        ];

        if ($this->grupoModel->update($id, $data)) {
            session()->setFlashdata('success', 'Grupo actualizado correctamente');
        } else {
            session()->setFlashdata('error', 'Error al actualizar el grupo');
        }

        return redirect()->to(base_url('index.php/admin/grupos'));
    }

    /**
     * Elimina un grupo del sistema según su ID.
     *
     * @param int $id ID del grupo a eliminar.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse
     * Redirección al listado con mensaje de éxito o error.
     */
    public function delete($id)
    {
        $verificacion = $this->verificarAdmin();
        if ($verificacion) return $verificacion;

        $grupo = $this->grupoModel->find($id);
        
        if ($grupo) {
            if ($this->grupoModel->delete($id)) {
                session()->setFlashdata('success', 'Grupo eliminado correctamente');
            } else {
                session()->setFlashdata('error', 'Error al eliminar el grupo');
            }
        } else {
            session()->setFlashdata('error', 'Grupo no encontrado');
        }

        return redirect()->to(base_url('index.php/admin/grupos'));
    }
}
