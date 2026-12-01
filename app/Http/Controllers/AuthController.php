<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{
    public function mostrarLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credenciales = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credenciales)) {
            $request->session()->regenerate();
            return redirect()->route('nexus.index');
        }

        return back()->withErrors([
            'email' => 'Correo o contraseña incorrectos.',
        ]);
    }

    public function mostrarRegistro()
    {
        return view('auth.register');
    }

    public function registrar(Request $request)
    {
        $datos = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ]);

        $usuario = User::create([
            'name' => $datos['name'],
            'email' => $datos['email'],
            'password' => Hash::make($datos['password']),
        ]);

        Auth::login($usuario);
        return redirect()->route('nexus.index');
    }

    public function cerrarSesion(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    public function mostrarOlvideContrasena()
    {
        return view('auth.forgot-password');
    }

    public function enviarCodigoCorreo(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $usuario = User::where('email', $request->email)->first();
        if (!$usuario) {
            return back()->withErrors(['email' => 'No existe una cuenta con ese correo.']);
        }

        $codigo = (string) random_int(100000, 999999);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $usuario->email],
            ['token' => $codigo, 'created_at' => now()]
        );

        Mail::raw(
            "Hola {$usuario->name},\n\nTu código para restablecer la contraseña en NexusPrototipo es: $codigo\n\nSi no lo solicitaste, ignora este mensaje.",
            function ($mensaje) use ($usuario) {
                $mensaje->to($usuario->email)
                    ->subject('Código de recuperación - NexusPrototipo');
            }
        );

        return redirect()->route('password.reset.form', ['email' => $usuario->email])
            ->with('mensaje', 'Se envió un código de recuperación a tu correo.');
    }

    public function mostrarRestablecer(Request $request)
    {
        return view('auth.reset-password', [
            'email' => $request->query('email', ''),
        ]);
    }

    public function restablecerContrasena(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'codigo' => 'required|string',
            'password' => 'required|min:6|confirmed',
        ]);

        $registro = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->where('token', $request->codigo)
            ->first();

        if (!$registro) {
            return back()->withErrors(['codigo' => 'El código es incorrecto o ya expiró.']);
        }

        $usuario = User::where('email', $request->email)->first();
        if ($usuario) {
            $usuario->password = Hash::make($request->password);
            $usuario->save();
        }

        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        return redirect()->route('login')
            ->with('mensaje', 'Contraseña actualizada. Ya puedes iniciar sesión.');
    }
}