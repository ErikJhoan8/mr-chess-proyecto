<x-guest-layout>
    <!-- Estado de la sesión -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Correo Electrónico -->
        <div>
            <x-input-label for="email" :value="__('Correo Electrónico')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="ejemplo@gmail.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Contraseña -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Contraseña')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password"
                            placeholder="••••••••" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Recordarme -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-amber-600 shadow-sm focus:ring-amber-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">Recordarme</span>
            </label>
        </div>

        <div class="flex items-center justify-between mt-4">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-amber-500" href="{{ route('password.request') }}">
                    ¿Olvidaste tu contraseña?
                </a>
            @endif

            <x-primary-button class="ms-3 bg-amber-600 hover:bg-amber-700 active:bg-amber-800">
                Iniciar Sesión
            </x-primary-button>
        </div>

        <div class="mt-4 pt-3 border-t border-gray-200 text-center">
            @if (Route::has('register'))
                <a class="text-sm text-amber-700 hover:text-amber-900 font-semibold underline" href="{{ route('register') }}">
                    ¿Eres nuevo estudiante? Regístrate aquí
                </a>
            @endif
        </div>

        <div class="mt-4 p-3 bg-amber-50 border border-amber-300 rounded text-xs text-amber-950 leading-relaxed shadow-sm">
            <p class="font-bold text-amber-900 mb-1">Ingeniero, entre con este usuario si quiere poder registrar, leer, editar o eliminar datos:</p>
            <div><strong>Email:</strong> <span class="font-mono bg-amber-100 px-1.5 py-0.5 rounded text-black font-semibold">mrchess@gmail.com</span></div>
            <div class="mt-1"><strong>Contraseña:</strong> <span class="font-mono bg-amber-100 px-1.5 py-0.5 rounded text-black font-semibold">mrchess123</span></div>
            <p class="mt-2 text-gray-600 italic">(Nota: Si se registra como nuevo usuario, tendrá perfil de estudiante/solo lectura).</p>
        </div>
    </form>
</x-guest-layout>
