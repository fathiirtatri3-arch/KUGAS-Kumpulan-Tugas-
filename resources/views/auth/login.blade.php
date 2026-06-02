<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk — KUGAS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: 'DM Sans', sans-serif;
            background: #08080f;
            overflow-x: hidden;
        }

        .mesh-bg {
            position: fixed;
            inset: 0;
            z-index: 0;
            background:
                radial-gradient(ellipse 70% 60% at 15% 20%,  rgba(99,60,255,.4) 0%, transparent 60%),
                radial-gradient(ellipse 60% 50% at 85% 75%,  rgba(220,40,160,.3) 0%, transparent 55%),
                radial-gradient(ellipse 50% 60% at 50% 50%,  rgba(30,20,80,.85) 0%, transparent 70%),
                #08080f;
        }

        .mesh-orb {
            position: absolute;
            border-radius: 9999px;
            filter: blur(80px);
            opacity: .5;
            animation: drift 12s ease-in-out infinite alternate;
        }
        .orb1 { width: 450px; height: 450px; background: rgba(111,76,255,.45); top: -100px; left: -100px; animation-delay: 0s; }
        .orb2 { width: 350px; height: 350px; background: rgba(220,50,180,.4); bottom: -80px; right: -80px; animation-delay: -5s; }
        @keyframes drift {
            from { transform: translate(0,0) scale(1); }
            to   { transform: translate(25px,15px) scale(1.05); }
        }

        .grain::after {
            content: '';
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 1;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.04'/%3E%3C/svg%3E");
            opacity: .35;
        }

        .glass-card {
            background: rgba(255,255,255,.06);
            backdrop-filter: blur(28px);
            -webkit-backdrop-filter: blur(28px);
            border: 1px solid rgba(255,255,255,.10);
        }

        /* Input styling */
        .input-field {
            width: 100%;
            background: rgba(255,255,255,.07);
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 12px;
            padding: 12px 16px 12px 44px;
            color: #fff;
            font-size: 0.9rem;
            font-family: 'DM Sans', sans-serif;
            transition: all .25s ease;
            outline: none;
        }
        .input-field::placeholder { color: rgba(255,255,255,.3); }
        .input-field:focus {
            border-color: rgba(139,92,246,.6);
            background: rgba(139,92,246,.08);
            box-shadow: 0 0 0 3px rgba(139,92,246,.15);
        }
        .input-field:-webkit-autofill,
        .input-field:-webkit-autofill:focus {
            -webkit-box-shadow: 0 0 0 1000px rgba(20,10,50,1) inset;
            -webkit-text-fill-color: #fff;
        }

        /* Checkbox */
        .custom-checkbox {
            appearance: none;
            width: 18px;
            height: 18px;
            border: 1px solid rgba(255,255,255,.2);
            border-radius: 6px;
            background: rgba(255,255,255,.06);
            cursor: pointer;
            transition: all .2s;
            flex-shrink: 0;
        }
        .custom-checkbox:checked {
            background: linear-gradient(135deg, #7c3aed, #db2777);
            border-color: transparent;
        }
        .custom-checkbox:checked::after {
            content: '✓';
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 11px;
            font-weight: 700;
            height: 100%;
        }

        /* Primary button */
        .btn-primary {
            position: relative;
            overflow: hidden;
            background: linear-gradient(135deg, #7c3aed, #db2777);
            transition: all .3s ease;
            box-shadow: 0 0 28px rgba(124,58,237,.35);
            border: none;
            cursor: pointer;
        }
        .btn-primary::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, #8b5cf6, #ec4899);
            opacity: 0;
            transition: opacity .3s;
        }
        .btn-primary:hover::before { opacity: 1; }
        .btn-primary:hover { transform: translateY(-1px); box-shadow: 0 0 40px rgba(124,58,237,.5); }
        .btn-primary span { position: relative; z-index: 1; }

        /* Input error */
        .input-error {
            color: #f87171;
            font-size: 0.78rem;
            margin-top: 6px;
        }

        /* Label */
        .input-label {
            display: block;
            color: rgba(255,255,255,.6);
            font-size: 0.82rem;
            font-weight: 500;
            margin-bottom: 8px;
            letter-spacing: 0.02em;
        }

        /* Decorative ring */
        .ring-deco {
            border: 1px solid rgba(255,255,255,.06);
            border-radius: 9999px;
            position: absolute;
            animation: spin-slow 30s linear infinite;
        }
        @keyframes spin-slow { to { transform: rotate(360deg); } }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .animate-fadeup { animation: fadeUp .6s ease forwards; }
        .delay-1 { animation-delay: .1s; opacity: 0; }
        .delay-2 { animation-delay: .2s; opacity: 0; }
        .delay-3 { animation-delay: .3s; opacity: 0; }

        /* Divider */
        .divider-line {
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,.1), transparent);
        }

        /* Session status */
        .session-status {
            background: rgba(52,211,153,.1);
            border: 1px solid rgba(52,211,153,.25);
            color: #6ee7b7;
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 0.85rem;
            margin-bottom: 20px;
        }
    </style>
</head>
<body class="grain min-h-screen flex items-center justify-center p-4">

    <!-- Background -->
    <div class="mesh-bg">
        <div class="mesh-orb orb1"></div>
        <div class="mesh-orb orb2"></div>
    </div>

    <!-- Decorative rings -->
    <div class="ring-deco w-72 h-72 top-10 right-10 hidden lg:block opacity-40" style="animation-direction:reverse;"></div>
    <div class="ring-deco w-48 h-48 bottom-16 left-12 hidden lg:block opacity-30" style="animation-duration:20s;"></div>

    <!-- Main container -->
    <div class="relative z-10 w-full max-w-md">

        <!-- Logo / brand -->
        <div class="animate-fadeup delay-1 text-center mb-8">
            <a href="{{ url('/') }}" class="inline-flex items-center gap-3 group">
                <div class="w-10 h-10 rounded-2xl bg-gradient-to-br from-violet-500 to-pink-500 flex items-center justify-center shadow-lg shadow-violet-500/30 group-hover:scale-105 transition-transform">
                    <i class="fas fa-layer-group text-white text-sm"></i>
                </div>
                <span class="text-2xl font-bold text-white" style="font-family:'Outfit',sans-serif;">KUGAS</span>
            </a>
            <p class="text-white/35 text-sm mt-2">Kumpulan Tugas Mahasiswa</p>
        </div>

        <!-- Card -->
        <div class="animate-fadeup delay-2 glass-card rounded-3xl p-8">

            <!-- Card header -->
            <div class="mb-7">
                <h1 class="text-2xl font-bold text-white" style="font-family:'Outfit',sans-serif;">Selamat Datang 👋</h1>
                <p class="text-white/45 text-sm mt-1.5">Masuk ke akun KUGAS kamu</p>
            </div>

            <!-- Session Status -->
            @if (session('status'))
                <div class="session-status">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email -->
                <div class="animate-fadeup delay-2 mb-5">
                    <label for="email" class="input-label">
                        Alamat Email
                    </label>
                    <div class="relative">
                        <i class="fas fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-white/30 text-sm pointer-events-none"></i>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="username"
                            placeholder="nama@email.com"
                            class="input-field"
                        />
                    </div>
                    @error('email')
                        <p class="input-error"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div class="animate-fadeup delay-3 mb-5">
                    <label for="password" class="input-label">
                        Password
                    </label>
                    <div class="relative">
                        <i class="fas fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-white/30 text-sm pointer-events-none"></i>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            required
                            autocomplete="current-password"
                            placeholder="••••••••"
                            class="input-field"
                        />
                    </div>
                    @error('password')
                        <p class="input-error"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                    @enderror
                </div>

                <!-- Remember Me + Forgot -->
                <div class="flex items-center justify-between mb-7">
                    <label for="remember_me" class="flex items-center gap-2.5 cursor-pointer group">
                        <input id="remember_me" type="checkbox" class="custom-checkbox" name="remember">
                        <span class="text-sm text-white/50 group-hover:text-white/70 transition-colors select-none">Ingat saya</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-sm text-violet-400 hover:text-violet-300 transition-colors font-medium">
                            Lupa password?
                        </a>
                    @endif
                </div>

                <!-- Submit -->
                <button type="submit" class="btn-primary w-full py-3.5 rounded-2xl font-semibold text-white text-base">
                    <span class="flex items-center justify-center gap-2">
                        <i class="fas fa-sign-in-alt"></i>
                        Masuk ke Akun
                    </span>
                </button>
            </form>

            <!-- Divider -->
            <div class="divider-line my-6"></div>

            <!-- Register link -->
            <p class="text-center text-white/40 text-sm">
                Belum punya akun?
                <a href="{{ route('register') }}" class="text-violet-400 hover:text-violet-300 font-semibold transition-colors ml-1">
                    Daftar Gratis →
                </a>
            </p>
        </div>

        <!-- Footer note -->
        <p class="animate-fadeup delay-3 text-center text-white/20 text-xs mt-6">
            © {{ date('Y') }} KUGAS · Dibuat untuk mahasiswa Indonesia
        </p>
    </div>

</body>
</html>