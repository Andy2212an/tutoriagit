<?php

namespace App\Controllers;
use App\Controllers\BaseController;
use App\Models\UsuarioModel;

class LoginController extends BaseController
{
    public function index()
    {
        // Capturamos el rol enviado desde el carrusel (si existe)
        $rol = $this->request->getGet('rol');
        return view('login', ['rol' => $rol]);
    }

    public function auth()
    {
        $session = session();
        $usuarioModel = new UsuarioModel();

        $nomusuario = $this->request->getPost('nomusuario');
        $claveacceso = $this->request->getPost('claveacceso');
        $rolSeleccionado = $this->request->getPost('rol'); // oculto en formulario

        $usuario = $usuarioModel->where('nomusuario', $nomusuario)
                                ->where('nivelacceso', $rolSeleccionado)
                                ->first();

        if (!$usuario) {
            $session->setFlashdata('error', 'El nombre de usuario no existe o no tiene permisos para este tipo de acceso.');
            return redirect()->to(base_url('index.php/login?rol=' . $rolSeleccionado));
        }

        if (!password_verify($claveacceso, $usuario['claveacceso'])) {
            $session->setFlashdata('error', 'La contraseña ingresada es incorrecta. Por favor, verifique e intente nuevamente.');
            return redirect()->to(base_url('index.php/login?rol=' . $rolSeleccionado));
        }

        // Guardamos sesión
        $session->set([
            'isLoggedIn' => true,
            'usuario_id' => $usuario['id'],
            'usuario_nombre' => $usuario['nombres'] . ' ' . $usuario['apellidos'],
            'usuario_rol' => $usuario['nivelacceso']
        ]);

        // Redirigimos según rol
        switch ($usuario['nivelacceso']) {
            case 'ADMIN':
                return redirect()->to(base_url('index.php/admin/dashboard'));
            case 'DOCENTE':
                return redirect()->to(base_url('index.php/docente/dashboard'));
            case 'ESTUDIANTE':
                return redirect()->to(base_url('index.php/estudiante/dashboard'));
            default:
                return redirect()->to(base_url('index.php/login'));
        }
    }

    public function logout()
    {
        $session = session();
        $session->setFlashdata('success', 'Has cerrado sesión correctamente.');
        $session->destroy();
        return redirect()->to(base_url('/'));
    }
}
