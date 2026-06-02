<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kugas - Kumpulan Tugas</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        html {
            scroll-behavior: smooth;
        }

        * { box-sizing: border-box; }
        body {
            font-family: 'DM Sans', sans-serif;
            background: #08080f;
            overflow-x: hidden;
        }

        /* ── Animated mesh background ── */
        .mesh-bg {
            position: fixed;
            inset: 0;
            z-index: 0;
            background:
                radial-gradient(ellipse 80% 60% at 20% 10%,  rgba(99,60,255,.45) 0%, transparent 60%),
                radial-gradient(ellipse 60% 50% at 80% 80%,  rgba(220,40,160,.35) 0%, transparent 55%),
                radial-gradient(ellipse 70% 60% at 50% 50%,  rgba(30,20,80,.9)   0%, transparent 70%),
                #08080f;
        }
        .mesh-orb {
            position: absolute;
            border-radius: 9999px;
            filter: blur(80px);
            opacity: .55;
            animation: drift 12s ease-in-out infinite alternate;
        }
        .orb1 { width:520px; height:520px; background:rgba(111,76,255,.5); top:-120px; left:-80px; animation-delay: 0s; }
        .orb2 { width:400px; height:400px; background:rgba(220,50,180,.45); bottom:-100px; right:-60px; animation-delay: -5s; }
        .orb3 { width:280px; height:280px; background:rgba(56,189,248,.3); top:40%; left:60%; animation-delay: -3s; }
        @keyframes drift {
            from { transform: translate(0,0) scale(1); }
            to   { transform: translate(30px,20px) scale(1.06); }
        }

        /* ── Noise grain overlay ── */
        .grain::after {
            content: '';
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 1;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.04'/%3E%3C/svg%3E");
            opacity: .4;
        }

        /* ── Glass card ── */
        .glass {
            background: rgba(255,255,255,.06);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,.10);
        }
        .glass-strong {
            background: rgba(255,255,255,.09);
            backdrop-filter: blur(32px);
            -webkit-backdrop-filter: blur(32px);
            border: 1px solid rgba(255,255,255,.14);
        }

        /* ── Gradient text ── */
        .grad-text {
            background: linear-gradient(135deg, #a78bfa 0%, #f472b6 50%, #fb923c 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .grad-text-alt {
            background: linear-gradient(90deg, #facc15 0%, #fb923c 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* ── Primary button ── */
        .btn-primary {
            position: relative;
            overflow: hidden;
            background: linear-gradient(135deg, #7c3aed, #db2777);
            transition: all .3s ease;
            box-shadow: 0 0 32px rgba(124,58,237,.4);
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
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 0 48px rgba(124,58,237,.6); }
        .btn-primary span { position: relative; z-index: 1; }

        /* ── Secondary button ── */
        .btn-ghost {
            transition: all .3s ease;
            border: 1px solid rgba(255,255,255,.18);
        }
        .btn-ghost:hover {
            background: rgba(255,255,255,.1);
            border-color: rgba(255,255,255,.3);
            transform: translateY(-2px);
        }

        /* ── Feature cards ── */
        .feat-card {
            transition: transform .35s ease, box-shadow .35s ease, border-color .35s ease;
        }
        .feat-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 24px 60px rgba(0,0,0,.4);
        }

        /* ── Stat cards ── */
        .stat-card {
            transition: transform .3s ease;
        }
        .stat-card:hover { transform: scale(1.04); }

        /* ── Pill badge ── */
        .badge-pill {
            background: rgba(124,58,237,.2);
            border: 1px solid rgba(124,58,237,.4);
        }

        /* ── Floating shapes ── */
        .shape-ring {
            border: 1px solid rgba(255,255,255,.08);
            border-radius: 9999px;
            position: absolute;
            animation: spin-slow 30s linear infinite;
        }
        @keyframes spin-slow { to { transform: rotate(360deg); } }

        /* ── Nav link ── */
        .nav-link {
            transition: color .25s;
            position: relative;
        }
        .nav-link::after {
            content: '';
            position: absolute;
            left: 0; bottom: -2px;
            width: 0; height: 1.5px;
            background: linear-gradient(90deg, #a78bfa, #f472b6);
            transition: width .3s;
        }
        .nav-link:hover::after { width: 100%; }

        /* ── Section entrance animation ── */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(30px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .animate-fadeup { animation: fadeUp .8s ease forwards; }
        .delay-1 { animation-delay: .1s; opacity: 0; }
        .delay-2 { animation-delay: .25s; opacity: 0; }
        .delay-3 { animation-delay: .4s; opacity: 0; }
        .delay-4 { animation-delay: .55s; opacity: 0; }

        /* ── Icon glow ── */
        .icon-glow { filter: drop-shadow(0 0 12px currentColor); }

        /* ── Divider line ── */
        .divider { height: 1px; background: linear-gradient(90deg, transparent, rgba(255,255,255,.12), transparent); }

        /* ── Scroll indicator ── */
        @keyframes bounce-slow {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(8px); }
        }
        .bounce-slow { animation: bounce-slow 2s ease-in-out infinite; }

        /* Feature light section overrides */
        .feat-light-card {
            transition: transform .35s ease, box-shadow .35s ease;
        }
        .feat-light-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 50px rgba(0,0,0,.08);
        }
    </style>
</head>
<body class="grain">

    <!-- ── Animated background ── -->
    <div class="mesh-bg">
        <div class="mesh-orb orb1"></div>
        <div class="mesh-orb orb2"></div>
        <div class="mesh-orb orb3"></div>
    </div>

    <!-- ── Floating decorative rings ── -->
    <div class="shape-ring w-64 h-64 top-24 right-10 opacity-30 hidden lg:block" style="animation-direction:reverse;"></div>
    <div class="shape-ring w-40 h-40 bottom-40 left-16 opacity-20 hidden lg:block" style="animation-duration:20s;"></div>

    <!-- ═══════════════════════════════════════
         NAVBAR
    ═══════════════════════════════════════ -->
    <nav class="relative z-20 w-full">
        <div class="max-w-7xl mx-auto px-5 sm:px-8">
            <div class="flex justify-between items-center h-20">

                <!-- Logo -->
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-violet-500 to-pink-500 flex items-center justify-center shadow-lg">
                        <i class="fas fa-layer-group text-white text-sm"></i>
                    </div>
                    <span class="text-xl font-bold text-white tracking-wide" style="font-family:'Outfit',sans-serif;">KUGAS</span>
                    <span class="text-xs font-semibold text-violet-300 bg-violet-500/20 border border-violet-500/30 px-2.5 py-0.5 rounded-full">v1.0</span>
                </div>

                <!-- Nav actions -->
                @if (Route::has('login'))
                <div class="flex items-center gap-3">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn-primary text-white px-5 py-2.5 rounded-xl font-semibold text-sm flex items-center gap-2">
                            <span><i class="fas fa-th-large mr-1.5"></i>Dashboard</span>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="nav-link text-white/70 hover:text-white text-sm font-medium px-2 py-1">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="btn-primary text-white px-5 py-2.5 rounded-xl font-semibold text-sm flex items-center gap-2">
                            <span><i class="fas fa-user-plus mr-1.5"></i>Daftar Gratis</span>
                        </a>
                    @endauth
                </div>
                @endif
            </div>
        </div>
    </nav>

    <!-- ═══════════════════════════════════════
         HERO SECTION
    ═══════════════════════════════════════ -->
    <section class="relative z-10 min-h-[calc(100vh-80px)] flex flex-col items-center justify-center px-5 pt-10 pb-24">

        <!-- Badge -->
        <div class="animate-fadeup delay-1 badge-pill inline-flex items-center gap-2 px-4 py-2 rounded-full mb-8">
            <span class="w-1.5 h-1.5 rounded-full bg-violet-400 animate-pulse"></span>
            <span class="text-violet-200 text-xs font-semibold tracking-wide">#1 Task Management untuk Mahasiswa</span>
            <i class="fas fa-rocket text-yellow-300 text-xs"></i>
        </div>

        <!-- Headline -->
        <h1 class="animate-fadeup delay-2 text-center max-w-4xl leading-[1.1] mb-6"
            style="font-family:'Outfit',sans-serif; font-size:clamp(2.8rem,7vw,5.5rem); font-weight:800; color:#fff;">
            Kelola Tugas Kuliah<br>
            dengan <span class="grad-text">Mudah & Cerdas</span>
        </h1>

        <!-- Subheadline -->
        <p class="animate-fadeup delay-3 text-center text-white/55 max-w-2xl text-lg leading-relaxed mb-12">
            Kuga membantu kamu mengorganisir semua tugas kuliah dalam satu tempat.
            Pantau deadline, tracking progress, dan tetap produktif setiap hari!
        </p>

        <!-- CTA Buttons -->
        <div class="animate-fadeup delay-4 flex flex-col sm:flex-row gap-4 mb-20">
            <a href="{{ route('register') }}" class="btn-primary text-white px-8 py-4 rounded-2xl font-bold text-base flex items-center justify-center gap-3">
                <span>
                    <i class="fas fa-bolt mr-1"></i>
                    Mulai Sekarang — Gratis
                    <i class="fas fa-arrow-right ml-1 transition-transform group-hover:translate-x-1"></i>
                </span>
            </a>
            <a href="#features" class="btn-ghost glass text-white/80 px-8 py-4 rounded-2xl font-semibold text-base flex items-center justify-center gap-3 hover:text-white">
                <i class="fas fa-play-circle text-violet-400"></i>
                Lihat Fitur
            </a>
        </div>

        <!-- Stats row -->
        <div class="animate-fadeup delay-4 grid grid-cols-1 sm:grid-cols-3 gap-4 w-full max-w-3xl">
            <div class="stat-card glass rounded-2xl p-6 text-center">
                <div class="text-3xl font-bold grad-text-alt mb-1" style="font-family:'Outfit',sans-serif;">10K+</div>
                <div class="text-white/45 text-sm font-medium">Tugas Terselesaikan</div>
            </div>
            <div class="stat-card glass rounded-2xl p-6 text-center">
                <div class="text-3xl font-bold grad-text-alt mb-1" style="font-family:'Outfit',sans-serif;">500+</div>
                <div class="text-white/45 text-sm font-medium">Mahasiswa Aktif</div>
            </div>
            <div class="stat-card glass rounded-2xl p-6 text-center">
                <div class="text-3xl font-bold grad-text-alt mb-1" style="font-family:'Outfit',sans-serif;">98%</div>
                <div class="text-white/45 text-sm font-medium">Tepat Waktu</div>
            </div>
        </div>

        <!-- Scroll indicator -->
        <div class="absolute bottom-8 left-1/2 -translate-x-1/2 bounce-slow text-white/30">
            <i class="fas fa-chevron-down text-lg"></i>
        </div>
    </section>

    <!-- ═══════════════════════════════════════
         FEATURES SECTION
    ═══════════════════════════════════════ -->
    <section id="features" class="relative z-10">

        <!-- Wave top -->
        <div class="relative">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 90" class="w-full block" style="margin-bottom:-2px;">
                <path fill="#f8fafc" d="M0,40 C360,80 1080,0 1440,50 L1440,90 L0,90 Z"/>
            </svg>
        </div>

        <div class="bg-slate-50 py-24 px-5">
            <div class="max-w-7xl mx-auto">

                <!-- Section header -->
                <div class="text-center mb-16">
                    <span class="inline-block text-violet-600 font-bold text-xs tracking-widest uppercase bg-violet-100 px-4 py-1.5 rounded-full mb-4">Fitur Unggulan</span>
                    <h2 class="text-4xl sm:text-5xl font-bold text-slate-900 mb-4" style="font-family:'Outfit',sans-serif;">
                        Semua yang Kamu Butuhkan
                    </h2>
                    <p class="text-slate-500 text-lg max-w-xl mx-auto">
                        Dengan Kuga, mengelola tugas kuliah jadi lebih simple dan terstruktur
                    </p>
                </div>

                <!-- Main feature cards -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">

                    <!-- Card 1 -->
                    <div class="feat-light-card bg-white rounded-3xl p-8 shadow-sm border border-slate-100 group">
                        <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-violet-500 to-violet-700 flex items-center justify-center mb-6 shadow-lg shadow-violet-200 group-hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-check-double text-xl text-white"></i>
                        </div>
                        <h3 class="text-xl font-bold text-slate-900 mb-3">CRUD Lengkap</h3>
                        <p class="text-slate-500 leading-relaxed text-sm">
                            Buat, baca, ubah, dan hapus tugas dengan mudah. Semua data tersimpan aman di database secara real-time.
                        </p>
                        <div class="mt-6 flex flex-wrap gap-2">
                            <span class="text-xs bg-violet-50 text-violet-700 px-3 py-1 rounded-full font-medium border border-violet-100">Create</span>
                            <span class="text-xs bg-violet-50 text-violet-700 px-3 py-1 rounded-full font-medium border border-violet-100">Read</span>
                            <span class="text-xs bg-violet-50 text-violet-700 px-3 py-1 rounded-full font-medium border border-violet-100">Update</span>
                            <span class="text-xs bg-violet-50 text-violet-700 px-3 py-1 rounded-full font-medium border border-violet-100">Delete</span>
                        </div>
                    </div>

                    <!-- Card 2 — Highlighted -->
                    <div class="feat-light-card relative bg-gradient-to-br from-violet-600 to-pink-600 rounded-3xl p-8 shadow-xl shadow-violet-200 group overflow-hidden">
                        <!-- bg decoration -->
                        <div class="absolute top-0 right-0 w-40 h-40 bg-white/10 rounded-bl-full"></div>
                        <div class="w-14 h-14 rounded-2xl bg-white/20 backdrop-blur flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-filter text-xl text-white"></i>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-3">Filter Status</h3>
                        <p class="text-white/75 leading-relaxed text-sm">
                            Filter tugas berdasarkan status pending atau selesai. Pantau progress dengan tampilan yang intuitif.
                        </p>
                        <div class="mt-6 flex gap-3">
                            <span class="text-xs bg-white/20 text-white px-4 py-1.5 rounded-full font-semibold border border-white/20">⏳ Pending</span>
                            <span class="text-xs bg-white/20 text-white px-4 py-1.5 rounded-full font-semibold border border-white/20">✅ Selesai</span>
                        </div>
                    </div>

                    <!-- Card 3 -->
                    <div class="feat-light-card bg-white rounded-3xl p-8 shadow-sm border border-slate-100 group">
                        <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-pink-500 to-rose-600 flex items-center justify-center mb-6 shadow-lg shadow-pink-200 group-hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-users text-xl text-white"></i>
                        </div>
                        <h3 class="text-xl font-bold text-slate-900 mb-3">Multi User</h3>
                        <p class="text-slate-500 leading-relaxed text-sm">
                            Setiap user memiliki akun dan daftar tugas sendiri. Privasi data kamu terjamin sepenuhnya.
                        </p>
                        <div class="mt-6 flex flex-wrap gap-2">
                            <span class="text-xs bg-pink-50 text-pink-700 px-3 py-1 rounded-full font-medium border border-pink-100">Login Aman</span>
                            <span class="text-xs bg-pink-50 text-pink-700 px-3 py-1 rounded-full font-medium border border-pink-100">Data Privat</span>
                        </div>
                    </div>
                </div>

                <!-- Mini feature pills -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                    <div class="flex items-center gap-3 bg-white rounded-2xl px-5 py-3.5 shadow-sm border border-slate-100">
                        <i class="fas fa-calendar-alt text-violet-500 text-base"></i>
                        <span class="text-slate-700 text-sm font-medium">Deadline Tracker</span>
                    </div>
                    <div class="flex items-center gap-3 bg-white rounded-2xl px-5 py-3.5 shadow-sm border border-slate-100">
                        <i class="fas fa-check-circle text-emerald-500 text-base"></i>
                        <span class="text-slate-700 text-sm font-medium">Checklist Selesai</span>
                    </div>
                    <div class="flex items-center gap-3 bg-white rounded-2xl px-5 py-3.5 shadow-sm border border-slate-100">
                        <i class="fas fa-mobile-alt text-sky-500 text-base"></i>
                        <span class="text-slate-700 text-sm font-medium">Responsive Design</span>
                    </div>
                    <div class="flex items-center gap-3 bg-white rounded-2xl px-5 py-3.5 shadow-sm border border-slate-100">
                        <i class="fas fa-shield-alt text-amber-500 text-base"></i>
                        <span class="text-slate-700 text-sm font-medium">Aman & Terpercaya</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Wave bottom -->
        <div>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 90" class="w-full block" style="margin-top:-2px;">
                <path fill="#f8fafc" d="M0,50 C360,0 1080,80 1440,40 L1440,0 L0,0 Z"/>
            </svg>
        </div>
    </section>

    <!-- ═══════════════════════════════════════
         CTA SECTION
    ═══════════════════════════════════════ -->
    <section class="relative z-10 py-28 px-5">
        <div class="max-w-3xl mx-auto text-center">

            <!-- Decorative line -->
            <div class="divider w-32 mx-auto mb-12"></div>

            <span class="inline-block text-violet-400 font-bold text-xs tracking-widest uppercase bg-violet-500/10 border border-violet-500/20 px-4 py-1.5 rounded-full mb-6">Siap Mulai?</span>

            <h2 class="text-4xl sm:text-5xl font-bold text-white mb-5 leading-tight" style="font-family:'Outfit',sans-serif;">
                Kelola Tugas Lebih<br>
                <span class="grad-text">Produktif Hari Ini</span>
            </h2>
            <p class="text-white/50 text-lg mb-10">
                Gabung sekarang dan rasakan kemudahan mengatur semua tugas kuliahmu
            </p>

            <a href="{{ route('register') }}" class="btn-primary inline-flex items-center text-white px-10 py-5 rounded-2xl font-bold text-base gap-3">
                <span>
                    <i class="fas fa-user-plus mr-2"></i>
                    Daftar Sekarang — Gratis!
                    <i class="fas fa-arrow-right ml-2"></i>
                </span>
            </a>

            <p class="text-white/25 mt-5 text-xs">Tidak perlu kartu kredit &nbsp;·&nbsp; Langsung bisa pakai &nbsp;·&nbsp; Gratis selamanya</p>

            <!-- Decorative line -->
            <div class="divider w-32 mx-auto mt-12"></div>
        </div>
    </section>

    <!-- ═══════════════════════════════════════
         FOOTER
    ═══════════════════════════════════════ -->
    <footer class="relative z-10 border-t border-white/[0.06] py-10 px-5">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-center gap-5">

            <!-- Brand -->
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-violet-500 to-pink-500 flex items-center justify-center">
                    <i class="fas fa-layer-group text-white text-xs"></i>
                </div>
                <span class="text-white font-bold text-lg" style="font-family:'Outfit',sans-serif;">KUGAS</span>
                <span class="text-white/25 text-sm">© {{ date('Y') }}</span>
            </div>

            <!-- Credit -->
            <div class="text-white/30 text-xs">
                Dibuat dengan <i class="fas fa-heart text-pink-500 mx-1"></i> untuk mahasiswa Indonesia
            </div>

            <!-- Social -->
            <div class="flex items-center gap-5">
                <a href="#" class="text-white/30 hover:text-white/80 transition-colors text-base"><i class="fab fa-github"></i></a>
                <a href="#" class="text-white/30 hover:text-white/80 transition-colors text-base"><i class="fab fa-twitter"></i></a>
                <a href="#" class="text-white/30 hover:text-white/80 transition-colors text-base"><i class="fab fa-instagram"></i></a>
            </div>
        </div>
    </footer>

</body>
</html>