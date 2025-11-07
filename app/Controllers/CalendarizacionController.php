<?php

namespace App\Controllers;

use App\Models\CalendarizacionModel;
use CodeIgniter\Controller;

class CalendarizacionController extends Controller
{
    protected $calendarizacionModel;

    public function __construct()
    {
        $this->calendarizacionModel = new CalendarizacionModel();
    }

    /**
     * Verifica que el usuario sea ADMIN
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
     * Lista todas las calendarizaciones
     */
    public function index()
    {
        $verificacion = $this->verificarAdmin();
        if ($verificacion) return $verificacion;

        $data['calendarizaciones'] = $this->calendarizacionModel->getAllCalendarizaciones();
        return view('admin/calendarizaciones/index', $data);
    }

    /**
     * Formulario para crear nueva calendarización
     */
    public function create()
    {
        $verificacion = $this->verificarAdmin();
        if ($verificacion) return $verificacion;

        return view('admin/calendarizaciones/create');
    }

    /**
     * Guarda una nueva calendarización
     */
    public function store()
    {
        $verificacion = $this->verificarAdmin();
        if ($verificacion) return $verificacion;

        $rules = [
            'nombre' => 'required|max_length[100]',
            'fechainicio' => 'required|valid_date',
            'fechafin' => 'required|valid_date',
            'horainicio' => 'required',
            'horafin' => 'required',
            'dias_semana' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Procesar días de la semana (puede ser array o string)
        $diasSemana = $this->request->getPost('dias_semana');
        if (is_array($diasSemana)) {
            $diasSemana = implode(',', $diasSemana);
        }

        $data = [
            'nombre' => $this->request->getPost('nombre'),
            'fechainicio' => $this->request->getPost('fechainicio'),
            'fechafin' => $this->request->getPost('fechafin'),
            'horainicio' => $this->request->getPost('horainicio'),
            'horafin' => $this->request->getPost('horafin'),
            'dias_semana' => $diasSemana,
            'tolerancia_minutos' => $this->request->getPost('tolerancia_minutos') ?? 15
        ];

        if ($this->calendarizacionModel->insert($data)) {
            session()->setFlashdata('success', 'Calendarización creada correctamente');
        } else {
            session()->setFlashdata('error', 'Error al crear la calendarización');
        }

        return redirect()->to(base_url('index.php/admin/calendarizaciones'));
    }

    /**
     * Formulario para editar calendarización
     */
    public function edit($id)
    {
        $verificacion = $this->verificarAdmin();
        if ($verificacion) return $verificacion;

        $data['calendarizacion'] = $this->calendarizacionModel->find($id);
        
        if (!$data['calendarizacion']) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Calendarización no encontrada');
        }

        return view('admin/calendarizaciones/edit', $data);
    }

    /**
     * Actualiza una calendarización
     */
    public function update($id)
    {
        $verificacion = $this->verificarAdmin();
        if ($verificacion) return $verificacion;

        $rules = [
            'nombre' => 'required|max_length[100]',
            'fechainicio' => 'required|valid_date',
            'fechafin' => 'required|valid_date',
            'horainicio' => 'required',
            'horafin' => 'required',
            'dias_semana' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Procesar días de la semana (puede ser array o string)
        $diasSemana = $this->request->getPost('dias_semana');
        if (is_array($diasSemana)) {
            $diasSemana = implode(',', $diasSemana);
        }

        $data = [
            'nombre' => $this->request->getPost('nombre'),
            'fechainicio' => $this->request->getPost('fechainicio'),
            'fechafin' => $this->request->getPost('fechafin'),
            'horainicio' => $this->request->getPost('horainicio'),
            'horafin' => $this->request->getPost('horafin'),
            'dias_semana' => $diasSemana,
            'tolerancia_minutos' => $this->request->getPost('tolerancia_minutos') ?? 15
        ];

        if ($this->calendarizacionModel->update($id, $data)) {
            session()->setFlashdata('success', 'Calendarización actualizada correctamente');
        } else {
            session()->setFlashdata('error', 'Error al actualizar la calendarización');
        }

        return redirect()->to(base_url('index.php/admin/calendarizaciones'));
    }

    /**
     * Elimina una calendarización
     */
    public function delete($id)
    {
        $verificacion = $this->verificarAdmin();
        if ($verificacion) return $verificacion;

        // Verificar si está siendo usada por grupos
        if ($this->calendarizacionModel->isUsedByGroups($id)) {
            session()->setFlashdata('error', 'No se puede eliminar. Esta calendarización está siendo usada por grupos.');
            return redirect()->to(base_url('index.php/admin/calendarizaciones'));
        }

        $calendarizacion = $this->calendarizacionModel->find($id);
        
        if ($calendarizacion) {
            if ($this->calendarizacionModel->delete($id)) {
                session()->setFlashdata('success', 'Calendarización eliminada correctamente');
            } else {
                session()->setFlashdata('error', 'Error al eliminar la calendarización');
            }
        } else {
            session()->setFlashdata('error', 'Calendarización no encontrada');
        }

        return redirect()->to(base_url('index.php/admin/calendarizaciones'));
    }
}
