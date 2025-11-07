<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->get('login', 'LoginController::index');
$routes->post('login/auth', 'LoginController::auth');
$routes->get('logout', 'LoginController::logout');

$routes->get('admin/dashboard', 'AdminController::dashboard');
$routes->get('docente/dashboard', 'DocenteController::dashboard');
$routes->get('estudiante/dashboard', 'EstudianteController::dashboard');

// Rutas para gestión del carrusel (solo ADMIN)
$routes->get('admin/carrusel', 'CarruselController::index');
$routes->get('admin/carrusel/create', 'CarruselController::create');
$routes->post('admin/carrusel/store', 'CarruselController::store');
$routes->get('admin/carrusel/edit/(:num)', 'CarruselController::edit/$1');
$routes->post('admin/carrusel/update/(:num)', 'CarruselController::update/$1');
$routes->get('admin/carrusel/delete/(:num)', 'CarruselController::delete/$1');
$routes->get('admin/carrusel/toggle/(:num)', 'CarruselController::toggleStatus/$1');

// Rutas para gestión de usuarios (solo ADMIN)
$routes->get('admin/usuarios', 'UsuariosController::index');
$routes->get('admin/usuarios/create', 'UsuariosController::create');
$routes->post('admin/usuarios/store', 'UsuariosController::store');
$routes->get('admin/usuarios/edit/(:num)', 'UsuariosController::edit/$1');
$routes->post('admin/usuarios/update/(:num)', 'UsuariosController::update/$1');
$routes->get('admin/usuarios/delete/(:num)', 'UsuariosController::delete/$1');

// Rutas para gestión de calendarizaciones (solo ADMIN)
$routes->get('admin/calendarizaciones', 'CalendarizacionController::index');
$routes->get('admin/calendarizaciones/create', 'CalendarizacionController::create');
$routes->post('admin/calendarizaciones/store', 'CalendarizacionController::store');
$routes->get('admin/calendarizaciones/edit/(:num)', 'CalendarizacionController::edit/$1');
$routes->post('admin/calendarizaciones/update/(:num)', 'CalendarizacionController::update/$1');
$routes->get('admin/calendarizaciones/delete/(:num)', 'CalendarizacionController::delete/$1');

// Rutas para gestión de días no laborables (solo ADMIN)
$routes->get('admin/dias-no-laborables', 'Admin\DiasNoLaborablesController::index');
$routes->get('admin/dias-no-laborables/create', 'Admin\DiasNoLaborablesController::create');
$routes->post('admin/dias-no-laborables/store', 'Admin\DiasNoLaborablesController::store');
$routes->post('admin/dias-no-laborables/store-multiple', 'Admin\DiasNoLaborablesController::storeMultiple');
$routes->get('admin/dias-no-laborables/edit/(:num)', 'Admin\DiasNoLaborablesController::edit/$1');
$routes->post('admin/dias-no-laborables/update/(:num)', 'Admin\DiasNoLaborablesController::update/$1');
$routes->get('admin/dias-no-laborables/delete/(:num)', 'Admin\DiasNoLaborablesController::delete/$1');

// Rutas para gestión de grupos (solo ADMIN)
$routes->get('admin/grupos', 'GrupoController::index');
$routes->get('admin/grupos/create', 'GrupoController::create');
$routes->post('admin/grupos/store', 'GrupoController::store');
$routes->get('admin/grupos/edit/(:num)', 'GrupoController::edit/$1');
$routes->post('admin/grupos/update/(:num)', 'GrupoController::update/$1');
$routes->get('admin/grupos/delete/(:num)', 'GrupoController::delete/$1');

// Rutas para gestión de personas (solo ADMIN)
$routes->get('admin/personas', 'Admin\PersonasController::index');
$routes->get('admin/personas/crear', 'Admin\PersonasController::crear');
$routes->post('admin/personas/guardar', 'Admin\PersonasController::guardar');
$routes->get('admin/personas/ver/(:num)', 'Admin\PersonasController::ver/$1');
$routes->get('admin/personas/editar/(:num)', 'Admin\PersonasController::editar/$1');
$routes->post('admin/personas/actualizar/(:num)', 'Admin\PersonasController::actualizar/$1');
$routes->get('admin/personas/eliminar/(:num)', 'Admin\PersonasController::eliminar/$1');

// Rutas para gestión de estudiantes (solo ADMIN) - DESCONTINUADO, usar Matrículas
$routes->get('admin/estudiantes', 'Admin\EstudiantesController::index');
$routes->get('admin/estudiantes/create', 'Admin\EstudiantesController::create');
$routes->post('admin/estudiantes/store', 'Admin\EstudiantesController::store');
$routes->get('admin/estudiantes/view/(:num)', 'Admin\EstudiantesController::view/$1');
$routes->get('admin/estudiantes/edit/(:num)', 'Admin\EstudiantesController::edit/$1');
$routes->post('admin/estudiantes/update/(:num)', 'Admin\EstudiantesController::update/$1');
$routes->get('admin/estudiantes/delete/(:num)', 'Admin\EstudiantesController::delete/$1');
$routes->get('admin/estudiantes/carnet/(:num)', 'Admin\EstudiantesController::carnet/$1');

// Rutas para gestión de docentes (solo ADMIN)
$routes->get('admin/docentes', 'Admin\DocentesController::index');
$routes->get('admin/docentes/create', 'Admin\DocentesController::create');
$routes->post('admin/docentes/store', 'Admin\DocentesController::store');
$routes->get('admin/docentes/edit/(:num)', 'Admin\DocentesController::edit/$1');
$routes->post('admin/docentes/update/(:num)', 'Admin\DocentesController::update/$1');
$routes->get('admin/docentes/delete/(:num)', 'Admin\DocentesController::delete/$1');

// Rutas para gestión de matrículas (solo ADMIN)
$routes->get('admin/matriculas', 'Admin\MatriculasController::index');
$routes->get('admin/matriculas/crear', 'Admin\MatriculasController::crear');
$routes->post('admin/matriculas/guardar', 'Admin\MatriculasController::guardar');
$routes->get('admin/matriculas/ver/(:num)', 'Admin\MatriculasController::ver/$1');
$routes->get('admin/matriculas/editar/(:num)', 'Admin\MatriculasController::editar/$1');
$routes->post('admin/matriculas/actualizar/(:num)', 'Admin\MatriculasController::actualizar/$1');
$routes->get('admin/matriculas/eliminar/(:num)', 'Admin\MatriculasController::eliminar/$1');
$routes->get('admin/matriculas/carnet/(:num)', 'Admin\MatriculasController::carnet/$1');

// Rutas para importación masiva de estudiantes (solo ADMIN)
$routes->get('admin/importar', 'Admin\ImportarController::index');
$routes->post('admin/importar/procesar', 'Admin\ImportarController::procesar');
$routes->get('admin/importar/descargar-plantilla', 'Admin\ImportarController::descargarPlantilla');
$routes->get('admin/importar/descargar-instrucciones', 'Admin\ImportarController::descargarInstrucciones');
$routes->get('admin/importar/como-abrir-excel', 'Admin\ImportarController::descargarComoAbrirExcel');

// Rutas para gestión de asistencias (solo ADMIN)
$routes->get('admin/asistencias', 'Admin\AsistenciasController::index');
$routes->get('admin/asistencias/scanner', 'Admin\AsistenciasController::scanner');
$routes->post('admin/asistencias/registrar', 'Admin\AsistenciasController::registrar');

// Rutas para asistencias del docente
$routes->get('docente/asistencias', 'Docente\AsistenciasController::index');
$routes->get('docente/asistencias/scanner', 'Docente\AsistenciasController::scanner');
$routes->post('docente/asistencias/registrar', 'Docente\AsistenciasController::registrar');

// Rutas para estudiantes
$routes->get('estudiante/carnet', 'Estudiante\EstudianteController::carnet');
$routes->get('estudiante/asistencias', 'Estudiante\EstudianteController::asistencias');
$routes->get('estudiante/perfil', 'Estudiante\EstudianteController::perfil');

// Rutas para reportes (solo ADMIN)
$routes->get('admin/reportes', 'Admin\ReportesController::index');
$routes->get('admin/reportes/generar', 'Admin\ReportesController::generar');
$routes->get('admin/reportes/asistencias', 'Admin\ReportesController::asistencias');
$routes->get('admin/reportes/estudiantes', 'Admin\ReportesController::estudiantes');
