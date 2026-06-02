<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" style="color:#ffffff;">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reset Password — KUGAS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        html, body { color: #ffffff !important; }
        body {
            font-family: 'DM Sans', sans-serif;
            background: #08080f;
            overflow-x: hidden;
        }

        /* ── Mesh background — warna berbeda: emerald + violet ── */
        .mesh-bg {
            position: fixed; inset: 0; z-index: 0;
            background:
                radial-gradient(ellipse 65% 55% at 15% 25%, rgba(16,185,129,.28) 0%, transparent 60%),
                radial-gradient(ellipse 55% 50% at 85% 75%, rgba(124,58,237,.35) 0%, transparent 55%),
                radial-gradient(ellipse 50% 60% at 50% 50%, rgba(30,20,80,.85) 0%, transparent 70%),
                #08080f;
        }
        .mesh-orb {
            position: absolute; border-radius: 9999px;
            filter: blur(80px); opacity: .4;
            animation: drift 14s ease-in-out infinite alternate;
        }
        .orb1 { width:360px;height:360px;background:rgba(16,185,129,.3);  top:-90px; left:-70px; }
        .orb2 { width:340px;height:340px;background:rgba(124,58,237,.4);  bottom:-80px;right:-60px;animation-delay:-6s; }
        .orb3 { width:200px;height:200px;background:rgba(219,39,119,.25); top:40%;left:50%;animation-delay:-3s;opacity:.25; }
        @keyframes drift {
            from { transform: translate(0,0) scale(1); }
            to   { transform: translate(18px,14px) scale(1.04); }
        }

        .grain::after {
            content:'';position:fixed;inset:0;pointer-events:none;z-index:1;
            background-image:url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.04'/%3E%3C/svg%3E");
            opacity:.28;
        }

        /* ── Glass card ── */
        .glass-card {
            background: rgba(255,255,255,.06);
            backdrop-filter: blur(28px);
            -webkit-backdrop-filter: blur(28px);
            border: 1px solid rgba(255,255,255,.10);
        }

        /* ── Input wrapper ── */
        .input-wrap {
            position: relative;
        }
        .input-icon {
            position: absolute; left: 14px; top: 50%; transform: translateY(-50%);
            color: rgba(255,255,255,.3); font-size: .85rem; pointer-events: none;
            transition: color .25s;
        }
        .input-eye {
            position: absolute; right: 14px; top: 50%; transform: translateY(-50%);
            color: rgba(255,255,255,.25); font-size: .82rem;
            cursor: pointer; transition: color .2s;
        }
        .input-eye:hover { color: rgba(255,255,255,.65); }

        .input-field {
            width: 100%;
            background: rgba(255,255,255,.07);
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 12px;
            padding: 12px 42px 12px 44px;
            color: #fff;
            font-size: 0.9rem;
            font-family: 'DM Sans', sans-serif;
            transition: all .25s; outline: none;
        }
        .input-field::placeholder { color: rgba(255,255,255,.22); }
        .input-field:focus {
            border-color: rgba(16,185,129,.5);
            background: rgba(16,185,129,.07);
            box-shadow: 0 0 0 3px rgba(16,185,129,.11);
        }
        .input-field:focus + .input-icon,
        .input-wrap:focus-within .input-icon { color: rgba(16,185,129,.7); }
        .input-field:-webkit-autofill {
            -webkit-box-shadow: 0 0 0 1000px rgba(20,10,50,1) inset;
            -webkit-text-fill-color: #fff;
        }

        /* Strength indicator */
        .strength-bar {
            display: flex; gap: 4px; margin-top: 8px;
        }
        .strength-seg {
            flex: 1; height: 3px; border-radius: 99px;
            background: rgba(255,255,255,.1);
            transition: background .3s ease;
        }
        .strength-label {
            font-size: .71rem; color: rgba(255,255,255,.3);
            margin-top: 4px;
        }

        /* ── Button ── */
        .btn-primary {
            position: relative; overflow: hidden;
            background: linear-gradient(135deg, #10b981, #7c3aed);
            transition: all .3s ease;
            box-shadow: 0 0 26px rgba(16,185,129,.3);
            border: none; cursor: pointer;
        }
        .btn-primary::before {
            content:'';position:absolute;inset:0;
            background: linear-gradient(135deg, #34d399, #8b5cf6);
            opacity:0;transition:opacity .3s;
        }
        .btn-primary:hover::before { opacity:1; }
        .btn-primary:hover { transform:translateY(-1px);box-shadow:0 0 38px rgba(16,185,129,.45); }
        .btn-primary span { position:relative;z-index:1; }

        /* ── Step indicator ── */
        .step-row { display:flex;align-items:center;gap:0;margin-bottom:24px; }
        .step-item { display:flex;align-items:center;gap:8px;font-size:.75rem;font-weight:600; }
        .step-dot {
            width:26px;height:26px;border-radius:50%;
            display:flex;align-items:center;justify-content:center;
            font-size:.68rem;font-weight:800;flex-shrink:0;
        }
        .step-dot.done   { background:linear-gradient(135deg,#10b981,#7c3aed);color:#fff; }
        .step-dot.active { background:rgba(16,185,129,.2);color:#6ee7b7;border:1.5px solid rgba(16,185,129,.45); }
        .step-dot.idle   { background:rgba(255,255,255,.07);color:rgba(255,255,255,.25);border:1px solid rgba(255,255,255,.1); }
        .step-label.done   { color:rgba(255,255,255,.55); }
        .step-label.active { color:#6ee7b7; }
        .step-label.idle   { color:rgba(255,255,255,.2); }
        .step-line { flex:1;height:1px;background:rgba(255,255,255,.08);margin:0 8px; }

        /* ── Error ── */
        .input-error { color:#f87171;font-size:.75rem;margin-top:5px;display:flex;align-items:center;gap:4px; }

        /* ── Label ── */
        .flabel { display:block;color:rgba(255,255,255,.55);font-size:.8rem;font-weight:600;margin-bottom:8px; }

        /* ── Divider ── */
        .divider-line { height:1px;background:linear-gradient(90deg,transparent,rgba(255,255,255,.08),transparent); }

        /* ── Ring decoration ── */
        .ring-deco {
            border:1px solid rgba(255,255,255,.05);border-radius:9999px;
            position:absolute;animation:spinSlow 28s linear infinite;
        }
        @keyframes spinSlow { to { transform:rotate(360deg); } }

        @keyframes fadeUp { from{opacity:0;transform:translateY(18px)} to{opacity:1;transform:translateY(0)} }
        .fu  { animation:fadeUp .6s ease forwards; }
        .d1  { animation-delay:.08s;opacity:0; }
        .d2  { animation-delay:.2s; opacity:0; }
        .d3  { animation-delay:.32s;opacity:0; }
    </style>
</head>
<body class="grain min-h-screen flex items-center justify-center p-4">

    <!-- Background -->
    <div class="mesh-bg">
        <div class="mesh-orb orb1"></div>
        <div class="mesh-orb orb2"></div>
        <div class="mesh-orb orb3"></div>
    </div>

    <!-- Deco rings -->
    <div class="ring-deco hidden lg:block" style="width:280px;height:280px;bottom:8%;right:6%;animation-direction:reverse;"></div>
    <div class="ring-deco hidden lg:block" style="width:180px;height:180px;top:8%;left:12%;animation-duration:20s;"></div>
    <div class="ring-deco hidden lg:block" style="width:80px;height:80px;top:20%;right:18%;animation-duration:15s;opacity:.4;"></div>

    <!-- Main -->
    <div class="relative z-10 w-full max-w-md">

        <!-- Logo -->
        <div class="fu d1 text-center mb-8">
            <a href="{{ url('/') }}" class="inline-flex items-center gap-3 group">
                <div class="w-10 h-10 rounded-2xl bg-gradient-to-br from-emerald-500 to-violet-600 flex items-center justify-center shadow-lg shadow-emerald-500/30 group-hover:scale-105 transition-transform">
                    <i class="fas fa-layer-group text-white text-sm"></i>
                </div>
                <span class="text-2xl font-bold text-white" style="font-family:'Outfit',sans-serif;">KUGAS</span>
            </a>
            <p class="text-white/30 text-sm mt-2">Buat password baru kamu</p>
        </div>

        <!-- Card -->
        <div class="fu d2 glass-card rounded-3xl p-8">

            <!-- Step indicator — step 3 active -->
            <div class="step-row">
                <div class="step-item">
                    <div class="step-dot done"><i class="fas fa-check" style="font-size:.6rem;"></i></div>
                    <span class="step-label done">Email</span>
                </div>
                <div class="step-line"></div>
                <div class="step-item">
                    <div class="step-dot done"><i class="fas fa-check" style="font-size:.6rem;"></i></div>
                    <span class="step-label done">Link Reset</span>
                </div>
                <div class="step-line"></div>
                <div class="step-item">
                    <div class="step-dot active"><i class="fas fa-lock" style="font-size:.6rem;"></i></div>
                    <span class="step-label active">Password Baru</span>
                </div>
            </div>

            <!-- Heading -->
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-white mb-1" style="font-family:'Outfit',sans-serif;">
                    Buat Password Baru 🔐
                </h1>
                <p class="text-white/38 text-sm leading-relaxed">
                    Masukkan password baru kamu. Pastikan kuat dan mudah diingat.
                </p>
            </div>

            <!-- Form -->
            <form method="POST" action="{{ route('password.store') }}">
                @csrf

                <!-- Token hidden -->
                <input type="hidden" name="token" value="{{ $request->route('token') }}">

                <!-- Email -->
                <div class="mb-5">
                    <label for="email" class="flabel">
                        <i class="fas fa-envelope" style="color:rgba(16,185,129,.6);margin-right:5px;font-size:.75rem;"></i>
                        Alamat Email
                    </label>
                    <div class="input-wrap">
                        <input
                            id="email" type="email" name="email"
                            value="{{ old('email', $request->email) }}"
                            required autofocus autocomplete="username"
                            placeholder="nama@email.com"
                            class="input-field"
                            style="padding-right:16px;"
                        >
                        <span class="input-icon"><i class="fas fa-envelope"></i></span>
                    </div>
                    @error('email')
                        <p class="input-error"><i class="fas fa-exclamation-circle"></i>{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password Baru -->
                <div class="mb-2">
                    <label for="password" class="flabel">
                        <i class="fas fa-lock" style="color:rgba(16,185,129,.6);margin-right:5px;font-size:.75rem;"></i>
                        Password Baru
                    </label>
                    <div class="input-wrap">
                        <input
                            id="password" type="password" name="password"
                            required autocomplete="new-password"
                            placeholder="Min. 8 karakter"
                            class="input-field"
                            oninput="checkStrength(this.value)"
                        >
                        <span class="input-icon"><i class="fas fa-lock"></i></span>
                        <span class="input-eye" onclick="togglePass('password', this)">
                            <i class="fas fa-eye"></i>
                        </span>
                    </div>
                    <!-- Strength bar -->
                    <div class="strength-bar" id="strengthBar">
                        <div class="strength-seg" id="seg1"></div>
                        <div class="strength-seg" id="seg2"></div>
                        <div class="strength-seg" id="seg3"></div>
                        <div class="strength-seg" id="seg4"></div>
                    </div>
                    <p class="strength-label" id="strengthLabel"></p>
                    @error('password')
                        <p class="input-error"><i class="fas fa-exclamation-circle"></i>{{ $message }}</p>
                    @enderror
                </div>

                <!-- Konfirmasi Password -->
                <div class="mb-7 mt-5">
                    <label for="password_confirmation" class="flabel">
                        <i class="fas fa-shield-alt" style="color:rgba(16,185,129,.6);margin-right:5px;font-size:.75rem;"></i>
                        Konfirmasi Password
                    </label>
                    <div class="input-wrap">
                        <input
                            id="password_confirmation" type="password"
                            name="password_confirmation"
                            required autocomplete="new-password"
                            placeholder="Ulangi password baru"
                            class="input-field"
                            oninput="checkMatch()"
                        >
                        <span class="input-icon"><i class="fas fa-shield-alt"></i></span>
                        <span class="input-eye" onclick="togglePass('password_confirmation', this)">
                            <i class="fas fa-eye"></i>
                        </span>
                    </div>
                    <p class="input-error" id="matchError" style="display:none;">
                        <i class="fas fa-exclamation-circle"></i> Password tidak cocok
                    </p>
                    <p style="display:none;font-size:.72rem;color:#6ee7b7;margin-top:5px;" id="matchOk">
                        <i class="fas fa-check-circle"></i> Password cocok
                    </p>
                    @error('password_confirmation')
                        <p class="input-error"><i class="fas fa-exclamation-circle"></i>{{ $message }}</p>
                    @enderror
                </div>

                <!-- Submit -->
                <button type="submit" class="btn-primary w-full py-3.5 rounded-2xl font-semibold text-white text-base">
                    <span class="flex items-center justify-center gap-2">
                        <i class="fas fa-key text-sm"></i>
                        Reset Password
                    </span>
                </button>
            </form>

            <!-- Divider -->
            <div class="divider-line my-6"></div>

            <!-- Back to login -->
            <div class="text-center">
                <a href="{{ route('login') }}" class="inline-flex items-center gap-2 text-white/35 hover:text-white/70 transition-colors text-sm font-medium">
                    <i class="fas fa-arrow-left text-xs"></i>
                    Kembali ke Login
                </a>
            </div>
        </div>

        <!-- Footer -->
        <p class="fu d3 text-center text-white/18 text-xs mt-6">
            © {{ date('Y') }} KUGAS · Dibuat untuk mahasiswa Indonesia
        </p>
    </div>

    <script>
        /* ── Toggle show/hide password ── */
        function togglePass(inputId, eyeEl) {
            const input = document.getElementById(inputId);
            const icon  = eyeEl.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                icon.className = 'fas fa-eye-slash';
                eyeEl.style.color = 'rgba(255,255,255,.6)';
            } else {
                input.type = 'password';
                icon.className = 'fas fa-eye';
                eyeEl.style.color = 'rgba(255,255,255,.25)';
            }
        }

        /* ── Password strength checker ── */
        function checkStrength(val) {
            const segs   = [1,2,3,4].map(i => document.getElementById('seg' + i));
            const label  = document.getElementById('strengthLabel');
            const colors = ['#ef4444','#f59e0b','#10b981','#6ee7b7'];
            const labels = ['Lemah','Cukup','Kuat','Sangat Kuat'];

            let score = 0;
            if (val.length >= 8)               score++;
            if (/[A-Z]/.test(val))             score++;
            if (/[0-9]/.test(val))             score++;
            if (/[^A-Za-z0-9]/.test(val))      score++;

            segs.forEach((seg, i) => {
                seg.style.background = i < score ? colors[score - 1] : 'rgba(255,255,255,.1)';
            });

            label.textContent = val.length > 0 ? labels[score - 1] || '' : '';
            label.style.color = score > 0 ? colors[score - 1] : 'rgba(255,255,255,.3)';
        }

        /* ── Password match checker ── */
        function checkMatch() {
            const pw   = document.getElementById('password').value;
            const conf = document.getElementById('password_confirmation').value;
            const err  = document.getElementById('matchError');
            const ok   = document.getElementById('matchOk');

            if (conf.length === 0) { err.style.display='none'; ok.style.display='none'; return; }
            if (pw === conf) { err.style.display='none'; ok.style.display='block'; }
            else             { err.style.display='flex'; ok.style.display='none'; }
        }
    </script>

</body>
</html>