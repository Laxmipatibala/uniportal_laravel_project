<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight" style="color: #e2e8f0; letter-spacing: -0.02em; display:none;">
            {{ __('My Dashboard') }}
        </h2>
    </x-slot>
    <style>
        /* Remove the header bar background entirely */
        header { display: none !important; }
    </style>

    <style>
        /* ===================== DARK MODE TOGGLE ===================== */
        .theme-toggle {
            position: fixed; top: 1.2rem; right: 1.2rem; z-index: 9999;
            width: 46px; height: 46px; border-radius: 50%;
            border: 1.5px solid rgba(255,255,255,0.15);
            background: rgba(255,255,255,0.07);
            backdrop-filter: blur(12px);
            cursor: pointer; display: flex; align-items: center; justify-content: center;
            font-size: 1.25rem;
            transition: background .25s, border-color .25s, transform .2s, box-shadow .2s;
            box-shadow: 0 4px 16px rgba(0,0,0,0.3);
        }
        .theme-toggle:hover { transform: scale(1.12) rotate(15deg); box-shadow: 0 6px 24px rgba(56,189,248,0.25); border-color: rgba(56,189,248,0.4); }

        /* ===================== CSS VARIABLES ===================== */
        :root {
            --bg-base: #0d1117;
            --bg-grad-a: rgba(56,189,248,0.07);
            --bg-grad-b: rgba(99,102,241,0.07);
            --glass-bg: rgba(255,255,255,0.04);
            --glass-border: rgba(255,255,255,0.08);
            --glass-hover-border: rgba(56,189,248,0.22);
            --text-primary: #f1f5f9;
            --text-secondary: #e2e8f0;
            --text-muted: #64748b;
            --text-dim: #475569;
            --text-body: #cbd5e1;
            --table-cell: #cbd5e1;
            --stat-value: #e2e8f0;
            --input-bg: rgba(255,255,255,0.05);
            --input-border: rgba(255,255,255,0.1);
            --input-color: #e2e8f0;
            --placeholder: #475569;
            --msg-bg: rgba(255,255,255,0.04);
            --msg-border: rgba(148,163,184,0.16);
            --msg-input-bg: #0f172a;
            --bubble-in-bg: rgba(51,65,85,0.12);
            --bubble-in-color: #f8fafc;
            --bubble-out-bg: rgba(56,189,248,0.16);
            --bubble-out-color: #0f172a;
            --aib-bg: rgba(255,255,255,0.03);
            --aib-border: rgba(255,255,255,0.07);
            --event-bg: rgba(255,255,255,0.03);
            --event-border: rgba(255,255,255,0.07);
            --sec-title: #475569;
            --panel-sub: #64748b;
            --th-color: #475569;
            --td-border: rgba(255,255,255,0.04);
            --th-border: rgba(255,255,255,0.07);
        }

        body.light-mode {
            --bg-base: #f0f4f8;
            --bg-grad-a: rgba(56,189,248,0.10);
            --bg-grad-b: rgba(99,102,241,0.08);
            --glass-bg: rgba(255,255,255,0.72);
            --glass-border: rgba(0,0,0,0.08);
            --glass-hover-border: rgba(14,165,233,0.35);
            --text-primary: #0f172a;
            --text-secondary: #1e293b;
            --text-muted: #475569;
            --text-dim: #64748b;
            --text-body: #334155;
            --table-cell: #334155;
            --stat-value: #0f172a;
            --input-bg: rgba(255,255,255,0.8);
            --input-border: rgba(0,0,0,0.14);
            --input-color: #0f172a;
            --placeholder: #94a3b8;
            --msg-bg: rgba(255,255,255,0.8);
            --msg-border: rgba(0,0,0,0.1);
            --msg-input-bg: #fff;
            --bubble-in-bg: rgba(226,232,240,0.8);
            --bubble-in-color: #0f172a;
            --bubble-out-bg: rgba(14,165,233,0.15);
            --bubble-out-color: #0c1a2e;
            --aib-bg: rgba(255,255,255,0.6);
            --aib-border: rgba(0,0,0,0.08);
            --event-bg: rgba(255,255,255,0.6);
            --event-border: rgba(0,0,0,0.08);
            --sec-title: #64748b;
            --panel-sub: #64748b;
            --th-color: #64748b;
            --td-border: rgba(0,0,0,0.04);
            --th-border: rgba(0,0,0,0.08);
        }

        .dash-wrap {
            min-height: 100vh;
            background: var(--bg-base);
            background-image:
                radial-gradient(ellipse 80% 50% at 20% 0%,  var(--bg-grad-a) 0%, transparent 60%),
                radial-gradient(ellipse 60% 40% at 80% 100%, var(--bg-grad-b) 0%, transparent 60%);
            padding: 2.5rem 1rem 4rem;
            transition: background .3s, color .3s;
        }
        .dash-inner {
            max-width: 80rem; margin: 0 auto;
            display: flex; flex-direction: column; gap: 1.5rem;
        }
        .glass {
            background: var(--glass-bg);
            border: 1px solid var(--glass-border);
            border-radius: 16px; backdrop-filter: blur(12px);
            transition: border-color .25s, transform .25s, box-shadow .25s, background .3s;
            position: relative; overflow: hidden;
        }
        .glass::before {
            content:''; position:absolute; inset:0; border-radius:16px;
            background: linear-gradient(135deg,rgba(255,255,255,0.055) 0%,transparent 55%);
            pointer-events:none;
        }
        .glass:hover {
            border-color: var(--glass-hover-border); transform: translateY(-2px);
            box-shadow: 0 12px 40px rgba(0,0,0,0.4), 0 0 0 1px rgba(56,189,248,0.07);
        }
        .glass.static:hover { transform:none; box-shadow:none; border-color:var(--glass-border); }

        /* ===== Welcome ===== */
        .welcome-card { padding: 2rem 2.5rem; display:flex; align-items:center; gap:1.5rem;
            border-color: rgba(56,189,248,0.18) !important;
        }
        /* light mode welcome tint */
        body.light-mode .welcome-card { background: linear-gradient(120deg, rgba(56,189,248,0.08) 0%, rgba(99,102,241,0.06) 100%) !important; }

        .welcome-avatar {
            width:56px; height:56px; border-radius:50%;
            background:linear-gradient(135deg,#38bdf8 0%,#6366f1 100%);
            display:flex; align-items:center; justify-content:center;
            font-size:1.4rem; font-weight:700; color:#fff; flex-shrink:0; text-transform:uppercase;
            transition: transform .3s, box-shadow .3s;
        }
        .welcome-avatar:hover { transform: scale(1.1) rotate(5deg); box-shadow: 0 0 20px rgba(56,189,248,0.4); }
        .welcome-title { font-size:1.25rem; font-weight:700; color:var(--text-primary); letter-spacing:-.03em; margin:0 0 .2rem; }
        .welcome-sub   { font-size:.875rem; color:var(--text-muted); margin:0; }
        .welcome-badge {
            margin-left:auto; display:flex; align-items:center; gap:.5rem;
            font-size:.78rem; color:#38bdf8; background:rgba(56,189,248,.08);
            border:1px solid rgba(56,189,248,.2); padding:.35rem .9rem; border-radius:999px; white-space:nowrap;
            transition: background .2s, box-shadow .2s;
        }
        .welcome-badge:hover { background:rgba(56,189,248,.16); box-shadow: 0 0 12px rgba(56,189,248,0.2); }
        .pulse-dot { width:7px; height:7px; border-radius:50%; background:#38bdf8; animation:pulse-glow 2s ease-in-out infinite; }
        @keyframes pulse-glow { 0%,100%{opacity:1;transform:scale(1)} 50%{opacity:.45;transform:scale(1.5)} }

        /* ===== Stats — each card gets its own colour ===== */
        .stats-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:1rem; }
        .stat-card {
            padding:1.5rem; display:flex; flex-direction:column; gap:.45rem;
            cursor: default;
            transition: transform .25s, box-shadow .25s, border-color .25s;
        }
        .stat-card:hover { transform: translateY(-4px) scale(1.02); box-shadow: 0 16px 40px rgba(0,0,0,0.5); }

        /* Unique ID — sky/cyan accent */
        .stat-card.sc-uid {
            border-color: rgba(56,189,248,0.25) !important;
            background: linear-gradient(135deg, rgba(56,189,248,0.10) 0%, var(--glass-bg) 60%) !important;
        }
        body.light-mode .stat-card.sc-uid { background: linear-gradient(135deg, rgba(56,189,248,0.12) 0%, rgba(255,255,255,0.7) 60%) !important; }

        /* Account Status — violet/indigo accent */
        .stat-card.sc-status {
            border-color: rgba(99,102,241,0.30) !important;
            background: linear-gradient(135deg, rgba(99,102,241,0.12) 0%, var(--glass-bg) 60%) !important;
        }
        body.light-mode .stat-card.sc-status { background: linear-gradient(135deg, rgba(99,102,241,0.12) 0%, rgba(255,255,255,0.7) 60%) !important; }

        /* Member Since — emerald accent */
        .stat-card.sc-member {
            border-color: rgba(52,211,153,0.28) !important;
            background: linear-gradient(135deg, rgba(52,211,153,0.10) 0%, var(--glass-bg) 60%) !important;
        }
        body.light-mode .stat-card.sc-member { background: linear-gradient(135deg, rgba(52,211,153,0.12) 0%, rgba(255,255,255,0.7) 60%) !important; }

        .stat-label { font-size:.68rem; font-weight:600; text-transform:uppercase; letter-spacing:.12em; color:var(--text-dim); }
        .stat-value { font-size:1.15rem; font-weight:700; font-family:'Courier New',monospace; color:var(--stat-value); }
        .s-icon {
            width:36px; height:36px; border-radius:10px; display:flex; align-items:center; justify-content:center;
            font-size:1rem; margin-bottom:.2rem;
            transition: transform .3s;
        }
        .stat-card:hover .s-icon { transform: scale(1.2) rotate(-8deg); }
        .i-blue   { background:rgba(56,189,248,.12); }
        .i-indigo { background:rgba(99,102,241,.12); }
        .i-em     { background:rgba(52,211,153,.12); }
        .status-pill { display:inline-flex; align-items:center; gap:.3rem; padding:.28rem .7rem; border-radius:999px; font-size:.73rem; font-weight:600; width:fit-content; }
        .s-approved { background:rgba(52,211,153,.1); color:#34d399; border:1px solid rgba(52,211,153,.25); }
        .s-pending  { background:rgba(251,191,36,.1);  color:#fbbf24; border:1px solid rgba(251,191,36,.25); }

        .maintenance-banner { background:rgba(248,113,113,.12); border:1px solid rgba(248,113,113,.3); color:#991b1b; padding:16px 18px; border-radius:16px; margin-bottom:1.5rem; }

        /* ===== Quick Actions ===== */
        .actions-card {
            padding:1.75rem 2rem;
            border-color: rgba(167,139,250,0.18) !important;
            background: linear-gradient(135deg, rgba(167,139,250,0.06) 0%, var(--glass-bg) 70%) !important;
        }
        body.light-mode .actions-card { background: linear-gradient(135deg, rgba(167,139,250,0.07) 0%, rgba(255,255,255,0.65) 70%) !important; }

        .sec-title { font-size:.72rem; font-weight:600; text-transform:uppercase; letter-spacing:.1em; color:var(--sec-title); margin:0 0 1.1rem; }
        .actions-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(130px,1fr)); gap:.85rem; }
        .aib {
            display:flex; flex-direction:column; align-items:center; gap:.55rem;
            padding:1.1rem .75rem 1rem;
            background:var(--aib-bg); border:1px solid var(--aib-border);
            border-radius:14px; cursor:pointer; text-decoration:none;
            transition:background .2s,border-color .2s,transform .2s,box-shadow .2s;
        }
        .aib:hover { transform:translateY(-3px); box-shadow:0 8px 28px rgba(0,0,0,0.35); }
        .aib:active { transform:scale(.96); }
        .aib.sky:hover    { background:rgba(56,189,248,.08); border-color:rgba(56,189,248,.3); }
        .aib.ind:hover    { background:rgba(99,102,241,.08); border-color:rgba(99,102,241,.3); }
        .aib.em:hover     { background:rgba(52,211,153,.08); border-color:rgba(52,211,153,.3); }
        .aib.rose:hover   { background:rgba(251,113,133,.08);border-color:rgba(251,113,133,.3);}
        .aib.amb:hover    { background:rgba(251,191,36,.08); border-color:rgba(251,191,36,.3); }
        .aib.violet:hover { background:rgba(167,139,250,.08);border-color:rgba(167,139,250,.3);}
        .aib-wrap {
            width:50px; height:50px; border-radius:14px;
            display:flex; align-items:center; justify-content:center; font-size:1.35rem;
            transition: transform .3s;
        }
        .aib:hover .aib-wrap { transform: scale(1.15) rotate(-6deg); }
        .bg-sky    { background:rgba(56,189,248,.14); }
        .bg-ind    { background:rgba(99,102,241,.14); }
        .bg-em     { background:rgba(52,211,153,.14); }
        .bg-rose   { background:rgba(251,113,133,.14); }
        .bg-amb    { background:rgba(251,191,36,.14); }
        .bg-violet { background:rgba(167,139,250,.14); }
        .aib-label { font-size:.73rem; font-weight:600; color:var(--text-muted); text-align:center; line-height:1.3; transition: color .2s; }
        .aib:hover .aib-label { color:var(--text-primary); }

        /* ===== Booking History — rose/pink accent ===== */
        .section-panel { padding:1.75rem 2rem; scroll-margin-top:5rem; }
        .booking-panel {
            border-color: rgba(251,113,133,0.22) !important;
            background: linear-gradient(135deg, rgba(251,113,133,0.07) 0%, var(--glass-bg) 65%) !important;
        }
        body.light-mode .booking-panel { background: linear-gradient(135deg, rgba(251,113,133,0.08) 0%, rgba(255,255,255,0.7) 65%) !important; }

        .panel-header { display:flex; align-items:center; gap:.75rem; margin-bottom:1.4rem; }
        .p-icon {
            width:38px; height:38px; border-radius:11px; display:flex; align-items:center; justify-content:center;
            font-size:1.1rem; flex-shrink:0;
            transition: transform .3s;
        }
        .panel-header:hover .p-icon { transform: scale(1.15) rotate(-8deg); }
        .panel-title { font-size:1rem; font-weight:700; color:var(--text-primary); letter-spacing:-.02em; }
        .panel-sub   { font-size:.78rem; color:var(--panel-sub); margin-top:.1rem; }

        /* ===== Messages — amber accent ===== */
        .messages-panel {
            border-color: rgba(251,191,36,0.22) !important;
            background: linear-gradient(135deg, rgba(251,191,36,0.06) 0%, var(--glass-bg) 65%) !important;
        }
        body.light-mode .messages-panel { background: linear-gradient(135deg, rgba(251,191,36,0.07) 0%, rgba(255,255,255,0.7) 65%) !important; }

        /* ===== Forms ===== */
        .fg  { display:grid; gap:.85rem; }
        .fg2 { grid-template-columns:1fr 1fr; }
        .fgi { display:flex; flex-direction:column; gap:.35rem; }
        .fl  { font-size:.68rem; font-weight:600; text-transform:uppercase; letter-spacing:.08em; color:var(--text-dim); }
        .fi, .fs, .ft {
            background:var(--input-bg); border:1px solid var(--input-border);
            border-radius:10px; padding:.6rem .9rem; color:var(--input-color);
            font-size:.875rem; outline:none; width:100%; font-family:inherit;
            transition:border-color .2s,background .2s, box-shadow .2s;
        }
        .fi:focus,.fs:focus,.ft:focus { border-color:rgba(56,189,248,.45); background:rgba(56,189,248,.05); box-shadow: 0 0 0 3px rgba(56,189,248,.1); }
        .fi:hover,.fs:hover,.ft:hover { border-color:rgba(255,255,255,.2); }
        .ft { resize:vertical; min-height:90px; }
        .fs option { background:#1e293b; color:#e2e8f0; }
        .fi::placeholder,.ft::placeholder { color:var(--placeholder); }
        .sbtn {
            display:inline-flex; align-items:center; gap:.5rem;
            padding:.6rem 1.3rem; border-radius:10px; border:none; cursor:pointer;
            font-size:.85rem; font-weight:600; margin-top:1.1rem;
            transition:transform .18s,opacity .18s, box-shadow .18s;
        }
        .sbtn:hover { transform:translateY(-2px); opacity:.9; }
        .sbtn:active{ transform:scale(.97); }
        .sbtn-sky    { background:linear-gradient(135deg,#0ea5e9,#38bdf8); color:#0c1a2e; box-shadow:0 4px 18px rgba(14,165,233,.28); }
        .sbtn-em     { background:linear-gradient(135deg,#059669,#34d399); color:#012b1a; box-shadow:0 4px 18px rgba(5,150,105,.28); }
        .sbtn-rose   { background:linear-gradient(135deg,#e11d48,#fb7185); color:#fff;    box-shadow:0 4px 18px rgba(225,29,72,.28); }
        .sbtn-amb    { background:linear-gradient(135deg,#d97706,#fbbf24); color:#1a0e00; box-shadow:0 4px 18px rgba(217,119,6,.28); }
        .sbtn-violet { background:linear-gradient(135deg,#7c3aed,#a78bfa); color:#fff;    box-shadow:0 4px 18px rgba(124,58,237,.28); }
        .sbtn-sky:hover    { box-shadow:0 8px 28px rgba(14,165,233,.45); }
        .sbtn-em:hover     { box-shadow:0 8px 28px rgba(5,150,105,.45); }
        .sbtn-rose:hover   { box-shadow:0 8px 28px rgba(225,29,72,.45); }
        .sbtn-amb:hover    { box-shadow:0 8px 28px rgba(217,119,6,.45); }
        .sbtn-violet:hover { box-shadow:0 8px 28px rgba(124,58,237,.45); }

        /* ===== Booking table ===== */
        .bk-table { width:100%; border-collapse:collapse; font-size:.82rem; }
        .bk-table th { text-align:left; font-size:.64rem; font-weight:600; text-transform:uppercase; letter-spacing:.1em; color:var(--th-color); padding:.5rem .75rem .75rem; border-bottom:1px solid var(--th-border); }
        .bk-table td { padding:.7rem .75rem; color:var(--table-cell); border-bottom:1px solid var(--td-border); transition: background .15s; }
        .bk-table tr:last-child td { border-bottom:none; }
        .bk-table tr:hover td { background:rgba(56,189,248,0.04); }
        .bk-badge { display:inline-flex; padding:.2rem .6rem; border-radius:999px; font-size:.68rem; font-weight:600; transition: transform .2s; }
        .bk-badge:hover { transform: scale(1.08); }
        .bk-ok  { background:rgba(52,211,153,.1); color:#34d399; border:1px solid rgba(52,211,153,.2); }
        .bk-pnd { background:rgba(251,191,36,.1);  color:#fbbf24; border:1px solid rgba(251,191,36,.2); }
        .bk-can { background:rgba(251,113,133,.1); color:#fb7185; border:1px solid rgba(251,113,133,.2); }
        .bk-empty { text-align:center; padding:2rem; color:var(--text-muted); font-size:.85rem; }

        /* ===== Events — emerald/teal accent ===== */
        .events-card {
            padding:1.75rem 2rem;
            border-color: rgba(52,211,153,0.22) !important;
            background: linear-gradient(135deg, rgba(52,211,153,0.07) 0%, var(--glass-bg) 65%) !important;
        }
        body.light-mode .events-card { background: linear-gradient(135deg, rgba(52,211,153,0.08) 0%, rgba(255,255,255,0.7) 65%) !important; }

        .events-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(270px,1fr)); gap:1rem; margin-top:1rem; }
        .event-tile {
            background:var(--event-bg); border:1px solid var(--event-border);
            border-radius:12px; padding:1.25rem; display:flex; flex-direction:column; gap:.6rem;
            transition:border-color .2s,background .2s,transform .2s, box-shadow .2s; cursor:pointer;
        }
        .event-tile:hover { background:rgba(56,189,248,.05); border-color:rgba(56,189,248,.2); transform:translateY(-4px); box-shadow: 0 12px 32px rgba(0,0,0,0.4); }
        .event-title { font-size:.975rem; font-weight:700; color:var(--text-primary); margin:0; letter-spacing:-.02em; transition: color .2s; }
        .event-tile:hover .event-title { color: #38bdf8; }
        .event-desc  { font-size:.8rem; color:var(--text-muted); margin:0; line-height:1.5; }
        .event-meta  { display:flex; flex-direction:column; gap:.3rem; }
        .emr { display:flex; align-items:center; gap:.4rem; font-size:.78rem; color:var(--text-muted); }
        .event-link { display:inline-flex; align-items:center; gap:.35rem; margin-top:.25rem; font-size:.78rem; font-weight:600; color:#38bdf8; text-decoration:none; transition:gap .18s, color .18s; }
        .event-link:hover { gap:.6rem; color:#7dd3fc; }

        /* ===== Messages layout ===== */
        .msg-layout { display:grid; grid-template-columns:280px 1fr; gap:20px; margin-top:1.5rem; }
        .msg-list { background:var(--msg-bg); border:1px solid var(--msg-border); border-radius:18px; padding:18px; max-height:520px; overflow-y:auto; }
        .msg-item { position:relative; padding:14px 16px; border-radius:16px; cursor:pointer; transition:background .2s, transform .15s; margin-bottom:10px; }
        .msg-item.active, .msg-item:hover { background:rgba(56,189,248,.08); }
        .msg-item:hover { transform: translateX(3px); }
        .msg-item strong { display:block; font-size:.95rem; margin-bottom:6px; color:var(--text-primary); }
        .msg-item span { font-size:.78rem; color:var(--text-muted); display:block; }
        .msg-item .msg-preview { color:var(--text-muted); margin-top:6px; line-height:1.4; }
        .msg-item .msg-time { color:rgba(71,85,105,0.85); font-size:.7rem; margin-top:4px; }
        .msg-item .msg-unread-badge { position:absolute; top:16px; right:16px; display:inline-flex; min-width:22px; padding:.2rem .55rem; border-radius:999px; background:#dc2626; color:#fff; font-size:.72rem; font-weight:700; align-items:center; justify-content:center; }
        .msg-panel { background:#ffffff; border:1px solid rgba(148,163,184,0.25); border-radius:18px; padding:20px; display:flex; flex-direction:column; min-height:520px; max-height:620px; color:#0f172a; }
        .msg-header { font-size:1.05rem; font-weight:700; margin-bottom:18px; color:#0f172a; }
        .msg-body { flex:1; overflow-y:auto; display:flex; flex-direction:column; gap:12px; padding-right:8px; background:#ffffff; max-height:380px; }
        .bubble { max-width:80%; padding:14px 16px; border-radius:18px; position:relative; line-height:1.6; transition: transform .2s, box-shadow .2s; border:1px solid transparent; }
        .bubble:hover { transform: scale(1.02); box-shadow: 0 4px 16px rgba(0,0,0,0.08); }
        .bubble.in { align-self:flex-start; background:rgba(254,226,226,0.95); color:#991b1b; border-color:rgba(248,113,113,0.28); }
        .bubble.out { align-self:flex-end; background:rgba(220,252,231,0.95); color:#14532d; border-color:rgba(34,197,94,0.28); }
        .bubble .msg-actions { display:flex; justify-content:flex-end; gap:0.35rem; margin-top:10px; flex-wrap:wrap; }
        .bubble .msg-action-btn { border:none; background:rgba(15,23,42,0.08); color:inherit; font-size:1rem; cursor:pointer; padding:8px 10px; border-radius:999px; display:inline-flex; align-items:center; justify-content:center; width:auto; min-width:40px; height:40px; font-weight:700; }
        .bubble .msg-action-btn:hover { opacity:0.9; }
        .bubble .msg-time { font-size:.72rem; color:rgba(71,85,105,0.8); margin-top:8px; text-align:right; }
        .date-sep { align-self:center; background:rgba(148,163,184,0.08); color:var(--text-muted); padding:6px 12px; border-radius:999px; font-size:.82rem; margin:8px auto; text-align:center; }
        .msg-edit-panel { display:none; background:#f8fafc; border:1px solid rgba(148,163,184,0.28); border-radius:16px; padding:16px; margin-top:18px; }
        .msg-edit-panel.active { display:block; }
        .msg-edit-row { display:flex; flex-wrap:wrap; gap:10px; align-items:flex-start; }
        .msg-edit-input { flex:1 1 280px; padding:12px 14px; border-radius:14px; border:1px solid rgba(148,163,184,0.35); background:#ffffff; color:#0f172a; }
        .msg-edit-actions { display:flex; gap:10px; flex-wrap:wrap; }
        .msg-edit-actions button { padding:10px 14px; border-radius:12px; border:1px solid transparent; cursor:pointer; font-weight:700; }
        .msg-edit-actions .save-btn { background:#22c55e; color:#ffffff; border-color:rgba(34,197,94,0.4); }
        .msg-edit-actions .cancel-btn { background:#e2e8f0; color:#0f172a; }
        .msg-edit-actions .delete-btn { background:#ef4444; color:#ffffff; border-color:rgba(239,68,68,0.35); }
        .msg-edit-status { margin-top:10px; font-size:.88rem; color:#475569; }
        .msg-input-row { margin-top:16px; display:flex; gap:12px; }
        .msg-input { flex:1; padding:14px 16px; border-radius:14px; border:1px solid rgba(148,163,184,0.25); background:#f8fafc; color:#0f172a; outline:none; transition: border-color .2s, box-shadow .2s; }
        .msg-input:focus { border-color:#38bdf8; box-shadow: 0 0 0 3px rgba(56,189,248,.12); }
        .msg-send { padding:14px 18px; border-radius:14px; border:none; background:#38bdf8; color:#0f172a; font-weight:700; cursor:pointer; transition: background .2s, transform .15s, box-shadow .2s; }
        .msg-send:hover { background:#7dd3fc; transform: scale(1.04); box-shadow: 0 4px 16px rgba(56,189,248,.3); }
        .msg-send:active { transform: scale(.97); }

        /* Ripple */
        .ripple-host { position: relative; overflow: hidden; }
        .ripple { position:absolute; border-radius:50%; background:rgba(56,189,248,.25); transform:scale(0); animation:ripple-out .5s linear; pointer-events:none; }
        @keyframes ripple-out { to { transform:scale(4); opacity:0; } }

        /* Animations */
        .dash-inner > * { animation:fade-up .5s ease both; }
        .dash-inner > *:nth-child(1){animation-delay:.00s}
        .dash-inner > *:nth-child(2){animation-delay:.06s}
        .dash-inner > *:nth-child(3){animation-delay:.12s}
        .dash-inner > *:nth-child(4){animation-delay:.18s}
        .dash-inner > *:nth-child(5){animation-delay:.24s}
        .dash-inner > *:nth-child(6){animation-delay:.30s}
        .dash-inner > *:nth-child(7){animation-delay:.36s}
        .dash-inner > *:nth-child(8){animation-delay:.42s}
        .dash-inner > *:nth-child(9){animation-delay:.48s}
        @keyframes fade-up { from{opacity:0;transform:translateY(16px)} to{opacity:1;transform:translateY(0)} }

        @media(max-width:640px){
            .stats-grid{grid-template-columns:1fr}
            .welcome-badge{display:none}
            .welcome-card{padding:1.5rem}
            .actions-grid{grid-template-columns:repeat(3,1fr)}
            .fg2{grid-template-columns:1fr}
        }
    </style>

    {{-- Dark Mode Toggle Button --}}
    <button class="theme-toggle" id="themeToggle" title="Toggle dark/light mode" aria-label="Toggle theme">🌙</button>

    <div class="dash-wrap">
        <div class="dash-inner">

            {{-- Welcome --}}
            <div class="glass welcome-card">
                <div class="welcome-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
                <div>
                    <p class="welcome-title">Welcome back, {{ auth()->user()->name }}!</p>
                    <p class="welcome-sub">Everything you need, right at your fingertips.</p>
                </div>
                <div class="welcome-badge"><span class="pulse-dot"></span>Active session</div>
            </div>

            @if($maintenanceMode)
            <div class="maintenance-banner">
                <strong>Site is Under maintenance — try later on.</strong>
                <p style="margin:6px 0 0; color:inherit;">The admin has enabled maintenance mode. Some features may be limited.</p>
            </div>
            @endif

            {{-- Stats --}}
            <div class="stats-grid">
                <div class="glass stat-card sc-uid">
                    <div class="s-icon i-blue">🪪</div>
                    <span class="stat-label">Unique ID</span>
                    <span class="stat-value">{{ auth()->user()->unique_id ?? '—' }}</span>
                </div>
                <div class="glass stat-card sc-status">
                    <div class="s-icon i-indigo">🔐</div>
                    <span class="stat-label">Account Status</span>
                    <span class="status-pill {{ auth()->user()->approval_status === 'approved' ? 's-approved' : 's-pending' }}">
                        @if(auth()->user()->approval_status === 'approved') ✓ @else ◌ @endif
                        {{ ucfirst(auth()->user()->approval_status) }}
                    </span>
                </div>
                <div class="glass stat-card sc-member">
                    <div class="s-icon i-em">📅</div>
                    <span class="stat-label">Member Since</span>
                    <span class="stat-value no-count">{{ auth()->user()->created_at->format('d - m - Y') }}</span>
                </div>
            </div>

            {{-- Quick Action Icons --}}
            <div class="glass actions-card static">
                <p class="sec-title">Quick Actions</p>
                <div class="actions-grid">
                    <a href="{{ route('discover.events') }}" class="aib sky ripple-host">
                        <div class="aib-wrap bg-sky">🎟️</div>
                        <span class="aib-label">Discover Events</span>
                    </a>
                    <a href="#section-purchase" class="aib em ripple-host">
                        <div class="aib-wrap bg-em">🛒</div>
                        <span class="aib-label">Purchase Ticket</span>
                    </a>
                    <a href="#section-booking" class="aib ind ripple-host">
                        <div class="aib-wrap bg-ind">📋</div>
                        <span class="aib-label">Booking History</span>
                    </a>
                    <a href="{{ route('profile.edit') }}" class="aib sky ripple-host">
                        <div class="aib-wrap bg-sky">⚙️</div>
                        <span class="aib-label">Edit Profile</span>
                    </a>
                </div>
            </div>

            {{-- Booking History --}}
            <div class="glass section-panel booking-panel" id="section-booking">
                <div class="panel-header">
                    <div class="p-icon bg-ind">📋</div>
                    <div>
                        <p class="panel-title">Booking History</p>
                        <p class="panel-sub">All your past and upcoming event bookings.</p>
                    </div>
                </div>
                @if(isset($registrations) && $registrations->count() > 0)
                    <div style="overflow-x:auto;">
                        <table class="bk-table">
                            <thead>
                                <tr>
                                    <th>Event</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th>Details</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($registrations as $registration)
                                <tr>
                                    <td>{{ $registration->event->title ?? '—' }}</td>
                                    <td>{{ $registration->event->event_date?->format('M d, Y') ?? '—' }}</td>
                                    <td>
                                        <span class="bk-badge @if($registration->status==='confirmed') bk-ok @elseif($registration->status==='cancelled') bk-can @else bk-pnd @endif">
                                            {{ ucfirst($registration->status ?? 'pending') }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($registration->notes)
                                            <small style="color:#6b7280;">{{ Str::limit($registration->notes, 40) }}</small>
                                        @else
                                            <small style="color:#9ca3af;">No notes</small>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="bk-empty">
                        <p style="font-size:2rem;margin-bottom:.5rem;">🎫</p>
                        <p>No bookings yet. <a href="{{ route('discover.events') }}" style="color:#38bdf8;">Browse events</a> to get started.</p>
                    </div>
                @endif
            </div>

            {{-- Messages --}}
            <div class="glass section-panel messages-panel">
                <div class="panel-header">
                    <div class="p-icon bg-sky">💬</div>
                    <div>
                        <p class="panel-title">Messages</p>
                        <p class="panel-sub">Your inbox with the admin.</p>
                    </div>
                </div>
                @php $userActiveConversation = ($conversations ?? collect())->first(); @endphp
                <div class="msg-layout">
                    <div class="msg-list">
                        @forelse($conversations ?? [] as $conv)
                        @php $unreadCount = $conv->messages->where('recipient_id', auth()->id())->where('is_read', false)->count(); @endphp
                        @php
                            $convPayload = ['messages' => [], 'lastMessage' => null];
                            if ($conv->messages && count($conv->messages)) {
                                $convPayload['messages'] = collect($conv->messages)->map(function($m) {
                                    return [
                                        'id' => $m->id ?? null,
                                        'body' => $m->body ?? '',
                                        'sender_id' => $m->sender_id ?? null,
                                        'sender_name' => $m->sender_name ?? ($m->sender?->name ?? ''),
                                        'recipient_id' => $m->recipient_id ?? null,
                                        'is_read' => $m->is_read ?? false,
                                        'created_at' => isset($m->created_at) ? $m->created_at->format('Y-m-d H:i:s') : null,
                                        'created_at_display' => isset($m->created_at) ? $m->created_at->format('M d, Y h:i A') : null,
                                    ];
                                })->values()->all();
                            }
                            if ($conv->lastMessage) {
                                $lm = $conv->lastMessage;
                                $convPayload['lastMessage'] = [
                                    'body' => $lm->body ?? ($lm->body ?? ''),
                                    'created_at' => isset($lm->created_at) ? (is_string($lm->created_at) ? $lm->created_at : $lm->created_at->format('Y-m-d H:i:s')) : null,
                                ];
                            }
                        @endphp
                        <div class="msg-item {{ $loop->first ? 'active' : '' }}" data-user-id="{{ $conv->user->id }}" data-user-name="{{ $conv->user->name }}" data-unread="{{ $unreadCount }}" data-conversation="{{ e(json_encode($convPayload)) }}" onclick="selectUserMsg(this)">
                            <strong>{{ $conv->user->name }} (ID: {{ $conv->user->id }})</strong>
                            <span class="msg-preview">{{ Str::limit($conv->lastMessage?->body, 30) }}</span>
                            @if($conv->lastMessage?->created_at)
                                <span class="msg-time">{{ date('h:i A', strtotime($conv->lastMessage->created_at)) }}</span>
                            @endif
                            @if($unreadCount)
                                <span class="msg-unread-badge">{{ $unreadCount }}</span>
                            @endif
                        </div>
                        @empty
                        <div class="msg-item active">
                          <strong>No messages yet</strong><span>All admin replies will appear here.</span>
                        </div>
                        @endforelse
                    </div>
                    <div class="msg-panel">
                        <div class="msg-header"><strong id="userMsgWith">{{ $userActiveConversation->user->name ?? 'Admin' }}</strong></div>
                        <div class="msg-body" id="userMsgBody">
                            @if($userActiveConversation)
                                @php $__prevDate = null; @endphp
                                @foreach($userActiveConversation->messages as $message)
                                    @php $__dateKey = $message->created_at?->format('Y-m-d'); @endphp
                                    @if($__dateKey && $__dateKey !== $__prevDate)
                                        <div class="date-sep">{{ $message->created_at->format('M d, Y') }}</div>
                                        @php $__prevDate = $__dateKey; @endphp
                                    @endif
                                    <div class="bubble {{ $message->sender_id === auth()->id() ? 'out' : 'in' }}" data-message-id="{{ $message->id }}">
                                        <span>{{ $message->body }}</span>
                                        <div class="msg-time">{{ $message->created_at->format('h:i A') }}</div>
                                        @if($message->sender_id === auth()->id())
                                        <div class="msg-actions">
                                            <button type="button" class="msg-action-btn js-edit-message" data-message-id="{{ $message->id }}" data-message-body="{{ e($message->body) }}" title="Edit message">✏️</button>
                                        </div>
                                        @endif
                                    </div>
                                @endforeach
                            @else
                                <div class="bubble in">No messages yet. Contact the admin to ask questions about your account.</div>
                            @endif
                        </div>
                        <div class="msg-edit-panel" id="userMsgEditPanel" aria-hidden="true">
                            <div class="msg-edit-row">
                                <input id="userMsgEditInput" class="msg-edit-input" type="text" placeholder="Edit your message" />
                                <div class="msg-edit-actions">
                                    <button type="button" class="cancel-btn" onclick="closeUserEditMessageModal()">Cancel</button>
                                    <button type="button" class="save-btn" onclick="submitUserMessageUpdate()">Save</button>
                                    <button type="button" class="delete-btn" onclick="confirmUserMessageDelete()">Delete</button>
                                </div>
                            </div>
                            <div class="msg-edit-status" id="userMsgEditStatus" aria-live="polite"></div>
                            <input type="hidden" id="userMsgEditId" />
                        </div>
                        <form method="POST" action="{{ route('messages.send') }}">
                          @csrf
                          <input type="hidden" id="userMsgRecipientId" name="recipient_id" value="{{ $adminUser->id ?? '' }}" />
                          <div class="msg-input-row">
                            <input id="userMsgInput" class="msg-input" name="body" type="text" placeholder="Send a message to admin..." />
                            <button class="msg-send" type="submit">Send</button>
                          </div>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Featured Events --}}
            @if($publishedEvents->count() > 0)
            <div class="glass events-card">
                <p class="sec-title">Featured Events</p>
                <div class="events-grid">
                    @forelse($publishedEvents->take(4) as $event)
                    <div class="event-tile" onclick="window.location='{{ route('events.show', $event) }}'">
                        <p class="event-title">{{ $event->title }}</p>
                        <p class="event-desc">{{ Str::limit($event->description, 100) }}</p>
                        <div class="event-meta">
                            <div class="emr"><span>📅</span>{{ $event->event_date ? $event->event_date->format('M d, Y') : 'N/A' }}</div>
                            <div class="emr"><span>🕐</span>{{ $event->event_time ?? 'TBA' }}</div>
                            <div class="emr"><span>📍</span>{{ $event->location ?? $event->venue }}</div>
                        </div>
                        <a href="{{ route('events.show', $event) }}" class="event-link">View Details →</a>
                    </div>
                    @empty
                    <div style="grid-column:1/-1;text-align:center;padding:2.5rem;color:var(--text-muted);font-size:.875rem;">
                        No events available at the moment. Check back soon!
                    </div>
                    @endforelse
                </div>
            </div>
            @endif

        </div>
    </div>

    <script>
        // ===================== DARK / LIGHT MODE =====================
        const toggleBtn = document.getElementById('themeToggle');
        const savedTheme = localStorage.getItem('dashTheme') || 'dark';
        if (savedTheme === 'light') {
            document.body.classList.add('light-mode');
            toggleBtn.textContent = '☀️';
        }
        toggleBtn.addEventListener('click', () => {
            const isLight = document.body.classList.toggle('light-mode');
            toggleBtn.textContent = isLight ? '☀️' : '🌙';
            localStorage.setItem('dashTheme', isLight ? 'light' : 'dark');
        });

        // Smooth scroll with highlight
        document.querySelectorAll('a[href^="#section-"]').forEach(link => {
            link.addEventListener('click', e => {
                e.preventDefault();
                const target = document.querySelector(link.getAttribute('href'));
                if (!target) return;
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                const orig = target.style.borderColor;
                target.style.transition = 'border-color .3s';
                target.style.borderColor = 'rgba(56,189,248,0.5)';
                setTimeout(() => { target.style.borderColor = orig; }, 1400);
            });
        });

        // Ripple effect on quick action buttons
        document.querySelectorAll('.ripple-host').forEach(btn => {
            btn.addEventListener('click', function(e) {
                const rect = btn.getBoundingClientRect();
                const size = Math.max(rect.width, rect.height);
                const r = document.createElement('span');
                r.className = 'ripple';
                r.style.cssText = `width:${size}px;height:${size}px;left:${e.clientX-rect.left-size/2}px;top:${e.clientY-rect.top-size/2}px`;
                btn.appendChild(r);
                setTimeout(() => r.remove(), 600);
            });
        });

        // Stat card counter animation on page load
        document.querySelectorAll('.stat-value:not(.no-count)').forEach(el => {
            const raw = el.textContent.trim();
            const num = parseFloat(raw.replace(/[^0-9.]/g, ''));
            if (isNaN(num) || raw === '—') return;
            const suffix = raw.replace(/[0-9.,]/g, '');
            let start = 0, duration = 900, step = 16;
            const inc = num / (duration / step);
            const timer = setInterval(() => {
                start = Math.min(start + inc, num);
                el.textContent = (Number.isInteger(num) ? Math.floor(start) : start.toFixed(1)) + suffix;
                if (start >= num) clearInterval(timer);
            }, step);
        });

        // Booking table row click feedback
        document.querySelectorAll('.bk-table tbody tr').forEach(row => {
            row.style.cursor = 'pointer';
            row.addEventListener('click', function() {
                this.style.transition = 'background .15s';
                this.style.background = 'rgba(56,189,248,0.08)';
                setTimeout(() => { this.style.background = ''; }, 600);
            });
        });

        // Event tile keyboard accessibility
        document.querySelectorAll('.event-tile').forEach(tile => {
            tile.setAttribute('tabindex', '0');
            tile.addEventListener('keydown', e => {
                if (e.key === 'Enter') tile.click();
            });
        });

        const currentUserId = {{ auth()->id() }};

        function getDateLabel(d) {
            if (!d) return '';
            const today = new Date();
            const yest = new Date();
            yest.setDate(today.getDate() - 1);
            if (d.toDateString() === today.toDateString()) return 'Today';
            if (d.toDateString() === yest.toDateString()) return 'Yesterday';
            return d.toLocaleDateString(undefined, { month: 'short', day: 'numeric', year: 'numeric' });
        }

        function selectUserMsg(el) {
            if (!el) return;
            const items = document.querySelectorAll('.msg-item');
            items.forEach(item => item.classList.toggle('active', item === el));

            const userName = el.dataset.userName || 'Chat';
            const userId = el.dataset.userId || '';
            const recipientInput = document.getElementById('userMsgRecipientId');
            const userMsgWith = document.getElementById('userMsgWith');
            const msgBody = document.getElementById('userMsgBody');

            if (userMsgWith) userMsgWith.textContent = userName;
            if (recipientInput) recipientInput.value = userId;
            if (!msgBody) return;

            let conversation = { messages: [] };
            try {
                conversation = JSON.parse(el.dataset.conversation || '{}');
            } catch (err) {
                conversation = { messages: [] };
            }

            msgBody.innerHTML = '';
            if (conversation.messages && conversation.messages.length > 0) {
                let prevDateKey = null;
                conversation.messages.forEach(message => {
                    let createdAtRaw = message.created_at || message.created_at_display || '';
                    // Try to parse ISO style first (Y-m-d H:i:s), fallback to raw
                    let dateObj = null;
                    try {
                        dateObj = createdAtRaw ? new Date(createdAtRaw.replace(' ', 'T')) : null;
                        if (isNaN(dateObj)) dateObj = null;
                    } catch (e) {
                        dateObj = null;
                    }

                    const dateKey = dateObj ? dateObj.toDateString() : (createdAtRaw ? createdAtRaw.split(' ')[0] : null);
                    if (dateKey && dateKey !== prevDateKey) {
                        const sep = document.createElement('div');
                        sep.className = 'date-sep';
                        sep.textContent = getDateLabel(dateObj);
                        sep.dataset.dateKey = dateKey;
                        msgBody.appendChild(sep);
                        prevDateKey = dateKey;
                    }

                    const bubble = document.createElement('div');
                    bubble.className = 'bubble ' + (message.sender_id === currentUserId ? 'out' : 'in');
                    bubble.dataset.messageId = message.id;
                    bubble.dataset.createdAt = createdAtRaw || '';

                    const text = document.createElement('span');
                    text.textContent = message.body;
                    bubble.appendChild(text);

                    // show time inside bubble (format if possible)
                    const time = document.createElement('div');
                    time.className = 'msg-time';
                    if (dateObj) {
                        time.textContent = dateObj.toLocaleTimeString(undefined, { hour: 'numeric', minute: '2-digit' });
                    } else if (message.created_at_display) {
                        time.textContent = message.created_at_display;
                    } else {
                        time.textContent = createdAtRaw || '';
                    }
                    bubble.appendChild(time);

                    if (message.sender_id === currentUserId) {
                        const actions = document.createElement('div');
                        actions.className = 'msg-actions';
                        const editBtn = document.createElement('button');
                        editBtn.type = 'button';
                        editBtn.className = 'msg-action-btn js-edit-message';
                        editBtn.title = 'Edit message';
                        editBtn.dataset.messageId = message.id;
                        editBtn.dataset.messageBody = message.body;
                        editBtn.textContent = '✏️';
                        actions.appendChild(editBtn);
                        bubble.appendChild(actions);
                    }

                    msgBody.appendChild(bubble);
                });
            } else {
                msgBody.innerHTML = '<div class="bubble in">No messages yet. Send a message to start the chat.</div>';
            }

            const badge = el.querySelector('.msg-unread-badge');
            if (badge) badge.remove();

            localStorage.setItem('selectedConversationId', userId);

            const unreadMessages = conversation.messages.filter(msg => msg.recipient_id === currentUserId && ! msg.is_read);
            if (unreadMessages.length > 0) {
                markConversationReadForUser(userId);
            }
            // ensure view is scrolled to bottom after rendering
            if (msgBody) msgBody.scrollTop = msgBody.scrollHeight;
        }

        document.addEventListener('DOMContentLoaded', function() {
            const selectedId = localStorage.getItem('selectedConversationId');
            const msgBody = document.getElementById('userMsgBody');
            if (selectedId) {
                const selectedItem = document.querySelector(`.msg-item[data-user-id="${selectedId}"]`);
                if (selectedItem) {
                    // If the server already rendered messages, don't clobber them
                    if (!msgBody || msgBody.children.length === 0 || msgBody.textContent.trim() === '') {
                        selectUserMsg(selectedItem);
                    } else {
                        // ensure sidebar highlights the selected item without re-rendering
                        document.querySelectorAll('.msg-item').forEach(item => item.classList.toggle('active', item === selectedItem));
                    }
                    return;
                }
            }
            const defaultItem = document.querySelector('.msg-item.active');
            if (defaultItem) {
                if (!msgBody || msgBody.children.length === 0 || msgBody.textContent.trim() === '') selectUserMsg(defaultItem);
            }
        });

        async function markConversationRead(messageIds) {
            // deprecated: use markConversationReadForUser
            console.warn('markConversationRead is deprecated; use markConversationReadForUser');
        }

        async function markConversationReadForUser(userId) {
            const token = getMessageCsrfToken();
            try {
                const res = await fetch(`/messages/mark-read/${userId}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': token,
                    },
                });
                if (!res.ok) throw new Error('Failed to mark conversation read');
                const data = await res.json();

                // Update sidebar conversation dataset and badge
                const activeItem = document.querySelector('.msg-item.active');
                if (activeItem) {
                    try {
                        const conv = JSON.parse(activeItem.dataset.conversation || '{}');
                        if (conv && Array.isArray(conv.messages)) {
                            conv.messages = conv.messages.map(m => { m.is_read = true; return m; });
                            activeItem.dataset.conversation = JSON.stringify(conv);
                            const badge = activeItem.querySelector('.msg-unread-badge');
                            if (badge) badge.remove();
                            activeItem.dataset.unread = 0;
                        }
                    } catch (e) {
                        console.error('Failed to update conversation dataset', e);
                    }
                }
            } catch (err) {
                console.error('markConversationReadForUser failed', err);
            }
        }

        function getMessageCsrfToken() {
            return document.querySelector('meta[name="csrf-token"]')?.content || document.querySelector('input[name="_token"]')?.value || '';
        }

        function openUserEditMessageModal(messageId, body) {
            const panel = document.getElementById('userMsgEditPanel');
            const input = document.getElementById('userMsgEditInput');
            const idInput = document.getElementById('userMsgEditId');
            const status = document.getElementById('userMsgEditStatus');
            if (!panel || !input || !idInput) return;
            panel.classList.add('active');
            panel.setAttribute('aria-hidden', 'false');
            input.value = body;
            idInput.value = messageId;
            if (status) status.textContent = '';
            input.focus();
        }

        function closeUserEditMessageModal() {
            const panel = document.getElementById('userMsgEditPanel');
            const input = document.getElementById('userMsgEditInput');
            const idInput = document.getElementById('userMsgEditId');
            const status = document.getElementById('userMsgEditStatus');
            if (!panel || !input || !idInput) return;
            panel.classList.remove('active');
            panel.setAttribute('aria-hidden', 'true');
            input.value = '';
            idInput.value = '';
            if (status) status.textContent = '';
        }

        async function submitUserMessageUpdate() {
            const messageId = document.getElementById('userMsgEditId')?.value;
            const input = document.getElementById('userMsgEditInput');
            const status = document.getElementById('userMsgEditStatus');
            const messageBody = input?.value.trim();
            if (!messageId || !messageBody) {
                if (status) status.textContent = 'Please enter a message to save.';
                return;
            }
            if (status) status.textContent = 'Saving...';
            const response = await fetch(`/messages/${messageId}`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': getMessageCsrfToken(),
                },
                body: JSON.stringify({ body: messageBody })
            });
            if (!response.ok) {
                if (status) status.textContent = 'Unable to save changes.';
                console.error('Message update failed', response.statusText);
                return;
            }
            const data = await response.json();
            const bubbleText = document.querySelector(`.bubble[data-message-id="${messageId}"] span`);
            if (bubbleText) bubbleText.textContent = data.body ?? messageBody;
            if (status) status.textContent = 'Message updated successfully.';
            setTimeout(closeUserEditMessageModal, 900);
        }

        async function confirmUserMessageDelete(messageId) {
            const idInput = document.getElementById('userMsgEditId');
            const status = document.getElementById('userMsgEditStatus');
            messageId = messageId || idInput?.value;
            if (!messageId || !confirm('Delete this message? This action cannot be undone.')) return;
            if (status) status.textContent = 'Deleting...';
            const response = await fetch(`/messages/${messageId}`, {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': getMessageCsrfToken(),
                }
            });
            if (!response.ok) {
                if (status) status.textContent = 'Unable to delete message.';
                console.error('Message delete failed', response.statusText);
                return;
            }
            const bubble = document.querySelector(`.bubble[data-message-id="${messageId}"]`);
            if (bubble) bubble.remove();
            if (status) status.textContent = 'Message deleted.';
            setTimeout(closeUserEditMessageModal, 600);
        }

        // Message input — send on Enter and AJAX submit
        const msgForm = document.querySelector('.msg-panel form');
        const msgInput = document.getElementById('userMsgInput');
        const msgBody = document.getElementById('userMsgBody');

        if (msgForm) {
            msgForm.addEventListener('submit', async function(e) {
                e.preventDefault();
                if (!msgInput) return;
                const bodyValue = msgInput.value.trim();
                if (!bodyValue) return;

                const recipientId = document.getElementById('userMsgRecipientId')?.value || '';
                const token = getMessageCsrfToken();
                const response = await fetch(this.action, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': token,
                    },
                    body: JSON.stringify({ body: bodyValue, recipient_id: recipientId })
                });

                if (!response.ok) {
                    console.error('Message send failed', response.statusText);
                    return;
                }

                const data = await response.json();

                const createdAtIso = data.created_at ? new Date(data.created_at.replace(' ', 'T')) : null;
                const newDateKey = createdAtIso ? createdAtIso.toDateString() : (data.created_at || '').split(' ')[0];
                let lastDateKey = null;
                for (let i = msgBody.children.length - 1; i >= 0; i--) {
                    const child = msgBody.children[i];
                    if (child.classList.contains('date-sep')) {
                        lastDateKey = child.dataset.dateKey || child.textContent || null;
                        break;
                    }
                    if (child.classList.contains('bubble') && child.dataset.createdAt) {
                        const d = new Date(child.dataset.createdAt.replace(' ', 'T'));
                        if (!isNaN(d)) { lastDateKey = d.toDateString(); break; }
                    }
                }
                if (newDateKey && newDateKey !== lastDateKey) {
                    const sep = document.createElement('div');
                    sep.className = 'date-sep';
                    sep.dataset.dateKey = newDateKey;
                    sep.textContent = (createdAtIso) ? getDateLabel(createdAtIso) : (data.created_at_display || data.created_at || '');
                    msgBody.appendChild(sep);
                }

                const bubble = document.createElement('div');
                bubble.className = 'bubble out';
                if (data.id) bubble.dataset.messageId = data.id;
                bubble.dataset.createdAt = data.created_at || '';

                const textNode = document.createElement('span');
                textNode.textContent = data.body || bodyValue;
                bubble.appendChild(textNode);

                const time = document.createElement('div');
                time.className = 'msg-time';
                time.textContent = createdAtIso ? createdAtIso.toLocaleTimeString(undefined, { hour: 'numeric', minute: '2-digit' }) : (data.created_at_display || data.created_at || '');
                bubble.appendChild(time);

                if (data.id) {
                    const actions = document.createElement('div');
                    actions.className = 'msg-actions';
                    const editBtn = document.createElement('button');
                    editBtn.type = 'button';
                    editBtn.className = 'msg-action-btn js-edit-message';
                    editBtn.title = 'Edit message';
                    editBtn.dataset.messageId = data.id;
                    editBtn.dataset.messageBody = data.body || bodyValue;
                    editBtn.textContent = '✏️';
                    actions.appendChild(editBtn);
                    bubble.appendChild(actions);
                }

                // Append to UI
                msgBody.appendChild(bubble);
                msgInput.value = '';
                msgBody.scrollTop = msgBody.scrollHeight;

                // Update the conversation payload on the sidebar item so revisiting keeps the new message
                try {
                    const item = document.querySelector(`.msg-item[data-user-id="${recipientId}"]`);
                    if (item) {
                        let conv = {};
                        try { conv = JSON.parse(item.dataset.conversation || '{}'); } catch (e) { conv = { messages: [] }; }
                        conv.messages = conv.messages || [];
                        const newMsg = {
                            id: data.id,
                            body: data.body || bodyValue,
                            sender_id: data.sender_id,
                            sender_name: data.sender_name || '',
                            recipient_id: data.recipient_id,
                            is_read: false,
                            created_at: data.created_at,
                            created_at_display: data.created_at_display,
                        };
                        conv.messages.push(newMsg);
                        conv.lastMessage = { body: newMsg.body, created_at: newMsg.created_at };
                        item.dataset.conversation = JSON.stringify(conv);

                        // update preview and sidebar time
                        const preview = item.querySelector('.msg-preview');
                        if (preview) preview.textContent = newMsg.body.substring(0, 30);
                        const timeSpan = item.querySelector('.msg-time');
                        if (timeSpan) timeSpan.textContent = (newMsg.created_at_display) ? new Date(newMsg.created_at.replace(' ', 'T')).toLocaleTimeString(undefined, { hour: 'numeric', minute: '2-digit' }) : '';
                    }
                } catch (err) {
                    console.error('Unable to update conversation dataset', err);
                }
            });
        }

        if (msgInput) {
            msgInput.addEventListener('keydown', function(e) {
                if (e.key === 'Enter' && !e.shiftKey) {
                    e.preventDefault();
                    msgForm?.requestSubmit();
                }
            });
        }

        document.addEventListener('click', function(e) {
            const editButton = e.target.closest('.js-edit-message');
            if (!editButton) return;
            const messageId = editButton.dataset.messageId;
            const messageBody = editButton.dataset.messageBody;
            if (messageId) {
                openUserEditMessageModal(messageId, messageBody || '');
            }
        });

        // Auto-scroll message body to bottom
        if (msgBody) msgBody.scrollTop = msgBody.scrollHeight;

        function escapeHtml(str) {
            return String(str)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }
    </script>

</x-app-layout>