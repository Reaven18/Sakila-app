<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\usuario;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function index()
    {
        return View('login');
    }

    public function login(Request $request)
    {
        // Validar datos
        $request->validate([
            'email' => 'required|email',
        ]);

        // Buscar usuario
        $usuario = usuario::where('email', $request->email)->first();

        if (!$usuario) {
            return back()->with('error', 'El correo no existe');
        }

        // Iniciar sesión (si no usas Auth estándar)
        session([
            'customer_id' => $usuario->customer_id,
            'first_name' => $usuario->first_name,
            'last_name' => $usuario->last_name,
            'email' => $usuario->email,
        ]);

        return redirect()->route('actors');
    }
}

