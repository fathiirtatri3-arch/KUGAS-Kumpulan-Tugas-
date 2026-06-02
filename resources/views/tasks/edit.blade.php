@extends('layouts.app')

@section('title', 'Edit Tugas')

@section('content')

<style>
    .ef * { box-sizing: border-box; }

    /* ── 2 column layout ── */
    .ef-grid {
        display: grid;
        grid-template-columns: 1fr 300px;
        gap: 24px;
        align-items: start;
    }
    @media (max-width: 900px) { .ef-grid { grid-template-columns: 1fr; } }

    /* ── Form card ── */
    .form-card {
        background: rgba(255,255,255,.055);
        border: 1px solid rgba(255,255,255,.09);
        border-radius: 24px;
        overflow: hidden;
    }
    .form-topbar {
        height: 4px;
        background: linear-gradient(90deg, #f59e0b, #db2777, #7c3aed);
    }
    .form-head {
        padding: 26px 28px 0;
        display: flex; align-items: center; gap: 14px;
    }
    .form-head-icon {
        width: 48px; height: 48px; border-radius: 14px;
        background: linear-gradient(135deg, #f59e0b, #db2777);
        display: flex; align-items: center; justify-content: center;
        font-size: 1.1rem; color: #fff;
        box-shadow: 0 8px 20px rgba(245,158,11,.3);
        flex-shrink: 0;
    }
    .form-head-title {
        font-family: 'Outfit', sans-serif;
        font-size: 1.35rem; font-weight: 800; color: #fff;
    }
    .form-head-sub { font-size: .82rem; color: rgba(255,255,255,.32); margin-top: 2px; }

    /* Task identity mini badge */
    .task-identity {
        margin: 16px 28px 0;
        padding: 12px 16px;
        background: rgba(245,158,11,.07);
        border: 1px solid rgba(245,158,11,.15);
        border-radius: 12px;
        display: flex; align-items: center; gap: 10px;
    }
    .task-identity i { color: rgba(245,158,11,.7); font-size: .8rem; }
    .task-identity-name { font-size: .82rem; font-weight: 600; color: rgba(255,255,255,.55); }
    .task-identity-name span { color: #fcd34d; }

    .form-body { padding: 20px 28px 28px; }

    /* ── Section labels ── */
    .fsection { margin-bottom: 22px; }
    .fsec-label {
        font-size: .64rem; font-weight: 700;
        letter-spacing: .12em; text-transform: uppercase;
        color: rgba(255,255,255,.2);
        margin-bottom: 14px;
        display: flex; align-items: center; gap: 8px;
    }
    .fsec-label::after { content:''; flex:1; height:1px; background:rgba(255,255,255,.06); }

    .frow-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    @media (max-width: 600px) { .frow-2 { grid-template-columns: 1fr; } }

    /* ── Labels ── */
    .flabel {
        display: flex; align-items: center; gap: 6px;
        font-size: .79rem; font-weight: 600;
        color: rgba(255,255,255,.5);
        margin-bottom: 7px;
    }
    .flabel i { color: rgba(139,92,246,.65); font-size: .73rem; }
    .flabel .req { color: #f87171; }

    /* ── Inputs ── */
    .finput, .fselect, .ftextarea {
        width: 100%;
        background: rgba(255,255,255,.07);
        border: 1px solid rgba(255,255,255,.11);
        border-radius: 12px;
        padding: 11px 15px;
        color: #fff;
        font-size: .875rem;
        font-family: 'DM Sans', sans-serif;
        transition: all .25s; outline: none;
    }
    .finput::placeholder, .ftextarea::placeholder { color: rgba(255,255,255,.22); }
    .finput:focus, .fselect:focus, .ftextarea:focus {
        border-color: rgba(245,158,11,.5);
        background: rgba(245,158,11,.07);
        box-shadow: 0 0 0 3px rgba(245,158,11,.1);
    }
    .finput.has-error { border-color: rgba(248,113,113,.5); background: rgba(248,113,113,.07); }
    .finput:-webkit-autofill { -webkit-box-shadow: 0 0 0 1000px rgba(20,10,50,1) inset; -webkit-text-fill-color: #fff; }

    .fselect {
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='rgba(255,255,255,0.3)' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 14px center;
        padding-right: 38px; cursor: pointer;
    }
    .fselect option { background: #120a2f; color: #e2e8f0; }
    .finput[type="date"]::-webkit-calendar-picker-indicator { filter: invert(.6) brightness(1.2); cursor: pointer; }
    .ftextarea { resize: vertical; min-height: 96px; line-height: 1.6; }

    .ferror { display: flex; align-items: center; gap: 5px; font-size: .73rem; color: #f87171; margin-top: 5px; }

    /* ── Priority radio cards ── */
    .prio-cards { display: grid; grid-template-columns: repeat(3,1fr); gap: 10px; }
    .prio-card { position: relative; cursor: pointer; }
    .prio-card input[type=radio] { position: absolute; opacity: 0; width: 0; height: 0; }
    .prio-inner {
        border: 1.5px solid rgba(255,255,255,.1); border-radius: 13px;
        padding: 12px 10px; text-align: center; transition: all .22s;
        background: rgba(255,255,255,.04);
        display: flex; flex-direction: column; align-items: center; gap: 6px;
    }
    .prio-card:hover .prio-inner { background: rgba(255,255,255,.08); border-color: rgba(255,255,255,.18); }
    .prio-dot { width: 10px; height: 10px; border-radius: 50%; }
    .prio-name { font-size: .78rem; font-weight: 700; color: rgba(255,255,255,.4); }

    .prio-rendah input:checked ~ .prio-inner { background: rgba(59,130,246,.15); border-color: rgba(59,130,246,.45); box-shadow: 0 0 16px rgba(59,130,246,.15); }
    .prio-rendah input:checked ~ .prio-inner .prio-name { color: #93c5fd; }
    .prio-sedang input:checked ~ .prio-inner { background: rgba(245,158,11,.15); border-color: rgba(245,158,11,.45); box-shadow: 0 0 16px rgba(245,158,11,.15); }
    .prio-sedang input:checked ~ .prio-inner .prio-name { color: #fcd34d; }
    .prio-tinggi input:checked ~ .prio-inner { background: rgba(239,68,68,.15); border-color: rgba(239,68,68,.45); box-shadow: 0 0 16px rgba(239,68,68,.15); }
    .prio-tinggi input:checked ~ .prio-inner .prio-name { color: #fca5a5; }

    /* ── Status toggle cards ── */
    .status-cards { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
    .status-card { position: relative; cursor: pointer; }
    .status-card input[type=radio] { position: absolute; opacity: 0; width: 0; height: 0; }
    .status-inner {
        border: 1.5px solid rgba(255,255,255,.1); border-radius: 13px;
        padding: 13px 14px; transition: all .22s;
        background: rgba(255,255,255,.04);
        display: flex; align-items: center; gap: 10px;
    }
    .status-card:hover .status-inner { background: rgba(255,255,255,.08); border-color: rgba(255,255,255,.16); }
    .status-icon {
        width: 34px; height: 34px; border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        font-size: .85rem; background: rgba(255,255,255,.07); flex-shrink: 0;
        transition: all .22s;
    }
    .status-text { font-size: .82rem; font-weight: 700; color: rgba(255,255,255,.4); transition: color .22s; }
    .status-sub  { font-size: .7rem; color: rgba(255,255,255,.22); margin-top: 1px; }

    .st-pending input:checked ~ .status-inner { background: rgba(245,158,11,.12); border-color: rgba(245,158,11,.35); box-shadow: 0 0 14px rgba(245,158,11,.12); }
    .st-pending input:checked ~ .status-inner .status-icon { background: rgba(245,158,11,.2); color: #fcd34d; }
    .st-pending input:checked ~ .status-inner .status-text { color: #fcd34d; }

    .st-selesai input:checked ~ .status-inner { background: rgba(16,185,129,.12); border-color: rgba(16,185,129,.35); box-shadow: 0 0 14px rgba(16,185,129,.12); }
    .st-selesai input:checked ~ .status-inner .status-icon { background: rgba(16,185,129,.2); color: #6ee7b7; }
    .st-selesai input:checked ~ .status-inner .status-text { color: #6ee7b7; }

    /* ── Existing attachment card ── */
    .attach-existing {
        background: rgba(139,92,246,.08);
        border: 1px solid rgba(139,92,246,.18);
        border-radius: 12px;
        padding: 12px 14px;
        display: flex; align-items: center; gap: 10px;
        margin-bottom: 10px;
    }
    .attach-existing-icon {
        width: 34px; height: 34px; border-radius: 9px;
        background: rgba(139,92,246,.18);
        display: flex; align-items: center; justify-content: center;
        color: #c4b5fd; font-size: .82rem; flex-shrink: 0;
    }
    .attach-existing-name { font-size: .8rem; color: #c4b5fd; font-weight: 500; flex: 1; word-break: break-all; }
    .attach-dl-link {
        font-size: .72rem; color: rgba(167,139,250,.7);
        text-decoration: none; transition: color .2s;
        display: inline-flex; align-items: center; gap: 4px;
    }
    .attach-dl-link:hover { color: #c4b5fd; }

    /* ── File upload zone ── */
    .fupload {
        border: 1.5px dashed rgba(255,255,255,.12); border-radius: 14px;
        padding: 18px; text-align: center; transition: all .25s;
        cursor: pointer; background: rgba(255,255,255,.03);
    }
    .fupload:hover { border-color: rgba(245,158,11,.35); background: rgba(245,158,11,.05); }
    .fupload.has-file { border-color: rgba(139,92,246,.45); background: rgba(139,92,246,.08); border-style: solid; }
    .fupload-icon {
        width: 38px; height: 38px; border-radius: 11px;
        background: rgba(255,255,255,.07);
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto 8px; font-size: .9rem; color: rgba(255,255,255,.3); transition: all .25s;
    }
    .fupload:hover .fupload-icon { background: rgba(245,158,11,.18); color: #fcd34d; }
    .fupload.has-file .fupload-icon { background: rgba(139,92,246,.2); color: #c4b5fd; }
    .fupload-btn {
        display: inline-flex; align-items: center; gap: 5px;
        padding: 7px 14px; border-radius: 9px;
        font-size: .77rem; font-weight: 600;
        background: rgba(255,255,255,.08); color: rgba(255,255,255,.6);
        border: 1px solid rgba(255,255,255,.11); cursor: pointer;
        transition: all .2s; font-family: 'DM Sans', sans-serif;
    }
    .fupload-btn:hover { background: rgba(255,255,255,.13); color: #fff; }
    .fupload-hint { font-size: .7rem; color: rgba(255,255,255,.25); margin-top: 5px; }
    .fupload-filename { font-size: .79rem; color: #c4b5fd; font-weight: 600; margin-top: 5px; }

    /* ── Buttons ── */
    .form-actions {
        display: flex; gap: 12px; flex-wrap: wrap;
        padding-top: 20px;
        border-top: 1px solid rgba(255,255,255,.07);
    }
    .btn-update {
        display: inline-flex; align-items: center; gap: 8px;
        padding: 12px 26px; border-radius: 13px;
        font-size: .9rem; font-weight: 700; color: #fff;
        background: linear-gradient(135deg, #f59e0b, #db2777);
        box-shadow: 0 0 22px rgba(245,158,11,.3);
        border: none; cursor: pointer; transition: all .25s;
        font-family: 'DM Sans', sans-serif;
    }
    .btn-update:hover { transform: translateY(-2px); box-shadow: 0 0 36px rgba(245,158,11,.45); }
    .btn-cancel {
        display: inline-flex; align-items: center; gap: 8px;
        padding: 12px 20px; border-radius: 13px;
        font-size: .87rem; font-weight: 600;
        color: rgba(255,255,255,.45);
        background: rgba(255,255,255,.06);
        border: 1px solid rgba(255,255,255,.1);
        text-decoration: none; transition: all .2s;
        font-family: 'DM Sans', sans-serif;
    }
    .btn-cancel:hover { background: rgba(255,255,255,.11); color: rgba(255,255,255,.75); }

    /* ── Sidebar ── */
    .side-card {
        background: rgba(255,255,255,.04);
        border: 1px solid rgba(255,255,255,.08);
        border-radius: 20px; overflow: hidden;
        position: sticky; top: 80px;
    }

    /* Current task info card */
    .task-info-card {
        background: rgba(255,255,255,.04);
        border: 1px solid rgba(255,255,255,.08);
        border-radius: 20px; overflow: hidden;
        margin-bottom: 16px;
    }
    .tic-head {
        background: linear-gradient(135deg, rgba(245,158,11,.18), rgba(219,39,119,.12));
        border-bottom: 1px solid rgba(255,255,255,.07);
        padding: 16px 18px;
        display: flex; align-items: center; gap: 10px;
    }
    .tic-head-icon {
        width: 32px; height: 32px; border-radius: 9px;
        background: rgba(255,255,255,.1);
        display: flex; align-items: center; justify-content: center;
        color: #fcd34d; font-size: .82rem;
    }
    .tic-head-title { font-family:'Outfit',sans-serif; font-size:.9rem; font-weight:700; color:#fff; }
    .tic-body { padding: 14px 18px; }
    .tic-row {
        display: flex; align-items: flex-start; justify-content: space-between;
        padding: 7px 0;
        border-bottom: 1px solid rgba(255,255,255,.04);
        gap: 8px;
    }
    .tic-row:last-child { border-bottom: none; padding-bottom: 0; }
    .tic-key { font-size: .73rem; color: rgba(255,255,255,.28); white-space: nowrap; }
    .tic-val { font-size: .78rem; font-weight: 600; color: rgba(255,255,255,.6); text-align: right; }

    /* Status badge in sidebar */
    .sbadge-sm {
        display: inline-flex; align-items: center; gap: 4px;
        padding: 2px 8px; border-radius: 6px;
        font-size: .7rem; font-weight: 600;
    }
    .sbs-pending { background: rgba(245,158,11,.12); color: #fcd34d; border: 1px solid rgba(245,158,11,.2); }
    .sbs-selesai { background: rgba(16,185,129,.12); color: #6ee7b7; border: 1px solid rgba(16,185,129,.2); }
    .pbs-tinggi  { background: rgba(239,68,68,.12);  color: #fca5a5; border: 1px solid rgba(239,68,68,.2); }
    .pbs-sedang  { background: rgba(245,158,11,.12); color: #fcd34d; border: 1px solid rgba(245,158,11,.2); }
    .pbs-rendah  { background: rgba(59,130,246,.12); color: #93c5fd; border: 1px solid rgba(59,130,246,.2); }

    /* Quick links */
    .qlink {
        display: flex; align-items: center; gap: 10px;
        padding: 9px 10px; border-radius: 10px;
        background: rgba(255,255,255,.04); border: 1px solid rgba(255,255,255,.07);
        text-decoration: none; transition: all .2s; margin-bottom: 8px;
    }
    .qlink:last-child { margin-bottom: 0; }
    .qlink:hover { background: rgba(255,255,255,.09); }
    .qlink i { color: rgba(139,92,246,.65); font-size: .8rem; width: 16px; text-align: center; }
    .qlink span { font-size: .8rem; font-weight: 500; color: rgba(255,255,255,.45); }
    .qlink .arr { color: rgba(255,255,255,.15); font-size: .68rem; margin-left: auto; }

    /* Back link */
    .pg-back {
        display: inline-flex; align-items: center; gap: 7px;
        font-size: .82rem; font-weight: 600;
        color: rgba(255,255,255,.32); text-decoration: none;
        margin-bottom: 20px; transition: color .2s;
    }
    .pg-back:hover { color: rgba(255,255,255,.65); }

    @keyframes fu { from{opacity:0;transform:translateY(14px)} to{opacity:1;transform:translateY(0)} }
    .fu { animation: fu .5s ease forwards; }
    .d1 { animation-delay:.05s; opacity:0; }
    .d2 { animation-delay:.14s; opacity:0; }
    .d3 { animation-delay:.22s; opacity:0; }
</style>

<div class="ef">

    {{-- Back --}}
    <a href="{{ route('tasks.index') }}" class="pg-back fu d1">
        <i class="fas fa-arrow-left" style="font-size:.75rem;"></i>
        Kembali ke Daftar Tugas
    </a>

    <div class="ef-grid">

        {{-- ══ FORM CARD ══ --}}
        <div class="form-card fu d2">
            <div class="form-topbar"></div>

            <div class="form-head">
                <div class="form-head-icon"><i class="fas fa-pen"></i></div>
                <div>
                    <div class="form-head-title">Edit Tugas</div>
                    <div class="form-head-sub">Perbarui informasi tugas kamu</div>
                </div>
            </div>

            {{-- Task identity reminder --}}
            <div class="task-identity">
                <i class="fas fa-info-circle"></i>
                <span class="task-identity-name">Mengedit: <span>{{ $task->nama_tugas }}</span></span>
            </div>

            <div class="form-body">
                <form action="{{ route('tasks.update', $task) }}" method="POST" enctype="multipart/form-data" id="taskForm">
                    @csrf
                    @method('PUT')

                    {{-- ── Info Tugas ── --}}
                    <div class="fsection">
                        <div class="fsec-label">Info Tugas</div>

                        <div style="margin-bottom:16px;">
                            <label class="flabel">
                                <i class="fas fa-tasks"></i> Nama Tugas <span class="req">*</span>
                            </label>
                            <input type="text" name="nama_tugas"
                                value="{{ old('nama_tugas', $task->nama_tugas) }}"
                                class="finput @error('nama_tugas') has-error @enderror"
                                placeholder="Nama tugas">
                            @error('nama_tugas')
                                <p class="ferror"><i class="fas fa-exclamation-circle"></i>{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="flabel"><i class="fas fa-book"></i> Mata Pelajaran</label>
                            <input type="text" name="mata_pelajaran"
                                value="{{ old('mata_pelajaran', $task->mata_pelajaran) }}"
                                class="finput"
                                placeholder="Contoh: Matematika, Fisika">
                        </div>
                    </div>

                    {{-- ── Prioritas ── --}}
                    <div class="fsection">
                        <div class="fsec-label">Prioritas</div>
                        <div class="prio-cards">
                            <label class="prio-card prio-rendah">
                                <input type="radio" name="prioritas" value="rendah"
                                    {{ old('prioritas', $task->prioritas) == 'rendah' ? 'checked' : '' }}>
                                <div class="prio-inner">
                                    <span class="prio-dot" style="background:#3b82f6;"></span>
                                    <span class="prio-name">Rendah</span>
                                </div>
                            </label>
                            <label class="prio-card prio-sedang">
                                <input type="radio" name="prioritas" value="sedang"
                                    {{ old('prioritas', $task->prioritas) == 'sedang' ? 'checked' : '' }}>
                                <div class="prio-inner">
                                    <span class="prio-dot" style="background:#f59e0b;"></span>
                                    <span class="prio-name">Sedang</span>
                                </div>
                            </label>
                            <label class="prio-card prio-tinggi">
                                <input type="radio" name="prioritas" value="tinggi"
                                    {{ old('prioritas', $task->prioritas) == 'tinggi' ? 'checked' : '' }}>
                                <div class="prio-inner">
                                    <span class="prio-dot" style="background:#ef4444;"></span>
                                    <span class="prio-name">Tinggi</span>
                                </div>
                            </label>
                        </div>
                    </div>

                    {{-- ── Status ── --}}
                    <div class="fsection">
                        <div class="fsec-label">Status Tugas</div>
                        <div class="status-cards">
                            <label class="status-card st-pending">
                                <input type="radio" name="status" value="pending"
                                    {{ old('status', $task->status) == 'pending' ? 'checked' : '' }}>
                                <div class="status-inner">
                                    <div class="status-icon"><i class="fas fa-hourglass-half"></i></div>
                                    <div>
                                        <div class="status-text">Pending</div>
                                        <div class="status-sub">Belum selesai</div>
                                    </div>
                                </div>
                            </label>
                            <label class="status-card st-selesai">
                                <input type="radio" name="status" value="selesai"
                                    {{ old('status', $task->status) == 'selesai' ? 'checked' : '' }}>
                                <div class="status-inner">
                                    <div class="status-icon"><i class="fas fa-check-circle"></i></div>
                                    <div>
                                        <div class="status-text">Selesai</div>
                                        <div class="status-sub">Sudah dikerjakan</div>
                                    </div>
                                </div>
                            </label>
                        </div>
                    </div>

                    {{-- ── Kategori & Deadline ── --}}
                    <div class="fsection">
                        <div class="fsec-label">Detail & Waktu</div>
                        <div class="frow-2">
                            <div>
                                <label class="flabel"><i class="fas fa-tag"></i> Kategori</label>
                                <select name="kategori" class="fselect">
                                    <option value="">— Pilih Kategori —</option>
                                    <option value="tugas-individu" {{ old('kategori',$task->kategori)=='tugas-individu'?'selected':'' }}>👤 Tugas Individu</option>
                                    <option value="tugas-kelompok" {{ old('kategori',$task->kategori)=='tugas-kelompok'?'selected':'' }}>👥 Tugas Kelompok</option>
                                    <option value="uts"             {{ old('kategori',$task->kategori)=='uts'?'selected':'' }}>📝 UTS</option>
                                    <option value="uas"             {{ old('kategori',$task->kategori)=='uas'?'selected':'' }}>📚 UAS</option>
                                    <option value="praktikum"       {{ old('kategori',$task->kategori)=='praktikum'?'selected':'' }}>🔬 Praktikum</option>
                                    <option value="lainnya"         {{ old('kategori',$task->kategori)=='lainnya'?'selected':'' }}>📌 Lainnya</option>
                                </select>
                            </div>
                            <div>
                                <label class="flabel"><i class="far fa-calendar-alt"></i> Deadline <span class="req">*</span></label>
                                <input type="date" name="deadline"
                                    value="{{ old('deadline', $task->deadline->format('Y-m-d')) }}"
                                    class="finput @error('deadline') has-error @enderror">
                                @error('deadline')
                                    <p class="ferror"><i class="fas fa-exclamation-circle"></i>{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- ── Deskripsi ── --}}
                    <div class="fsection">
                        <div class="fsec-label">Deskripsi</div>
                        <label class="flabel"><i class="fas fa-align-left"></i> Catatan / Detail Tugas</label>
                        <textarea name="deskripsi" rows="4" class="ftextarea"
                            placeholder="Jelaskan detail tugas...">{{ old('deskripsi', $task->deskripsi) }}</textarea>
                    </div>

                    {{-- ── Lampiran ── --}}
                    <div class="fsection">
                        <div class="fsec-label">Lampiran</div>
                        <label class="flabel">
                            <i class="fas fa-paperclip"></i> File Lampiran
                            <span style="color:rgba(255,255,255,.22);font-weight:400;">(opsional)</span>
                        </label>

                        @if($task->lampiran)
                            <div class="attach-existing">
                                <div class="attach-existing-icon"><i class="fas fa-file"></i></div>
                                <div style="flex:1;min-width:0;">
                                    <div class="attach-existing-name">{{ basename($task->lampiran) }}</div>
                                    <a href="{{ route('tasks.download', $task) }}" class="attach-dl-link">
                                        <i class="fas fa-download" style="font-size:.65rem;"></i> Download file saat ini
                                    </a>
                                </div>
                            </div>
                        @endif

                        <div class="fupload" id="uploadZone" onclick="document.getElementById('lampiran').click()">
                            <input type="file" name="lampiran" id="lampiran" class="hidden" onchange="handleFile(this)">
                            <div class="fupload-icon" id="uploadIcon">
                                <i class="fas fa-cloud-upload-alt"></i>
                            </div>
                            <button type="button" class="fupload-btn">
                                <i class="fas fa-folder-open" style="font-size:.7rem;"></i>
                                {{ $task->lampiran ? 'Ganti File' : 'Pilih File' }}
                            </button>
                            <p class="fupload-hint">PDF, DOC, XLS, PPT, JPG, PNG · Maks 2MB</p>
                            <p class="fupload-filename" id="fileName" style="display:none;"></p>
                        </div>

                        @error('lampiran')
                            <p class="ferror" style="margin-top:6px;"><i class="fas fa-exclamation-circle"></i>{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- ── Actions ── --}}
                    <div class="form-actions">
                        <button type="submit" class="btn-update">
                            <i class="fas fa-save" style="font-size:.83rem;"></i>
                            Update Tugas
                        </button>
                        <a href="{{ route('tasks.index') }}" class="btn-cancel">
                            <i class="fas fa-times" style="font-size:.8rem;"></i>
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>

        {{-- ══ SIDEBAR ══ --}}
        <div class="fu d3">

            {{-- Current task info --}}
            <div class="task-info-card" style="margin-bottom:16px;">
                <div class="tic-head">
                    <div class="tic-head-icon"><i class="fas fa-clipboard-list"></i></div>
                    <div class="tic-head-title">Info Tugas Saat Ini</div>
                </div>
                <div class="tic-body">
                    <div class="tic-row">
                        <span class="tic-key">Tugas</span>
                        <span class="tic-val" style="max-width:160px;word-break:break-word;text-align:right;">{{ $task->nama_tugas }}</span>
                    </div>
                    <div class="tic-row">
                        <span class="tic-key">Status</span>
                        <span class="sbadge-sm {{ $task->status == 'pending' ? 'sbs-pending' : 'sbs-selesai' }}">
                            @if($task->status == 'pending')
                                <i class="fas fa-circle" style="font-size:.38rem;"></i>
                            @else
                                <i class="fas fa-check" style="font-size:.58rem;"></i>
                            @endif
                            {{ ucfirst($task->status) }}
                        </span>
                    </div>
                    <div class="tic-row">
                        <span class="tic-key">Prioritas</span>
                        <span class="sbadge-sm pbs-{{ $task->prioritas ?? 'rendah' }}">
                            {{ ucfirst($task->prioritas ?? 'rendah') }}
                        </span>
                    </div>
                    <div class="tic-row">
                        <span class="tic-key">Deadline</span>
                        <span class="tic-val">{{ $task->deadline->format('d M Y') }}</span>
                    </div>
                    @if($task->mata_pelajaran)
                    <div class="tic-row">
                        <span class="tic-key">Mapel</span>
                        <span class="tic-val">{{ $task->mata_pelajaran }}</span>
                    </div>
                    @endif
                    <div class="tic-row">
                        <span class="tic-key">Dibuat</span>
                        <span class="tic-val">{{ $task->created_at->format('d M Y') }}</span>
                    </div>
                </div>
            </div>

            {{-- Quick nav --}}
            <div class="side-card">
                <div style="padding:14px 18px;">
                    <p style="font-size:.65rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:rgba(255,255,255,.2);margin-bottom:12px;">
                        Navigasi
                    </p>
                    <a href="{{ route('tasks.index') }}" class="qlink">
                        <i class="fas fa-tasks"></i>
                        <span>Daftar Tugas</span>
                        <i class="fas fa-arrow-right arr"></i>
                    </a>
                    <a href="{{ route('tasks.create') }}" class="qlink">
                        <i class="fas fa-plus"></i>
                        <span>Tambah Tugas Baru</span>
                        <i class="fas fa-arrow-right arr"></i>
                    </a>
                    <a href="{{ route('dashboard') }}" class="qlink">
                        <i class="fas fa-th-large"></i>
                        <span>Dashboard</span>
                        <i class="fas fa-arrow-right arr"></i>
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
    // Tunggu sampai DOM benar-benar siap
    document.addEventListener('DOMContentLoaded', function() {
        console.log('DOM siap - edit page');
        
        // Cari form dengan ID
        const form = document.getElementById('taskForm');
        console.log('Form ditemukan:', form);
        
        if (form) {
            // Hapus semua event listener submit yang mungkin sudah ada
            // dengan cara membuat handler baru dan mencegah duplikasi
            form.removeEventListener('submit', handleSubmit);
            
            // Fungsi handler submit
            function handleSubmit(event) {
                console.log('Event submit tertangkap!');
                event.preventDefault();
                event.stopPropagation();
                
                // Ambil data dari form untuk ditampilkan
                const namaTugas = document.querySelector('input[name="nama_tugas"]')?.value || '';
                const mataPelajaran = document.querySelector('input[name="mata_pelajaran"]')?.value || '-';
                const prioritasSelect = document.querySelector('select[name="prioritas"]');
                const prioritas = prioritasSelect ? prioritasSelect.value : 'sedang';
                const deadlineInput = document.querySelector('input[name="deadline"]');
                const deadline = deadlineInput ? deadlineInput.value : '';
                const statusSelect = document.querySelector('select[name="status"]');
                const status = statusSelect ? statusSelect.value : 'pending';
                
                // Format prioritas untuk ditampilkan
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
                
                // Status text
                const statusText = status === 'selesai' ? '✅ Selesai' : '⏳ Pending';
                
                // Gunakan SweetAlert2 (sudah diinclude di layout)
                Swal.fire({
                    title: 'Konfirmasi Update',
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
                                    <strong style="color: #94a3b8;">🔄 Status:</strong><br>
                                    <span>${statusText}</span>
                                </p>
                                <p style="margin-bottom: 0;">
                                    <strong style="color: #94a3b8;">📅 Deadline:</strong><br>
                                    <span style="color: #fbbf24;">${deadlineFormatted}</span>
                                </p>
                            </div>
                            <p style="margin-top: 16px; font-size: 0.85rem; color: #94a3b8; text-align: center;">
                                ⚠️ Pastikan data di atas sudah benar sebelum update
                            </p>
                        </div>
                    `,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: '✅ Ya, Update Tugas',
                    cancelButtonText: '❌ Batal',
                    confirmButtonColor: '#10b981',
                    cancelButtonColor: '#6c757d',
                    background: '#1e1a2e',
                    color: '#e2e8f0'
                }).then((result) => {
                    if (result.isConfirmed) {
                        console.log('User konfirmasi, submit form');
                        form.submit();
                    } else {
                        console.log('User batal');
                    }
                });
            }
            
            // Tambahkan event listener
            form.addEventListener('submit', handleSubmit);
            console.log('Event listener added');
        } else {
            console.error('Form dengan ID taskForm TIDAK DITEMUKAN!');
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