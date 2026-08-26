<x-guest-layout>
    <style>
        .login-avatar-scene {
            position: fixed;
            top: 50%;
            left: calc(50% + 15rem);
            width: min(24vw, 19rem);
            height: 18rem;
            transform: translate(12rem, -50%);
            perspective: 900px;
            animation: scene-enter 1.3s cubic-bezier(.22, 1, .36, 1) forwards;
            z-index: 10;
        }

        .login-avatar-scene.is-departing {
            animation: scene-depart 1.1s cubic-bezier(.65, 0, .84, .26) forwards;
        }

        .login-avatar-scene.is-departing .login-car {
            animation: car-leave 1.1s cubic-bezier(.65, 0, .84, .26) forwards;
        }

        .login-avatar-scene.is-departing .login-driver {
            animation: driver-enter-car .55s ease-in forwards;
        }

        .login-avatar-scene.is-departing .login-welcome-card {
            animation: welcome-leave .35s ease-in forwards;
        }

        .login-avatar-model,
        .login-avatar-scene > svg {
            display: none;
        }

        .login-road {
            position: absolute;
            right: -1rem;
            bottom: 1rem;
            width: 18rem;
            height: .45rem;
            border-radius: 999px;
            background: repeating-linear-gradient(90deg, #30343b 0 1.8rem, transparent 1.8rem 2.8rem);
            opacity: .55;
        }

        .login-car {
            position: absolute;
            right: .5rem;
            bottom: 1.35rem;
            width: 9rem;
            height: 4.5rem;
            border-radius: 1.5rem .8rem .8rem .8rem;
            background: linear-gradient(145deg, #ff917d 0%, #f53003 45%, #9f1e0a 100%);
            border: 1px solid rgba(255, 255, 255, .35);
            box-shadow: inset -.7rem -.7rem 0 rgba(100, 15, 8, .18), inset .4rem .3rem 0 rgba(255, 255, 255, .16), 0 .8rem 1rem rgba(23, 29, 45, .2);
            transform: translateX(0) rotateX(8deg) rotateY(-8deg);
            transform-style: preserve-3d;
            animation: car-arrive 2.2s cubic-bezier(.22, 1, .36, 1) both;
            z-index: 3;
        }

        .login-car::before {
            content: '';
            position: absolute;
            top: -.95rem;
            left: 2rem;
            width: 5.5rem;
            height: 1.8rem;
            border-radius: 1.1rem 1.1rem .2rem .2rem;
            background: linear-gradient(135deg, rgba(233, 250, 255, .96), #65acd6 70%, #32779f);
            border: .25rem solid #b9230d;
            box-shadow: inset .35rem .25rem 0 rgba(255, 255, 255, .45);
            transform: translateZ(1rem) rotateX(-5deg);
        }

        .login-car::after {
            content: '';
            position: absolute;
            left: 1.2rem;
            bottom: -.65rem;
            width: 1.4rem;
            height: 1.4rem;
            border: .35rem solid #242832;
            border-radius: 50%;
            background: radial-gradient(circle, #9da5b1 0 20%, #30343b 22% 58%, #11151c 60% 100%);
            box-shadow: 5.7rem 0 0 -.35rem #9da5b1, 5.7rem 0 0 0 #242832;
            transform: translateZ(.2rem);
        }

        .login-driver {
            position: absolute;
            right: 5.9rem;
            bottom: 5rem;
            width: 4.2rem;
            height: 7rem;
            transform-style: preserve-3d;
            filter: drop-shadow(.35rem .45rem .2rem rgba(23, 29, 45, .22));
            animation: driver-exit 2.2s cubic-bezier(.22, 1, .36, 1) both;
            z-index: 2;
        }

        .login-driver::before {
            content: '';
            position: absolute;
            top: 0;
            left: 1.15rem;
            width: 2rem;
            height: 2rem;
            border-radius: 50%;
            background: radial-gradient(circle at 35% 35%, #f3ba96 0 12%, #c9825b 48%, #754032 100%);
            box-shadow: inset -.35rem -.25rem 0 rgba(117, 64, 50, .25), 0 -.25rem 0 #242832;
        }

        .login-driver::after {
            content: '';
            position: absolute;
            top: 1.75rem;
            left: .75rem;
            width: 3rem;
            height: 4.8rem;
            border-radius: 1rem .9rem .6rem .6rem;
            background: linear-gradient(110deg, #63b4ff, #2563eb 58%, #173b9c);
            border: 1px solid rgba(255, 255, 255, .3);
            box-shadow: inset .35rem .2rem 0 rgba(255, 255, 255, .18), inset -.45rem -.4rem 0 rgba(23, 59, 156, .3), -.6rem 4.2rem 0 -1.15rem #242832, 1.1rem 4.2rem 0 -1.15rem #242832;
        }

        .login-welcome-card {
            position: absolute;
            top: 1rem;
            left: -1.5rem;
            padding: .65rem .8rem;
            border: 2px solid #f53003;
            border-radius: .7rem;
            background: linear-gradient(135deg, #fff, #dbeafe);
            color: #f53003;
            font-size: .55rem;
            font-weight: 900;
            line-height: 1.25;
            letter-spacing: .08em;
            text-align: center;
            text-transform: uppercase;
            box-shadow: 0 .7rem 1.3rem rgba(23, 29, 45, .18);
            animation: welcome-pop 2.2s ease both;
            z-index: 4;
        }

        .login-welcome-card::after {
            content: '';
            position: absolute;
            right: -.4rem;
            bottom: .6rem;
            width: .7rem;
            height: .7rem;
            background: #dbeafe;
            border-right: 2px solid #f53003;
            border-top: 2px solid #f53003;
            transform: rotate(45deg);
        }

        @keyframes scene-enter {
            to { transform: translate(0, -50%); }
        }

        @keyframes scene-depart {
            to { transform: translate(-18rem, -50%); opacity: 0; }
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
            .login-car,
            .login-driver,
            .login-welcome-card { animation: none; }
            .login-avatar-scene { transform: translate(0, -50%); }
        }
    </style>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="login-avatar-scene" :class="{ 'is-departing': avatarSitting }" role="img" aria-label="A person arrives by car, welcomes the user, and leaves when login begins">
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

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" @input="avatarSitting = $event.target.value.length > 0" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-[10px] uppercase font-bold text-red-500" />
        </div>

        <!-- Password -->
        <div class="mt-6">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" @input="avatarSitting = $event.target.value.length > 0" class="block mt-1 w-full"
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
