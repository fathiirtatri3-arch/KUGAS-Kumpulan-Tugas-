@extends('layouts.app')

@section('title', 'Tambah Tugas')

@section('content')

<style>
    /* ── Base ── */
    .cf * { box-sizing: border-box; }

    /* ── Page layout: 2 kolom (form + sidebar tips) ── */
    .cf-grid {
        display: grid;
        grid-template-columns: 1fr 300px;
        gap: 24px;
        align-items: start;
    }
    @media (max-width: 900px) { .cf-grid { grid-template-columns: 1fr; } }

    /* ── Form card ── */
    .form-card {
        background: rgba(255,255,255,.055);
        border: 1px solid rgba(255,255,255,.09);
        border-radius: 24px;
        overflow: hidden;
    }

    /* Gradient top bar */
    .form-topbar {
        height: 4px;
        background: linear-gradient(90deg, #7c3aed, #db2777, #f59e0b);
    }

    .form-head {
        padding: 28px 28px 0;
        display: flex; align-items: center; gap: 14px;
    }
    .form-head-icon {
        width: 48px; height: 48px;
        border-radius: 14px;
        background: linear-gradient(135deg, #7c3aed, #db2777);
        display: flex; align-items: center; justify-content: center;
        font-size: 1.1rem; color: #fff;
        box-shadow: 0 8px 20px rgba(124,58,237,.35);
        flex-shrink: 0;
    }
    .form-head-title {
        font-family: 'Outfit', sans-serif;
        font-size: 1.35rem; font-weight: 800; color: #fff;
        line-height: 1.2;
    }
    .form-head-sub { font-size: .82rem; color: rgba(255,255,255,.35); margin-top: 2px; }

    .form-body { padding: 24px 28px 28px; }

    /* ── Section divider ── */
    .fsection {
        margin-bottom: 24px;
    }
    .fsection-label {
        font-size: .65rem; font-weight: 700;
        letter-spacing: .12em; text-transform: uppercase;
        color: rgba(255,255,255,.22);
        margin-bottom: 14px;
        display: flex; align-items: center; gap: 8px;
    }
    .fsection-label::after {
        content: '';
        flex: 1; height: 1px;
        background: rgba(255,255,255,.07);
    }

    /* ── Field groups ── */
    .frow { display: grid; gap: 16px; margin-bottom: 16px; }
    .frow-2 { grid-template-columns: 1fr 1fr; }
    @media (max-width: 600px) { .frow-2 { grid-template-columns: 1fr; } }

    /* ── Label ── */
    .flabel {
        display: flex; align-items: center; gap: 6px;
        font-size: .8rem; font-weight: 600;
        color: rgba(255,255,255,.55);
        margin-bottom: 8px;
    }
    .flabel i { color: rgba(139,92,246,.7); font-size: .75rem; }
    .flabel .req { color: #f87171; margin-left: 1px; }

    /* ── Inputs & selects ── */
    .finput, .fselect, .ftextarea {
        width: 100%;
        background: rgba(255,255,255,.07);
        border: 1px solid rgba(255,255,255,.11);
        border-radius: 12px;
        padding: 11px 15px;
        color: #fff;
        font-size: .875rem;
        font-family: 'DM Sans', sans-serif;
        transition: all .25s;
        outline: none;
    }
    .finput::placeholder, .ftextarea::placeholder { color: rgba(255,255,255,.22); }
    .finput:focus, .fselect:focus, .ftextarea:focus {
        border-color: rgba(139,92,246,.55);
        background: rgba(139,92,246,.09);
        box-shadow: 0 0 0 3px rgba(139,92,246,.13);
    }
    .finput.has-error { border-color: rgba(248,113,113,.5); background: rgba(248,113,113,.07); }
    .finput:-webkit-autofill { -webkit-box-shadow: 0 0 0 1000px rgba(20,10,50,1) inset; -webkit-text-fill-color: #fff; }

    /* Select arrow */
    .fselect {
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='rgba(255,255,255,0.3)' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 14px center;
        padding-right: 38px;
        cursor: pointer;
    }
    .fselect option { background: #120a2f; color: #e2e8f0; }

    /* Date input */
    .finput[type="date"]::-webkit-calendar-picker-indicator {
        filter: invert(.6) brightness(1.2);
        cursor: pointer;
    }

    /* Textarea */
    .ftextarea { resize: vertical; min-height: 100px; line-height: 1.6; }

    /* Error msg */
    .ferror {
        display: flex; align-items: center; gap: 5px;
        font-size: .74rem; color: #f87171;
        margin-top: 5px;
    }

    /* ── Priority radio cards ── */
    .prio-cards { display: grid; grid-template-columns: repeat(3,1fr); gap: 10px; }
    .prio-card {
        position: relative; cursor: pointer;
    }
    .prio-card input[type=radio] { position: absolute; opacity: 0; width: 0; height: 0; }
    .prio-inner {
        border: 1.5px solid rgba(255,255,255,.1);
        border-radius: 13px;
        padding: 12px 10px;
        text-align: center;
        transition: all .22s;
        background: rgba(255,255,255,.04);
        display: flex; flex-direction: column; align-items: center; gap: 6px;
    }
    .prio-card:hover .prio-inner {
        background: rgba(255,255,255,.08);
        border-color: rgba(255,255,255,.18);
    }
    .prio-inner .prio-dot {
        width: 10px; height: 10px; border-radius: 50%;
        display: inline-block;
    }
    .prio-inner .prio-name {
        font-size: .78rem; font-weight: 700;
        color: rgba(255,255,255,.45);
        line-height: 1;
    }
    /* Checked states */
    .prio-card input:checked ~ .prio-inner { border-width: 1.5px; }
    .prio-rendah input:checked ~ .prio-inner {
        background: rgba(59,130,246,.15);
        border-color: rgba(59,130,246,.45);
        box-shadow: 0 0 16px rgba(59,130,246,.15);
    }
    .prio-rendah input:checked ~ .prio-inner .prio-name { color: #93c5fd; }
    .prio-sedang input:checked ~ .prio-inner {
        background: rgba(245,158,11,.15);
        border-color: rgba(245,158,11,.45);
        box-shadow: 0 0 16px rgba(245,158,11,.15);
    }
    .prio-sedang input:checked ~ .prio-inner .prio-name { color: #fcd34d; }
    .prio-tinggi input:checked ~ .prio-inner {
        background: rgba(239,68,68,.15);
        border-color: rgba(239,68,68,.45);
        box-shadow: 0 0 16px rgba(239,68,68,.15);
    }
    .prio-tinggi input:checked ~ .prio-inner .prio-name { color: #fca5a5; }

    /* ── File upload zone ── */
    .fupload {
        border: 1.5px dashed rgba(255,255,255,.12);
        border-radius: 14px;
        padding: 20px;
        text-align: center;
        transition: all .25s;
        cursor: pointer;
        background: rgba(255,255,255,.03);
    }
    .fupload:hover {
        border-color: rgba(139,92,246,.4);
        background: rgba(139,92,246,.06);
    }
    .fupload.has-file {
        border-color: rgba(139,92,246,.45);
        background: rgba(139,92,246,.08);
        border-style: solid;
    }
    .fupload-icon {
        width: 42px; height: 42px;
        border-radius: 12px;
        background: rgba(255,255,255,.07);
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto 10px;
        font-size: 1rem; color: rgba(255,255,255,.35);
        transition: all .25s;
    }
    .fupload:hover .fupload-icon { background: rgba(139,92,246,.2); color: #c4b5fd; }
    .fupload.has-file .fupload-icon { background: rgba(139,92,246,.2); color: #c4b5fd; }
    .fupload-btn {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 7px 16px; border-radius: 9px;
        font-size: .78rem; font-weight: 600;
        background: rgba(255,255,255,.09);
        color: rgba(255,255,255,.65);
        border: 1px solid rgba(255,255,255,.12);
        cursor: pointer; transition: all .2s;
        font-family: 'DM Sans', sans-serif;
    }
    .fupload-btn:hover { background: rgba(255,255,255,.14); color: #fff; }
    .fupload-hint { font-size: .72rem; color: rgba(255,255,255,.28); margin-top: 6px; }
    .fupload-filename { font-size: .8rem; color: #c4b5fd; font-weight: 600; margin-top: 6px; }

    /* ── Action buttons ── */
    .form-actions {
        display: flex; gap: 12px; flex-wrap: wrap;
        padding-top: 20px;
        border-top: 1px solid rgba(255,255,255,.07);
        margin-top: 4px;
    }
    .btn-submit {
        display: inline-flex; align-items: center; gap: 8px;
        padding: 12px 26px; border-radius: 13px;
        font-size: .9rem; font-weight: 700; color: #fff;
        background: linear-gradient(135deg, #7c3aed, #db2777);
        box-shadow: 0 0 24px rgba(124,58,237,.4);
        border: none; cursor: pointer; transition: all .25s;
        font-family: 'DM Sans', sans-serif;
    }
    .btn-submit:hover { transform: translateY(-2px); box-shadow: 0 0 38px rgba(124,58,237,.55); }

    .btn-cancel {
        display: inline-flex; align-items: center; gap: 8px;
        padding: 12px 22px; border-radius: 13px;
        font-size: .88rem; font-weight: 600;
        color: rgba(255,255,255,.5);
        background: rgba(255,255,255,.06);
        border: 1px solid rgba(255,255,255,.1);
        text-decoration: none; transition: all .2s;
        font-family: 'DM Sans', sans-serif;
    }
    .btn-cancel:hover { background: rgba(255,255,255,.11); color: rgba(255,255,255,.8); }

    .req-note { font-size: .72rem; color: rgba(255,255,255,.22); margin-top: 14px; }
    .req-note span { color: #f87171; }

    /* ── Sidebar tips ── */
    .tips-card {
        background: rgba(255,255,255,.04);
        border: 1px solid rgba(255,255,255,.08);
        border-radius: 20px;
        overflow: hidden;
        position: sticky;
        top: 80px;
    }
    .tips-head {
        background: linear-gradient(135deg, rgba(124,58,237,.2), rgba(219,39,119,.15));
        border-bottom: 1px solid rgba(255,255,255,.07);
        padding: 18px 20px;
        display: flex; align-items: center; gap: 10px;
    }
    .tips-head-icon {
        width: 34px; height: 34px; border-radius: 10px;
        background: rgba(255,255,255,.1);
        display: flex; align-items: center; justify-content: center;
        font-size: .9rem; color: #c4b5fd;
    }
    .tips-head-title {
        font-family: 'Outfit', sans-serif;
        font-size: .95rem; font-weight: 700; color: #fff;
    }
    .tips-body { padding: 18px 20px; }
    .tip-item {
        display: flex; gap: 10px;
        padding: 10px 0;
        border-bottom: 1px solid rgba(255,255,255,.05);
    }
    .tip-item:last-child { border-bottom: none; padding-bottom: 0; }
    .tip-num {
        width: 22px; height: 22px; border-radius: 7px;
        background: rgba(139,92,246,.15);
        border: 1px solid rgba(139,92,246,.2);
        display: flex; align-items: center; justify-content: center;
        font-size: .68rem; font-weight: 800;
        color: #c4b5fd; flex-shrink: 0;
    }
    .tip-text { font-size: .78rem; color: rgba(255,255,255,.38); line-height: 1.5; }
    .tip-text strong { color: rgba(255,255,255,.65); font-weight: 600; }

    /* Priority mini legend in tips */
    .prio-legend { margin-top: 14px; padding-top: 14px; border-top: 1px solid rgba(255,255,255,.06); }
    .prio-legend-title { font-size: .65rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; color: rgba(255,255,255,.22); margin-bottom: 10px; }
    .pleg-item {
        display: flex; align-items: center; gap: 8px;
        padding: 6px 0; font-size: .76rem;
    }
    .pleg-dot { width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0; }
    .pleg-name { color: rgba(255,255,255,.5); }
    .pleg-desc { color: rgba(255,255,255,.25); font-size: .7rem; margin-left: auto; }

    /* Page title */
    .pg-back {
        display: inline-flex; align-items: center; gap: 7px;
        font-size: .82rem; font-weight: 600;
        color: rgba(255,255,255,.35);
        text-decoration: none;
        margin-bottom: 20px;
        transition: color .2s;
    }
    .pg-back:hover { color: rgba(255,255,255,.7); }

    /* Animations */
    @keyframes fu { from{opacity:0;transform:translateY(14px)} to{opacity:1;transform:translateY(0)} }
    .fu  { animation: fu .5s ease forwards; }
    .d1  { animation-delay:.05s; opacity:0; }
    .d2  { animation-delay:.14s; opacity:0; }
    .d3  { animation-delay:.22s; opacity:0; }
</style>

<div class="cf">

    {{-- Back link --}}
    <a href="{{ route('tasks.index') }}" class="pg-back fu d1">
        <i class="fas fa-arrow-left" style="font-size:.75rem;"></i>
        Kembali ke Daftar Tugas
    </a>

    <div class="cf-grid">

        {{-- ══════════════════════════════
             FORM CARD (kiri)
        ══════════════════════════════ --}}
        <div class="form-card fu d2">
            <div class="form-topbar"></div>

            <div class="form-head">
                <div class="form-head-icon"><i class="fas fa-plus"></i></div>
                <div>
                    <div class="form-head-title">Tambah Tugas Baru</div>
                    <div class="form-head-sub">Isi informasi tugas dengan lengkap</div>
                </div>
            </div>

            <div class="form-body">
                <form action="{{ route('tasks.store') }}" method="POST" enctype="multipart/form-data" id="taskForm">
                    @csrf

                    {{-- ── SECTION: Info Tugas ── --}}
                    <div class="fsection">
                        <div class="fsection-label">Info Tugas</div>

                        {{-- Nama Tugas --}}
                        <div class="frow" style="margin-bottom:16px;">
                            <div>
                                <label class="flabel">
                                    <i class="fas fa-tasks"></i>
                                    Nama Tugas <span class="req">*</span>
                                </label>
                                <input type="text" name="nama_tugas" value="{{ old('nama_tugas') }}"
                                    class="finput @error('nama_tugas') has-error @enderror"
                                    placeholder="Contoh: Membuat Makalah Sejarah">
                                @error('nama_tugas')
                                    <p class="ferror"><i class="fas fa-exclamation-circle"></i>{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        {{-- Mata Pelajaran --}}
                        <div class="frow" style="margin-bottom:0;">
                            <div>
                                <label class="flabel">
                                    <i class="fas fa-book"></i>
                                    Mata Pelajaran
                                </label>
                                <input type="text" name="mata_pelajaran" value="{{ old('mata_pelajaran') }}"
                                    class="finput"
                                    placeholder="Contoh: Matematika, Bahasa Indonesia, Fisika">
                            </div>
                        </div>
                    </div>

                    {{-- ── SECTION: Prioritas ── --}}
                    <div class="fsection">
                        <div class="fsection-label">Prioritas Tugas</div>
                        <div class="prio-cards">
                            <label class="prio-card prio-rendah">
                                <input type="radio" name="prioritas" value="rendah"
                                    {{ old('prioritas','rendah') == 'rendah' ? 'checked' : '' }}>
                                <div class="prio-inner">
                                    <span class="prio-dot" style="background:#3b82f6;"></span>
                                    <span class="prio-name">Rendah</span>
                                </div>
                            </label>
                            <label class="prio-card prio-sedang">
                                <input type="radio" name="prioritas" value="sedang"
                                    {{ old('prioritas') == 'sedang' ? 'checked' : '' }}>
                                <div class="prio-inner">
                                    <span class="prio-dot" style="background:#f59e0b;"></span>
                                    <span class="prio-name">Sedang</span>
                                </div>
                            </label>
                            <label class="prio-card prio-tinggi">
                                <input type="radio" name="prioritas" value="tinggi"
                                    {{ old('prioritas') == 'tinggi' ? 'checked' : '' }}>
                                <div class="prio-inner">
                                    <span class="prio-dot" style="background:#ef4444;"></span>
                                    <span class="prio-name">Tinggi</span>
                                </div>
                            </label>
                        </div>
                    </div>

                    {{-- ── SECTION: Kategori & Deadline ── --}}
                    <div class="fsection">
                        <div class="fsection-label">Detail & Waktu</div>
                        <div class="frow frow-2">
                            {{-- Kategori --}}
                            <div>
                                <label class="flabel">
                                    <i class="fas fa-tag"></i>
                                    Kategori
                                </label>
                                <select name="kategori" class="fselect">
                                    <option value="">— Pilih Kategori —</option>
                                    <option value="tugas-individu" {{ old('kategori')=='tugas-individu'?'selected':'' }}>👤 Tugas Individu</option>
                                    <option value="tugas-kelompok" {{ old('kategori')=='tugas-kelompok'?'selected':'' }}>👥 Tugas Kelompok</option>
                                    <option value="uts"             {{ old('kategori')=='uts'?'selected':'' }}>📝 UTS</option>
                                    <option value="uas"             {{ old('kategori')=='uas'?'selected':'' }}>📚 UAS</option>
                                    <option value="praktikum"       {{ old('kategori')=='praktikum'?'selected':'' }}>🔬 Praktikum</option>
                                    <option value="lainnya"         {{ old('kategori')=='lainnya'?'selected':'' }}>📌 Lainnya</option>
                                </select>
                            </div>

                            {{-- Deadline --}}
                            <div>
                                <label class="flabel">
                                    <i class="far fa-calendar-alt"></i>
                                    Deadline <span class="req">*</span>
                                </label>
                                <input type="date" name="deadline" value="{{ old('deadline') }}"
                                    class="finput @error('deadline') has-error @enderror">
                                @error('deadline')
                                    <p class="ferror"><i class="fas fa-exclamation-circle"></i>{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- ── SECTION: Deskripsi ── --}}
                    <div class="fsection">
                        <div class="fsection-label">Deskripsi</div>
                        <label class="flabel">
                            <i class="fas fa-align-left"></i>
                            Catatan / Detail Tugas
                        </label>
                        <textarea name="deskripsi" rows="4" class="ftextarea"
                            placeholder="Jelaskan detail tugas, petunjuk pengerjaan, atau catatan penting lainnya...">{{ old('deskripsi') }}</textarea>
                    </div>

                    {{-- ── SECTION: Lampiran ── --}}
                    <div class="fsection">
                        <div class="fsection-label">Lampiran</div>
                        <label class="flabel">
                            <i class="fas fa-paperclip"></i>
                            File Lampiran <span style="color:rgba(255,255,255,.25);font-weight:400;margin-left:4px;">(opsional)</span>
                        </label>

                        <div class="fupload" id="uploadZone" onclick="document.getElementById('lampiran').click()">
                            <input type="file" name="lampiran" id="lampiran" class="hidden" onchange="handleFile(this)">
                            <div class="fupload-icon" id="uploadIcon">
                                <i class="fas fa-cloud-upload-alt"></i>
                            </div>
                            <button type="button" class="fupload-btn">
                                <i class="fas fa-folder-open" style="font-size:.72rem;"></i>
                                Pilih File
                            </button>
                            <p class="fupload-hint">PDF, DOC, XLS, PPT, JPG, PNG · Maks 2MB</p>
                            <p class="fupload-filename" id="fileName" style="display:none;"></p>
                        </div>

                        @error('lampiran')
                            <p class="ferror" style="margin-top:6px;"><i class="fas fa-exclamation-circle"></i>{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- ── ACTION BUTTONS ── --}}
                    <div class="form-actions">
                        <button type="submit" class="btn-submit">
                            <i class="fas fa-save" style="font-size:.85rem;"></i>
                            Simpan Tugas
                        </button>
                        <a href="{{ route('tasks.index') }}" class="btn-cancel">
                            <i class="fas fa-times" style="font-size:.82rem;"></i>
                            Batal
                        </a>
                    </div>

                    <p class="req-note"><span>*</span> Field wajib diisi</p>
                </form>
            </div>
        </div>

        {{-- ══════════════════════════════
             TIPS SIDEBAR (kanan)
        ══════════════════════════════ --}}
        <div class="fu d3">

            {{-- Tips card --}}
            <div class="tips-card" style="margin-bottom:16px;">
                <div class="tips-head">
                    <div class="tips-head-icon"><i class="fas fa-lightbulb"></i></div>
                    <div class="tips-head-title">Tips Mengisi Tugas</div>
                </div>
                <div class="tips-body">
                    <div class="tip-item">
                        <div class="tip-num">1</div>
                        <p class="tip-text"><strong>Nama yang jelas</strong> — Tulis nama tugas secara spesifik agar mudah diidentifikasi nanti.</p>
                    </div>
                    <div class="tip-item">
                        <div class="tip-num">2</div>
                        <p class="tip-text"><strong>Set deadline realistis</strong> — Masukkan tanggal pengumpulan yang sebenarnya, bukan tentatif.</p>
                    </div>
                    <div class="tip-item">
                        <div class="tip-num">3</div>
                        <p class="tip-text"><strong>Pilih prioritas tepat</strong> — Bantu dirimu fokus dengan prioritas yang akurat.</p>
                    </div>
                    <div class="tip-item">
                        <div class="tip-num">4</div>
                        <p class="tip-text"><strong>Tambahkan deskripsi</strong> — Catat petunjuk penting atau link referensi di kolom deskripsi.</p>
                    </div>

                    <div class="prio-legend">
                        <p class="prio-legend-title">Panduan Prioritas</p>
                        <div class="pleg-item">
                            <span class="pleg-dot" style="background:#ef4444;"></span>
                            <span class="pleg-name">Tinggi</span>
                            <span class="pleg-desc">Deadline &lt; 3 hari</span>
                        </div>
                        <div class="pleg-item">
                            <span class="pleg-dot" style="background:#f59e0b;"></span>
                            <span class="pleg-name">Sedang</span>
                            <span class="pleg-desc">Deadline 3–7 hari</span>
                        </div>
                        <div class="pleg-item">
                            <span class="pleg-dot" style="background:#3b82f6;"></span>
                            <span class="pleg-name">Rendah</span>
                            <span class="pleg-desc">Deadline &gt; 7 hari</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Quick nav card --}}
            <div class="tips-card">
                <div class="tips-body" style="padding:16px 18px;">
                    <p style="font-size:.7rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:rgba(255,255,255,.22);margin-bottom:12px;">
                        Navigasi Cepat
                    </p>
                    <a href="{{ route('tasks.index') }}" style="display:flex;align-items:center;gap:10px;padding:9px 10px;border-radius:10px;background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.07);text-decoration:none;transition:all .2s;margin-bottom:8px;"
                       onmouseover="this.style.background='rgba(255,255,255,.09)'" onmouseout="this.style.background='rgba(255,255,255,.04)'">
                        <i class="fas fa-tasks" style="color:rgba(139,92,246,.7);font-size:.8rem;width:16px;text-align:center;"></i>
                        <span style="font-size:.8rem;font-weight:500;color:rgba(255,255,255,.5);">Daftar Tugas</span>
                        <i class="fas fa-arrow-right" style="color:rgba(255,255,255,.18);font-size:.68rem;margin-left:auto;"></i>
                    </a>
                    <a href="{{ route('dashboard') }}" style="display:flex;align-items:center;gap:10px;padding:9px 10px;border-radius:10px;background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.07);text-decoration:none;transition:all .2s;"
                       onmouseover="this.style.background='rgba(255,255,255,.09)'" onmouseout="this.style.background='rgba(255,255,255,.04)'">
                        <i class="fas fa-th-large" style="color:rgba(139,92,246,.7);font-size:.8rem;width:16px;text-align:center;"></i>
                        <span style="font-size:.8rem;font-weight:500;color:rgba(255,255,255,.5);">Dashboard</span>
                        <i class="fas fa-arrow-right" style="color:rgba(255,255,255,.18);font-size:.68rem;margin-left:auto;"></i>
                    </a>
                </div>
            </div>
        </div>

    </div>{{-- end cf-grid --}}
</div>{{-- end .cf --}}

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('taskForm');
        
        if (form) {
            // Bersihkan handler lama
            form.onsubmit = null;
            
            form.addEventListener('submit', function(event) {
                event.preventDefault();
                event.stopPropagation();
                
                // Ambil data dari form untuk ditampilkan di pop-up
                const namaTugas = document.querySelector('input[name="nama_tugas"]')?.value || '';
                const mataPelajaran = document.querySelector('input[name="mata_pelajaran"]')?.value || '-';
                const prioritasSelect = document.querySelector('select[name="prioritas"]');
                const prioritas = prioritasSelect ? prioritasSelect.value : 'rendah';
                const kategoriSelect = document.querySelector('select[name="kategori"]');
                const kategori = kategoriSelect ? kategoriSelect.value : '-';
                const deskripsiTextarea = document.querySelector('textarea[name="deskripsi"]');
                const deskripsi = deskripsiTextarea ? deskripsiTextarea.value : '-';
                const deadlineInput = document.querySelector('input[name="deadline"]');
                const deadline = deadlineInput ? deadlineInput.value : '';
                
                // Format prioritas
                let prioritasText = '';
                let prioritasWarna = '';
                if (prioritas === 'tinggi') {
                    prioritasText = '🔴 TINGGI';
                    prioritasWarna = '#f87171';
                } else if (prioritas === 'sedang') {
                    prioritasText = '🟡 SEDANG';
                    prioritasWarna = '#fbbf24';
                } else {
                    prioritasText = '🔵 RENDAH';
                    prioritasWarna = '#60a5fa';
                }
                
                // Format kategori
                let kategoriIcon = '';
                if (kategori === 'tugas-individu') kategoriIcon = '👤';
                else if (kategori === 'tugas-kelompok') kategoriIcon = '👥';
                else if (kategori === 'uts') kategoriIcon = '📝';
                else if (kategori === 'uas') kategoriIcon = '📚';
                else if (kategori === 'praktikum') kategoriIcon = '🔬';
                else if (kategori === 'lainnya') kategoriIcon = '📌';
                else kategoriIcon = '📌';
                
                // Format deadline
                let deadlineFormatted = '-';
                if (deadline) {
                    const date = new Date(deadline);
                    deadlineFormatted = date.toLocaleDateString('id-ID', {
                        day: 'numeric',
                        month: 'long',
                        year: 'numeric'
                    });
                }
                
                // Tampilkan SweetAlert2 konfirmasi dengan ringkasan
                Swal.fire({
                    title: 'Konfirmasi Simpan Tugas',
                    html: `
                        <div style="text-align: left; margin-top: 16px;">
                            <div style="background: rgba(255,255,255,0.05); padding: 16px; border-radius: 12px;">
                                <p style="margin-bottom: 12px;">
                                    <strong style="color: #94a3b8;">📋 Nama Tugas:</strong><br>
                                    <span style="color: #ffffff;">${escapeHtml(namaTugas)}</span>
                                </p>
                                <p style="margin-bottom: 12px;">
                                    <strong style="color: #94a3b8;">📚 Mata Pelajaran:</strong><br>
                                    <span style="color: #ffffff;">${escapeHtml(mataPelajaran)}</span>
                                </p>
                                <p style="margin-bottom: 12px;">
                                    <strong style="color: #94a3b8;">🎯 Prioritas:</strong><br>
                                    <span style="color: ${prioritasWarna}; font-weight: bold;">${prioritasText}</span>
                                </p>
                                <p style="margin-bottom: 12px;">
                                    <strong style="color: #94a3b8;">🏷️ Kategori:</strong><br>
                                    <span>${kategoriIcon} ${escapeHtml(kategori === '-' ? '-' : kategori.replace('-', ' ').toUpperCase())}</span>
                                </p>
                                <p style="margin-bottom: 12px;">
                                    <strong style="color: #94a3b8;">📅 Deadline:</strong><br>
                                    <span style="color: #fbbf24;">${deadlineFormatted}</span>
                                </p>
                                ${deskripsi !== '-' && deskripsi ? `
                                <div style="margin-top: 12px; padding-top: 12px; border-top: 1px solid rgba(255,255,255,0.1);">
                                    <strong style="color: #94a3b8;">📝 Deskripsi:</strong>
                                    <p style="margin-top: 6px; font-size: 0.85rem; color: #cbd5e1;">${escapeHtml(deskripsi)}</p>
                                </div>
                                ` : ''}
                            </div>
                            <p style="margin-top: 16px; font-size: 0.85rem; color: #94a3b8; text-align: center;">
                                ⚠️ Pastikan data di atas sudah benar sebelum menyimpan
                            </p>
                        </div>
                    `,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: '✅ Ya, Simpan Tugas',
                    cancelButtonText: '❌ Batal',
                    confirmButtonColor: '#10b981',
                    cancelButtonColor: '#6c757d',
                    background: '#1e1a2e',
                    color: '#e2e8f0'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        }
    });
    
    function escapeHtml(text) {
        if (!text) return '';
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
</script>

@endsection