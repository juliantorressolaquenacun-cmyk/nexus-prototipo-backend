<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro — NexusPrototipo</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: "Segoe UI", Arial, sans-serif; }
        body { background: #F4F6F8; color: #0F172A; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
        .caja { width: 100%; max-width: 390px; background: #FFFFFF; border: 1px solid #D0D7DE; border-radius: 4px; padding: 28px; }
        .marca { font-size: 18px; font-weight: 700; color: #1B263B; margin-bottom: 4px; }
        .sub { font-size: 13px; color: #64748B; margin-bottom: 20px; }
        label { display: block; font-size: 12px; font-weight: 600; color: #475569; margin-bottom: 5px; }
        input { width: 100%; padding: 10px; border: 1px solid #CBD5E1; border-radius: 4px; margin-bottom: 14px; font-size: 14px; }
        button { width: 100%; padding: 11px; background: #1B263B; color: #FFFFFF; border: none; border-radius: 4px; font-weight: 600; cursor: pointer; }
        .error { background: #FEF2F2; color: #B91C1C; border: 1px solid #FECACA; padding: 9px; border-radius: 4px; font-size: 13px; margin-bottom: 14px; }
        .enlaces { margin-top: 16px; text-align: center; font-size: 13px; }
        a { color: #1E40AF; text-decoration: none; }
    </style>
</head>
<body>
    <div class="caja">
        <div class="marca">Crear cuenta</div>
        <div class="sub">Registro en NexusPrototipo</div>

        @if($errors->any())
            <div class="error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('register.post') }}">
            @csrf
            <label>Nombre completo</label>
            <input type="text" name="name" required>
            <label>Correo electrónico</label>
            <input type="email" name="email" required>
            <label>Contraseña (mínimo 6 caracteres)</label>
            <input type="password" name="password" required>
            <label>Confirmar contraseña</label>
            <input type="password" name="password_confirmation" required>
            <button type="submit">Registrarse</button>
        </form>

        <div class="enlaces">
            <a href="{{ route('login') }}">Ya tengo cuenta — Iniciar sesión</a>
        </div>
    </div>
</body>
</html>
