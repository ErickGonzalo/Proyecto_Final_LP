<x-layouts::auth :title="__('Ingresar')">
    <div class="space-y-6">
        <!-- Session Status -->
        <x-auth-session-status class="text-center text-xs" :status="session('status')" />

        <form method="POST" action="{{ route('login.store') }}" class="space-y-5">
            @csrf

            <!-- Usuario (Email) -->
            <div class="space-y-1.5">
                <label for="email" class="block text-xs font-bold text-slate-700 uppercase tracking-wide">
                    USUARIO
                </label>
                <input id="email" 
                       name="email" 
                       type="email" 
                       value="{{ old('email') }}" 
                       required 
                       autofocus 
                       autocomplete="email" 
                       placeholder="Ingresar usuario" 
                       class="w-full bg-slate-100 text-slate-900 border border-slate-200 rounded-lg px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#002447] transition-all">
                @error('email')
                    <p class="text-xs text-rose-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Contraseña -->
            <div class="space-y-1.5">
                <label for="password" class="block text-xs font-bold text-slate-700 uppercase tracking-wide">
                    CONTRASEÑA
                </label>
                <input id="password" 
                       name="password" 
                       type="password" 
                       required 
                       autocomplete="current-password" 
                       placeholder="Ingresar contraseña" 
                       class="w-full bg-slate-100 text-slate-900 border border-slate-200 rounded-lg px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#002447] transition-all">
                @error('password')
                    <p class="text-xs text-rose-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Crear Nueva Cuenta link (Centered as in Figma) -->
            <div class="text-center pt-1">
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="text-xs text-slate-400 hover:text-slate-700 transition-colors font-medium" wire:navigate>
                        Crear Nueva Cuenta
                    </a>
                @endif
            </div>

            <!-- Ingresar Button (Figma Match) -->
            <div class="pt-2">
                <button type="submit" 
                        class="w-full bg-[#002447] hover:bg-sky-950 text-white font-extrabold py-3.5 px-4 rounded-xl text-sm shadow-md transition-all active:scale-98">
                    Ingresar
                </button>
            </div>
        </form>

        <div class="text-center">
            <a href="{{ route('home') }}" class="text-xs text-[#002447] font-semibold hover:underline" wire:navigate>
                ← Volver al Catálogo
            </a>
        </div>
    </div>
</x-layouts::auth>
