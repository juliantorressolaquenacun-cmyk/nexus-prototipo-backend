<?php

namespace App\Http\Controllers;

use App\Models\Conexion;
use App\Models\Elemento;
use App\Models\Rutina;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NexusController extends Controller
{
    public function vistaPrincipal()
    {
        $userId = Auth::id();
        $elementos = Elemento::where('user_id', $userId)->orderBy('id', 'desc')->get();
        $rutinas = Rutina::where('user_id', $userId)->orderBy('id', 'desc')->get();
        $conexiones = Conexion::where('user_id', $userId)->count();

        return view('nexus', compact('elementos', 'rutinas', 'conexiones'));
    }

    public function guardarElemento(Request $request)
    {
        $datos = $request->validate([
            'titulo' => 'required|string|max:255',
            'tipo' => 'required|string',
            'descripcion' => 'nullable|string',
        ]);

        $datos['user_id'] = Auth::id();
        Elemento::create($datos);

        return redirect()->route('nexus.index');
    }

    public function eliminarElemento($id)
    {
        Elemento::where('id', $id)->where('user_id', Auth::id())->delete();
        return redirect()->route('nexus.index');
    }
}