# Preguntas de Controladores

## **Pregunta 1: ¿Qué hace este método del AsistenciasController?**

```php
public function registrar($idgrupo)
{
    $fecha = $this->request->getGet('fecha') ?? date('Y-m-d');
    
    $query = $this->db->table('matriculas m')
                      ->select('e.idestudiante, e.dni, u.nombres, u.apellidos,
                               a.idasistencia, a.estado, a.hora_entrada')
                      ->join('estudiantes e', 'e.idestudiante = m.idestudiante')
                      ->join('usuarios u', 'u.id = e.idusuario')
                      ->join('asistencias a', "a.idestudiante = e.idestudiante 
                                               AND a.idgrupo = m.idgrupo 
                                               AND a.fecha = '$fecha'", 'left')
                      ->where('m.idgrupo', $idgrupo)
                      ->where('m.estado', 'ACTIVO')
                      ->get();
    
    return view('admin/asistencias/registrar', ['estudiantes' => $query->getResultArray()]);
}
```

<details>
<summary>💡 Ver Respuesta</summary>

- Muestra formulario para registrar asistencias de un grupo
- Obtiene estudiantes del grupo con LEFT JOIN (incluye los que no tienen asistencia)
- Si ya tienen asistencia de la fecha, muestra su estado actual
- Permite registrar o actualizar asistencias

</details>

---

## **Pregunta 2: ¿Por qué usa transacción en este código?**

```php
public function guardar()
{
    $this->db->transStart();
    
    $this->usuarioModel->insert($usuarioData);
    $idusuario = $this->usuarioModel->getInsertID();
    
    $this->db->table('estudiantes')->insert([
        'idusuario' => $idusuario,
        'dni' => $dni
    ]);
    
    $this->db->transComplete();
}
```

<details>
<summary>💡 Ver Respuesta</summary>

Porque crea **dos registros relacionados** (usuario + estudiante). Si el segundo falla, el primero se revierte automáticamente. Asegura integridad: no queda usuario sin estudiante.

</details>

---

## **Pregunta 3: Diferencia entre estos dos métodos**

```php
// Método A
public function index() {
    return view('admin/estudiantes/index');
}

// Método B  
public function index() {
    $data['estudiantes'] = $this->model->findAll();
    return view('admin/estudiantes/index', $data);
}
```

<details>
<summary>💡 Ver Respuesta</summary>

- **Método A**: Solo muestra la vista vacía
- **Método B**: Obtiene datos del modelo y los pasa a la vista

El B es correcto para mostrar listados.

</details>

---

## **Pregunta 4: ¿Qué hace `redirect()->back()->with()`?**

```php
return redirect()->back()->with('error', 'DNI duplicado');
```

<details>
<summary>💡 Ver Respuesta</summary>

- `redirect()`: Redirige a otra página
- `back()`: Vuelve a la página anterior
- `with('error', 'mensaje')`: Pasa mensaje flash de sesión

En la vista anterior se muestra el mensaje una vez.

</details>

---

## **Pregunta 5: Explica este código de MatriculasController**

```php
if (!$this->grupoModel->tieneCupo($idgrupo)) {
    return redirect()->back()->with('error', 'Sin cupo');
}
```

<details>
<summary>💡 Ver Respuesta</summary>

Valida que el grupo tenga cupo disponible antes de matricular. Si está lleno, redirige con mensaje de error. Previene sobre-matrícula.

</details>

**Total**: 5 preguntas  
**Nivel**: ⭐⭐ Intermedio
