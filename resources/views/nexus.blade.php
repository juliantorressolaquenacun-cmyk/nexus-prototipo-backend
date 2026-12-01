<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NexusPrototipo — Panel</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: "Segoe UI", Arial, sans-serif; }
        body { background: #F4F6F8; color: #0F172A; }
        header {
            background: #1B263B;
            color: #FFFFFF;
            padding: 14px 28px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        header h1 { font-size: 18px; font-weight: 600; }
        .header-der { display: flex; align-items: center; gap: 16px; font-size: 13px; color: #CBD5E1; }
        .btn-salir { background: transparent; border: 1px solid #475569; color: #FFFFFF; padding: 6px 12px; border-radius: 4px; cursor: pointer; font-size: 12px; }
        .contenedor { max-width: 1040px; margin: 28px auto; padding: 0 20px; }
        .resumen { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; margin-bottom: 24px; }
        .caja { background: #FFFFFF; border: 1px solid #D0D7DE; border-radius: 4px; padding: 16px; }
        .caja-titulo { font-size: 11px; text-transform: uppercase; color: #475569; font-weight: 700; }
        .caja-valor { font-size: 24px; font-weight: 700; color: #1B263B; margin-top: 6px; }
        .panel-form { display: flex; gap: 10px; margin-bottom: 22px; flex-wrap: wrap; }
        input, select { border: 1px solid #CBD5E1; border-radius: 4px; padding: 9px 12px; font-size: 14px; background: #FFFFFF; color: #0F172A; }
        input { flex: 1; min-width: 220px; }
        button.btn-primario { background: #1B263B; color: #FFFFFF; border: none; border-radius: 4px; padding: 9px 18px; font-size: 14px; font-weight: 600; cursor: pointer; }
        .btn-eliminar { background: transparent; color: #B91C1C; border: 1px solid #FECACA; padding: 5px 10px; font-size: 12px; border-radius: 4px; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; background: #FFFFFF; border: 1px solid #D0D7DE; }
        th, td { text-align: left; padding: 12px 14px; border-bottom: 1px solid #E2E8F0; font-size: 14px; }
        th { background: #F8FAFC; color: #475569; font-size: 11px; text-transform: uppercase; }
        .etiqueta { display: inline-block; padding: 2px 8px; font-size: 11px; font-weight: 700; border-radius: 3px; text-transform: uppercase; background: #E2E8F0; color: #1B263B; }
    </style>
</head>
<body>
    <header>
        <h1>NexusPrototipo</h1>
        <div class="header-der">
            <span>{{ auth()->user()->name }} • PostgreSQL: Nexus_Prototipo</span>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-salir">Cerrar sesión</button>
            </form>
        </div>
    </header>

    <div class="contenedor">
        <div class="resumen">
            <div class="caja"><div class="caja-titulo">Elementos</div><div class="caja-valor">{{ $elementos->count() }}</div></div>
            <div class="caja"><div class="caja-titulo">Conexiones</div><div class="caja-valor">{{ $conexiones }}</div></div>
            <div class="caja"><div class="caja-titulo">Rutinas</div><div class="caja-valor">{{ $rutinas->count() }}</div></div>
        </div>

        <form class="panel-form caja" action="{{ route('nexus.guardar') }}" method="POST">
            @csrf
            <input type="text" name="titulo" placeholder="Título del elemento..." required>
            <input type="text" name="descripcion" placeholder="Descripción corta (opcional)">
            <select name="tipo">
                <option value="carpeta">Carpeta</option>
                <option value="meta">Meta</option>
                <option value="tarea">Tarea</option>
                <option value="nota">Nota</option>
                <option value="recurso">Recurso</option>
            </select>
            <button type="submit" class="btn-primario">Registrar</button>
        </form>

        <table>
            <thead>
                <tr>
                    <th>ID</th><th>Tipo</th><th>Título</th><th>Descripción</th><th>Acción</th>
                </tr>
            </thead>
            <tbody>
                @forelse($elementos as $el)
                <tr>
                    <td>#{{ $el->id }}</td>
                    <td><span class="etiqueta">{{ $el->tipo }}</span></td>
                    <td><strong>{{ $el->titulo }}</strong></td>
                    <td>{{ $el->descripcion ?: '—' }}</td>
                    <td>
                        <form action="{{ route('nexus.eliminar', $el->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-eliminar">Eliminar</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" style="text-align:center; color:#64748B; padding:24px;">No hay elementos aún.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>