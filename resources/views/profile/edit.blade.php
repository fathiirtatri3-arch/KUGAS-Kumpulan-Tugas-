@extends('layouts.app')

@section('title', 'Profile Settings')

@section('content')

<style>
    .pf * { box-sizing: border-box; }

    /* ══════════════════════════════════
       HERO BANNER — unik untuk profile
    ══════════════════════════════════ */
    .profile-hero {
        position: relative;
        border-radius: 24px;
        overflow: hidden;
        margin-bottom: 28px;
        padding: 32px 32px 80px;
        background: linear-gradient(135deg, rgba(124,58,237,.35) 0%, rgba(219,39,119,.25) 50%, rgba(245,158,11,.15) 100%);
        border: 1px solid rgba(255,255,255,.09);
    }
    .profile-hero::before {
        content: '';
        position: absolute; inset: 0;
        background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
    }
    .hero-deco-ring {
        position: absolute;
        border: 1px solid rgba(255,255,255,.07);
        border-radius: 50%;
        pointer-events: none;
    }

    .hero-content { position: relative; z-index: 2; display: flex; align-items: center; gap: 20px; flex-wrap: wrap; }

    /* Avatar in hero */
    .hero-avatar-wrap { position: relative; flex-shrink: 0; }
    .hero-avatar {
        width: 88px; height: 88px; border-radius: 22px;
        object-fit: cover;
        border: 2.5px solid rgba(255,255,255,.2);
        box-shadow: 0 8px 30px rgba(0,0,0,.4);
    }
    .hero-avatar-fallback {
        width: 88px; height: 88px; border-radius: 22px;
        background: linear-gradient(135deg, #7c3aed, #db2777);
        display: flex; align-items: center; justify-content: center;
        font-family: 'Outfit', sans-serif;
        font-size: 2rem; font-weight: 800; color: #fff;
        border: 2.5px solid rgba(255,255,255,.2);
        box-shadow: 0 8px 30px rgba(124,58,237,.4);
    }
    .avatar-edit-btn {
        position: absolute; bottom: -4px; right: -4px;
        width: 28px; height: 28px; border-radius: 9px;
        background: linear-gradient(135deg, #7c3aed, #db2777);
        display: flex; align-items: center; justify-content: center;
        color: #fff; font-size: .72rem; cursor: pointer;
        box-shadow: 0 4px 12px rgba(124,58,237,.45);
        transition: transform .2s;
        border: 1.5px solid rgba(255,255,255,.2);
    }
    .avatar-edit-btn:hover { transform: scale(1.1); }

    .hero-info { flex: 1; min-width: 0; }
    .hero-name {
        font-family: 'Outfit', sans-serif;
        font-size: 1.6rem; font-weight: 800; color: #fff;
        line-height: 1.2; margin-bottom: 4px;
    }
    .hero-email { font-size: .85rem; color: rgba(255,255,255,.45); margin-bottom: 10px; }
    .hero-badges { display: flex; flex-wrap: wrap; gap: 8px; }
    .hero-badge {
        display: inline-flex; align-items: center; gap: 5px;
        padding: 4px 10px; border-radius: 8px; font-size: .73rem; font-weight: 600;
        background: rgba(255,255,255,.1); color: rgba(255,255,255,.65);
        border: 1px solid rgba(255,255,255,.1);
    }

    /* Stats row — float down from hero */
    .hero-stats {
        position: absolute; bottom: 0; left: 0; right: 0;
        display: grid; grid-template-columns: repeat(3, 1fr);
        border-top: 1px solid rgba(255,255,255,.07);
    }
    .hstat {
        padding: 14px 20px;
        display: flex; align-items: center; gap: 10px;
        border-right: 1px solid rgba(255,255,255,.07);
        transition: background .2s;
    }
    .hstat:last-child { border-right: none; }
    .hstat:hover { background: rgba(255,255,255,.04); }
    .hstat-icon {
        width: 32px; height: 32px; border-radius: 9px;
        display: flex; align-items: center; justify-content: center;
        font-size: .78rem; flex-shrink: 0;
    }
    .hstat-num { font-family:'Outfit',sans-serif; font-size:1.15rem; font-weight:800; color:#fff; line-height:1; }
    .hstat-lbl { font-size:.7rem; color:rgba(255,255,255,.3); margin-top:1px; }

    /* ══════════════════════════════════
       MAIN LAYOUT — tabs on top
    ══════════════════════════════════ */
    .tab-nav {
        display: flex; gap: 4px;
        background: rgba(255,255,255,.04);
        border: 1px solid rgba(255,255,255,.07);
        border-radius: 14px;
        padding: 5px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }
    .tab-btn {
        display: inline-flex; align-items: center; gap: 7px;
        padding: 9px 18px; border-radius: 10px;
        font-size: .82rem; font-weight: 600;
        color: rgba(255,255,255,.4);
        cursor: pointer; transition: all .2s;
        border: none; background: none;
        font-family: 'DM Sans', sans-serif;
        white-space: nowrap;
    }
    .tab-btn:hover { color: rgba(255,255,255,.7); background: rgba(255,255,255,.06); }
    .tab-btn.active {
        background: rgba(255,255,255,.1);
        color: #fff;
        border: 1px solid rgba(255,255,255,.1);
    }
    .tab-btn i { font-size: .75rem; }

    .tab-panel { display: none !important; }
    .tab-panel.active { display: block !important; animation: fadeTab .3s ease; }
    @keyframes fadeTab { from{opacity:0;transform:translateY(8px)} to{opacity:1;transform:translateY(0)} }

    /* ══════════════════════════════════
       FORM SECTIONS
    ══════════════════════════════════ */
    .fsec-card {
        background: rgba(255,255,255,.05);
        border: 1px solid rgba(255,255,255,.08);
        border-radius: 20px;
        overflow: hidden;
        margin-bottom: 16px;
    }
    .fsec-head {
        padding: 16px 22px;
        border-bottom: 1px solid rgba(255,255,255,.06);
        display: flex; align-items: center; gap: 10px;
    }
    .fsec-head-icon {
        width: 34px; height: 34px; border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        font-size: .82rem; flex-shrink: 0;
    }
    .fsec-head-title { font-family:'Outfit',sans-serif; font-size:.95rem; font-weight:700; color:#fff; }
    .fsec-body { padding: 20px 22px; }

    .fgrid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    @media (max-width:640px) { .fgrid-2 { grid-template-columns: 1fr; } }

    .fgroup { margin-bottom: 0; }

    .flabel {
        display: flex; align-items: center; gap: 5px;
        font-size: .78rem; font-weight: 600;
        color: rgba(255,255,255,.45);
        margin-bottom: 7px;
    }
    .flabel i { font-size: .7rem; color: rgba(139,92,246,.6); }

    .finput, .fselect, .ftextarea {
        width: 100%;
        background: rgba(255,255,255,.07);
        border: 1px solid rgba(255,255,255,.1);
        border-radius: 11px;
        padding: 10px 14px;
        color: #fff;
        font-size: .875rem;
        font-family: 'DM Sans', sans-serif;
        transition: all .25s; outline: none;
    }
    .finput::placeholder, .ftextarea::placeholder { color: rgba(255,255,255,.2); }
    .finput:focus, .fselect:focus, .ftextarea:focus {
        border-color: rgba(139,92,246,.5);
        background: rgba(139,92,246,.08);
        box-shadow: 0 0 0 3px rgba(139,92,246,.12);
    }
    .finput:-webkit-autofill { -webkit-box-shadow: 0 0 0 1000px rgba(20,10,50,1) inset; -webkit-text-fill-color: #fff; }
    .finput[type="date"]::-webkit-calendar-picker-indicator { filter: invert(.5) brightness(1.3); cursor: pointer; }
    .fselect {
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='rgba(255,255,255,0.3)' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 13px center;
        padding-right: 36px; cursor: pointer;
    }
    .fselect option { background: #120a2f; color: #e2e8f0; }
    .ftextarea { resize: vertical; min-height: 88px; line-height: 1.6; }

    .ferror { display: flex; align-items: center; gap: 5px; font-size: .72rem; color: #f87171; margin-top: 4px; }

    /* Social input with icon prefix */
    .social-row {
        display: flex; align-items: center; gap: 0;
        border: 1px solid rgba(255,255,255,.1);
        border-radius: 11px; overflow: hidden;
        transition: border-color .25s, box-shadow .25s;
        background: rgba(255,255,255,.07);
    }
    .social-row:focus-within {
        border-color: rgba(139,92,246,.5);
        box-shadow: 0 0 0 3px rgba(139,92,246,.12);
        background: rgba(139,92,246,.08);
    }
    .social-prefix {
        width: 42px; height: 40px;
        display: flex; align-items: center; justify-content: center;
        border-right: 1px solid rgba(255,255,255,.07);
        font-size: .9rem; flex-shrink: 0;
        background: rgba(255,255,255,.04);
    }
    .social-input {
        flex: 1; padding: 10px 13px;
        color: #fff; font-size: .875rem;
        font-family: 'DM Sans', sans-serif;
        background: none; border: none; outline: none;
    }
    .social-input::placeholder { color: rgba(255,255,255,.2); }

    /* Password change section */
    .pwd-hint {
        font-size: .75rem; color: rgba(255,255,255,.3);
        margin-top: 5px; line-height: 1.5;
    }

    /* Danger zone */
    .danger-zone {
        background: rgba(239,68,68,.06);
        border: 1px solid rgba(239,68,68,.18);
        border-radius: 20px;
        padding: 20px 22px;
        display: flex; align-items: center; justify-content: space-between;
        gap: 16px; flex-wrap: wrap;
    }
    .danger-title { font-size: .9rem; font-weight: 700; color: #fca5a5; margin-bottom: 3px; }
    .danger-sub   { font-size: .78rem; color: rgba(239,68,68,.55); }

    /* Submit bar */
    .submit-bar {
        display: flex; align-items: center; justify-content: space-between;
        gap: 12px; flex-wrap: wrap;
        padding: 18px 22px;
        background: rgba(255,255,255,.03);
        border: 1px solid rgba(255,255,255,.07);
        border-radius: 16px;
        margin-top: 20px;
    }
    .submit-hint { font-size: .77rem; color: rgba(255,255,255,.25); }
    .submit-hint i { color: rgba(139,92,246,.5); margin-right: 5px; }

    .btn-save {
        display: inline-flex; align-items: center; gap: 8px;
        padding: 11px 24px; border-radius: 12px;
        font-size: .875rem; font-weight: 700; color: #fff;
        background: linear-gradient(135deg, #7c3aed, #db2777);
        box-shadow: 0 0 22px rgba(124,58,237,.35);
        border: none; cursor: pointer; transition: all .25s;
        font-family: 'DM Sans', sans-serif;
    }
    .btn-save:hover { transform: translateY(-1px); box-shadow: 0 0 34px rgba(124,58,237,.5); }

    .btn-danger-sm {
        display: inline-flex; align-items: center; gap: 7px;
        padding: 9px 18px; border-radius: 10px;
        font-size: .8rem; font-weight: 600;
        color: #fca5a5;
        background: rgba(239,68,68,.1);
        border: 1px solid rgba(239,68,68,.2);
        cursor: pointer; transition: all .2s;
        font-family: 'DM Sans', sans-serif;
        text-decoration: none;
    }
    .btn-danger-sm:hover { background: rgba(239,68,68,.2); color: #f87171; }

    /* Flash */
    .flash-ok {
        background: rgba(52,211,153,.09); border: 1px solid rgba(52,211,153,.22);
        color: #6ee7b7; border-radius: 12px; padding: 11px 16px;
        font-size: .84rem; display: flex; align-items: center; gap: 8px;
        margin-bottom: 18px;
    }

    /* Page back */
    .pg-back {
        display: inline-flex; align-items: center; gap: 6px;
        font-size: .82rem; font-weight: 600;
        color: rgba(255,255,255,.3); text-decoration: none;
        margin-bottom: 20px; transition: color .2s;
    }
    .pg-back:hover { color: rgba(255,255,255,.6); }

    @keyframes fu { from{opacity:0;transform:translateY(12px)} to{opacity:1;transform:translateY(0)} }
    .fu { animation: fu .5s ease forwards; }
    .d1 { animation-delay:.05s; opacity:0; }
    .d2 { animation-delay:.14s; opacity:0; }
    .d3 { animation-delay:.22s; opacity:0; }
</style>

<div class="pf">

    <a href="{{ route('tasks.index') }}" class="pg-back fu d1">
        <i class="fas fa-arrow-left" style="font-size:.73rem;"></i>
        Kembali
    </a>

    {{-- ══════════════════════════════════
         PROFILE HERO BANNER
    ══════════════════════════════════ --}}
    <div class="profile-hero fu d1">
        {{-- Deco rings --}}
        <div class="hero-deco-ring" style="width:260px;height:260px;top:-80px;right:-60px;"></div>
        <div class="hero-deco-ring" style="width:160px;height:160px;bottom:10px;left:20%;"></div>

        <div class="hero-content">
            {{-- Avatar --}}
            <div class="hero-avatar-wrap">
                @if($user->photo_url ?? false)
                    <img src="{{ $user->photo_url }}" alt="{{ $user->name }}" class="hero-avatar" id="avatarPreview">
                @else
                    <div class="hero-avatar-fallback" id="avatarPreview">
                        {{ strtoupper(substr($user->name ?? 'U', 0, 2)) }}
                    </div>
                @endif
                <label for="photo-upload" class="avatar-edit-btn" title="Ganti foto">
                    <i class="fas fa-camera"></i>
                </label>
            </div>

            {{-- Info --}}
            <div class="hero-info">
                <div class="hero-name">{{ $user->name }}</div>
                <div class="hero-email">{{ $user->email }}</div>
                <div class="hero-badges">
                    @if($user->nim ?? false)
                        <span class="hero-badge"><i class="fas fa-id-card"></i>{{ $user->nim }}</span>
                    @endif
                    @if($user->jurusan ?? false)
                        <span class="hero-badge"><i class="fas fa-graduation-cap"></i>{{ $user->jurusan }}</span>
                    @endif
                    @if($user->angkatan ?? false)
                        <span class="hero-badge"><i class="fas fa-calendar"></i>Angkatan {{ $user->angkatan }}</span>
                    @endif
                    @if(!($user->nim ?? false) && !($user->jurusan ?? false))
                        <span class="hero-badge"><i class="fas fa-user-graduate"></i>Mahasiswa</span>
                    @endif
                </div>
            </div>
        </div>

        {{-- Stats strip --}}
        @php
            $total   = $user->tasks->count();
            $selesai = $user->tasks->where('status','selesai')->count();
            $pending = $user->tasks->where('status','pending')->count();
        @endphp
        <div class="hero-stats">
            <div class="hstat">
                <div class="hstat-icon" style="background:rgba(139,92,246,.2);color:#c4b5fd;">
                    <i class="fas fa-layer-group" style="font-size:.75rem;"></i>
                </div>
                <div>
                    <div class="hstat-num">{{ $total }}</div>
                    <div class="hstat-lbl">Total Tugas</div>
                </div>
            </div>
            <div class="hstat">
                <div class="hstat-icon" style="background:rgba(16,185,129,.2);color:#6ee7b7;">
                    <i class="fas fa-check-circle" style="font-size:.75rem;"></i>
                </div>
                <div>
                    <div class="hstat-num">{{ $selesai }}</div>
                    <div class="hstat-lbl">Selesai</div>
                </div>
            </div>
            <div class="hstat">
                <div class="hstat-icon" style="background:rgba(245,158,11,.2);color:#fcd34d;">
                    <i class="fas fa-hourglass-half" style="font-size:.75rem;"></i>
                </div>
                <div>
                    <div class="hstat-num">{{ $pending }}</div>
                    <div class="hstat-lbl">Pending</div>
                </div>
            </div>
        </div>
    </div>

    {{-- ══════════════════════════════════
         FLASH
    ══════════════════════════════════ --}}
    @if(session('status') === 'profile-updated')
        <div class="flash-ok fu d2">
            <i class="fas fa-check-circle"></i>
            Profile berhasil diperbarui!
        </div>
    @endif

    {{-- ══════════════════════════════════
         TABS
    ══════════════════════════════════ --}}
    <div class="tab-nav fu d2">
        <button class="tab-btn active" onclick="switchTab('info')" id="tab-info">
            <i class="fas fa-user"></i> Informasi
        </button>
        <button class="tab-btn" onclick="switchTab('akademik')" id="tab-akademik">
            <i class="fas fa-graduation-cap"></i> Akademik
        </button>
        <button class="tab-btn" onclick="switchTab('sosial')" id="tab-sosial">
            <i class="fas fa-share-alt"></i> Media Sosial
        </button>
        <button class="tab-btn" onclick="switchTab('keamanan')" id="tab-keamanan">
            <i class="fas fa-shield-alt"></i> Keamanan
        </button>
    </div>

    {{-- FORM wrapping all tabs --}}
    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" id="profileForm">
        @csrf
        @method('patch')

        {{-- Hidden photo input --}}
        <input type="file" id="photo-upload" name="photo" class="hidden" accept="image/*"
               onchange="previewAvatar(this)">

        {{-- ══ TAB: INFORMASI ══ --}}
        <div class="tab-panel active" id="panel-info">

            <div class="fsec-card">
                <div class="fsec-head">
                    <div class="fsec-head-icon" style="background:rgba(139,92,246,.18);color:#c4b5fd;">
                        <i class="fas fa-user-circle"></i>
                    </div>
                    <div class="fsec-head-title">Informasi Dasar</div>
                </div>
                <div class="fsec-body">
                    <div class="fgrid-2" style="margin-bottom:16px;">
                        <div class="fgroup">
                            <label class="flabel"><i class="fas fa-user"></i> Nama Lengkap</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" class="finput" placeholder="Nama lengkap">
                            @error('name')<p class="ferror"><i class="fas fa-exclamation-circle"></i>{{ $message }}</p>@enderror
                        </div>
                        <div class="fgroup">
                            <label class="flabel"><i class="fas fa-envelope"></i> Email</label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}" class="finput" placeholder="email@contoh.com">
                            @error('email')<p class="ferror"><i class="fas fa-exclamation-circle"></i>{{ $message }}</p>@enderror
                        </div>
                    </div>
                    <div class="fgrid-2" style="margin-bottom:16px;">
                        <div class="fgroup">
                            <label class="flabel"><i class="fas fa-phone"></i> Nomor Telepon</label>
                            <input type="text" name="phone" value="{{ old('phone', $user->phone ?? '') }}" class="finput" placeholder="08xxxxxxxxxx">
                        </div>
                        <div class="fgroup">
                            <label class="flabel"><i class="fas fa-birthday-cake"></i> Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', optional($user->tanggal_lahir)->format('Y-m-d')) }}" class="finput">
                        </div>
                    </div>
                    <div class="fgroup">
                        <label class="flabel"><i class="fas fa-align-left"></i> Bio / Tentang Saya</label>
                        <textarea name="bio" rows="3" class="ftextarea" placeholder="Ceritakan sedikit tentang dirimu...">{{ old('bio', $user->bio ?? '') }}</textarea>
                    </div>
                </div>
            </div>

            <div class="submit-bar">
                <span class="submit-hint"><i class="fas fa-info-circle"></i>Perubahan akan langsung disimpan</span>
                <button type="submit" class="btn-save">
                    <i class="fas fa-save" style="font-size:.82rem;"></i>
                    Simpan Perubahan
                </button>
            </div>
        </div>

        {{-- ══ TAB: AKADEMIK ══ --}}
        <div class="tab-panel" id="panel-akademik">

            <div class="fsec-card">
                <div class="fsec-head">
                    <div class="fsec-head-icon" style="background:rgba(16,185,129,.15);color:#6ee7b7;">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <div class="fsec-head-title">Informasi Akademik</div>
                </div>
                <div class="fsec-body">
                    <div class="fgrid-2" style="margin-bottom:16px;">
                        <div class="fgroup">
                            <label class="flabel"><i class="fas fa-id-card"></i> NIM</label>
                            <input type="text" name="nim" value="{{ old('nim', $user->nim ?? '') }}" class="finput" placeholder="Contoh: 20210001">
                        </div>
                        <div class="fgroup">
                            <label class="flabel"><i class="fas fa-university"></i> Jurusan</label>
                            <input type="text" name="jurusan" value="{{ old('jurusan', $user->jurusan ?? '') }}" class="finput" placeholder="Contoh: Teknik Informatika">
                        </div>
                    </div>
                    <div class="fgrid-2" style="margin-bottom:16px;">
                        <div class="fgroup">
                            <label class="flabel"><i class="fas fa-calendar-alt"></i> Angkatan</label>
                            <select name="angkatan" class="fselect">
                                <option value="">— Pilih Angkatan —</option>
                                @for ($year = date('Y'); $year >= 2015; $year--)
                                    <option value="{{ $year }}" {{ old('angkatan', $user->angkatan ?? '') == $year ? 'selected' : '' }}>
                                        {{ $year }}
                                    </option>
                                @endfor
                            </select>
                        </div>
                        <div>{{-- spacer --}}</div>
                    </div>
                    <div class="fgroup">
                        <label class="flabel"><i class="fas fa-map-marker-alt"></i> Alamat</label>
                        <textarea name="alamat" rows="2" class="ftextarea" placeholder="Alamat lengkap...">{{ old('alamat', $user->alamat ?? '') }}</textarea>
                    </div>
                </div>
            </div>

            <div class="submit-bar">
                <span class="submit-hint"><i class="fas fa-info-circle"></i>Data akademik digunakan untuk identifikasi</span>
                <button type="submit" class="btn-save">
                    <i class="fas fa-save" style="font-size:.82rem;"></i>
                    Simpan Perubahan
                </button>
            </div>
        </div>

        {{-- ══ TAB: MEDIA SOSIAL ══ --}}
        <div class="tab-panel" id="panel-sosial">

            <div class="fsec-card">
                <div class="fsec-head">
                    <div class="fsec-head-icon" style="background:rgba(219,39,119,.15);color:#f9a8d4;">
                        <i class="fas fa-share-alt"></i>
                    </div>
                    <div class="fsec-head-title">Media Sosial</div>
                </div>
                <div class="fsec-body" style="display:flex;flex-direction:column;gap:14px;">

                    <div>
                        <label class="flabel"><i class="fab fa-instagram"></i> Instagram</label>
                        <div class="social-row">
                            <div class="social-prefix" style="color:#e1306c;"><i class="fab fa-instagram"></i></div>
                            <input type="text" name="social_instagram"
                                   value="{{ old('social_instagram', $user->social_instagram ?? '') }}"
                                   class="social-input" placeholder="@username">
                        </div>
                    </div>

                    <div>
                        <label class="flabel"><i class="fab fa-github"></i> GitHub</label>
                        <div class="social-row">
                            <div class="social-prefix" style="color:rgba(255,255,255,.6);"><i class="fab fa-github"></i></div>
                            <input type="text" name="social_github"
                                   value="{{ old('social_github', $user->social_github ?? '') }}"
                                   class="social-input" placeholder="username">
                        </div>
                    </div>

                    <div>
                        <label class="flabel"><i class="fab fa-linkedin"></i> LinkedIn</label>
                        <div class="social-row">
                            <div class="social-prefix" style="color:#0a66c2;"><i class="fab fa-linkedin"></i></div>
                            <input type="text" name="social_linkedin"
                                   value="{{ old('social_linkedin', $user->social_linkedin ?? '') }}"
                                   class="social-input" placeholder="Profile URL">
                        </div>
                    </div>

                </div>
            </div>

            <div class="submit-bar">
                <span class="submit-hint"><i class="fas fa-info-circle"></i>Profil sosial akan tampil di halaman kamu</span>
                <button type="submit" class="btn-save">
                    <i class="fas fa-save" style="font-size:.82rem;"></i>
                    Simpan Perubahan
                </button>
            </div>
        </div>

    </form>{{-- end main form --}}

    {{-- ══ TAB: KEAMANAN (separate form) ══ --}}
    <div class="tab-panel" id="panel-keamanan">

        <div class="fsec-card">
            <div class="fsec-head">
                <div class="fsec-head-icon" style="background:rgba(245,158,11,.15);color:#fcd34d;">
                    <i class="fas fa-lock"></i>
                </div>
                <div class="fsec-head-title">Ubah Password</div>
            </div>
            <div class="fsec-body">
                <form method="POST" action="{{ route('password.update') }}">
                    @csrf
                    @method('put')
                    <div style="display:flex;flex-direction:column;gap:16px;">
                        <div>
                            <label class="flabel"><i class="fas fa-key"></i> Password Saat Ini</label>
                            <input type="password" name="current_password" class="finput" placeholder="••••••••" autocomplete="current-password">
                            @error('current_password', 'updatePassword')
                                <p class="ferror"><i class="fas fa-exclamation-circle"></i>{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="flabel"><i class="fas fa-lock"></i> Password Baru</label>
                            <input type="password" name="password" class="finput" placeholder="Min. 8 karakter" autocomplete="new-password">
                            <p class="pwd-hint">Gunakan minimal 8 karakter dengan kombinasi huruf dan angka</p>
                            @error('password', 'updatePassword')
                                <p class="ferror"><i class="fas fa-exclamation-circle"></i>{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="flabel"><i class="fas fa-shield-alt"></i> Konfirmasi Password Baru</label>
                            <input type="password" name="password_confirmation" class="finput" placeholder="Ulangi password baru" autocomplete="new-password">
                        </div>
                    </div>
                    <div class="submit-bar" style="margin-top:20px;">
                        <span class="submit-hint"><i class="fas fa-info-circle"></i>Kamu akan diminta login ulang</span>
                        <button type="submit" class="btn-save" style="background:linear-gradient(135deg,#f59e0b,#db2777);">
                            <i class="fas fa-key" style="font-size:.82rem;"></i>
                            Update Password
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Danger zone --}}
        <div class="danger-zone">
            <div>
                <div class="danger-title"><i class="fas fa-exclamation-triangle" style="margin-right:6px;"></i>Hapus Akun</div>
                <div class="danger-sub">Akun yang dihapus tidak dapat dikembalikan. Semua data akan hilang permanen.</div>
            </div>
            <form method="POST" action="{{ route('profile.destroy') }}" onsubmit="return confirm('Yakin ingin menghapus akun? Tindakan ini tidak bisa dibatalkan!')">
                @csrf @method('delete')
                <button type="submit" class="btn-danger-sm">
                    <i class="fas fa-trash" style="font-size:.75rem;"></i>
                    Hapus Akun
                </button>
            </form>
        </div>
    </div>

</div>{{-- end .pf --}}

<script>
    /* ── Tab switcher ── */
    function switchTab(name) {
        // Reset semua tab button
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));

        // Sembunyikan semua panel pakai inline style (override Tailwind)
        document.querySelectorAll('.tab-panel').forEach(p => {
            p.classList.remove('active');
            p.style.display = 'none';
            p.style.opacity  = '1'; // reset opacity
        });

        // Aktifkan tab button yang dipilih
        document.getElementById('tab-' + name).classList.add('active');

        // Tampilkan panel yang dipilih dengan animasi
        const panel = document.getElementById('panel-' + name);
        panel.classList.add('active');
        panel.style.display = 'block';
        panel.style.opacity = '0';
        panel.style.transform = 'translateY(8px)';
        panel.style.transition = 'opacity 0.3s ease, transform 0.3s ease';

        // Trigger animasi setelah render
        requestAnimationFrame(() => {
            requestAnimationFrame(() => {
                panel.style.opacity = '1';
                panel.style.transform = 'translateY(0)';
            });
        });
    }

    // Init — pastikan panel pertama tampil saat load
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.tab-panel').forEach(p => {
            p.style.display = 'none';
        });
        const firstPanel = document.getElementById('panel-info');
        if (firstPanel) {
            firstPanel.style.display = 'block';
            firstPanel.style.opacity = '1';
        }
    });

    /* ── Avatar live preview ── */
    function previewAvatar(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const el = document.getElementById('avatarPreview');
                if (el.tagName === 'IMG') {
                    el.src = e.target.result;
                } else {
                    // replace div fallback with img
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.className = 'hero-avatar';
                    img.id = 'avatarPreview';
                    el.replaceWith(img);
                }
            };
            reader.readAsDataURL(input.files[0]);
            // auto-submit photo
            document.getElementById('profileForm').submit();
        }
    }
</script>

@endsection