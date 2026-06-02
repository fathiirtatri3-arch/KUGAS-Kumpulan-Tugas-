@extends('layouts.app')

@section('title', 'Tugas Saya')

@section('content')

<style>
    .kugas-page * { box-sizing: border-box; }

    /* ══════════════════════════════════
       STATS GRID
    ══════════════════════════════════ */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        margin-bottom: 24px;
    }
    @media (max-width: 900px) { .stats-grid { grid-template-columns: repeat(2, 1fr); } }

    .scard {
        border-radius: 20px; padding: 18px 20px 16px;
        position: relative; overflow: hidden;
        transition: transform .3s, box-shadow .3s; cursor: default;
    }
    .scard:hover { transform: translateY(-3px); box-shadow: 0 18px 40px rgba(0,0,0,.35); }
    .scard-violet  { background: linear-gradient(135deg, rgba(124,58,237,.22), rgba(124,58,237,.07)); border: 1px solid rgba(124,58,237,.28); }
    .scard-amber   { background: linear-gradient(135deg, rgba(245,158,11,.2),  rgba(245,158,11,.06)); border: 1px solid rgba(245,158,11,.26); }
    .scard-emerald { background: linear-gradient(135deg, rgba(16,185,129,.2),  rgba(16,185,129,.06)); border: 1px solid rgba(16,185,129,.26); }
    .scard-rose    { background: linear-gradient(135deg, rgba(239,68,68,.2),   rgba(239,68,68,.06));  border: 1px solid rgba(239,68,68,.26); }
    .scard-icon { width:38px;height:38px;border-radius:11px;display:flex;align-items:center;justify-content:center;font-size:.95rem;margin-bottom:12px; }
    .scard-violet  .scard-icon { background:rgba(124,58,237,.25); color:#c4b5fd; }
    .scard-amber   .scard-icon { background:rgba(245,158,11,.22); color:#fcd34d; }
    .scard-emerald .scard-icon { background:rgba(16,185,129,.22); color:#6ee7b7; }
    .scard-rose    .scard-icon { background:rgba(239,68,68,.22);  color:#fca5a5; }
    .scard-num { font-family:'Outfit',sans-serif;font-size:2.1rem;font-weight:800;color:#fff;display:block;line-height:1;margin-bottom:3px; }
    .scard-lbl { font-size:.76rem;font-weight:500;color:rgba(255,255,255,.42);display:block; }
    .prog-track { width:100%;height:4px;background:rgba(255,255,255,.1);border-radius:99px;margin-top:12px;overflow:hidden; }
    .prog-fill  { height:100%;border-radius:99px;background:linear-gradient(90deg,#7c3aed,#db2777); }
    .prog-pct   { font-size:.69rem;color:rgba(255,255,255,.28);margin-top:4px;display:block; }

    /* ══════════════════════════════════
       FILTER PANEL
    ══════════════════════════════════ */
    .filter-panel {
        background: rgba(255,255,255,.04); border:1px solid rgba(255,255,255,.07);
        border-radius:18px; padding:16px 20px; margin-bottom:24px;
        display:flex; flex-wrap:wrap; align-items:flex-start; gap:18px;
    }
    .fg-label { font-size:.64rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:rgba(255,255,255,.22);margin-bottom:8px; }
    .fpills { display:flex;flex-wrap:wrap;gap:6px; }
    .fpill {
        display:inline-flex;align-items:center;gap:5px;padding:6px 13px;border-radius:9px;
        font-size:.79rem;font-weight:600;text-decoration:none;transition:all .2s;
        border:1px solid rgba(255,255,255,.08);background:rgba(255,255,255,.06);
        color:rgba(255,255,255,.4);white-space:nowrap;
    }
    .fpill:hover { background:rgba(255,255,255,.11);color:rgba(255,255,255,.75); }
    .fpill.fa  { background:rgba(139,92,246,.2);  color:#c4b5fd;border-color:rgba(139,92,246,.3); }
    .fpill.fp  { background:rgba(245,158,11,.16); color:#fcd34d;border-color:rgba(245,158,11,.3); }
    .fpill.fs  { background:rgba(16,185,129,.15); color:#6ee7b7;border-color:rgba(16,185,129,.3); }
    .fpill.ft  { background:rgba(239,68,68,.15);  color:#fca5a5;border-color:rgba(239,68,68,.3); }
    .fpill.fsed{ background:rgba(245,158,11,.15); color:#fcd34d;border-color:rgba(245,158,11,.3); }
    .fpill.fr  { background:rgba(59,130,246,.15); color:#93c5fd;border-color:rgba(59,130,246,.3); }
    .vdiv { width:1px;align-self:stretch;background:rgba(255,255,255,.07);margin:2px 0; }

    /* ══════════════════════════════════
       TASK GRID
    ══════════════════════════════════ */
    .tasks-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }
    @media (max-width: 1100px) { .tasks-grid { grid-template-columns: repeat(2,1fr); } }
    @media (max-width: 600px)  { .tasks-grid { grid-template-columns: 1fr; } }

    /* ══════════════════════════════════
       TASK CARD — REDESIGN TOTAL
    ══════════════════════════════════ */
    .tcard {
        position: relative;
        background: rgba(18, 12, 40, 0.7);
        border-radius: 22px;
        overflow: hidden;
        display: flex; flex-direction: column;
        transition: transform .35s cubic-bezier(.22,1,.36,1),
                    box-shadow .35s ease,
                    border-color .3s ease;
        border: 1px solid rgba(255,255,255,.08);
        backdrop-filter: blur(12px);
    }

    /* Glow aura per prioritas saat hover */
    .tcard:hover { transform: translateY(-6px) scale(1.01); }
    .tcard.p-tinggi:hover { box-shadow: 0 24px 60px rgba(239,68,68,.2),  0 0 0 1px rgba(239,68,68,.2); border-color: rgba(239,68,68,.25); }
    .tcard.p-sedang:hover { box-shadow: 0 24px 60px rgba(245,158,11,.18), 0 0 0 1px rgba(245,158,11,.2); border-color: rgba(245,158,11,.25); }
    .tcard.p-rendah:hover { box-shadow: 0 24px 60px rgba(59,130,246,.18), 0 0 0 1px rgba(59,130,246,.2); border-color: rgba(59,130,246,.25); }

    /* Done state */
    .tcard.done { opacity: .55; filter: grayscale(30%); }
    .tcard.done:hover { opacity: .82; filter: grayscale(0%); }

    /* ── Shimmer light sweep on hover ── */
    .tcard::before {
        content: '';
        position: absolute; inset: 0;
        background: linear-gradient(105deg, transparent 40%, rgba(255,255,255,.04) 50%, transparent 60%);
        background-size: 200% 100%;
        background-position: -100% 0;
        transition: background-position .6s ease;
        pointer-events: none; z-index: 1;
        border-radius: 22px;
    }
    .tcard:hover::before { background-position: 200% 0; }

    /* ── Big gradient side accent ── */
    .tcard-accent {
        position: absolute; left: 0; top: 0; bottom: 0;
        width: 3px; border-radius: 22px 0 0 22px;
    }
    .tcard.p-tinggi .tcard-accent { background: linear-gradient(180deg, #ef4444, #fca5a5, #ef4444); box-shadow: 0 0 12px rgba(239,68,68,.5); }
    .tcard.p-sedang .tcard-accent { background: linear-gradient(180deg, #f59e0b, #fcd34d, #f59e0b); box-shadow: 0 0 12px rgba(245,158,11,.4); }
    .tcard.p-rendah .tcard-accent { background: linear-gradient(180deg, #3b82f6, #93c5fd, #3b82f6); box-shadow: 0 0 12px rgba(59,130,246,.4); }

    /* ── Corner glow top-right ── */
    .tcard-glow {
        position: absolute; top: -30px; right: -30px;
        width: 100px; height: 100px;
        border-radius: 50%; pointer-events: none; z-index: 0;
        filter: blur(35px); opacity: .25;
    }
    .tcard.p-tinggi .tcard-glow { background: #ef4444; }
    .tcard.p-sedang .tcard-glow { background: #f59e0b; }
    .tcard.p-rendah .tcard-glow { background: #3b82f6; }

    /* ── Card header ── */
    .tcard-head {
        position: relative; z-index: 2;
        padding: 16px 16px 0 18px;
        display: flex; align-items: center; justify-content: space-between; gap: 8px;
    }

    .pbadge {
        display: inline-flex; align-items: center; gap: 5px;
        padding: 4px 10px; border-radius: 8px;
        font-size: .67rem; font-weight: 800;
        letter-spacing: .06em; text-transform: uppercase;
    }
    .tcard.p-tinggi .pbadge { background: rgba(239,68,68,.18); color: #fca5a5; border: 1px solid rgba(239,68,68,.28); }
    .tcard.p-sedang .pbadge { background: rgba(245,158,11,.18); color: #fcd34d; border: 1px solid rgba(245,158,11,.28); }
    .tcard.p-rendah .pbadge { background: rgba(59,130,246,.18); color: #93c5fd; border: 1px solid rgba(59,130,246,.28); }

    .sbadge {
        display: inline-flex; align-items: center; gap: 5px;
        padding: 4px 10px; border-radius: 8px;
        font-size: .72rem; font-weight: 700;
    }
    .sb-pending {
        background: rgba(245,158,11,.1); color: #fcd34d;
        border: 1px solid rgba(245,158,11,.22);
    }
    .sb-selesai {
        background: rgba(16,185,129,.1); color: #6ee7b7;
        border: 1px solid rgba(16,185,129,.22);
    }
    /* Pulse dot untuk pending */
    .pulse-dot {
        width: 6px; height: 6px; border-radius: 50%;
        background: #fcd34d;
        box-shadow: 0 0 0 0 rgba(245,158,11,.5);
        animation: pulseDot 1.8s ease infinite;
        flex-shrink: 0;
    }
    @keyframes pulseDot {
        0%  { box-shadow: 0 0 0 0 rgba(245,158,11,.5); }
        70% { box-shadow: 0 0 0 5px rgba(245,158,11,0); }
        100%{ box-shadow: 0 0 0 0 rgba(245,158,11,0); }
    }

    /* ── Card body ── */
    .tcard-body {
        position: relative; z-index: 2;
        padding: 12px 16px 14px 18px;
        flex: 1; display: flex; flex-direction: column; gap: 8px;
    }

    .tcard-title {
        font-family: 'Outfit', sans-serif;
        font-size: 1.05rem; font-weight: 800;
        color: #ffffff; line-height: 1.3;
    }
    .tcard-title.struck {
        text-decoration: line-through;
        color: rgba(255,255,255,.35);
    }

    /* Meta pills row */
    .meta-row { display: flex; flex-wrap: wrap; gap: 5px; }
    .mpill {
        display: inline-flex; align-items: center; gap: 4px;
        padding: 3px 9px; border-radius: 7px;
        font-size: .69rem; font-weight: 600;
        transition: all .2s;
    }
    .mp-mapel { background: rgba(139,92,246,.15); color: #c4b5fd; border: 1px solid rgba(139,92,246,.2); }
    .mp-mapel:hover { background: rgba(139,92,246,.25); }
    .mp-kateg { background: rgba(219,39,119,.12); color: #f9a8d4; border: 1px solid rgba(219,39,119,.18); }
    .mp-kateg:hover { background: rgba(219,39,119,.22); }

    .tcard-desc {
        font-size: .8rem; color: rgba(255,255,255,.38);
        line-height: 1.6; margin: 0;
        display: -webkit-box; -webkit-line-clamp: 2;
        -webkit-box-orient: vertical; overflow: hidden;
    }

    /* Lampiran */
    .lamp-link {
        display: inline-flex; align-items: center; gap: 5px;
        font-size: .74rem; color: rgba(167,139,250,.8);
        text-decoration: none; transition: all .2s;
        padding: 4px 0;
    }
    .lamp-link:hover { color: #c4b5fd; gap: 7px; }

    /* Deadline row */
    .dl-row {
        display: flex; align-items: center; flex-wrap: wrap; gap: 6px;
        font-size: .78rem; color: rgba(255,255,255,.35);
        margin-top: auto; padding-top: 6px;
    }
    .dl-row.overdue { color: #f87171; }
    .tag { font-size: .65rem; font-weight: 800; padding: 2px 8px; border-radius: 6px; }
    .tag-ov   { background: rgba(239,68,68,.2);  color: #f87171; border: 1px solid rgba(239,68,68,.3); animation: tagPulse 2s ease infinite; }
    .tag-soon { background: rgba(245,158,11,.15); color: #fcd34d; border: 1px solid rgba(245,158,11,.25); }
    .tag-now  { background: rgba(239,68,68,.2);   color: #fca5a5; border: 1px solid rgba(239,68,68,.3); }
    @keyframes tagPulse {
        0%,100% { opacity:1; }
        50%      { opacity:.6; }
    }

    /* ── Divider sebelum footer ── */
    .tcard-divider {
        position: relative; z-index: 2;
        height: 1px;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,.07), transparent);
        margin: 0 16px;
    }

    /* ── Card footer actions ── */
    .tcard-foot {
        position: relative; z-index: 2;
        padding: 10px 14px 14px;
        display: flex; align-items: center; gap: 8px;
    }

    .btn-tog {
        flex: 1; display: flex; align-items: center; justify-content: center; gap: 6px;
        padding: 9px 10px; border-radius: 11px;
        font-size: .79rem; font-weight: 700;
        border: none; cursor: pointer; transition: all .25s;
        font-family: 'DM Sans', sans-serif;
        position: relative; overflow: hidden;
    }
    .btn-tog::after {
        content: ''; position: absolute; inset: 0;
        background: rgba(255,255,255,.08); opacity: 0;
        transition: opacity .2s;
    }
    .btn-tog:hover::after { opacity: 1; }
    .bt-sel  {
        background: linear-gradient(135deg, rgba(16,185,129,.18), rgba(16,185,129,.08));
        color: #6ee7b7; border: 1px solid rgba(16,185,129,.28);
    }
    .bt-sel:hover  { box-shadow: 0 0 18px rgba(16,185,129,.25); }
    .bt-pend {
        background: linear-gradient(135deg, rgba(245,158,11,.15), rgba(245,158,11,.07));
        color: #fcd34d; border: 1px solid rgba(245,158,11,.25);
    }
    .bt-pend:hover { box-shadow: 0 0 18px rgba(245,158,11,.2); }

    .ia {
        width: 36px; height: 36px; border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        font-size: .78rem; cursor: pointer; border: none;
        transition: all .22s; text-decoration: none; flex-shrink: 0;
    }
    .ia-edit { background: rgba(59,130,246,.12);  color: #93c5fd; border: 1px solid rgba(59,130,246,.2); }
    .ia-edit:hover { background: rgba(59,130,246,.26); color: #bfdbfe; transform: scale(1.08); }
    .ia-del  { background: rgba(239,68,68,.1);    color: #fca5a5; border: 1px solid rgba(239,68,68,.18); }
    .ia-del:hover  { background: rgba(239,68,68,.24); color: #f87171; transform: scale(1.08); }

    /* ══════════════════════════════════
       PAGE HEADER & ADD BUTTON
    ══════════════════════════════════ */
    .pg-title { font-family:'Outfit',sans-serif;font-size:1.55rem;font-weight:800;color:white;line-height:1.2; }
    .pg-sub   { font-size:.84rem;color:rgba(255,255,255,.35);margin-top:3px; }
    .btn-newtask {
        display:inline-flex;align-items:center;gap:8px;padding:10px 20px;border-radius:13px;
        font-size:.875rem;font-weight:700;color:#fff;text-decoration:none;
        background:linear-gradient(135deg,#7c3aed,#db2777);box-shadow:0 0 22px rgba(124,58,237,.4);
        transition:all .25s;border:none;cursor:pointer;font-family:'DM Sans',sans-serif;white-space:nowrap;
    }
    .btn-newtask:hover { transform:translateY(-2px);box-shadow:0 0 34px rgba(124,58,237,.55); }

    /* Empty */
    .empty-wrap {
        background:rgba(255,255,255,.03);border:1px dashed rgba(255,255,255,.1);
        border-radius:22px;padding:60px 32px;text-align:center;grid-column:1/-1;
    }
    .empty-icon {
        width:70px;height:70px;border-radius:20px;
        background:rgba(139,92,246,.1);border:1px solid rgba(139,92,246,.18);
        display:flex;align-items:center;justify-content:center;
        margin:0 auto 18px;font-size:1.75rem;color:rgba(139,92,246,.5);
    }
    .empty-title { font-family:'Outfit',sans-serif;font-size:1.05rem;font-weight:700;color:#fff;margin-bottom:5px; }
    .empty-sub   { font-size:.83rem;color:rgba(255,255,255,.3);margin-bottom:20px;max-width:250px;margin-left:auto;margin-right:auto; }

    /* Animations */
    @keyframes fu { from{opacity:0;transform:translateY(14px)} to{opacity:1;transform:translateY(0)} }
    .fu { animation:fu .5s ease forwards; }
    .d1 { animation-delay:.05s;opacity:0; }
    .d2 { animation-delay:.13s;opacity:0; }
    .d3 { animation-delay:.22s;opacity:0; }
    .d4 { animation-delay:.32s;opacity:0; }

    /* Stagger cards */
    @keyframes cardIn {
        from { opacity:0; transform:translateY(20px) scale(.97); }
        to   { opacity:1; transform:translateY(0) scale(1); }
    }
    .tcard { animation: cardIn .45s cubic-bezier(.22,1,.36,1) both; }
    .tcard:nth-child(1) { animation-delay:.05s; }
    .tcard:nth-child(2) { animation-delay:.12s; }
    .tcard:nth-child(3) { animation-delay:.19s; }
    .tcard:nth-child(4) { animation-delay:.26s; }
    .tcard:nth-child(5) { animation-delay:.33s; }
    .tcard:nth-child(6) { animation-delay:.40s; }
</style>

<div class="kugas-page">

{{-- PAGE HEADER --}}
<div class="fu d1" style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:16px;margin-bottom:24px;">
    <div>
        <h1 class="pg-title">Halo, {{ Auth::user()->name }}! 👋</h1>
        <p class="pg-sub">Pantau dan kelola semua tugasmu dari sini</p>
    </div>
    <a href="{{ route('tasks.create') }}" class="btn-newtask">
        <i class="fas fa-plus" style="font-size:.8rem;"></i>
        Tambah Tugas
    </a>
</div>

{{-- STATS --}}
@php
    $total   = $tasks->count();
    $pending = $tasks->where('status','pending')->count();
    $selesai = $tasks->where('status','selesai')->count();
    $overdue = $tasks->where('status','pending')
                     ->filter(fn($t) => \Carbon\Carbon::parse($t->deadline)->isPast())
                     ->count();
    $pct = $total > 0 ? round(($selesai/$total)*100) : 0;
@endphp

<div class="fu d2 stats-grid">
    <div class="scard scard-violet">
        <div class="scard-icon"><i class="fas fa-layer-group"></i></div>
        <span class="scard-num">{{ $total }}</span>
        <span class="scard-lbl">Total Tugas</span>
        <div class="prog-track"><div class="prog-fill" style="--w:{{ $pct }};width:calc(var(--w) * 1%)"></div></div>
        <span class="prog-pct">{{ $pct }}% selesai</span>
    </div>
    <div class="scard scard-amber">
        <div class="scard-icon"><i class="fas fa-hourglass-half"></i></div>
        <span class="scard-num">{{ $pending }}</span>
        <span class="scard-lbl">Pending</span>
    </div>
    <div class="scard scard-emerald">
        <div class="scard-icon"><i class="fas fa-check-circle"></i></div>
        <span class="scard-num">{{ $selesai }}</span>
        <span class="scard-lbl">Selesai</span>
    </div>
    <div class="scard scard-rose">
        <div class="scard-icon"><i class="fas fa-exclamation-triangle"></i></div>
        <span class="scard-num">{{ $overdue }}</span>
        <span class="scard-lbl">Terlewat</span>
    </div>
</div>

{{-- FILTER PANEL --}}
<div class="fu d3 filter-panel">
    <div>
        <p class="fg-label">Status</p>
        <div class="fpills">
            <a href="{{ route('tasks.index', array_merge(request()->query(), ['filter'=>null,'prioritas'=>request('prioritas')])) }}"
               class="fpill {{ !request('filter') ? 'fa' : '' }}">
                <i class="fas fa-border-all" style="font-size:.7rem;"></i> Semua
            </a>
            <a href="{{ route('tasks.index', array_merge(request()->query(), ['filter'=>'pending','prioritas'=>request('prioritas')])) }}"
               class="fpill {{ request('filter')=='pending' ? 'fp' : '' }}">
                <i class="fas fa-hourglass-half" style="font-size:.7rem;"></i> Pending
            </a>
            <a href="{{ route('tasks.index', array_merge(request()->query(), ['filter'=>'selesai','prioritas'=>request('prioritas')])) }}"
               class="fpill {{ request('filter')=='selesai' ? 'fs' : '' }}">
                <i class="fas fa-check-circle" style="font-size:.7rem;"></i> Selesai
            </a>
        </div>
    </div>
    <div class="vdiv hidden sm:block"></div>
    <div>
        <p class="fg-label">Prioritas</p>
        <div class="fpills">
            <a href="{{ route('tasks.index', array_merge(request()->query(), ['prioritas'=>null,'filter'=>request('filter')])) }}"
               class="fpill {{ !request('prioritas') ? 'fa' : '' }}">
                <i class="fas fa-border-all" style="font-size:.7rem;"></i> Semua
            </a>
            <a href="{{ route('tasks.index', array_merge(request()->query(), ['prioritas'=>'tinggi','filter'=>request('filter')])) }}"
               class="fpill {{ request('prioritas')=='tinggi' ? 'ft' : '' }}">
                <span style="width:7px;height:7px;border-radius:50%;background:#ef4444;display:inline-block;"></span> Tinggi
            </a>
            <a href="{{ route('tasks.index', array_merge(request()->query(), ['prioritas'=>'sedang','filter'=>request('filter')])) }}"
               class="fpill {{ request('prioritas')=='sedang' ? 'fsed' : '' }}">
                <span style="width:7px;height:7px;border-radius:50%;background:#f59e0b;display:inline-block;"></span> Sedang
            </a>
            <a href="{{ route('tasks.index', array_merge(request()->query(), ['prioritas'=>'rendah','filter'=>request('filter')])) }}"
               class="fpill {{ request('prioritas')=='rendah' ? 'fr' : '' }}">
                <span style="width:7px;height:7px;border-radius:50%;background:#3b82f6;display:inline-block;"></span> Rendah
            </a>
        </div>
    </div>
</div>

{{-- TASK CARDS --}}
<div class="fu d4 tasks-grid">
@forelse($tasks as $task)
    @php
        $prioritas = $task->prioritas ?? 'rendah';
        $deadline  = \Carbon\Carbon::parse($task->deadline)->startOfDay();
        $now       = \Carbon\Carbon::now()->startOfDay();
        $isOverdue = $task->status == 'pending' && $deadline->lt($now);
        $daysLeft  = ($task->status == 'pending') ? (int) $now->diffInDays($deadline, false) : null;
    @endphp

    <div class="tcard p-{{ $prioritas }} {{ $task->status=='selesai' ? 'done' : '' }}">

        {{-- Side accent line --}}
        <div class="tcard-accent"></div>

        {{-- Corner glow --}}
        <div class="tcard-glow"></div>

        {{-- HEAD --}}
        <div class="tcard-head">
            <span class="pbadge">
                <i class="fas fa-flag" style="font-size:.5rem;"></i>
                {{ ucfirst($prioritas) }}
            </span>
            <span class="sbadge sb-{{ $task->status }}">
                @if($task->status=='pending')
                    <span class="pulse-dot"></span>
                @else
                    <i class="fas fa-check" style="font-size:.58rem;color:#6ee7b7;"></i>
                @endif
                {{ ucfirst($task->status) }}
            </span>
        </div>

        {{-- BODY --}}
        <div class="tcard-body">

            <h3 class="tcard-title {{ $task->status=='selesai' ? 'struck' : '' }}">
                {{ $task->nama_tugas }}
            </h3>

            {{-- Meta pills --}}
            @if($task->mata_pelajaran || $task->kategori)
                <div class="meta-row">
                    @if($task->mata_pelajaran)
                        <span class="mpill mp-mapel">
                            <i class="fas fa-book" style="font-size:.55rem;"></i>
                            {{ $task->mata_pelajaran }}
                        </span>
                    @endif
                    @if($task->kategori)
                        <span class="mpill mp-kateg">
                            <i class="fas fa-tag" style="font-size:.55rem;"></i>
                            {{ str_replace('-',' ',ucfirst($task->kategori)) }}
                        </span>
                    @endif
                </div>
            @endif

            {{-- Description --}}
            @if($task->deskripsi)
                <p class="tcard-desc">{{ $task->deskripsi }}</p>
            @endif

            {{-- Lampiran --}}
            @if($task->lampiran)
                <a href="{{ route('tasks.download', $task) }}" class="lamp-link">
                    <i class="fas fa-paperclip" style="font-size:.68rem;"></i>
                    Download Lampiran
                </a>
            @endif

            {{-- Deadline --}}
            <div class="dl-row {{ $isOverdue ? 'overdue' : '' }}">
                <i class="far fa-calendar-alt" style="font-size:.75rem;{{ $isOverdue ? 'color:#f87171;' : 'color:rgba(139,92,246,.5);' }}"></i>
                <span>{{ \Carbon\Carbon::parse($task->deadline)->format('d M Y') }}</span>
                @if($isOverdue)
                    <span class="tag tag-ov">⚠ Terlewat</span>
                @elseif($daysLeft !== null)
                    @if($daysLeft == 0)
                        <span class="tag tag-now">Hari ini!</span>
                    @elseif($daysLeft > 0 && $daysLeft <= 3)
                        <span class="tag tag-soon">{{ $daysLeft }} hari lagi</span>
                    @endif
                @endif
            </div>
        </div>

        {{-- Divider --}}
        <div class="tcard-divider"></div>

        {{-- FOOTER --}}
        <div class="tcard-foot">
            <form action="{{ route('tasks.toggle-status', $task) }}" method="POST" style="flex:1;">
                @csrf @method('PATCH')
                <button type="submit"
                    class="btn-tog w-full {{ $task->status=='pending' ? 'bt-sel' : 'bt-pend' }}">
                    @if($task->status=='pending')
                        <i class="fas fa-check" style="font-size:.68rem;"></i> Tandai Selesai
                    @else
                        <i class="fas fa-undo" style="font-size:.68rem;"></i> Tandai Pending
                    @endif
                </button>
            </form>

            <a href="{{ route('tasks.edit', $task) }}" class="ia ia-edit" title="Edit tugas">
                <i class="fas fa-pen"></i>
            </a>

            <form action="{{ route('tasks.destroy', $task) }}" method="POST"
                  onsubmit="return confirm('Yakin ingin menghapus tugas \'{{ addslashes($task->nama_tugas) }}\'?')">
                @csrf @method('DELETE')
                <button type="submit" class="ia ia-del" title="Hapus tugas">
                    <i class="fas fa-trash"></i>
                </button>
            </form>
        </div>
    </div>

@empty
    <div class="empty-wrap">
        <div class="empty-icon"><i class="fas fa-clipboard-list"></i></div>
        <p class="empty-title">
            {{ request('filter')||request('prioritas') ? 'Tidak ada tugas ditemukan' : 'Belum Ada Tugas' }}
        </p>
        <p class="empty-sub">
            {{ request('filter')||request('prioritas')
                ? 'Coba ubah filter atau reset untuk melihat semua tugas'
                : 'Yuk tambah tugas pertama kamu, '.Auth::user()->name.'!' }}
        </p>
        @if(!request('filter') && !request('prioritas'))
            <a href="{{ route('tasks.create') }}" class="btn-newtask">
                <i class="fas fa-plus" style="font-size:.8rem;"></i> Tambah Sekarang
            </a>
        @else
            <a href="{{ route('tasks.index') }}" class="fpill" style="display:inline-flex;">
                <i class="fas fa-times" style="font-size:.7rem;"></i> Reset Filter
            </a>
        @endif
    </div>
@endforelse
</div>

</div>
@endsection