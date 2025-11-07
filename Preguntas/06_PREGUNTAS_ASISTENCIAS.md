# Preguntas del Módulo de Asistencias

## **Pregunta 1: ¿Por qué este código crea dos registros?**

```php
// Registro 1
$this->db->table('asistencias')->insert([
    'idestudiante' => 5,
    'fecha' => '2025-11-07',
    'tipo_registro' => 'ENTRADA',
    'hora_entrada' => '07:30:00',
    'estado' => 'PRESENTE'
]);

// Registro 2
$this->db->table('asistencias')->insert([
    'idestudiante' => 5,
    'fecha' => '2025-11-07',
    'tipo_registro' => 'SALIDA',
    'hora_salida' => '13:30:00'
]);
```

<details>
<summary>💡 Ver Respuesta</summary>

Porque entrada y salida son **registros separados**. Permite:
- Registrar entrada a las 7:30 AM
- Registrar salida a las 1:30 PM (o anticipada)
- Diferentes estados para cada uno

</details>

---

## **Pregunta 2: ¿Cómo determina si es TARDANZA?**

```php
$horaTolerada = $this->calcularHoraTolerada(
    $calendarizacion['horainicio'],
    $calendarizacion['tolerancia_minutos']
);

if ($horaEntrada > $horaTolerada) {
    $estado = 'TARDANZA';
}
```

<details>
<summary>💡 Ver Respuesta</summary>

Compara hora de entrada con: `horainicio + tolerancia`

Ejemplo:
- Hora inicio: 07:30
- Tolerancia: 15 min
- Hora tolerada: 07:45
- Llega 07:50 → TARDANZA

</details>

---

## **Pregunta 3: ¿Qué previene esta restricción?**

```sql
UNIQUE KEY uk_asistencia_diaria_tipo (idestudiante, idgrupo, fecha, tipo_registro)
```

<details>
<summary>💡 Ver Respuesta</summary>

Previene **duplicar entrada o salida** del mismo día:
- ✅ Estudiante 5, Grupo 10, 2025-11-07, ENTRADA
- ❌ Estudiante 5, Grupo 10, 2025-11-07, ENTRADA (duplicado)
- ✅ Estudiante 5, Grupo 10, 2025-11-07, SALIDA (diferente tipo)

</details>

---

## **Pregunta 4: ¿Qué hace este LEFT JOIN?**

```php
->join('asistencias a', "a.idestudiante = e.idestudiante 
                         AND a.fecha = '$fecha'", 'left')
```

<details>
<summary>💡 Ver Respuesta</summary>

Trae **todos los estudiantes**, tengan o no asistencia registrada. Necesario para:
- Mostrar lista completa del grupo
- Permitir registrar a los que faltan
- Mostrar estado de los que ya tienen

</details>

---

## **Pregunta 5: Estados de asistencia**

```php
estado ENUM('PRESENTE', 'TARDANZA', 'AUSENTE', 'JUSTIFICADO')
```

<details>
<summary>💡 Ver Respuesta</summary>

- **PRESENTE**: Asistió a tiempo
- **TARDANZA**: Llegó después de la tolerancia
- **AUSENTE**: No asistió
- **JUSTIFICADO**: Falta con justificación

</details>

**Total**: 5 preguntas  
**Nivel**: ⭐⭐⭐ Avanzado
