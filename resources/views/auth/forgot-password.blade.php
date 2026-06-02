<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" style="color:#ffffff;">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lupa Password — KUGAS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; }

        html, body {
            color: #ffffff !important;
        }
        body {
            font-family: 'DM Sans', sans-serif;
            background: #08080f;
            overflow-x: hidden;
        }

        /* ── Mesh background ── */
        .mesh-bg {
            position: fixed; inset: 0; z-index: 0;
            background:
                radial-gradient(ellipse 65% 55% at 80% 20%, rgba(245,158,11,.3) 0%, transparent 60%),
                radial-gradient(ellipse 55% 50% at 20% 80%, rgba(99,60,255,.35) 0%, transparent 55%),
                radial-gradient(ellipse 50% 60% at 50% 50%, rgba(30,20,80,.85) 0%, transparent 70%),
                #08080f;
        }
        .mesh-orb {
            position: absolute; border-radius: 9999px;
            filter: blur(80px); opacity: .45;
            animation: drift 13s ease-in-out infinite alternate;
        }
        .orb1 { width: 380px; height: 380px; background: rgba(245,158,11,.35); top: -100px; right: -80px; animation-delay: 0s; }
        .orb2 { width: 320px; height: 320px; background: rgba(111,76,255,.4);  bottom: -80px; left: -60px; animation-delay: -5s; }
        @keyframes drift {
            from { transform: translate(0,0) scale(1); }
            to   { transform: translate(20px,15px) scale(1.04); }
        }

        .grain::after {
            content: ''; position: fixed; inset: 0; pointer-events: none; z-index: 1;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.04'/%3E%3C/svg%3E");
            opacity: .3;
        }

        /* ── Glass card ── */
        .glass-card {
            background: rgba(255,255,255,.06);
            backdrop-filter: blur(28px);
            -webkit-backdrop-filter: blur(28px);
            border: 1px solid rgba(255,255,255,.10);
        }

        /* ── Input ── */
        .input-field {
            width: 100%;
            background: rgba(255,255,255,.07);
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 12px;
            padding: 12px 16px 12px 44px;
            color: #fff;
            font-size: 0.9rem;
            font-family: 'DM Sans', sans-serif;
            transition: all .25s; outline: none;
        }
        .input-field::placeholder { color: rgba(255,255,255,.3); }
        .input-field:focus {
            border-color: rgba(245,158,11,.55);
            background: rgba(245,158,11,.07);
            box-shadow: 0 0 0 3px rgba(245,158,11,.12);
        }
        .input-field:-webkit-autofill { -webkit-box-shadow: 0 0 0 1000px rgba(20,10,50,1) inset; -webkit-text-fill-color: #fff; }

        /* ── Button ── */
        .btn-primary {
            position: relative; overflow: hidden;
            background: linear-gradient(135deg, #f59e0b, #db2777);
            transition: all .3s ease;
            box-shadow: 0 0 28px rgba(245,158,11,.35);
            border: none; cursor: pointer;
        }
        .btn-primary::before {
            content: ''; position: absolute; inset: 0;
            background: linear-gradient(135deg, #fbbf24, #ec4899);
            opacity: 0; transition: opacity .3s;
        }
        .btn-primary:hover::before { opacity: 1; }
        .btn-primary:hover { transform: translateY(-1px); box-shadow: 0 0 40px rgba(245,158,11,.5); }
        .btn-primary span { position: relative; z-index: 1; }

        /* ── Session status (success) ── */
        .session-status {
            background: rgba(52,211,153,.09);
            border: 1px solid rgba(52,211,153,.22);
            color: #6ee7b7;
            border-radius: 12px;
            padding: 12px 15px;
            font-size: 0.83rem;
            display: flex; align-items: flex-start; gap: 10px;
            margin-bottom: 20px;
            line-height: 1.5;
        }

        /* ── Error ── */
        .input-error { color: #f87171; font-size: 0.76rem; margin-top: 5px; display: flex; align-items: center; gap: 4px; }

        /* ── Steps indicator ── */
        .step-row { display: flex; align-items: center; gap: 0; margin-bottom: 24px; }
        .step-item {
            display: flex; align-items: center; gap: 8px;
            font-size: .75rem; font-weight: 600;
        }
        .step-dot {
            width: 26px; height: 26px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: .68rem; font-weight: 800;
            flex-shrink: 0;
        }
        .step-dot.done   { background: linear-gradient(135deg,#f59e0b,#db2777); color: #fff; }
        .step-dot.active { background: rgba(245,158,11,.2); color: #fcd34d; border: 1.5px solid rgba(245,158,11,.4); }
        .step-dot.idle   { background: rgba(255,255,255,.07); color: rgba(255,255,255,.25); border: 1px solid rgba(255,255,255,.1); }
        .step-label.done   { color: rgba(255,255,255,.55); }
        .step-label.active { color: #fcd34d; }
        .step-label.idle   { color: rgba(255,255,255,.2); }
        .step-line { flex: 1; height: 1px; background: rgba(255,255,255,.08); margin: 0 8px; }

        /* ── Info box ── */
        .info-box {
            background: rgba(245,158,11,.07);
            border: 1px solid rgba(245,158,11,.15);
            border-radius: 12px;
            padding: 14px 15px;
            display: flex; gap: 10px;
            margin-bottom: 22px;
        }
        .info-box i { color: rgba(245,158,11,.7); font-size: .85rem; margin-top: 1px; flex-shrink: 0; }
        .info-box p { font-size: .81rem; color: rgba(255,255,255,.42); line-height: 1.55; }

        /* ── Divider ── */
        .divider-line { height: 1px; background: linear-gradient(90deg, transparent, rgba(255,255,255,.08), transparent); }

        /* ── Ring decoration ── */
        .ring-deco {
            border: 1px solid rgba(255,255,255,.05);
            border-radius: 9999px; position: absolute;
            animation: spin-slow 28s linear infinite;
        }
        @keyframes spin-slow { to { transform: rotate(360deg); } }

        @keyframes fadeUp { from{opacity:0;transform:translateY(18px)} to{opacity:1;transform:translateY(0)} }
        .fu  { animation: fadeUp .6s ease forwards; }
        .d1  { animation-delay:.08s; opacity:0; }
        .d2  { animation-delay:.2s;  opacity:0; }
        .d3  { animation-delay:.32s; opacity:0; }

        .label-text { display: block; color: rgba(255,255,255,.55); font-size: .8rem; font-weight: 600; margin-bottom: 8px; }
    </style>
</head>
<body class="grain min-h-screen flex items-center justify-center p-4">

    <!-- Background -->
    <div class="mesh-bg">
        <div class="mesh-orb orb1"></div>
        <div class="mesh-orb orb2"></div>
    </div>

    <!-- Deco rings -->
    <div class="ring-deco w-72 h-72 bottom-10 right-10 hidden lg:block" style="animation-direction:reverse;"></div>
    <div class="ring-deco w-44 h-44 top-12 left-16 hidden lg:block" style="animation-duration:20s;"></div>

    <!-- Main -->
    <div class="relative z-10 w-full max-w-md">

        <!-- Logo -->
        <div class="fu d1 text-center mb-8">
            <a href="{{ url('/') }}" class="inline-flex items-center gap-3 group">
                <div class="w-10 h-10 rounded-2xl bg-gradient-to-br from-violet-500 to-pink-500 flex items-center justify-center shadow-lg shadow-violet-500/30 group-hover:scale-105 transition-transform">
                    <i class="fas fa-layer-group text-white text-sm"></i>
                </div>
                <span class="text-2xl font-bold text-white" style="font-family:'Outfit',sans-serif;">KUGAS</span>
            </a>
            <p class="text-white/30 text-sm mt-2">Reset kata sandimu</p>
        </div>

        <!-- Card -->
        <div class="fu d2 glass-card rounded-3xl p-8">

            <!-- Step indicator -->
            <div class="step-row">
                <div class="step-item">
                    <div class="step-dot done"><i class="fas fa-envelope" style="font-size:.6rem;"></i></div>
                    <span class="step-label done">Email</span>
                </div>
                <div class="step-line"></div>
                <div class="step-item">
                    <div class="step-dot idle">2</div>
                    <span class="step-label idle">Link Reset</span>
                </div>
                <div class="step-line"></div>
                <div class="step-item">
                    <div class="step-dot idle">3</div>
                    <span class="step-label idle">Password Baru</span>
                </div>
            </div>

            <!-- Heading -->
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-white mb-1" style="font-family:'Outfit',sans-serif;">
                    Lupa Password? 🔑
                </h1>
                <p class="text-white/38 text-sm leading-relaxed">
                    Masukkan email akunmu dan kami akan mengirimkan link untuk membuat password baru.
                </p>
            </div>

            <!-- Session status -->
            @if (session('status'))
                <div class="session-status">
                    <i class="fas fa-check-circle text-emerald-400 mt-0.5 flex-shrink-0"></i>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            <!-- Info box -->
            <div class="info-box">
                <i class="fas fa-info-circle"></i>
                <p>Pastikan kamu memasukkan email yang terdaftar di KUGAS. Cek folder <strong style="color:rgba(255,255,255,.55);">Spam</strong> jika email tidak masuk dalam beberapa menit.</p>
            </div>

            <!-- Form -->
            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <!-- Email -->
                <div class="mb-7">
                    <label for="email" class="label-text">Alamat Email</label>
                    <div class="relative">
                        <i class="fas fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-white/30 text-sm pointer-events-none"></i>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required autofocus
                            placeholder="nama@email.com"
                            class="input-field"
                        />
                    </div>
                    @error('email')
                        <p class="input-error"><i class="fas fa-exclamation-circle"></i>{{ $message }}</p>
                    @enderror
                </div>

                <!-- Submit -->
                <button type="submit" class="btn-primary w-full py-3.5 rounded-2xl font-semibold text-white text-base">
                    <span class="flex items-center justify-center gap-2">
                        <i class="fas fa-paper-plane text-sm"></i>
                        Kirim Link Reset Password
                    </span>
                </button>
            </form>

            <!-- Divider -->
            <div class="divider-line my-6"></div>

            <!-- Back to login -->
            <div class="flex items-center justify-center gap-6 text-sm">
                <a href="{{ route('login') }}" class="flex items-center gap-2 text-white/35 hover:text-white/70 transition-colors font-medium">
                    <i class="fas fa-arrow-left text-xs"></i>
                    Kembali ke Login
                </a>
                <span class="text-white/15">·</span>
                <a href="{{ route('register') }}" class="text-violet-400 hover:text-violet-300 transition-colors font-semibold">
                    Buat Akun Baru →
                </a>
            </div>
        </div>

        <!-- Footer -->
        <p class="fu d3 text-center text-white/18 text-xs mt-6">
            © {{ date('Y') }} KUGAS · Dibuat untuk mahasiswa Indonesia
        </p>
    </div>

</body>
</html>