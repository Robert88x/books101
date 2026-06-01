<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="mb-10 text-center">
        <h2 class="text-3xl font-bold tracking-tighter text-gray-900 dark:text-white">Welcome Back</h2>
        <p class="text-gray-500 dark:text-white/40 text-sm mt-2">Enter your credentials to access your library</p>
    </div>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-[10px] uppercase font-bold text-red-500" />
        </div>

        <!-- Password -->
        <div class="mt-6">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-[10px] uppercase font-bold text-red-500" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-6">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-200 dark:border-white/10 dark:bg-white/5 text-[#f53003] shadow-sm focus:ring-[#f53003]" name="remember">
                <span class="ms-2 text-sm text-gray-500 dark:text-white/40">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex flex-col gap-6 mt-10">
            <x-primary-button>
                {{ __('Log in') }}
            </x-primary-button>

            <div class="flex items-center justify-between px-2">
                @if (Route::has('password.request'))
                    <a class="text-xs text-gray-400 hover:text-[#f53003] transition-colors" href="{{ route('password.request') }}">
                        {{ __('Forgot password?') }}
                    </a>
                @endif
                
                @if (Route::has('register'))
                    <a class="text-xs text-gray-400 dark:text-white/30 hover:text-[#f53003] transition-colors font-bold uppercase tracking-widest" href="{{ route('register') }}">
                        {{ __('Create Account') }}
                    </a>
                @endif
            </div>
        </div>
    </form>
</x-guest-layout>
