<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Conexion;
use App\Models\Elemento;
use App\Models\Rutina;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class NexusApiController extends Controller
{
    private function obtenerUsuario(Request $request): ?User
    {
        $token = $request->bearerToken();
        if (!$token) {
            return null;
        }
        return User::where('api_token', $token)->first();
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $usuario = User::where('email', $request->email)->first();
        if (!$usuario || !Hash::check($request->password, $usuario->password)) {
            return response()->json(['mensaje' => 'Correo o contraseña incorrectos'], 401);
        }

        $token = Str::random(60);
        $usuario->api_token = $token;
        $usuario->save();

        return response()->json([
            'token' => $token,
            'usuario' => [
                'id' => $usuario->id,
                'name' => $usuario->name,
                'email' => $usuario->email,
            ],
        ]);
    }

    public function registrar(Request $request)
    {
        $datos = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ]);

        $token = Str::random(60);

        $usuario = User::create([
            'name' => $datos['name'],
            'email' => $datos['email'],
            'password' => Hash::make($datos['password']),
        ]);
        $usuario->api_token = $token;
        $usuario->save();

        return response()->json([
            'token' => $token,
            'usuario' => [
                'id' => $usuario->id,
                'name' => $usuario->name,
                'email' => $usuario->email,
            ],
        ], 201);
    }

    public function olvideContrasena(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $usuario = User::where('email', $request->email)->first();
        if (!$usuario) {
            return response()->json(['mensaje' => 'No existe una cuenta con ese correo'], 404);
        }

        $codigo = (string) random_int(100000, 999999);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $usuario->email],
            ['token' => $codigo, 'created_at' => now()]
        );

        Mail::raw(
            "Hola {$usuario->name},\n\nTu código de recuperación para NexusPrototipo es: $codigo",
            function ($mensaje) use ($usuario) {
                $mensaje->to($usuario->email)
                    ->subject('Recuperar contraseña - NexusPrototipo');
            }
        );

        return response()->json(['mensaje' => 'Código enviado al correo']);
    }

    public function restablecerContrasena(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'codigo' => 'required|string',
            'password' => 'required|min:6',
        ]);

        $registro = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->where('token', $request->codigo)
            ->first();

        if (!$registro) {
            return response()->json(['mensaje' => 'Código inválido o expirado'], 422);
        }

        $usuario = User::where('email', $request->email)->first();
        if ($usuario) {
            $usuario->password = Hash::make($request->password);
            $usuario->save();
        }

        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        return response()->json(['mensaje' => 'Contraseña actualizada correctamente']);
    }

    public function obtenerMapa(Request $request)
    {
        $usuario = $this->obtenerUsuario($request);
        if (!$usuario) {
            return response()->json(['mensaje' => 'No autorizado'], 401);
        }

        return response()->json([
            'elementos' => Elemento::where('user_id', $usuario->id)->get(),
            'conexiones' => Conexion::where('user_id', $usuario->id)->get(),
            'rutinas' => Rutina::where('user_id', $usuario->id)->get(),
        ]);
    }

    public function crearElemento(Request $request)
    {
        $usuario = $this->obtenerUsuario($request);
        if (!$usuario) return response()->json(['mensaje' => 'No autorizado'], 401);

        $elemento = Elemento::create([
            'user_id' => $usuario->id,
            'titulo' => $request->input('titulo', 'Sin título'),
            'tipo' => $request->input('tipo', 'nota'),
            'descripcion' => $request->input('descripcion', ''),
            'x' => $request->input('x', 120),
            'y' => $request->input('y', 120),
            'completada' => $request->boolean('completada', false),
            'prioridad' => $request->input('prioridad', 'media'),
            'estado_meta' => $request->input('estado_meta', 'enProgreso'),
            'progreso_meta' => $request->input('progreso_meta', 0),
            'fecha_limite' => $request->input('fecha_limite'),
            'color_personalizado' => $request->input('color_personalizado'),
            'hojas' => $request->input('hojas', []),
            'recursos' => $request->input('recursos', []),
            'elementos_internos' => $request->input('elementos_internos', []),
        ]);

        return response()->json($elemento, 201);
    }

    public function actualizarElemento(Request $request, $id)
    {
        $usuario = $this->obtenerUsuario($request);
        if (!$usuario) return response()->json(['mensaje' => 'No autorizado'], 401);

        $elemento = Elemento::where('id', $id)->where('user_id', $usuario->id)->firstOrFail();
        $elemento->update($request->only([
            'titulo', 'descripcion', 'x', 'y', 'completada', 'prioridad',
            'estado_meta', 'progreso_meta', 'fecha_limite', 'color_personalizado',
            'hojas', 'recursos', 'elementos_internos',
        ]));

        return response()->json($elemento);
    }

    public function eliminarElemento(Request $request, $id)
    {
        $usuario = $this->obtenerUsuario($request);
        if (!$usuario) return response()->json(['mensaje' => 'No autorizado'], 401);

        Elemento::where('id', $id)->where('user_id', $usuario->id)->delete();
        return response()->json(['ok' => true]);
    }

    public function limpiarMapa(Request $request)
    {
        $usuario = $this->obtenerUsuario($request);
        if (!$usuario) return response()->json(['mensaje' => 'No autorizado'], 401);

        Conexion::where('user_id', $usuario->id)->delete();
        Elemento::where('user_id', $usuario->id)->delete();
        return response()->json(['ok' => true]);
    }

    public function crearConexion(Request $request)
    {
        $usuario = $this->obtenerUsuario($request);
        if (!$usuario) return response()->json(['mensaje' => 'No autorizado'], 401);

        $conexion = Conexion::create([
            'user_id' => $usuario->id,
            'desde_id' => $request->input('desde_id'),
            'hasta_id' => $request->input('hasta_id'),
        ]);

        return response()->json($conexion, 201);
    }

    public function eliminarConexion(Request $request, $id)
    {
        $usuario = $this->obtenerUsuario($request);
        if (!$usuario) return response()->json(['mensaje' => 'No autorizado'], 401);

        Conexion::where('id', $id)->where('user_id', $usuario->id)->delete();
        return response()->json(['ok' => true]);
    }

    public function crearRutina(Request $request)
    {
        $usuario = $this->obtenerUsuario($request);
        if (!$usuario) return response()->json(['mensaje' => 'No autorizado'], 401);

        $rutina = Rutina::create([
            'user_id' => $usuario->id,
            'titulo' => $request->input('titulo'),
            'hora' => $request->input('hora', 9),
            'minuto' => $request->input('minuto', 0),
            'dias_semana' => $request->input('dias_semana', [1, 2, 3, 4, 5]),
            'racha' => $request->input('racha', 0),
            'ultima_fecha_completada' => $request->input('ultima_fecha_completada'),
            'activo' => $request->boolean('activo', true),
        ]);

        return response()->json($rutina, 201);
    }

    public function actualizarRutina(Request $request, $id)
    {
        $usuario = $this->obtenerUsuario($request);
        if (!$usuario) return response()->json(['mensaje' => 'No autorizado'], 401);

        $rutina = Rutina::where('id', $id)->where('user_id', $usuario->id)->firstOrFail();
        $rutina->update($request->only([
            'titulo', 'hora', 'minuto', 'dias_semana', 'racha',
            'ultima_fecha_completada', 'activo',
        ]));

        return response()->json($rutina);
    }

    public function eliminarRutina(Request $request, $id)
    {
        $usuario = $this->obtenerUsuario($request);
        if (!$usuario) return response()->json(['mensaje' => 'No autorizado'], 401);

        Rutina::where('id', $id)->where('user_id', $usuario->id)->delete();
        return response()->json(['ok' => true]);
    }
}