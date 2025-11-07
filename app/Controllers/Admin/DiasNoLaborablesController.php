<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\DiaNoLaborableModel;

class DiasNoLaborablesController extends BaseController
{
    protected $diaNoLaborableModel;

    public function __construct()
    {
        $this->diaNoLaborableModel = new DiaNoLaborableModel();
        
        if (!session()->get('logged_in') || session()->get('nivel_acceso') !== 'ADMIN') {
            return redirect()->to(base_url('index.php/login'))->send();
        }
    }

    public function index()
    {
        $mes = $this->request->getGet('mes') ?? date('m');
        $anio = $this->request->getGet('anio') ?? date('Y');
        
        // Obtener días no laborables del mes
        $diasNoLaborables = $this->diaNoLaborableModel->getDiasDelMes($anio, $mes);
        
        // Obtener totales por tipo
        $inicioMes = sprintf('%04d-%02d-01', $anio, $mes);
        $finMes = date('Y-m-t', strtotime($inicioMes));
        $totalesPorTipo = $this->diaNoLaborableModel->contarPorTipo($inicioMes, $finMes);
        
        $data = [
            'title' => 'Días No Laborables',
            'diasNoLaborables' => $diasNoLaborables,
            'totalesPorTipo' => $totalesPorTipo,
            'mes' => $mes,
            'anio' => $anio
        ];

        return view('admin/dias_no_laborables/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Registrar Día No Laborable'
        ];

        return view('admin/dias_no_laborables/create', $data);
    }

    public function store()
    {
        $rules = [
            'fecha' => 'required|valid_date',
            'tipo' => 'required|in_list[FERIADO,VACACIONES,SUSPENSION,OTRO]',
            'descripcion' => 'required|max_length[255]',
            'afecta_a' => 'required|in_list[TODOS,PRIMARIA,SECUNDARIA]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'fecha' => $this->request->getPost('fecha'),
            'tipo' => $this->request->getPost('tipo'),
            'descripcion' => $this->request->getPost('descripcion'),
            'afecta_a' => $this->request->getPost('afecta_a'),
            'activo' => 1
        ];

        if ($this->diaNoLaborableModel->insert($data)) {
            return redirect()->to(base_url('index.php/admin/dias-no-laborables'))
                           ->with('success', 'Día no laborable registrado exitosamente');
        }

        return redirect()->back()->withInput()->with('error', 'Error al registrar el día no laborable');
    }

    public function edit($id)
    {
        $dia = $this->diaNoLaborableModel->find($id);

        if (!$dia) {
            return redirect()->to(base_url('index.php/admin/dias-no-laborables'))
                           ->with('error', 'Día no laborable no encontrado');
        }

        $data = [
            'title' => 'Editar Día No Laborable',
            'dia' => $dia
        ];

        return view('admin/dias_no_laborables/edit', $data);
    }

    public function update($id)
    {
        $dia = $this->diaNoLaborableModel->find($id);

        if (!$dia) {
            return redirect()->to(base_url('index.php/admin/dias-no-laborables'))
                           ->with('error', 'Día no laborable no encontrado');
        }

        $rules = [
            'fecha' => 'required|valid_date',
            'tipo' => 'required|in_list[FERIADO,VACACIONES,SUSPENSION,OTRO]',
            'descripcion' => 'required|max_length[255]',
            'afecta_a' => 'required|in_list[TODOS,PRIMARIA,SECUNDARIA]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'fecha' => $this->request->getPost('fecha'),
            'tipo' => $this->request->getPost('tipo'),
            'descripcion' => $this->request->getPost('descripcion'),
            'afecta_a' => $this->request->getPost('afecta_a'),
            'activo' => $this->request->getPost('activo') ?? 1
        ];

        if ($this->diaNoLaborableModel->update($id, $data)) {
            return redirect()->to(base_url('index.php/admin/dias-no-laborables'))
                           ->with('success', 'Día no laborable actualizado exitosamente');
        }

        return redirect()->back()->withInput()->with('error', 'Error al actualizar el día no laborable');
    }

    public function delete($id)
    {
        $dia = $this->diaNoLaborableModel->find($id);

        if (!$dia) {
            return redirect()->to(base_url('index.php/admin/dias-no-laborables'))
                           ->with('error', 'Día no laborable no encontrado');
        }

        if ($this->diaNoLaborableModel->delete($id)) {
            return redirect()->to(base_url('index.php/admin/dias-no-laborables'))
                           ->with('success', 'Día no laborable eliminado exitosamente');
        }

        return redirect()->back()->with('error', 'Error al eliminar el día no laborable');
    }

    /**
     * Registra múltiples días (rango de fechas)
     */
    public function storeMultiple()
    {
        $rules = [
            'fecha_inicio' => 'required|valid_date',
            'fecha_fin' => 'required|valid_date',
            'tipo' => 'required|in_list[FERIADO,VACACIONES,SUSPENSION,OTRO]',
            'descripcion' => 'required|max_length[255]',
            'afecta_a' => 'required|in_list[TODOS,PRIMARIA,SECUNDARIA]'
        ];

        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'success' => false,
                'errors' => $this->validator->getErrors()
            ]);
        }

        $fechaInicio = $this->request->getPost('fecha_inicio');
        $fechaFin = $this->request->getPost('fecha_fin');
        $tipo = $this->request->getPost('tipo');
        $descripcion = $this->request->getPost('descripcion');
        $afectaA = $this->request->getPost('afecta_a');

        $inicio = new \DateTime($fechaInicio);
        $fin = new \DateTime($fechaFin);
        $intervalo = new \DateInterval('P1D');
        $periodo = new \DatePeriod($inicio, $intervalo, $fin->modify('+1 day'));

        $insertados = 0;
        $duplicados = 0;
        $errores = 0;

        foreach ($periodo as $fecha) {
            $fechaStr = $fecha->format('Y-m-d');
            
            // Verificar si ya existe
            $existe = $this->diaNoLaborableModel
                         ->where('fecha', $fechaStr)
                         ->where('tipo', $tipo)
                         ->first();
            
            if ($existe) {
                $duplicados++;
                continue;
            }

            $data = [
                'fecha' => $fechaStr,
                'tipo' => $tipo,
                'descripcion' => $descripcion,
                'afecta_a' => $afectaA,
                'activo' => 1
            ];

            if ($this->diaNoLaborableModel->insert($data)) {
                $insertados++;
            } else {
                $errores++;
            }
        }

        $message = "✅ Registrados: $insertados días";
        if ($duplicados > 0) {
            $message .= " | ⚠️ Ya existían: $duplicados";
        }
        if ($errores > 0) {
            $message .= " | ❌ Errores: $errores";
        }

        return $this->response->setJSON([
            'success' => true,
            'message' => $message,
            'insertados' => $insertados,
            'duplicados' => $duplicados,
            'errores' => $errores
        ]);
    }
}
