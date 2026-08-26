<x-guest-layout>
    <style>
        .login-avatar-scene {
            position: fixed;
            top: 50%;
            left: calc(50% + 15rem);
            width: min(25vw, 22rem);
            height: min(68vh, 34rem);
            transform: translate(12rem, -50%);
            overflow: visible;
            animation: scene-enter 1.3s cubic-bezier(.22, 1, .36, 1) forwards;
            z-index: 10;
        }

        .login-avatar-scene.is-departing {
            animation: scene-depart 1.1s cubic-bezier(.65, 0, .84, .26) forwards;
        }

        .login-road,
        .login-driver,
        .login-car,
        .login-welcome-card,
        .login-avatar-scene > svg {
            display: none !important;
        }

        .login-portrait-frame {
            position: relative;
            width: 100%;
            height: 100%;
            padding: .65rem;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, .42);
            border-radius: 2rem;
            background: linear-gradient(145deg, rgba(255, 255, 255, .3), rgba(255, 255, 255, .04));
            box-shadow: 1.5rem 2rem 4rem rgba(23, 29, 45, .28), inset 0 0 0 1px rgba(255, 255, 255, .08);
            transform: rotate(4deg);
            animation: portrait-settle 1.4s cubic-bezier(.22, 1, .36, 1) both;
        }

        .login-avatar-scene.is-smiling .login-portrait-frame {
            transform: translateY(-.45rem) rotate(2deg) scale(1.025);
            box-shadow: 1.5rem 2rem 4rem rgba(23, 29, 45, .28), 0 0 2.5rem rgba(245, 48, 3, .2), inset 0 0 0 1px rgba(255, 255, 255, .08);
        }

        .login-portrait-frame::before {
            content: '';
            position: absolute;
            inset: 1rem;
            border: 1px solid rgba(255, 255, 255, .22);
            border-radius: 1.45rem;
            pointer-events: none;
            z-index: 2;
        }

        .login-portrait-image {
            position: absolute;
            inset: .65rem;
            width: calc(100% - 1.3rem);
            height: calc(100% - 1.3rem);
            object-fit: cover;
            object-position: center;
            border-radius: 1.45rem;
            transition: filter .45s ease, transform .45s ease;
        }

        .login-avatar-scene.is-smiling .login-portrait-image {
            filter: saturate(1.12) brightness(1.04);
            transform: scale(1.018);
        }

        .login-portrait-label {
            position: absolute;
            right: -1.7rem;
            bottom: 1.8rem;
            padding: .65rem .85rem;
            border-radius: .9rem;
            background: #f53003;
            color: white;
            font-size: .65rem;
            font-weight: 800;
            letter-spacing: .14em;
            text-transform: uppercase;
            box-shadow: .6rem .7rem 1.2rem rgba(245, 48, 3, .24);
            transform: rotate(-5deg);
            z-index: 3;
            transition: background-color .35s ease, transform .35s ease;
        }

        .login-avatar-scene.is-smiling .login-portrait-label {
            background: #16a34a;
            transform: rotate(-5deg) translateY(-.2rem);
        }

        @keyframes scene-enter {
            to { transform: translate(0, -50%); }
        }

        @keyframes scene-depart {
            to { transform: translate(-18rem, -50%); opacity: 0; }
        }

        @keyframes portrait-settle {
            0% { opacity: 0; transform: translateY(2rem) rotate(10deg) scale(.94); }
            100% { opacity: 1; transform: translateY(0) rotate(4deg) scale(1); }
        }

        @keyframes car-arrive {
            0%, 38% { transform: translateX(16rem) rotateX(8deg) rotateY(-8deg); }
            52%, 100% { transform: translateX(0) rotateX(8deg) rotateY(-8deg); }
        }

        @keyframes driver-exit {
            0%, 48% { transform: translateX(0) translateY(1.5rem); opacity: 0; }
            68%, 100% { transform: translateX(-2.8rem) translateY(0); opacity: 1; }
        }

        @keyframes welcome-pop {
            0%, 55% { opacity: 0; transform: scale(.7) translateX(.8rem); }
            70%, 100% { opacity: 1; transform: scale(1) translateX(0); }
        }

        @keyframes driver-enter-car {
            to { transform: translateX(2.6rem) translateY(2rem) scale(.7); opacity: 0; }
        }

        @keyframes car-leave {
            0%, 45% { transform: translateX(0) rotateX(8deg) rotateY(-8deg); }
            100% { transform: translateX(-18rem) rotateX(8deg) rotateY(-8deg); }
        }

        @keyframes welcome-leave {
            to { opacity: 0; transform: scale(.7) translateX(.8rem); }
        }

        @media (max-width: 1099px) {
            .login-avatar-scene { display: none; }
        }

        @media (prefers-reduced-motion: reduce) {
            .login-avatar-scene,
            .login-portrait-frame { animation: none; }
            .login-avatar-scene { transform: translate(0, -50%); }
        }
    </style>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="login-avatar-scene" :class="{ 'is-smiling': avatarSmiling, 'is-departing': avatarSitting }" role="img" aria-label="Young student reading a book">
        <div class="login-portrait-frame">
            <img class="login-portrait-image" src="{{ asset('storage/images/portrait-young-student-with-book-education-day.jpg') }}" alt="Young student holding a book">
            <div class="login-portrait-label" x-text="avatarSmiling ? 'Welcome, reader' : 'Read. Grow. Belong.'">Read. Grow. Belong.</div>
        </div>
        <div class="login-road" aria-hidden="true"></div>
        <div class="login-driver" aria-hidden="true"></div>
        <div class="login-car" aria-hidden="true"></div>
        <div class="login-welcome-card" aria-hidden="true">Please<br>welcome to Books 101</div>
        <svg class="h-auto w-full" viewBox="0 0 260 300" fill="none" aria-hidden="true">
            <defs>
                <linearGradient id="avatarSkin" x1="90" y1="30" x2="150" y2="100" gradientUnits="userSpaceOnUse">
                    <stop stop-color="#f2b08a"/>
                    <stop offset=".6" stop-color="#c9825b"/>
                    <stop offset="1" stop-color="#8f4e3b"/>
                </linearGradient>
                <linearGradient id="avatarShirt" x1="86" y1="85" x2="160" y2="180" gradientUnits="userSpaceOnUse">
                    <stop stop-color="#60a5fa"/>
                    <stop offset=".55" stop-color="#2563eb"/>
                    <stop offset="1" stop-color="#173b9c"/>
                </linearGradient>
                <linearGradient id="avatarCard" x1="165" y1="110" x2="230" y2="160" gradientUnits="userSpaceOnUse">
                    <stop stop-color="#ffffff"/>
                    <stop offset="1" stop-color="#dbeafe"/>
                </linearGradient>
                <linearGradient id="avatarHair" x1="100" y1="25" x2="145" y2="65" gradientUnits="userSpaceOnUse">
                    <stop stop-color="#555b68"/>
                    <stop offset="1" stop-color="#242832"/>
                </linearGradient>
                <linearGradient id="avatarRed" x1="95" y1="35" x2="160" y2="190" gradientUnits="userSpaceOnUse">
                    <stop stop-color="#ff765d"/>
                    <stop offset=".5" stop-color="#f53003"/>
                    <stop offset="1" stop-color="#a61f08"/>
                </linearGradient>
            </defs>
            <circle cx="132" cy="132" r="108" fill="#f53003" opacity=".05"/>
            <ellipse cx="130" cy="284" rx="72" ry="8" fill="#30343b" opacity=".14"/>
            <g class="login-avatar-standing">
                <path d="M98 55c0-17 8-27 20-27 14 0 23 10 23 27v14H98V55Z" fill="url(#avatarSkin)"/>
                <path d="M92 52c1-24 16-37 36-33 15 3 24 14 24 29-19-8-39-6-60 4Z" fill="url(#avatarHair)"/>
                <path d="M99 42c5-18 18-29 35-25 10 2 17 8 20 18-20-3-38-1-55 7Z" fill="url(#avatarRed)"/>
                <path d="M103 52c4-3 8-4 12-2m11 0c4-2 8-1 12 2" stroke="#242832" stroke-linecap="round" stroke-width="3"/>
                <circle cx="110" cy="59" r="3" fill="#242832"/><circle cx="131" cy="59" r="3" fill="#242832"/>
                <path d="M120 60v8m-8 4c5 5 12 5 17 0" stroke="#9b5c43" stroke-linecap="round" stroke-width="3"/>
                <path d="M91 104c8-18 20-25 35-25s28 8 35 25l-7 75H99l-8-75Z" fill="url(#avatarShirt)" stroke="#173b9c" stroke-linejoin="round" stroke-width="4"/>
                <path d="m108 91 18 15 17-15" fill="white" opacity=".9"/>
                <path d="M126 106h12l-7 11h-9Z" fill="#f53003"/>
                <path d="m105 178-8 82m50-82 10 82" stroke="#30343b" stroke-linecap="round" stroke-width="11"/>
                <path d="m97 260-10 2m70-2 11 2" stroke="#30343b" stroke-linecap="round" stroke-width="5"/>
                <path d="m99 105-28 61 31 16m57-77 29 28" stroke="#c9825b" stroke-linecap="round" stroke-linejoin="round" stroke-width="9"/>
                <g class="login-avatar-card">
                    <rect x="165" y="112" width="65" height="48" rx="5" fill="url(#avatarCard)" stroke="#f53003" stroke-width="4"/>
                    <path d="M178 130h38M178 141h25" stroke="#f53003" stroke-linecap="round" stroke-width="4"/>
                    <path d="M178 151h14" stroke="#30343b" stroke-linecap="round" stroke-width="3"/>
                    <circle cx="219" cy="149" r="5" fill="#ffd166"/>
                </g>
            </g>
            <g class="login-avatar-seated">
                <path d="M98 55c0-17 8-27 20-27 14 0 23 10 23 27v14H98V55Z" fill="url(#avatarSkin)"/>
                <path d="M92 52c1-24 16-37 36-33 15 3 24 14 24 29-19-8-39-6-60 4Z" fill="url(#avatarHair)"/>
                <path d="M99 42c5-18 18-29 35-25 10 2 17 8 20 18-20-3-38-1-55 7Z" fill="url(#avatarRed)"/>
                <path d="M103 52c4-3 8-4 12-2m11 0c4-2 8-1 12 2" stroke="#242832" stroke-linecap="round" stroke-width="3"/>
                <circle cx="110" cy="59" r="3" fill="#242832"/><circle cx="131" cy="59" r="3" fill="#242832"/>
                <path d="M120 60v8m-8 4c5 5 12 5 17 0" stroke="#9b5c43" stroke-linecap="round" stroke-width="3"/>
                <path d="M91 104c8-18 20-25 35-25s28 8 35 25l-7 67H99l-8-67Z" fill="url(#avatarShirt)" stroke="#173b9c" stroke-linejoin="round" stroke-width="4"/>
                <path d="m108 91 18 15 17-15" fill="white" opacity=".9"/>
                <path d="M126 106h12l-7 11h-9Z" fill="#f53003"/>
                <path d="m104 166 45 4 34 48m-78-48-32 32" stroke="#30343b" stroke-linecap="round" stroke-width="11"/>
                <path d="m75 202-12 3m120 13 12 3" stroke="#30343b" stroke-linecap="round" stroke-width="5"/>
                <path d="m99 108-30 55 42 10m45-65 27 28" stroke="#c9825b" stroke-linecap="round" stroke-linejoin="round" stroke-width="9"/>
                <g class="login-avatar-card">
                    <rect x="164" y="112" width="65" height="48" rx="5" fill="url(#avatarCard)" stroke="#f53003" stroke-width="4"/>
                    <path d="M177 130h38M177 141h25" stroke="#f53003" stroke-linecap="round" stroke-width="4"/>
                    <path d="M177 151h14" stroke="#30343b" stroke-linecap="round" stroke-width="3"/>
                </g>
            </g>
        </svg>
    </div>

    <div class="mb-10 text-center">
        <h2 class="text-3xl font-bold tracking-tighter text-gray-900 dark:text-white">Welcome Back</h2>
        <p class="text-gray-500 dark:text-white/40 text-sm mt-2">Enter your credentials to access your library</p>
    </div>

    <form method="POST" action="{{ route('login') }}" x-data="{ showPassword: false, emailValue: '', passwordValue: '' }">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" x-model="emailValue" @input="avatarSmiling = emailValue.length > 0" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <p x-show="emailValue.length > 0 && !/^\S+@\S+\.\S+$/.test(emailValue)" x-cloak class="mt-2 text-xs font-semibold text-red-500">Enter a valid email address.</p>
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-[10px] uppercase font-bold text-red-500" />
        </div>

        <!-- Password -->
        <div class="mt-6">
            <x-input-label for="password" :value="__('Password')" />
            <div class="relative mt-1 w-full">
                <x-text-input id="password" x-model="passwordValue" @input="avatarSitting = passwordValue.length > 0" class="block w-full pr-12"
                            x-bind:type="showPassword ? 'text' : 'password'"
                            name="password"
                            required autocomplete="current-password" />
                <button type="button" @click="showPassword = !showPassword" class="absolute right-0 top-0 z-10 flex h-full w-12 items-center justify-center rounded-r-2xl text-gray-400 transition hover:text-[#f53003]" aria-controls="password" :aria-label="showPassword ? 'Hide password' : 'Show password'" :title="showPassword ? 'Hide password' : 'Show password'">
                    <svg x-show="!showPassword" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <svg x-show="showPassword" x-cloak class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3l18 18M10.584 10.587a2 2 0 002.829 2.829M9.88 5.09A10.94 10.94 0 0112 5c4.478 0 8.268 2.943 9.542 7a10.96 10.96 0 01-4.132 5.411M6.61 6.61C4.57 7.75 3.04 9.57 2.458 12c.624 1.99 1.69 3.68 3.11 4.93"/></svg>
                </button>
            </div>
            <p x-show="passwordValue.length > 0 && passwordValue.length < 8" x-cloak class="mt-2 text-xs font-semibold text-red-500">Password must be at least 8 characters.</p>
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
