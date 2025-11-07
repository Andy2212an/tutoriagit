<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\CarruselModel;

class Home extends Controller
{
    public function index()
    {
        $carruselModel = new CarruselModel();
        $data['slides'] = $carruselModel->getSlidesActivos();
        
        return view('Home/home', $data);
    }

    public function admin()
    {
        return view('admin/dashboard');
    }

    public function docente()
    {
        return view('docente/dashboard');
    }

    public function estudiante()
    {
        return view('estudiante/dashboard');
    }
}
