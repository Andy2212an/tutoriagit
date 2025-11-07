# Gestión de Matrículas

## 📋 Visión General

El módulo de **Matrículas** gestiona la inscripción de estudiantes en grupos educativos. Permite:
- Matricular estudiantes en grupos específicos
- Importación masiva desde Excel
- Gestionar estados de matrícula (Activo, Retirado, Trasladado)
- Control de cupos por grupo
- Historial de matrículas

## 🎯 Objetivos

- Automatizar el proceso de matrícula
- Prevenir sobre-matrícula (exceder capacidad)
- Evitar matrículas duplicadas
- Facilitar matrícula masiva
- Llevar historial completo

## 📊 Estructura de la Tabla

```sql
CREATE TABLE matriculas (
    idmatricula INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    idestudiante INT(11) UNSIGNED NOT NULL,
    idgrupo INT(11) UNSIGNED NOT NULL,
    fecha_matricula DATE NOT NULL,
    estado ENUM('ACTIVO', 'RETIRADO', 'TRASLADADO') DEFAULT 'ACTIVO',
    observaciones TEXT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NULL,
    
    FOREIGN KEY (idestudiante) REFERENCES estudiantes(idestudiante) ON DELETE CASCADE,
    FOREIGN KEY (idgrupo) REFERENCES grupos(idgrupo) ON DELETE CASCADE,
    UNIQUE KEY uk_estudiante_grupo (idestudiante, idgrupo)
);
```

### **Campos:**
- `idestudiante`: Estudiante a matricular
- `idgrupo`: Grupo en el que se matricula
- `fecha_matricula`: Fecha de la matrícula
- `estado`: Estado actual
  - `ACTIVO`: Estudiante matriculado activo
  - `RETIRADO`: Estudiante se retiró del grupo
  - `TRASLADADO`: Estudiante trasladado a otro grupo
- `observaciones`: Notas adicionales

**Restricción única**: Un estudiante no puede matricularse dos veces en el mismo grupo.

---

## 📁 Archivos Principales

### Controlador
- `app/Controllers/Admin/MatriculasController.php`

### Vistas
- `app/Views/admin/matriculas/index.php`
- `app/Views/admin/matriculas/crear.php`
- `app/Views/admin/matriculas/masiva.php`

---

## 🔄 Flujos de Matrícula

### **Flujo 1: Matrícula Individual**

```
1. Admin selecciona estudiante
   ↓
2. Admin selecciona grupo
   ↓
3. Sistema verifica:
   - ¿Estudiante ya matriculado en este grupo?
   - ¿Grupo tiene cupo disponible?
   - ¿Estudiante está activo?
   ↓
4. Si todo es válido → Crear matrícula
   ↓
5. Actualizar contador de estudiantes del grupo
   ↓
6. Notificar éxito
```

### **Flujo 2: Matrícula Masiva (Excel)**

```
1. Admin sube archivo Excel
   ↓
2. Sistema lee archivo
   ↓
3. Para cada fila:
   - Buscar estudiante por DNI
   - Buscar grupo por nivel/grado/sección
   - Validar cupo disponible
   - Validar duplicados
   ↓
4. Generar reporte de:
   - ✅ Matrículas exitosas
   - ❌ Errores (estudiante no existe, sin cupo, etc.)
   ↓
5. Insertar matrículas válidas
   ↓
6. Mostrar resumen
```

---

## 📝 Código del Controlador

### **MatriculasController.php**

```php
<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\GrupoModel;
use PhpOffice\PhpSpreadsheet\IOFactory;

class MatriculasController extends BaseController
{
    protected $db;
    protected $grupoModel;
    
    public function __construct()
    {
        $this->db = \Config\Database::connect();
        $this->grupoModel = new GrupoModel();
    }
    
    /**
     * Listar todas las matrículas
     */
    public function index()
    {
        // Obtener matrículas con información completa
        $query = $this->db->table('matriculas m')
                          ->select('m.*, 
                                   e.dni, e.codigo_qr,
                                   u.nombres, u.apellidos,
                                   g.nivel, g.grado, g.seccion, g.alectivo')
                          ->join('estudiantes e', 'e.idestudiante = m.idestudiante')
                          ->join('usuarios u', 'u.id = e.idusuario')
                          ->join('grupos g', 'g.idgrupo = m.idgrupo')
                          ->orderBy('m.fecha_matricula', 'DESC')
                          ->get();
        
        $data['matriculas'] = $query->getResultArray();
        
        return view('admin/matriculas/index', $data);
    }
    
    /**
     * Mostrar formulario de matrícula individual
     */
    public function crear()
    {
        // Obtener estudiantes activos sin grupo activo
        $estudiantesDisponibles = $this->obtenerEstudiantesDisponibles();
        
        // Obtener grupos activos
        $grupos = $this->grupoModel->where('activo', 1)->findAll();
        
        $data = [
            'estudiantes' => $estudiantesDisponibles,
            'grupos'      => $grupos
        ];
        
        return view('admin/matriculas/crear', $data);
    }
    
    /**
     * Guardar matrícula individual
     */
    public function guardar()
    {
        $idestudiante = $this->request->getPost('idestudiante');
        $idgrupo = $this->request->getPost('idgrupo');
        
        // Validar que el grupo tenga cupo
        if (!$this->grupoModel->tieneCupo($idgrupo)) {
            return redirect()->back()->with('error', 'El grupo no tiene cupo disponible');
        }
        
        // Verificar si ya existe matrícula activa
        $matriculaExiste = $this->db->table('matriculas')
                                    ->where('idestudiante', $idestudiante)
                                    ->where('idgrupo', $idgrupo)
                                    ->where('estado', 'ACTIVO')
                                    ->get()
                                    ->getRowArray();
        
        if ($matriculaExiste) {
            return redirect()->back()->with('error', 'El estudiante ya está matriculado en este grupo');
        }
        
        // Insertar matrícula
        $matriculaData = [
            'idestudiante'   => $idestudiante,
            'idgrupo'        => $idgrupo,
            'fecha_matricula'=> date('Y-m-d'),
            'estado'         => 'ACTIVO',
            'observaciones'  => $this->request->getPost('observaciones')
        ];
        
        $this->db->table('matriculas')->insert($matriculaData);
        
        return redirect()->to('/admin/matriculas')->with('success', 'Matrícula registrada correctamente');
    }
    
    /**
     * Mostrar formulario de matrícula masiva
     */
    public function masiva()
    {
        return view('admin/matriculas/masiva');
    }
    
    /**
     * Procesar matrícula masiva desde Excel
     */
    public function procesarMasiva()
    {
        $archivo = $this->request->getFile('archivo_excel');
        
        if (!$archivo->isValid()) {
            return redirect()->back()->with('error', 'Archivo no válido');
        }
        
        // Validar extensión
        $extension = $archivo->getClientExtension();
        if (!in_array($extension, ['xlsx', 'xls'])) {
            return redirect()->back()->with('error', 'Solo se permiten archivos Excel (.xlsx, .xls)');
        }
        
        // Mover archivo temporal
        $rutaTemporal = WRITEPATH . 'uploads/' . $archivo->getRandomName();
        $archivo->move(WRITEPATH . 'uploads/', $archivo->getRandomName());
        
        try {
            // Leer archivo Excel
            $spreadsheet = IOFactory::load($rutaTemporal);
            $hoja = $spreadsheet->getActiveSheet();
            
            $resultados = [
                'exitosos' => [],
                'errores'  => []
            ];
            
            $this->db->transStart();
            
            // Procesar desde la fila 2 (fila 1 son encabezados)
            foreach ($hoja->getRowIterator(2) as $fila) {
                $celdas = $fila->getCellIterator();
                $celdas->setIterateOnlyExistingCells(false);
                
                $datos = [];
                foreach ($celdas as $celda) {
                    $datos[] = $celda->getValue();
                }
                
                // Formato esperado: DNI | Nivel | Grado | Sección | Año Lectivo
                $dni = $datos[0] ?? null;
                $nivel = strtoupper($datos[1] ?? '');
                $grado = $datos[2] ?? null;
                $seccion = strtoupper($datos[3] ?? '');
                $alectivo = $datos[4] ?? date('Y');
                
                if (empty($dni)) continue; // Saltar filas vacías
                
                // Buscar estudiante por DNI
                $estudiante = $this->db->table('estudiantes')
                                       ->where('dni', $dni)
                                       ->where('activo', 1)
                                       ->get()
                                       ->getRowArray();
                
                if (!$estudiante) {
                    $resultados['errores'][] = [
                        'dni'   => $dni,
                        'error' => 'Estudiante no encontrado o inactivo'
                    ];
                    continue;
                }
                
                // Buscar grupo
                $grupo = $this->db->table('grupos')
                                  ->where('nivel', $nivel)
                                  ->where('grado', $grado)
                                  ->where('seccion', $seccion)
                                  ->where('alectivo', $alectivo)
                                  ->where('activo', 1)
                                  ->get()
                                  ->getRowArray();
                
                if (!$grupo) {
                    $resultados['errores'][] = [
                        'dni'   => $dni,
                        'error' => "Grupo {$nivel} {$grado}{$seccion} no encontrado"
                    ];
                    continue;
                }
                
                // Verificar cupo
                if (!$this->grupoModel->tieneCupo($grupo['idgrupo'])) {
                    $resultados['errores'][] = [
                        'dni'   => $dni,
                        'error' => 'Grupo sin cupo disponible'
                    ];
                    continue;
                }
                
                // Verificar matrícula duplicada
                $existe = $this->db->table('matriculas')
                                   ->where('idestudiante', $estudiante['idestudiante'])
                                   ->where('idgrupo', $grupo['idgrupo'])
                                   ->where('estado', 'ACTIVO')
                                   ->get()
                                   ->getRowArray();
                
                if ($existe) {
                    $resultados['errores'][] = [
                        'dni'   => $dni,
                        'error' => 'Ya está matriculado en este grupo'
                    ];
                    continue;
                }
                
                // Insertar matrícula
                $matriculaData = [
                    'idestudiante'   => $estudiante['idestudiante'],
                    'idgrupo'        => $grupo['idgrupo'],
                    'fecha_matricula'=> date('Y-m-d'),
                    'estado'         => 'ACTIVO'
                ];
                
                $this->db->table('matriculas')->insert($matriculaData);
                
                $resultados['exitosos'][] = [
                    'dni'   => $dni,
                    'grupo' => "{$nivel} {$grado}{$seccion}"
                ];
            }
            
            $this->db->transComplete();
            
            // Eliminar archivo temporal
            @unlink($rutaTemporal);
            
            if ($this->db->transStatus() === false) {
                return redirect()->back()->with('error', 'Error al procesar las matrículas');
            }
            
            // Guardar resultados en sesión
            session()->setFlashdata('resultados_matricula', $resultados);
            
            return redirect()->to('/admin/matriculas/resultado-masiva');
            
        } catch (\Exception $e) {
            @unlink($rutaTemporal);
            return redirect()->back()->with('error', 'Error al leer archivo: ' . $e->getMessage());
        }
    }
    
    /**
     * Mostrar resultados de matrícula masiva
     */
    public function resultadoMasiva()
    {
        $data['resultados'] = session()->getFlashdata('resultados_matricula');
        
        if (!$data['resultados']) {
            return redirect()->to('/admin/matriculas');
        }
        
        return view('admin/matriculas/resultado_masiva', $data);
    }
    
    /**
     * Cambiar estado de matrícula
     */
    public function cambiarEstado($idmatricula)
    {
        $nuevoEstado = $this->request->getPost('estado');
        $observaciones = $this->request->getPost('observaciones');
        
        $this->db->table('matriculas')
                 ->where('idmatricula', $idmatricula)
                 ->update([
                     'estado'        => $nuevoEstado,
                     'observaciones' => $observaciones
                 ]);
        
        return redirect()->back()->with('success', 'Estado actualizado');
    }
    
    /**
     * Trasladar estudiante a otro grupo
     */
    public function trasladar($idmatricula)
    {
        $nuevoIdGrupo = $this->request->getPost('nuevo_idgrupo');
        
        // Verificar cupo en nuevo grupo
        if (!$this->grupoModel->tieneCupo($nuevoIdGrupo)) {
            return redirect()->back()->with('error', 'El nuevo grupo no tiene cupo');
        }
        
        // Obtener matrícula actual
        $matriculaActual = $this->db->table('matriculas')
                                    ->where('idmatricula', $idmatricula)
                                    ->get()
                                    ->getRowArray();
        
        $this->db->transStart();
        
        // Marcar matrícula actual como TRASLADADO
        $this->db->table('matriculas')
                 ->where('idmatricula', $idmatricula)
                 ->update(['estado' => 'TRASLADADO']);
        
        // Crear nueva matrícula en el nuevo grupo
        $nuevaMatricula = [
            'idestudiante'   => $matriculaActual['idestudiante'],
            'idgrupo'        => $nuevoIdGrupo,
            'fecha_matricula'=> date('Y-m-d'),
            'estado'         => 'ACTIVO',
            'observaciones'  => 'Trasladado desde grupo anterior'
        ];
        
        $this->db->table('matriculas')->insert($nuevaMatricula);
        
        $this->db->transComplete();
        
        if ($this->db->transStatus() === false) {
            return redirect()->back()->with('error', 'Error al trasladar');
        }
        
        return redirect()->to('/admin/matriculas')->with('success', 'Estudiante trasladado');
    }
    
    /**
     * Obtener estudiantes disponibles para matrícula
     */
    private function obtenerEstudiantesDisponibles()
    {
        // Estudiantes activos que no tienen matrícula activa o que pueden ser matriculados en otro grupo
        $query = $this->db->table('estudiantes e')
                          ->select('e.idestudiante, e.dni, u.nombres, u.apellidos')
                          ->join('usuarios u', 'u.id = e.idusuario')
                          ->where('e.activo', 1)
                          ->orderBy('u.apellidos, u.nombres')
                          ->get();
        
        return $query->getResultArray();
    }
}
```

---

## 📊 Vista: Resultado Matrícula Masiva

```php
<div class="card">
    <div class="card-header">
        <h3>Resultados de Matrícula Masiva</h3>
    </div>
    
    <div class="card-body">
        <h4 class="text-success">
            ✅ Matrículas Exitosas: <?= count($resultados['exitosos']) ?>
        </h4>
        
        <?php if (!empty($resultados['exitosos'])): ?>
        <table class="table table-success table-sm">
            <thead>
                <tr>
                    <th>DNI</th>
                    <th>Grupo</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($resultados['exitosos'] as $exitoso): ?>
                <tr>
                    <td><?= $exitoso['dni'] ?></td>
                    <td><?= $exitoso['grupo'] ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
        
        <hr>
        
        <h4 class="text-danger">
            ❌ Errores: <?= count($resultados['errores']) ?>
        </h4>
        
        <?php if (!empty($resultados['errores'])): ?>
        <table class="table table-danger table-sm">
            <thead>
                <tr>
                    <th>DNI</th>
                    <th>Error</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($resultados['errores'] as $error): ?>
                <tr>
                    <td><?= $error['dni'] ?></td>
                    <td><?= $error['error'] ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
        
        <a href="<?= base_url('admin/matriculas') ?>" class="btn btn-primary">
            Volver a Matrículas
        </a>
    </div>
</div>
```

---

## 📋 Formato de Excel para Matrícula Masiva

### **Estructura del archivo:**

| DNI      | Nivel      | Grado | Sección | Año Lectivo |
|----------|------------|-------|---------|-------------|
| 12345678 | PRIMARIA   | 1     | A       | 2025        |
| 87654321 | SECUNDARIA | 3     | B       | 2025        |
| 11223344 | PRIMARIA   | 2     | A       | 2025        |

### **Validaciones:**
- ✅ DNI debe existir en la tabla `estudiantes`
- ✅ Estudiante debe estar activo
- ✅ Grupo debe existir y estar activo
- ✅ Grupo debe tener cupo disponible
- ✅ No duplicar matrícula activa

---

## 🎯 Reglas de Negocio

1. **Cupo máximo**: No exceder capacidad del grupo
2. **Matrícula única**: Un estudiante no puede estar en el mismo grupo dos veces (activo)
3. **Estados válidos**: ACTIVO, RETIRADO, TRASLADADO
4. **Traslado**: Cambia estado anterior a TRASLADADO y crea nueva matrícula ACTIVA
5. **Retiro**: Cambia estado a RETIRADO, no crea nueva matrícula
6. **Historial**: Se mantiene registro de todas las matrículas

---

## 📈 Reportes Relacionados

- Lista de estudiantes por grupo
- Histórico de matrículas por estudiante
- Grupos con cupo disponible
- Estudiantes sin grupo asignado
- Traslados realizados en el período

---

**Siguiente**: [12_IMPORTACION_MASIVA.md](12_IMPORTACION_MASIVA.md) - Importación de datos desde Excel
