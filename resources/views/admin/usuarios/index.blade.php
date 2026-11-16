@extends('app', ['title' => 'Gestión de Atletas y Personal'])

@section('content')
<div class="space-y-8">
    
    <!-- Hero Banner Usuarios -->
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-brand-900 via-brand-700 to-indigo-600 p-8 md:p-10 text-white shadow-floating">
        <div class="absolute -right-16 -top-16 w-64 h-64 rounded-full bg-fuchsia-500/20 blur-3xl pointer-events-none"></div>
        
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="space-y-2">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-brand-100 text-xs font-semibold">
                    <span>👥</span> Control de Acceso & Perfiles
                </div>
                <h1 class="text-3xl md:text-4xl font-extrabold tracking-tight text-white">
                    Directorio de Atletas & Personal
                </h1>
                <p class="text-brand-100 text-sm max-w-xl leading-relaxed">
                    Alta de usuarios, control de roles (Atleta, Recepcionista, Entrenador, Admin), credenciales y estados.
                </p>
            </div>
            
            <button onclick="document.getElementById('modal-nuevo-usuario').classList.remove('hidden')" class="px-6 py-3.5 rounded-2xl bg-white text-brand-800 font-bold text-xs hover:bg-brand-50 transition shadow-lg shadow-black/10 flex items-center gap-2 transform hover:-translate-y-0.5 duration-200 shrink-0">
                <svg class="w-4 h-4 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                Registrar Usuario
            </button>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200/60 text-emerald-800 rounded-2xl font-semibold flex items-center gap-3 shadow-sm text-sm">
            <span class="w-7 h-7 rounded-xl bg-emerald-500 text-white flex items-center justify-center font-bold text-xs">✓</span>
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="p-4 bg-rose-50 border border-rose-200/60 text-rose-800 rounded-2xl font-semibold flex items-center gap-3 shadow-sm text-sm">
            <span class="w-7 h-7 rounded-xl bg-rose-500 text-white flex items-center justify-center font-bold text-xs">!</span>
            {{ session('error') }}
        </div>
    @endif

    <!-- Barra de Búsqueda y Filtros Rápidos -->
    <div class="bg-white rounded-3xl p-6 shadow-card border border-slate-100">
        <form method="GET" action="{{ route('usuarios.index') }}" class="flex flex-col md:flex-row gap-4 items-center justify-between">
            <div class="relative w-full md:w-96">
                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </span>
                <input type="text" name="buscar" value="{{ request('buscar') }}" placeholder="Buscar por nombre, correo o CI..." 
                       class="w-full pl-10 pr-4 py-2.5 rounded-2xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 bg-slate-50/70 text-sm font-medium text-slate-800">
            </div>

            <div class="flex items-center gap-2 w-full md:w-auto">
                <select name="rol_id" onchange="this.form.submit()" class="px-4 py-2.5 rounded-2xl border border-slate-200 bg-slate-50/70 text-xs font-bold text-slate-700">
                    <option value="">Todos los Roles</option>
                    @foreach($roles as $r)
                        <option value="{{ $r->id_rol }}" {{ request('rol_id') == $r->id_rol ? 'selected' : '' }}>{{ $r->nombre_rol }}</option>
                    @endforeach
                </select>
                <button type="submit" class="px-5 py-2.5 rounded-2xl bg-brand-600 text-white text-xs font-bold shadow-glow hover:bg-brand-500 transition">
                    Filtrar
                </button>
            </div>
        </form>
    </div>

    <!-- Tabla de Usuarios Moderna -->
    <div class="bg-white rounded-3xl shadow-card border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/70 text-slate-400 text-xs font-bold uppercase tracking-wider border-b border-slate-100">
                        <th class="py-4 px-8">ID</th>
                        <th class="py-4 px-6">Atleta / Usuario</th>
                        <th class="py-4 px-6">Rol de Sistema</th>
                        <th class="py-4 px-6">Documento CI</th>
                        <th class="py-4 px-6">Teléfono</th>
                        <th class="py-4 px-6">Estado</th>
                        <th class="py-4 px-8 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($usuarios as $u)
                        <tr class="hover:bg-brand-50/30 transition-colors">
                            <td class="py-4 px-8 font-mono text-xs font-semibold text-slate-400">#{{ str_pad($u->id_usuario, 4, '0', STR_PAD_LEFT) }}</td>
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    @php
                                        $userImg = null;
                                        foreach(['jpg', 'jpeg', 'png', 'webp'] as $ext) {
                                            if(file_exists(public_path("img/usuarios/{$u->id_usuario}.{$ext}"))) {
                                                $userImg = asset("img/usuarios/{$u->id_usuario}.{$ext}");
                                                break;
                                            }
                                        }
                                    @endphp
                                    @if($userImg)
                                        <img src="{{ $userImg }}" alt="{{ $u->nombre }}" class="w-10 h-10 rounded-2xl object-cover ring-2 ring-brand-100 shadow-sm shrink-0">
                                    @else
                                        <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-brand-600 to-indigo-600 text-white font-extrabold flex items-center justify-center text-xs shadow-sm shrink-0">
                                            {{ strtoupper(substr($u->nombre, 0, 1)) }}
                                        </div>
                                    @endif
                                    <div>
                                        <p class="font-bold text-slate-900">{{ $u->nombre }} {{ $u->apellido }}</p>
                                        <span class="block text-xs text-slate-400">{{ $u->email }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                @php
                                    $rolName = strtoupper($u->rol->nombre_rol ?? '');
                                    $rolBg = match($rolName) {
                                        'ADMIN' => 'bg-purple-50 text-purple-700 border-purple-200',
                                        'RECEPCION' => 'bg-blue-50 text-blue-700 border-blue-200',
                                        'ENTRENADOR' => 'bg-amber-50 text-amber-700 border-amber-200',
                                        default => 'bg-emerald-50 text-emerald-700 border-emerald-200'
                                    };
                                @endphp
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold border {{ $rolBg }}">
                                    {{ $rolName }}
                                </span>
                            </td>
                            <td class="py-4 px-6 font-mono text-xs text-slate-600 font-semibold">{{ $u->ci_nit ?? 'S/N' }}</td>
                            <td class="py-4 px-6 text-xs text-slate-600">{{ $u->telefono ?? 'S/N' }}</td>
                            <td class="py-4 px-6">
                                <span class="inline-flex items-center gap-1 text-xs font-bold {{ $u->estado === 'Activo' ? 'text-emerald-600' : 'text-slate-400' }}">
                                    <span class="w-2 h-2 rounded-full {{ $u->estado === 'Activo' ? 'bg-emerald-500' : 'bg-slate-300' }}"></span>
                                    {{ $u->estado }}
                                </span>
                            </td>
                            <td class="py-4 px-8 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <button type="button" 
                                            onclick="abrirModalEditarUsuario('{{ $u->id_usuario }}', '{{ $u->nombre }}', '{{ $u->apellido }}', '{{ $u->email }}', '{{ $u->id_rol }}', '{{ $u->ci_nit }}', '{{ $u->telefono }}', '{{ $u->estado }}')"
                                            class="px-2.5 py-1.5 rounded-xl bg-slate-100 hover:bg-brand-50 hover:text-brand-700 text-slate-700 text-xs font-bold transition">
                                        Editar
                                    </button>

                                    @if($u->id_usuario !== auth()->id())
                                        <form action="{{ route('usuarios.destroy', $u->id_usuario) }}" method="POST" class="inline" onsubmit="return confirm('¿Seguro de eliminar este usuario?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="w-8 h-8 rounded-xl bg-slate-100 hover:bg-rose-50 text-slate-400 hover:text-rose-600 transition inline-flex items-center justify-center text-xs" title="Eliminar">
                                                🗑️
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-[10px] text-brand-600 font-bold bg-brand-50 px-2 py-1 rounded-lg">Sesión</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-400">
                                No se encontraron usuarios con ese criterio.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Nuevo Usuario -->
<div id="modal-nuevo-usuario" class="hidden fixed inset-0 bg-slate-900/50 backdrop-blur-md flex items-center justify-center p-4 z-50">
    <div class="bg-white rounded-3xl shadow-floating max-w-lg w-full p-8 border border-slate-100 relative overflow-hidden">
        <div class="absolute top-0 left-0 w-full h-1.5 bg-gradient-to-r from-brand-600 to-indigo-600"></div>

        <div class="flex justify-between items-center mb-6">
            <div>
                <h3 class="text-xl font-extrabold text-slate-900">Registrar Usuario</h3>
                <p class="text-xs text-slate-400 mt-0.5">Asigna rol, credenciales y datos de contacto</p>
            </div>
            <button onclick="document.getElementById('modal-nuevo-usuario').classList.add('hidden')" class="w-9 h-9 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center font-bold text-sm transition">✕</button>
        </div>

        <form action="{{ route('usuarios.store') }}" method="POST" class="space-y-4">
            @csrf
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Nombre</label>
                    <input type="text" name="nombre" required class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 bg-slate-50/70 text-sm font-semibold">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Apellido</label>
                    <input type="text" name="apellido" required class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 bg-slate-50/70 text-sm font-semibold">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Correo Electrónico</label>
                    <input type="email" name="email" required class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 bg-slate-50/70 text-sm font-medium">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Rol en Sistema</label>
                    <select name="id_rol" required class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 bg-slate-50/70 text-sm font-bold text-slate-800">
                        @foreach($roles as $r)
                            <option value="{{ $r->id_rol }}">{{ $r->nombre_rol }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">C.I. / Documento</label>
                    <input type="text" name="ci_nit" placeholder="Ej. 1048291" class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 bg-slate-50/70 text-sm font-medium">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Teléfono</label>
                    <input type="text" name="telefono" placeholder="Ej. +591 7..." class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 bg-slate-50/70 text-sm font-medium">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Contraseña</label>
                <input type="password" name="password" value="password" required class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 bg-slate-50/70 text-sm font-medium">
            </div>

            <div class="flex gap-3 pt-3">
                <button type="button" onclick="document.getElementById('modal-nuevo-usuario').classList.add('hidden')" class="w-1/2 py-3.5 rounded-2xl border border-slate-200 font-bold text-xs text-slate-600 hover:bg-slate-50 transition">
                    Cancelar
                </button>
                <button type="submit" class="w-1/2 py-3.5 rounded-2xl bg-brand-600 hover:bg-brand-500 text-white font-bold text-xs shadow-glow transition transform hover:-translate-y-0.5 duration-200">
                    Guardar Usuario
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Editar Usuario -->
<div id="modal-editar-usuario" class="hidden fixed inset-0 bg-slate-900/50 backdrop-blur-md flex items-center justify-center p-4 z-50">
    <div class="bg-white rounded-3xl shadow-floating max-w-lg w-full p-8 border border-slate-100 relative overflow-hidden">
        <div class="absolute top-0 left-0 w-full h-1.5 bg-gradient-to-r from-brand-600 to-indigo-600"></div>

        <div class="flex justify-between items-center mb-6">
            <div>
                <h3 class="text-xl font-extrabold text-slate-900">Editar Usuario</h3>
                <p class="text-xs text-slate-400 mt-0.5">Modifica roles, datos personales o contraseña</p>
            </div>
            <button onclick="document.getElementById('modal-editar-usuario').classList.add('hidden')" class="w-9 h-9 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center font-bold text-sm transition">✕</button>
        </div>

        <form id="form-editar-usuario" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Nombre</label>
                    <input type="text" name="nombre" id="edit-user-nombre" required class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 bg-slate-50/70 text-sm font-semibold">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Apellido</label>
                    <input type="text" name="apellido" id="edit-user-apellido" required class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 bg-slate-50/70 text-sm font-semibold">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Correo Electrónico</label>
                    <input type="email" name="email" id="edit-user-email" required class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 bg-slate-50/70 text-sm font-medium">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Rol en Sistema</label>
                    <select name="id_rol" id="edit-user-rol" required class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 bg-slate-50/70 text-sm font-bold text-slate-800">
                        @foreach($roles as $r)
                            <option value="{{ $r->id_rol }}">{{ $r->nombre_rol }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-3 gap-3">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">C.I. / NIT</label>
                    <input type="text" name="ci_nit" id="edit-user-ci" class="w-full px-3 py-2.5 rounded-2xl border border-slate-200 text-xs font-medium bg-slate-50">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Teléfono</label>
                    <input type="text" name="telefono" id="edit-user-tel" class="w-full px-3 py-2.5 rounded-2xl border border-slate-200 text-xs font-medium bg-slate-50">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Estado</label>
                    <select name="estado" id="edit-user-estado" required class="w-full px-3 py-2.5 rounded-2xl border border-slate-200 text-xs font-bold bg-slate-50">
                        <option value="Activo">Activo</option>
                        <option value="Inactivo">Inactivo</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Nueva Contraseña (Opcional)</label>
                <input type="password" name="password" placeholder="Dejar en blanco para no modificar" class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 bg-slate-50/70 text-xs font-medium">
            </div>

            <div class="flex gap-3 pt-3">
                <button type="button" onclick="document.getElementById('modal-editar-usuario').classList.add('hidden')" class="w-1/2 py-3.5 rounded-2xl border border-slate-200 font-bold text-xs text-slate-600 hover:bg-slate-50 transition">
                    Cancelar
                </button>
                <button type="submit" class="w-1/2 py-3.5 rounded-2xl bg-brand-600 hover:bg-brand-500 text-white font-bold text-xs shadow-glow transition transform hover:-translate-y-0.5 duration-200">
                    Actualizar Usuario
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function abrirModalEditarUsuario(id, nombre, apellido, email, rolId, ci, tel, estado) {
        document.getElementById('edit-user-nombre').value = nombre;
        document.getElementById('edit-user-apellido').value = apellido;
        document.getElementById('edit-user-email').value = email;
        document.getElementById('edit-user-rol').value = rolId;
        document.getElementById('edit-user-ci').value = ci;
        document.getElementById('edit-user-tel').value = tel;
        document.getElementById('edit-user-estado').value = estado;

        const form = document.getElementById('form-editar-usuario');
        form.action = `/usuarios/${id}`;

        document.getElementById('modal-editar-usuario').classList.remove('hidden');
    }
</script>
@endsection
