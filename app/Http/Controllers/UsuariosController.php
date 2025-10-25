<?php

namespace App\Http\Controllers;

use Inertia\Inertia;

use Illuminate\Http\Request;
use App\Models\User;

class UsuariosController extends Controller
{
    public function index()
    {
        $usuarios = User::all();

        return Inertia::render('Usuarios/Index', [
            'usuarios' => $usuarios
        ]);
    }
}
