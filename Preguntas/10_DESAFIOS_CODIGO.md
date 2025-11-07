# Desafíos de Código - Problemas Complejos

## 🚨 Desafío 1: Bug en Registro de Asistencias

**Código con bug**:
```php
public function guardar()
{
    $estudiantes = $this->request->getPost('estudiantes');
    $estados = $this->request->getPost('estados');
    
    foreach ($estudiantes as $id) {
        $this->db->table('asistencias')->insert([
            'idestudiante' => $id,
            'fecha' => date('Y-m-d'),
            'estado' => $estados[$id]
        ]);
    }
    
    return redirect()->to('/admin/asistencias')->with('success', 'Guardado');
}
```

**Problema**: ¿Qué pasa si un estudiante ya tiene asistencia registrada?

<details>
<summary>💡 Ver Solución</summary>

**Bug**: Genera error por UNIQUE constraint (duplica registro).

**Solución**: Verificar si existe y actualizar, o usar `UPSERT`:

```php
foreach ($estudiantes as $id) {
    $existe = $this->db->table('asistencias')
                       ->where('idestudiante', $id)
                       ->where('fecha', date('Y-m-d'))
                       ->get()->getRowArray();
    
    if ($existe) {
        // Actualizar
        $this->db->table('asistencias')
                 ->where('idasistencia', $existe['idasistencia'])
                 ->update(['estado' => $estados[$id]]);
    } else {
        // Insertar
        $this->db->table('asistencias')->insert([...]);
    }
}
```

</details>

---

## 🚨 Desafío 2: SQL Injection Vulnerable

```php
public function buscar()
{
    $dni = $this->request->getGet('dni');
    
    $query = $this->db->query("SELECT * FROM estudiantes WHERE dni = '$dni'");
    
    return $query->getResultArray();
}
```

**Problema**: Vulnerable a SQL Injection

<details>
<summary>💡 Ver Solución</summary>

**Ataque posible**:
```
GET /buscar?dni=12345' OR '1'='1
Genera: SELECT * FROM estudiantes WHERE dni = '12345' OR '1'='1'
Retorna todos los estudiantes
```

**Solución 1 - Query Builder**:
```php
$query = $this->db->table('estudiantes')
                  ->where('dni', $dni)
                  ->get();
```

**Solución 2 - Prepared Statements**:
```php
$query = $this->db->query("SELECT * FROM estudiantes WHERE dni = ?", [$dni]);
```

</details>

---

## 🚨 Desafío 3: Problema de N+1 Queries

```php
public function index()
{
    $grupos = $this->grupoModel->findAll();
    
    foreach ($grupos as &$grupo) {
        // N queries adicionales
        $grupo['total_estudiantes'] = $this->contarEstudiantes($grupo['idgrupo']);
        $grupo['tutor'] = $this->obtenerTutor($grupo['idusuario_tutor']);
    }
    
    return view('admin/grupos/index', ['grupos' => $grupos]);
}
```

**Problema**: Si hay 20 grupos, ejecuta 41 queries (1 + 20 + 20)

<details>
<summary>💡 Ver Solución</summary>

**Optimización - Una sola query con JOINs**:
```php
public function index()
{
    $query = $this->db->table('grupos g')
                      ->select('g.*, 
                               u.nombres as tutor_nombres,
                               u.apellidos as tutor_apellidos,
                               COUNT(m.idmatricula) as total_estudiantes')
                      ->join('usuarios u', 'u.id = g.idusuario_tutor', 'left')
                      ->join('matriculas m', 'm.idgrupo = g.idgrupo AND m.estado = "ACTIVO"', 'left')
                      ->groupBy('g.idgrupo')
                      ->get();
    
    return view('admin/grupos/index', ['grupos' => $query->getResultArray()]);
}
```

Resultado: **1 sola query** en lugar de 41

</details>

---

## 🚨 Desafío 4: Race Condition en Matrículas

```php
public function matricular($idestudiante, $idgrupo)
{
    // 1. Verificar cupo
    $matriculados = $this->contarMatriculados($idgrupo);
    $grupo = $this->grupoModel->find($idgrupo);
    
    if ($matriculados < $grupo['capacidad']) {
        // 2. Matricular
        $this->db->table('matriculas')->insert([
            'idestudiante' => $idestudiante,
            'idgrupo' => $idgrupo
        ]);
    }
}
```

**Problema**: Dos peticiones simultáneas pueden sobre-matricular

<details>
<summary>💡 Ver Solución</summary>

**Escenario**:
- Grupo capacidad: 30, Matriculados: 29
- Usuario A verifica: 29 < 30 ✅
- Usuario B verifica: 29 < 30 ✅ (simultáneo)
- Usuario A inserta → Total: 30
- Usuario B inserta → Total: 31 ❌ (excede)

**Solución - Transacción con bloqueo**:
```php
public function matricular($idestudiante, $idgrupo)
{
    $this->db->transStart();
    
    // Bloquear fila del grupo para evitar lecturas concurrentes
    $grupo = $this->db->query(
        "SELECT * FROM grupos WHERE idgrupo = ? FOR UPDATE",
        [$idgrupo]
    )->getRowArray();
    
    $matriculados = $this->contarMatriculados($idgrupo);
    
    if ($matriculados >= $grupo['capacidad']) {
        $this->db->transRollback();
        return false;
    }
    
    $this->db->table('matriculas')->insert([...]);
    
    $this->db->transComplete();
    return $this->db->transStatus();
}
```

</details>

---

## 🚨 Desafío 5: Memory Leak en Reporte

```php
public function reporteCompleto()
{
    // Obtiene TODOS los registros (puede ser 1 millón)
    $asistencias = $this->db->table('asistencias')->get()->getResultArray();
    
    $html = '<table>';
    foreach ($asistencias as $asistencia) {
        $html .= '<tr><td>' . $asistencia['fecha'] . '</td></tr>';
    }
    $html .= '</table>';
    
    return $html;
}
```

**Problema**: Consume toda la memoria con grandes volúmenes

<details>
<summary>💡 Ver Solución</summary>

**Solución 1 - Paginación**:
```php
public function reporte()
{
    $page = $this->request->getGet('page') ?? 1;
    $perPage = 100;
    
    $asistencias = $this->db->table('asistencias')
                            ->limit($perPage, ($page - 1) * $perPage)
                            ->get()
                            ->getResultArray();
    
    return view('reporte', ['asistencias' => $asistencias, 'page' => $page]);
}
```

**Solución 2 - Streaming (grandes volúmenes)**:
```php
public function exportar()
{
    $query = $this->db->table('asistencias')->get();
    
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="reporte.csv"');
    
    $output = fopen('php://output', 'w');
    fputcsv($output, ['Fecha', 'Estudiante', 'Estado']);
    
    foreach ($query->getResult() as $row) {
        fputcsv($output, [$row->fecha, $row->idestudiante, $row->estado]);
    }
    
    fclose($output);
    exit;
}
```

</details>

---

## 🎯 Desafío Bonus: Optimizar esta consulta

```php
SELECT e.*, u.*, g.*, m.*, a.*
FROM estudiantes e
LEFT JOIN usuarios u ON u.id = e.idusuario
LEFT JOIN matriculas m ON m.idestudiante = e.idestudiante
LEFT JOIN grupos g ON g.idgrupo = m.idgrupo
LEFT JOIN asistencias a ON a.idestudiante = e.idestudiante
WHERE e.activo = 1;
```

**Problemas**: Múltiples, identifícalos y propón solución.

<details>
<summary>💡 Ver Solución</summary>

**Problemas**:
1. `SELECT *` trae campos innecesarios (desperdicio)
2. JOIN con `asistencias` puede multiplicar filas (1 estudiante → 100 asistencias)
3. Sin LIMIT puede traer millones de registros
4. Falta índices en campos del WHERE/JOIN

**Solución**:
```php
SELECT 
    e.idestudiante,
    e.dni,
    u.nombres,
    u.apellidos,
    g.nivel,
    g.grado,
    g.seccion
FROM estudiantes e
INNER JOIN usuarios u ON u.id = e.idusuario
INNER JOIN matriculas m ON m.idestudiante = e.idestudiante
INNER JOIN grupos g ON g.idgrupo = m.idgrupo
WHERE e.activo = 1 
  AND m.estado = 'ACTIVO'
ORDER BY u.apellidos
LIMIT 100;
```

Mejoras:
- ✅ Solo campos necesarios
- ✅ INNER JOIN (elimina estudiantes sin grupo)
- ✅ Sin asistencias (separar consulta)
- ✅ LIMIT para controlar volumen
- ✅ Filtro en matrícula activa

</details>

---

**Total**: 6 desafíos  
**Nivel**: ⭐⭐⭐⭐ Experto
