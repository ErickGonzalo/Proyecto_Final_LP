<x-layouts::auth :title="__('Regístrate')">
    <div class="space-y-6">
        <h2 class="text-2xl font-extrabold text-[#002447] tracking-tight">
            Regístrate
        </h2>

        <!-- Session Status -->
        <x-auth-session-status class="text-center text-xs" :status="session('status')" />

        <form method="POST" action="{{ route('register.store') }}" class="space-y-4">
            @csrf

            <!-- Nombre de Usuario -->
            <div class="space-y-1">
                <label for="name" class="block text-xs font-bold text-slate-700 uppercase tracking-wide">
                    NOMBRE DE USUARIO
                </label>
                <input id="name" 
                       name="name" 
                       type="text" 
                       value="{{ old('name') }}" 
                       required 
                       autofocus 
                       autocomplete="name" 
                       placeholder="Ingresar nombre de usuario" 
                       class="w-full bg-slate-100 text-slate-900 border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#002447] transition-all">
                @error('name')
                    <p class="text-xs text-rose-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Correo -->
            <div class="space-y-1">
                <label for="email" class="block text-xs font-bold text-slate-700 uppercase tracking-wide">
                    CORREO
                </label>
                <input id="email" 
                       name="email" 
                       type="email" 
                       value="{{ old('email') }}" 
                       required 
                       autocomplete="email" 
                       placeholder="Ingresar correo" 
                       class="w-full bg-slate-100 text-slate-900 border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#002447] transition-all">
                @error('email')
                    <p class="text-xs text-rose-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Contraseña -->
            <div class="space-y-1">
                <label for="password" class="block text-xs font-bold text-slate-700 uppercase tracking-wide">
                    CONTRASEÑA
                </label>
                <input id="password" 
                       name="password" 
                       type="password" 
                       required 
                       autocomplete="new-password" 
                       placeholder="Ingresar contraseña" 
                       class="w-full bg-slate-100 text-slate-900 border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#002447] transition-all">
                @error('password')
                    <p class="text-xs text-rose-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Confirmar Contraseña -->
            <div class="space-y-1">
                <label for="password_confirmation" class="block text-xs font-bold text-slate-700 uppercase tracking-wide">
                    CONFIRMAR CONTRASEÑA
                </label>
                <input id="password_confirmation" 
                       name="password_confirmation" 
                       type="password" 
                       required 
                       autocomplete="new-password" 
                       placeholder="Ingresar contraseña" 
                       class="w-full bg-slate-100 text-slate-900 border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#002447] transition-all">
            </div>

            <!-- Registrarse Button (Figma Match) -->
            <div class="pt-3">
                <button type="submit" 
                        class="w-full bg-[#002447] hover:bg-sky-950 text-white font-extrabold py-3.5 px-4 rounded-xl text-sm shadow-md transition-all active:scale-98">
                    Registrarse
                </button>
            </div>
        </form>

        <div class="text-center text-xs text-slate-500">
            <span>¿Ya tienes una cuenta?</span>
            <a href="{{ route('login') }}" class="font-bold text-[#002447] hover:underline ml-1" wire:navigate>
                Ingresar
            </a>
        </div>
    </div>
</x-layouts::auth>
