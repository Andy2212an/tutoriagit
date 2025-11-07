<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class ImportarController extends BaseController
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function index()
    {
        $data['title'] = 'Importar Estudiantes desde Excel';
        return view('admin/importar/index', $data);
    }

    public function procesar()
    {
        // Validar que se subió un archivo
        $file = $this->request->getFile('archivo_csv');
        
        if (!$file || !$file->isValid()) {
            session()->setFlashdata('error', 'No se seleccionó ningún archivo o el archivo es inválido');
            return redirect()->back();
        }

        // Validar extensión
        $extension = $file->getExtension();
        if (!in_array($extension, ['csv'])) {
            session()->setFlashdata('error', 'El archivo debe ser CSV. Extensión detectada: ' . $extension);
            return redirect()->back();
        }

        // Mover archivo a carpeta temporal
        $nombreArchivo = $file->getRandomName();
        $file->move(WRITEPATH . 'uploads', $nombreArchivo);
        $rutaArchivo = WRITEPATH . 'uploads/' . $nombreArchivo;

        // Leer archivo CSV
        $handle = fopen($rutaArchivo, 'r');
        
        if (!$handle) {
            session()->setFlashdata('error', 'No se pudo abrir el archivo');
            return redirect()->back();
        }

        // Leer encabezados (usando punto y coma como delimitador para Excel en español)
        $encabezados = fgetcsv($handle, 1000, ';');
        
        if (!$encabezados) {
            fclose($handle);
            session()->setFlashdata('error', 'El archivo está vacío o no tiene encabezados');
            return redirect()->back();
        }

        // Validar encabezados requeridos
        $encabezadosRequeridos = [
            'DNI', 'APELLIDOS', 'NOMBRES', 'GENERO', 'FECHA_NACIMIENTO',
            'NIVEL', 'GRADO', 'SECCION', 'ALECTIVO'
        ];

        foreach ($encabezadosRequeridos as $required) {
            if (!in_array($required, $encabezados)) {
                fclose($handle);
                session()->setFlashdata('error', 'Falta columna requerida: ' . $required);
                return redirect()->back();
            }
        }

        // Procesar filas
        $fila = 1;
        $exitosos = 0;
        $errores = [];

        while (($datos = fgetcsv($handle, 1000, ';')) !== false) {
            $fila++;
            
            // Saltar filas vacías
            if (empty(array_filter($datos))) {
                continue;
            }

            // Ajustar número de columnas para que coincida con encabezados
            $numEncabezados = count($encabezados);
            $numDatos = count($datos);
            
            if ($numDatos < $numEncabezados) {
                // Rellenar con valores vacíos si faltan columnas
                $datos = array_pad($datos, $numEncabezados, '');
            } elseif ($numDatos > $numEncabezados) {
                // Truncar si hay columnas extra
                $datos = array_slice($datos, 0, $numEncabezados);
            }

            // Crear array asociativo
            $registro = array_combine($encabezados, $datos);

            // Procesar registro
            try {
                $this->procesarRegistro($registro, $fila);
                $exitosos++;
            } catch (\Exception $e) {
                $errores[] = "Fila $fila: " . $e->getMessage();
            }
        }

        fclose($handle);
        @unlink($rutaArchivo);

        // Mostrar resultados
        $mensaje = "<strong>Importación completada:</strong><br>";
        $mensaje .= "✅ Estudiantes importados exitosamente: <strong>$exitosos</strong><br>";
        
        if (count($errores) > 0) {
            $mensaje .= "<br>❌ <strong>Errores encontrados (" . count($errores) . "):</strong><br>";
            $mensaje .= "<ul class='mb-0'>";
            foreach ($errores as $error) {
                $mensaje .= "<li>" . esc($error) . "</li>";
            }
            $mensaje .= "</ul>";
            session()->setFlashdata('warning', $mensaje);
        } else {
            session()->setFlashdata('success', $mensaje);
        }

        return redirect()->to(base_url('index.php/admin/matriculas'));
    }

    private function procesarRegistro($registro, $fila)
    {
        // Validar DNI
        $dni = trim($registro['DNI']);
        if (strlen($dni) != 8 || !is_numeric($dni)) {
            throw new \Exception("DNI inválido (debe tener 8 dígitos): $dni");
        }

        // Verificar si la persona ya existe
        $personaExiste = $this->db->table('personas')->where('dni', $dni)->countAllResults();
        
        if ($personaExiste > 0) {
            throw new \Exception("El estudiante con DNI $dni ya está registrado");
        }

        // Validar género
        $genero = strtoupper(trim($registro['GENERO']));
        if (!in_array($genero, ['MASCULINO', 'FEMENINO'])) {
            throw new \Exception("Género inválido: $genero (use MASCULINO o FEMENINO)");
        }

        // Validar nivel
        $nivel = strtoupper(trim($registro['NIVEL']));
        if (!in_array($nivel, ['PRIMARIA', 'SECUNDARIA'])) {
            throw new \Exception("Nivel inválido: $nivel (use PRIMARIA o SECUNDARIA)");
        }

        // Buscar grupo
        $grupo = $this->db->table('grupos')
            ->where('nivel', $nivel)
            ->where('grado', trim($registro['GRADO']))
            ->where('seccion', strtoupper(trim($registro['SECCION'])))
            ->where('alectivo', trim($registro['ALECTIVO']))
            ->where('activo', 1)
            ->get()
            ->getRowArray();

        if (!$grupo) {
            throw new \Exception("Grupo no encontrado: $nivel " . $registro['GRADO'] . " " . $registro['SECCION'] . " - " . $registro['ALECTIVO']);
        }

        // Iniciar transacción
        $this->db->transStart();

        try {
            // 1. CREAR PERSONA
            $dataPersona = [
                'dni' => $dni,
                'tipo_documento' => !empty($registro['TIPO_DOCUMENTO']) ? strtoupper(trim($registro['TIPO_DOCUMENTO'])) : 'DNI',
                'apellidos' => strtoupper(trim($registro['APELLIDOS'])),
                'nombres' => strtoupper(trim($registro['NOMBRES'])),
                'genero' => $genero,
                'fecha_nacimiento' => trim($registro['FECHA_NACIMIENTO']),
                'direccion' => !empty($registro['DIRECCION']) ? trim($registro['DIRECCION']) : null,
                'telefono' => !empty($registro['TELEFONO']) ? trim($registro['TELEFONO']) : null,
                'email' => null,
                'activo' => 1,
                'created_at' => date('Y-m-d H:i:s')
            ];

            $this->db->table('personas')->insert($dataPersona);
            $idpersona = $this->db->insertID();

            // 2. CREAR USUARIO
            $nomusuario = $dni . '@gmail.com';
            
            $dataUsuario = [
                'idpersona' => $idpersona,
                'apellidos' => $dataPersona['apellidos'],
                'nombres' => $dataPersona['nombres'],
                'nomusuario' => $nomusuario,
                'claveacceso' => password_hash('123456', PASSWORD_DEFAULT),
                'nivelacceso' => 'ESTUDIANTE',
                'create_at' => date('Y-m-d H:i:s')
            ];

            $this->db->table('usuarios')->insert($dataUsuario);
            $idusuario = $this->db->insertID();

            // 3. CREAR ESTUDIANTE
            $codigoQR = $dni;

            $dataEstudiante = [
                'idpersona' => $idpersona,
                'idusuario' => $idusuario,
                'codigo_qr' => $codigoQR,
                'activo' => 1,
                'created_at' => date('Y-m-d H:i:s')
            ];

            $this->db->table('estudiantes')->insert($dataEstudiante);
            $idestudiante = $this->db->insertID();

            // 4. CREAR MATRÍCULA (fecha automática)
            $dataMatricula = [
                'idestudiante' => $idestudiante,
                'idgrupo' => $grupo['idgrupo'],
                'fecha_matricula' => date('Y-m-d'),
                'estado' => 'ACTIVO',
                'observaciones' => !empty($registro['OBSERVACIONES']) ? trim($registro['OBSERVACIONES']) : null,
                'created_at' => date('Y-m-d H:i:s')
            ];

            $this->db->table('matriculas')->insert($dataMatricula);

            // 5. PROCESAR APODERADOS
            $this->procesarApoderados($registro, $idestudiante);

            $this->db->transComplete();

            if ($this->db->transStatus() === false) {
                throw new \Exception("Error en la transacción de base de datos");
            }

        } catch (\Exception $e) {
            $this->db->transRollback();
            throw $e;
        }
    }

    private function procesarApoderados($registro, $idestudiante)
    {
        // Procesar hasta 2 apoderados
        for ($i = 1; $i <= 2; $i++) {
            $dniApoderado = !empty($registro["DNI_APODERADO$i"]) ? trim($registro["DNI_APODERADO$i"]) : null;
            
            if (empty($dniApoderado)) {
                continue; // No hay apoderado en esta posición
            }

            // Validar DNI apoderado
            if (strlen($dniApoderado) != 8 || !is_numeric($dniApoderado)) {
                throw new \Exception("DNI de apoderado $i inválido: $dniApoderado");
            }

            // Verificar si el apoderado ya existe (persona + apoderado)
            $apoderadoExistente = $this->db->query("
                SELECT a.idapoderado, a.idpersona, p.dni
                FROM apoderados a
                INNER JOIN personas p ON a.idpersona = p.idpersona
                WHERE p.dni = ?
            ", [$dniApoderado])->getRowArray();

            if ($apoderadoExistente) {
                // Apoderado ya existe, solo vincular
                $idapoderado = $apoderadoExistente['idapoderado'];
                
                // Reactivar apoderado si está inactivo
                $this->db->table('apoderados')
                    ->where('idapoderado', $idapoderado)
                    ->update(['activo' => 1, 'updated_at' => date('Y-m-d H:i:s')]);
                
            } else {
                // Crear nueva persona apoderado
                $dataPersonaApoderado = [
                    'dni' => $dniApoderado,
                    'tipo_documento' => 'DNI',
                    'apellidos' => strtoupper(trim($registro["APELLIDOS_APODERADO$i"])),
                    'nombres' => strtoupper(trim($registro["NOMBRES_APODERADO$i"])),
                    'genero' => 'MASCULINO', // Por defecto, se puede ajustar
                    'telefono' => !empty($registro["TELEFONO_APODERADO$i"]) ? trim($registro["TELEFONO_APODERADO$i"]) : null,
                    'email' => !empty($registro["EMAIL_APODERADO$i"]) ? trim($registro["EMAIL_APODERADO$i"]) : null,
                    'activo' => 1,
                    'created_at' => date('Y-m-d H:i:s')
                ];

                $this->db->table('personas')->insert($dataPersonaApoderado);
                $idpersonaApoderado = $this->db->insertID();

                // Crear apoderado
                $relacion = !empty($registro["RELACION_APODERADO$i"]) ? strtoupper(trim($registro["RELACION_APODERADO$i"])) : 'TUTOR';
                
                $dataApoderado = [
                    'idpersona' => $idpersonaApoderado,
                    'relacion' => $relacion,
                    'es_principal' => ($i == 1) ? 1 : 0,
                    'activo' => 1,
                    'created_at' => date('Y-m-d H:i:s')
                ];

                $this->db->table('apoderados')->insert($dataApoderado);
                $idapoderado = $this->db->insertID();
            }

            // Vincular estudiante con apoderado
            $vinculoExiste = $this->db->table('estudiante_apoderado')
                ->where('idestudiante', $idestudiante)
                ->where('idapoderado', $idapoderado)
                ->countAllResults();

            if ($vinculoExiste == 0) {
                $dataVinculo = [
                    'idestudiante' => $idestudiante,
                    'idapoderado' => $idapoderado,
                    'fecha_vinculacion' => date('Y-m-d'),
                    'activo' => 1,
                    'created_at' => date('Y-m-d H:i:s')
                ];

                $this->db->table('estudiante_apoderado')->insert($dataVinculo);
            }
        }
    }

    public function descargarPlantilla()
    {
        $rutaArchivo = FCPATH . 'plantillas/PLANTILLA_IMPORTAR_ESTUDIANTES.csv';
        
        if (!file_exists($rutaArchivo)) {
            session()->setFlashdata('error', 'Archivo de plantilla no encontrado');
            return redirect()->back();
        }

        return $this->response->download($rutaArchivo, null)->setFileName('PLANTILLA_IMPORTAR_ESTUDIANTES.csv');
    }

    public function descargarInstrucciones()
    {
        $rutaArchivo = FCPATH . 'plantillas/INSTRUCCIONES_IMPORTACION.txt';
        
        if (!file_exists($rutaArchivo)) {
            session()->setFlashdata('error', 'Archivo de instrucciones no encontrado');
            return redirect()->back();
        }

        return $this->response->download($rutaArchivo, null)->setFileName('INSTRUCCIONES_IMPORTACION.txt');
    }

    public function descargarComoAbrirExcel()
    {
        $rutaArchivo = FCPATH . 'plantillas/COMO_ABRIR_EN_EXCEL.txt';
        
        if (!file_exists($rutaArchivo)) {
            session()->setFlashdata('error', 'Archivo de ayuda no encontrado');
            return redirect()->back();
        }

        return $this->response->download($rutaArchivo, null)->setFileName('COMO_ABRIR_EN_EXCEL.txt');
    }
}
