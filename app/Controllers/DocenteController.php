<?php

namespace App\Controllers;

class DocenteController extends BaseController
{
    public function dashboard()
    {
        $session = session();
        if (! $session->get('isLoggedIn') || $session->get('usuario_rol') !== 'DOCENTE') {
            return redirect()->to(base_url('index.php/login?rol=DOCENTE'));
        }

        return view('docente/dashboard');
    }

}
