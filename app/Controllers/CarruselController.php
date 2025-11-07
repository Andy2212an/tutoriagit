<?php

namespace App\Controllers;

use App\Models\CarruselModel;
use CodeIgniter\Controller;

/**
 * Class CarruselController
 *
 * Controlador encargado de gestionar todas las operaciones del carrusel de imágenes
 * en la sección administrativa. Permite crear, editar, actualizar, eliminar y
 * activar/desactivar slides.
 *
 * Solo los usuarios con rol ADMIN pueden acceder a sus métodos.
 *
 * @package Application\Controllers
 */

class CarruselController extends Controller
{
    /**
     * Instancia del modelo CarruselModel.
     *
     * @var CarruselModel
     */
    protected $carruselModel;

    /**
     * Constructor del controlador.
     *
     * Inicializa el modelo CarruselModel.
     *
     * @return void
     */
    public function __construct()
    {
        $this->carruselModel = new CarruselModel();
    }

    /**
     * Muestra la lista completa de slides del carrusel.
     *
     * @return string|\CodeIgniter\HTTP\RedirectResponse
     */
    public function index()
    {
        // Verificar autenticación y rol de admin
        $session = session();
        if (!$session->get('isLoggedIn') || $session->get('usuario_rol') !== 'ADMIN') {
            return redirect()->to(base_url('index.php/login?rol=ADMIN'));
        }

        $data['slides'] = $this->carruselModel->orderBy('orden', 'ASC')->findAll();
        return view('admin/carrusel/index', $data);
    }

    /**
     * Muestra el formulario para crear un nuevo slide del carrusel.
     *
     * @return string|\CodeIgniter\HTTP\RedirectResponse
     */

    public function create()
    {
        $session = session();
        if (!$session->get('isLoggedIn') || $session->get('usuario_rol') !== 'ADMIN') {
            return redirect()->to(base_url('index.php/login?rol=ADMIN'));
        }

        return view('admin/carrusel/create');
    }

    /**
     * Guarda un nuevo slide en la base de datos.
     *
     * Valida los campos, gestiona la carga de imágenes y almacena la información.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function store()
    {
        $session = session();
        if (!$session->get('isLoggedIn') || $session->get('usuario_rol') !== 'ADMIN') {
            return redirect()->to(base_url('index.php/login?rol=ADMIN'));
        }

        $rules = [
            'tipo_rol' => 'required|in_list[ESTUDIANTE,DOCENTE,ADMIN]',
            'titulo' => 'required|max_length[100]',
            'descripcion' => 'permit_empty|max_length[500]',
            'orden' => 'required|integer',
            'imagen' => [
                'rules' => 'uploaded[imagen]|max_size[imagen,2048]|is_image[imagen]|mime_in[imagen,image/jpg,image/jpeg,image/png,image/gif]',
                'errors' => [
                    'uploaded' => 'Debes seleccionar una imagen',
                    'max_size' => 'La imagen no puede superar 2MB',
                    'is_image' => 'El archivo debe ser una imagen',
                    'mime_in' => 'Solo se permiten imágenes JPG, JPEG, PNG o GIF'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $file = $this->request->getFile('imagen');
        $newName = $file->getRandomName();
        
        // Crear directorio si no existe
        $uploadPath = FCPATH . 'uploads/carrusel';
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0777, true);
        }

        if ($file->move($uploadPath, $newName)) {
            $data = [
                'tipo_rol' => $this->request->getPost('tipo_rol'),
                'titulo' => $this->request->getPost('titulo'),
                'descripcion' => $this->request->getPost('descripcion'),
                'imagen' => 'uploads/carrusel/' . $newName,
                'activo' => $this->request->getPost('activo') ? 1 : 0,
                'orden' => $this->request->getPost('orden')
            ];

            if ($this->carruselModel->insert($data)) {
                $session->setFlashdata('success', 'Slide creado correctamente');
            } else {
                $session->setFlashdata('error', 'Error al crear el slide');
            }
        } else {
            $session->setFlashdata('error', 'Error al subir la imagen');
        }

        return redirect()->to(base_url('index.php/admin/carrusel'));
    }

    /**
     * Muestra el formulario para editar un slide existente.
     *
     * @param int $id ID del slide a editar.
     * @throws \CodeIgniter\Exceptions\PageNotFoundException Si el slide no existe.
     * @return string|\CodeIgniter\HTTP\RedirectResponse
     */
    public function edit($id)
    {
        $session = session();
        if (!$session->get('isLoggedIn') || $session->get('usuario_rol') !== 'ADMIN') {
            return redirect()->to(base_url('index.php/login?rol=ADMIN'));
        }

        $data['slide'] = $this->carruselModel->find($id);
        
        if (!$data['slide']) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Slide no encontrado');
        }

        return view('admin/carrusel/edit', $data);
    }

    /**
     * Actualiza la información de un slide existente.
     *
     * Valida los campos, permite cambiar la imagen y actualiza los datos.
     *
     * @param int $id ID del slide a actualizar.
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function update($id)
    {
        $session = session();
        if (!$session->get('isLoggedIn') || $session->get('usuario_rol') !== 'ADMIN') {
            return redirect()->to(base_url('index.php/login?rol=ADMIN'));
        }

        $rules = [
            'tipo_rol' => 'required|in_list[ESTUDIANTE,DOCENTE,ADMIN]',
            'titulo' => 'required|max_length[100]',
            'descripcion' => 'permit_empty|max_length[500]',
            'orden' => 'required|integer'
        ];

        // Si se sube una nueva imagen, validarla
        $file = $this->request->getFile('imagen');
        if ($file && $file->isValid()) {
            $rules['imagen'] = [
                'rules' => 'max_size[imagen,2048]|is_image[imagen]|mime_in[imagen,image/jpg,image/jpeg,image/png,image/gif]',
                'errors' => [
                    'max_size' => 'La imagen no puede superar 2MB',
                    'is_image' => 'El archivo debe ser una imagen',
                    'mime_in' => 'Solo se permiten imágenes JPG, JPEG, PNG o GIF'
                ]
            ];
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'tipo_rol' => $this->request->getPost('tipo_rol'),
            'titulo' => $this->request->getPost('titulo'),
            'descripcion' => $this->request->getPost('descripcion'),
            'activo' => $this->request->getPost('activo') ? 1 : 0,
            'orden' => $this->request->getPost('orden')
        ];

        // Si se sube una nueva imagen
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $uploadPath = FCPATH . 'uploads/carrusel';
            
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }

            if ($file->move($uploadPath, $newName)) {
                // Eliminar imagen anterior
                $slideActual = $this->carruselModel->find($id);
                if ($slideActual && file_exists(FCPATH . $slideActual['imagen'])) {
                    unlink(FCPATH . $slideActual['imagen']);
                }
                
                $data['imagen'] = 'uploads/carrusel/' . $newName;
            }
        }

        if ($this->carruselModel->update($id, $data)) {
            $session->setFlashdata('success', 'Slide actualizado correctamente');
        } else {
            $session->setFlashdata('error', 'Error al actualizar el slide');
        }

        return redirect()->to(base_url('index.php/admin/carrusel'));
    }

    /**
     * Elimina un slide del carrusel y su imagen asociada del servidor.
     *
     * @param int $id ID del slide a eliminar.
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function delete($id)
    {
        $session = session();
        if (!$session->get('isLoggedIn') || $session->get('usuario_rol') !== 'ADMIN') {
            return redirect()->to(base_url('index.php/login?rol=ADMIN'));
        }

        $slide = $this->carruselModel->find($id);
        
        if ($slide) {
            // Eliminar imagen del servidor
            if (file_exists(FCPATH . $slide['imagen'])) {
                unlink(FCPATH . $slide['imagen']);
            }

            if ($this->carruselModel->delete($id)) {
                $session->setFlashdata('success', 'Slide eliminado correctamente');
            } else {
                $session->setFlashdata('error', 'Error al eliminar el slide');
            }
        } else {
            $session->setFlashdata('error', 'Slide no encontrado');
        }

        return redirect()->to(base_url('index.php/admin/carrusel'));
    }

    /**
     * Cambia el estado (activo/inactivo) de un slide.
     *
     * @param int $id ID del slide cuyo estado se cambiará.
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function toggleStatus($id)
    {
        $session = session();
        if (!$session->get('isLoggedIn') || $session->get('usuario_rol') !== 'ADMIN') {
            return redirect()->to(base_url('index.php/login?rol=ADMIN'));
        }

        $slide = $this->carruselModel->find($id);
        
        if ($slide) {
            $nuevoEstado = $slide['activo'] == 1 ? 0 : 1;
            $this->carruselModel->update($id, ['activo' => $nuevoEstado]);
            $session->setFlashdata('success', 'Estado actualizado correctamente');
        }

        return redirect()->to(base_url('index.php/admin/carrusel'));
    }
}
