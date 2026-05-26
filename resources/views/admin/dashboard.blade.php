@php
use App\Models\User;
use App\Models\Event;
@endphp
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>{{ $site_name ?? 'UniPortal' }} — Admin Dashboard</title>

<link rel="preconnect" href="https://fonts.googleapis.com"/>
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@600;700;800&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>

<style>
*,*::before,*::after{margin:0;padding:0;box-sizing:border-box;}

:root{
  --bg:#f5f7fb;--surface:#ffffff;--card:#ffffff;--sidebar:#0d111f;
  --sidebar-hover:rgba(255,255,255,.08);--sidebar-active:linear-gradient(135deg,#6c63ff,#4ea8ff);
  --border:#e7eaf2;--text:#111827;--muted:#7b8198;
  --accent:#6c63ff;--green:#00c9a7;--yellow:#f5a623;--red:#f25f7e;--blue:#4ea8ff;
  --shadow:0 10px 30px rgba(15,23,42,.08);
  --scroll-thumb:#4ea8ff;--scroll-track:#e7eaf2;
}
html[data-theme="dark"]{
  --bg:#0f172a;--surface:#131c31;--card:#18233d;--sidebar:#070b14;
  --border:#28334d;--text:#f4f7ff;--muted:#a3afd1;--shadow:0 10px 30px rgba(0,0,0,.35);
  --scroll-thumb:#6c63ff;--scroll-track:#1e2a45;
}

/* ─── BLUE SCROLLBAR ─── */
*{scrollbar-width:thin;scrollbar-color:var(--scroll-thumb) var(--scroll-track);}
*::-webkit-scrollbar{width:6px;height:6px;}
*::-webkit-scrollbar-track{background:var(--scroll-track);border-radius:999px;}
*::-webkit-scrollbar-thumb{background:var(--scroll-thumb);border-radius:999px;}
*::-webkit-scrollbar-thumb:hover{background:var(--accent);}

body{font-family:'DM Sans',sans-serif;background:var(--bg);color:var(--text);overflow:hidden;}
.shell{display:flex;height:100vh;}

/* ─── SIDEBAR ─── */
.sidebar{width:260px;background:var(--sidebar);color:#fff;display:flex;flex-direction:column;}
.sb-brand{padding:24px;display:flex;align-items:center;gap:14px;border-bottom:1px solid rgba(255,255,255,.08);background:linear-gradient(135deg,#0a1628 0%,#1a3a6b 100%);}
.sb-logo{width:50px;height:50px;border-radius:16px;background:linear-gradient(135deg,#ff6b35,#f7c948);display:flex;align-items:center;justify-content:center;font-size:22px;font-weight:800;transition:transform .3s,box-shadow .3s;}
.sb-logo:hover{transform:rotate(-8deg) scale(1.1);box-shadow:0 0 24px rgba(255,107,53,.55);}
.sb-title{font-family:'Syne',sans-serif;font-size:20px;font-weight:800;}
.sb-sub{opacity:.6;font-size:12px;}
.sidebar-menu{flex:1;overflow-y:auto;padding:18px 12px;}
.sb-item{width:100%;border:none;background:none;color:rgba(255,255,255,.75);padding:14px 16px;margin-bottom:4px;border-radius:14px;cursor:pointer;font-size:15px;font-weight:600;display:flex;align-items:center;gap:14px;transition:background .2s,color .2s,transform .15s,box-shadow .2s;position:relative;overflow:hidden;}
.sb-item::before{content:'';position:absolute;inset:0;background:rgba(255,255,255,0);transition:background .2s;}
.sb-item:hover{background:var(--sidebar-hover);color:#fff;transform:translateX(4px);}
.sb-item:hover .sb-icon{transform:scale(1.2) rotate(-5deg);}
.sb-item.active{background:var(--sidebar-active);color:#fff;box-shadow:0 4px 16px rgba(108,99,255,.35);}
.sb-item.active .sb-icon{transform:scale(1.15);}
.sb-icon{font-size:18px;transition:transform .25s;display:inline-block;min-width:22px;text-align:center;position:relative;}
.sb-badge{position:absolute;top:-8px;right:-8px;background:#ef4444;color:#fff;font-size:11px;font-weight:700;padding:2px 5px;border-radius:10px;min-width:20px;text-align:center;display:none;}
.sb-badge.active{display:block;}
.logout-wrap{padding:20px;border-top:1px solid rgba(255,255,255,.08);}
.logout-btn{width:100%;border:none;background:rgba(242,95,126,.15);color:#ff8ca4;padding:14px;border-radius:14px;cursor:pointer;font-weight:700;transition:background .2s,color .2s,transform .15s,box-shadow .2s;display:flex;align-items:center;justify-content:center;gap:10px;}
.logout-btn:hover{background:#f25f7e;color:#fff;transform:scale(1.02);box-shadow:0 4px 16px rgba(242,95,126,.4);}

/* ─── MAIN ─── */
.main{flex:1;display:flex;flex-direction:column;overflow:hidden;}

/* ─── TOPBAR ─── */
.topbar{height:80px;background:linear-gradient(135deg,#1a1040 0%,#2d1b69 50%,#1a3a5c 100%);border-bottom:1px solid rgba(255,255,255,.08);padding:0 28px;display:flex;align-items:center;justify-content:space-between;}
.topbar-left h2{color:#ffffff !important;}
.topbar-left p{color:rgba(255,255,255,.6) !important;}
.theme-btn{background:rgba(255,255,255,.1) !important;border-color:rgba(255,255,255,.15) !important;color:#fff !important;}
.theme-btn:hover{background:rgba(255,255,255,.2) !important;border-color:rgba(255,255,255,.3) !important;}
.profile{background:rgba(255,255,255,.1) !important;border-color:rgba(255,255,255,.15) !important;}
.profile:hover{border-color:rgba(255,255,255,.35) !important;}
.profile-info strong{color:#fff !important;}
.profile-info span{color:rgba(255,255,255,.6) !important;}
.topbar-left h2{font-family:'Syne',sans-serif;font-size:28px;}
.topbar-left p{color:var(--muted);font-size:14px;margin-top:4px;}
.top-actions{display:flex;align-items:center;gap:16px;}
.theme-btn{width:46px;height:46px;border-radius:14px;border:1px solid var(--border);background:var(--card);color:var(--text);cursor:pointer;font-size:18px;transition:transform .2s,box-shadow .2s,border-color .2s;}
.theme-btn:hover{transform:rotate(20deg) scale(1.1);box-shadow:0 4px 14px rgba(108,99,255,.2);border-color:var(--accent);}
.profile{display:flex;align-items:center;gap:12px;background:var(--card);border:1px solid var(--border);padding:8px 14px;border-radius:16px;box-shadow:var(--shadow);transition:box-shadow .2s,border-color .2s;}
.profile:hover{box-shadow:0 6px 24px rgba(108,99,255,.15);border-color:var(--accent);}
.profile-avatar{width:42px;height:42px;border-radius:50%;background:linear-gradient(135deg,#6c63ff,#4ea8ff);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:800;transition:transform .25s;}
.profile:hover .profile-avatar{transform:scale(1.08);}
.profile-info strong{display:block;font-size:14px;}
.profile-info span{color:var(--muted);font-size:12px;}

/* ─── PAGE ─── */
.page-content{flex:1;overflow-y:auto;padding:28px;}
.page-section{display:none;animation:fadeSlideIn .32s cubic-bezier(.22,.68,0,1.2);}
.page-section.active{display:block;}
@keyframes fadeSlideIn{
  from{opacity:0;transform:translateY(14px);}
  to{opacity:1;transform:translateY(0);}
}

/* ─── STATS ─── */
.stat-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:20px;margin-bottom:24px;}
.stat-card{background:var(--card);border:1px solid var(--border);border-radius:22px;padding:24px;box-shadow:var(--shadow);transition:transform .25s,box-shadow .25s,border-color .25s;}
.stat-card:hover{transform:translateY(-6px);box-shadow:0 16px 40px rgba(108,99,255,.14);border-color:rgba(108,99,255,.3);}
.stat-icon{width:52px;height:52px;border-radius:16px;display:flex;align-items:center;justify-content:center;font-size:22px;margin-bottom:18px;transition:transform .3s;}
.stat-card:hover .stat-icon{transform:scale(1.15) rotate(-6deg);}
.stat-title{color:var(--muted);font-size:14px;}
.stat-value{font-size:38px;font-weight:800;font-family:'Syne',sans-serif;margin-top:10px;}

/* ─── GRID ─── */
.grid-2{display:grid;grid-template-columns:2fr 1fr;gap:22px;}
.card{background:var(--card);border:1px solid var(--border);border-radius:22px;overflow:hidden;box-shadow:var(--shadow);transition:box-shadow .25s,border-color .25s;}
.card:hover{box-shadow:0 14px 36px rgba(15,23,42,.12);border-color:rgba(108,99,255,.18);}
.card-header{padding:20px 24px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;}
.card-title{font-size:18px;font-family:'Syne',sans-serif;font-weight:700;}
.card-body{padding:24px;}

/* ─── TABLE ─── */
table{width:100%;border-collapse:collapse;}
th,td{padding:16px 20px;border-bottom:1px solid var(--border);}
th{text-align:left;color:var(--muted);font-size:12px;text-transform:uppercase;letter-spacing:.06em;}
tbody tr{transition:background .18s;}
tbody tr:hover{background:rgba(108,99,255,.05);}
tbody tr:hover td{color:var(--text);}
.user-cell{display:flex;align-items:center;gap:12px;}
.user-avatar{width:42px;height:42px;border-radius:50%;background:linear-gradient(135deg,#6c63ff,#4ea8ff);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;transition:transform .25s,box-shadow .25s;flex-shrink:0;}
tbody tr:hover .user-avatar{transform:scale(1.08);box-shadow:0 4px 12px rgba(108,99,255,.3);}
.badge{display:inline-flex;align-items:center;justify-content:center;padding:6px 14px;border-radius:999px;font-size:12px;font-weight:700;transition:transform .2s;}
.badge:hover{transform:scale(1.05);}
.approved{background:rgba(0,201,167,.15);color:var(--green);}
.pending{background:rgba(245,166,35,.15);color:var(--yellow);}
.disapproved{background:rgba(242,95,126,.15);color:var(--red);}
.published{background:rgba(78,168,255,.15);color:var(--blue);}
.active-badge{background:rgba(0,201,167,.15);color:var(--green);}

/* ─── BUTTONS ─── */
.actions{display:flex;gap:8px;flex-wrap:wrap;}
.btn{border:none;padding:8px 12px;border-radius:10px;cursor:pointer;font-size:12px;font-weight:700;transition:transform .18s,box-shadow .18s,opacity .18s;}
.btn:hover{transform:translateY(-2px);box-shadow:0 4px 12px rgba(0,0,0,.1);}
.btn:active{transform:scale(.96);}
.btn-approve{background:rgba(0,201,167,.12);color:var(--green);}
.btn-approve:hover{background:rgba(0,201,167,.25);box-shadow:0 4px 12px rgba(0,201,167,.2);}
.btn-disapprove{background:rgba(245,166,35,.18);color:#d4850a;border:1px solid rgba(245,166,35,.35);}
html[data-theme="dark"] .btn-disapprove{background:rgba(245,166,35,.2);color:#f5a623;border:1px solid rgba(245,166,35,.4);}
.btn-disapprove:hover{background:rgba(245,166,35,.32);box-shadow:0 4px 12px rgba(245,166,35,.25);border-color:rgba(245,166,35,.6);}
.btn-delete{background:rgba(242,95,126,.12);color:var(--red);}
.btn-delete:hover{background:rgba(242,95,126,.25);box-shadow:0 4px 12px rgba(242,95,126,.2);}
.btn-primary{background:rgba(108,99,255,.12);color:var(--accent);}
.btn-primary:hover{background:rgba(108,99,255,.25);box-shadow:0 4px 12px rgba(108,99,255,.2);}
.btn-blue{background:rgba(78,168,255,.12);color:var(--blue);}
.btn-blue:hover{background:rgba(78,168,255,.25);box-shadow:0 4px 12px rgba(78,168,255,.2);}

/* ─── ACTIVITY ─── */
.activity-item{padding:18px 0;border-bottom:1px solid var(--border);transition:padding-left .2s;}
.activity-item:hover{padding-left:8px;}
.activity-item:last-child{border-bottom:none;}
.activity-item strong{display:block;margin-bottom:6px;}
.activity-item span{color:var(--muted);font-size:13px;}

/* ─── SECTION HEADER ─── */
.section-header{margin-bottom:24px;display:flex;align-items:center;justify-content:space-between;}
.section-header h3{font-family:'Syne',sans-serif;font-size:22px;}
.section-header p{color:var(--muted);font-size:14px;margin-top:4px;}
.btn-new{border:none;background:linear-gradient(135deg,#6c63ff,#4ea8ff);color:#fff;padding:12px 22px;border-radius:14px;cursor:pointer;font-size:14px;font-weight:700;transition:transform .2s,box-shadow .2s,opacity .2s;}
.btn-new:hover{transform:translateY(-2px);box-shadow:0 8px 24px rgba(108,99,255,.35);opacity:.95;}
.btn-new:active{transform:scale(.97);}

/* ─── FORM ELEMENTS ─── */
.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px;}
.form-field{display:flex;flex-direction:column;gap:8px;}
.form-field label{font-size:13px;color:var(--muted);font-weight:600;}
.form-field input,.form-field select,.form-field textarea{background:var(--bg);border:1px solid var(--border);border-radius:12px;padding:12px 16px;color:var(--text);font-size:14px;font-family:'DM Sans',sans-serif;outline:none;transition:border-color .2s,box-shadow .2s;}
.form-field input:focus,.form-field select:focus,.form-field textarea:focus{border-color:var(--accent);box-shadow:0 0 0 3px rgba(108,99,255,.12);}
.form-field input:hover,.form-field select:hover,.form-field textarea:hover{border-color:rgba(108,99,255,.4);}
.form-field textarea{resize:vertical;min-height:100px;}
.btn-submit{border:none;background:linear-gradient(135deg,#6c63ff,#4ea8ff);color:#fff;padding:14px 28px;border-radius:14px;cursor:pointer;font-size:15px;font-weight:700;transition:transform .2s,box-shadow .2s;}
.btn-submit:hover{transform:translateY(-2px);box-shadow:0 8px 24px rgba(108,99,255,.35);}
.btn-submit:active{transform:scale(.97);}

/* ─── NOTIFICATION ITEM ─── */
.notif-item{padding:18px;border-radius:16px;border:1px solid var(--border);margin-bottom:12px;display:flex;gap:16px;align-items:flex-start;transition:transform .2s,box-shadow .2s,border-color .2s;}
.notif-item:hover{transform:translateX(4px);box-shadow:0 6px 20px rgba(108,99,255,.1);border-color:rgba(108,99,255,.25);}
.notif-icon{width:44px;height:44px;border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0;transition:transform .25s;}
.notif-item:hover .notif-icon{transform:scale(1.12) rotate(-5deg);}
.notif-body strong{display:block;margin-bottom:4px;font-size:15px;}
.notif-body span{color:var(--muted);font-size:13px;}
.notif-time{color:var(--muted);font-size:12px;margin-top:6px;display:block;}

/* ─── ANALYTICS ─── */
.analytics-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:20px;margin-bottom:24px;}
.chart-placeholder{background:var(--card);border:1px solid var(--border);border-radius:22px;padding:24px;box-shadow:var(--shadow);min-height:200px;display:flex;flex-direction:column;gap:12px;}
.bar-wrap{display:flex;flex-direction:column;gap:10px;}
.bar-row{display:flex;align-items:center;gap:12px;}
.bar-label{width:80px;font-size:12px;color:var(--muted);}
.bar-track{flex:1;background:var(--border);border-radius:999px;height:10px;overflow:hidden;}
.bar-fill{height:100%;border-radius:999px;transition:width .6s cubic-bezier(.22,.68,0,1.2);}
.bar-val{width:40px;font-size:12px;font-weight:700;text-align:right;}

/* ─── LOG ─── */
.log-item{display:flex;gap:16px;padding:14px 0;border-bottom:1px solid var(--border);align-items:flex-start;transition:padding-left .2s;}
.log-item:hover{padding-left:6px;}
.log-icon{width:36px;height:36px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:16px;flex-shrink:0;transition:transform .25s;}
.log-item:hover .log-icon{transform:scale(1.12);}
.log-body strong{font-size:14px;display:block;}
.log-body span{font-size:12px;color:var(--muted);}

/* ─── MESSAGE ─── */
.msg-layout{display:grid;grid-template-columns:280px 1fr;gap:0;height:calc(100vh - 136px);border-radius:22px;overflow:hidden;border:1px solid var(--border);align-items:flex-start;}
.msg-list{background:var(--card);border-right:1px solid var(--border);overflow-y:auto;overflow-x:hidden;max-height:100%;min-height:0;}
.msg-item{padding:16px 20px;cursor:pointer;border-bottom:1px solid var(--border);transition:background .2s,padding-left .2s,border-left .2s;}
.msg-item:hover{background:rgba(108,99,255,.07);padding-left:24px;}
.msg-item.active{background:rgba(108,99,255,.1);border-left:3px solid var(--accent);padding-left:20px;}
.msg-item strong{display:block;font-size:14px;}
.msg-item span{font-size:12px;color:var(--muted);}
/* Unread item styling */
.msg-item.has-unread{border-left:3px solid #ef4444;padding-left:20px;}
.msg-item.has-unread strong{color:var(--text);}
.msg-badge{display:inline-flex;align-items:center;justify-content:center;min-width:22px;height:22px;padding:0 6px;border-radius:11px;background:#ef4444;color:#fff;font-size:11px;font-weight:700;flex-shrink:0;}
.msg-item-row{display:flex;align-items:flex-start;justify-content:space-between;gap:8px;}
.msg-item-text{flex:1;min-width:0;}
.msg-panel{background:var(--card);display:flex;flex-direction:column;height:100%;}
.msg-header{padding:20px 24px;border-bottom:1px solid var(--border);display:flex;align-items:center;gap:12px;}
.msg-header-avatar{width:38px;height:38px;border-radius:50%;background:linear-gradient(135deg,#6c63ff,#4ea8ff);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:15px;flex-shrink:0;}
.msg-header-info strong{display:block;font-size:15px;font-weight:700;}
.msg-header-info span{font-size:12px;color:var(--muted);}
.msg-body{padding:20px 24px;overflow-y:auto;height:400px;}
..msg-wrapper{display:flex;margin-bottom:8px;gap:8px;}
.msg-wrapper.sent{justify-content:flex-end;}
.msg-wrapper.received{justify-content:flex-start;}
.msg-content{display:flex;flex-direction:column;gap:3px;max-width:95%;min-width:0;}
.msg-wrapper.sent .msg-content{align-items:flex-end;}
.msg-wrapper.received .msg-content{align-items:flex-start;}
.msg-label{font-size:11px;color:var(--muted);font-weight:600;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:2px;}
.msg-wrapper.sent .msg-label{color:#2563eb;}
.bubble{padding:12px 16px;font-size:14px;line-height:1.7;transition:transform .18s;word-break:normal;overflow-wrap:break-word;white-space:pre-wrap;max-width:100%;}
.bubble:hover{transform:none;}
.bubble.in{background:none;color:#dc2626;border:none;border-radius:18px;align-self:flex-start;}
.bubble.out{background:none;color:#10b981;border:none;border-radius:18px;align-self:flex-end;}
.msg-time{font-size:11px;color:var(--muted);margin-top:2px;}
.msg-wrapper.sent .msg-time{color:rgba(16,185,129,.8);}
.msg-date-separator{margin:18px auto 12px;display:block;width:max-content;padding:4px 14px;border-radius:999px;background:rgba(107,114,128,.09);color:var(--muted);font-size:12px;letter-spacing:0.4px;text-align:center;}
.msg-input-row{padding:16px 24px;border-top:1px solid var(--border);display:flex;gap:12px;align-items:center;}
.msg-input{flex:1;background:var(--bg);border:1px solid var(--border);border-radius:14px;padding:12px 16px;color:var(--text);font-family:'DM Sans',sans-serif;font-size:14px;outline:none;transition:border-color .2s,box-shadow .2s;}
.msg-input:focus{border-color:var(--accent);box-shadow:0 0 0 3px rgba(108,99,255,.12);}
.msg-send{border:none;background:linear-gradient(135deg,#6c63ff,#4ea8ff);color:#fff;padding:12px 22px;border-radius:14px;cursor:pointer;font-weight:700;font-size:14px;transition:transform .18s,box-shadow .18s;white-space:nowrap;}
.msg-send:hover{transform:translateY(-2px);box-shadow:0 6px 18px rgba(108,99,255,.35);}
.msg-send:hover{transform:translateY(-2px);box-shadow:0 6px 18px rgba(108,99,255,.35);}
/* Unread dot indicator on bubble */
.unread-dot{width:8px;height:8px;background:#ef4444;border-radius:50%;display:inline-block;margin-left:6px;vertical-align:middle;}

/* ─── EDIT MSG BTN ─── */
.edit-msg-btn{border:none;background:rgba(255,255,255,.2);color:#fff;padding:4px 10px;border-radius:8px;cursor:pointer;font-size:11px;margin-top:6px;display:inline-block;transition:background .2s;}
.edit-msg-btn:hover{background:rgba(255,255,255,.35);}

/* ─── MEDIA ─── */
.media-grid{display:grid;grid-template-columns:repeat(5,1fr);gap:16px;}
.media-card{background:var(--card);border:1px solid var(--border);border-radius:18px;overflow:hidden;box-shadow:var(--shadow);transition:transform .25s,box-shadow .25s,border-color .25s;cursor:pointer;}
.media-card:hover{transform:translateY(-6px) scale(1.02);box-shadow:0 16px 36px rgba(108,99,255,.15);border-color:rgba(108,99,255,.3);}
.media-thumb{width:100%;aspect-ratio:1;display:flex;align-items:center;justify-content:center;font-size:40px;background:var(--bg);transition:font-size .25s;}
.media-card:hover .media-thumb{font-size:46px;}
.media-info{padding:12px;}
.media-info strong{font-size:13px;display:block;}
.media-info span{font-size:11px;color:var(--muted);}

/* ─── TICKET ─── */
.ticket-card{background:var(--card);border:1px solid var(--border);border-radius:18px;padding:20px;margin-bottom:14px;display:flex;justify-content:space-between;align-items:center;transition:transform .22s,box-shadow .22s,border-color .22s;}
.ticket-card:hover{transform:translateX(6px);box-shadow:0 8px 28px rgba(108,99,255,.12);border-color:rgba(108,99,255,.25);}
.ticket-info strong{display:block;font-size:16px;}
.ticket-info span{font-size:13px;color:var(--muted);}
.ticket-meta{text-align:right;}
.ticket-meta strong{font-size:20px;font-family:'Syne',sans-serif;color:var(--accent);}
.ticket-meta span{font-size:12px;color:var(--muted);display:block;}

/* ─── PAYMENT ─── */
.payment-row{display:flex;justify-content:space-between;align-items:center;padding:16px 0;border-bottom:1px solid var(--border);transition:padding-left .2s;}
.payment-row:hover{padding-left:8px;}
.payment-row:last-child{border-bottom:none;}

/* ─── SETTINGS ─── */
.settings-grid{display:grid;grid-template-columns:1fr 1fr;gap:20px;}
.setting-card{background:var(--card);border:1px solid var(--border);border-radius:22px;padding:24px;box-shadow:var(--shadow);transition:box-shadow .25s,border-color .25s;}
.setting-card:hover{box-shadow:0 12px 30px rgba(108,99,255,.1);border-color:rgba(108,99,255,.2);}
.setting-card h4{font-size:16px;font-family:'Syne',sans-serif;margin-bottom:18px;}
.toggle-row{display:flex;justify-content:space-between;align-items:center;padding:12px 0;border-bottom:1px solid var(--border);transition:padding-left .2s;}
.toggle-row:hover{padding-left:6px;}
.toggle-row:last-child{border-bottom:none;}
.toggle-row span{font-size:14px;}
.toggle{width:44px;height:24px;border-radius:999px;background:var(--border);border:none;cursor:pointer;position:relative;transition:background .25s,box-shadow .2s;}
.toggle.on{background:var(--green);}
.toggle:hover{box-shadow:0 0 0 4px rgba(0,201,167,.15);}
.toggle.on:hover{box-shadow:0 0 0 4px rgba(0,201,167,.2);}
.toggle::after{content:'';position:absolute;width:18px;height:18px;background:#fff;border-radius:50%;top:3px;left:3px;transition:left .25s;}
.toggle.on::after{left:23px;}

/* ─── SECURITY ─── */
.security-item{display:flex;justify-content:space-between;align-items:center;padding:18px 0;border-bottom:1px solid var(--border);transition:padding-left .2s;}
.security-item:hover{padding-left:6px;}
.security-item:last-child{border-bottom:none;}
.security-info strong{display:block;font-size:15px;}
.security-info span{font-size:13px;color:var(--muted);}

/* ─── PALETTE PICKER ─── */
.pal-swatch{width:28px;height:28px;border-radius:50%;cursor:pointer;border:2px solid transparent;transition:transform .2s,border-color .2s,box-shadow .2s;}
.pal-swatch:hover{transform:scale(1.2);box-shadow:0 0 0 3px rgba(255,255,255,.3);}
.pal-swatch.active{border-color:#fff;box-shadow:0 0 0 3px rgba(108,99,255,.5);transform:scale(1.1);}
.top-preset{border:none;color:#fff;padding:7px 12px;border-radius:10px;cursor:pointer;font-size:12px;font-weight:700;text-align:left;transition:opacity .2s,transform .15s;}
.top-preset:hover{opacity:.85;transform:translateX(3px);}

/* ─── HIDDEN LOGOUT FORM ─── */
#logoutForm{display:none;}

/* ─── RESPONSIVE ─── */
@media(max-width:1200px){.stat-grid{grid-template-columns:repeat(2,1fr);}.grid-2{grid-template-columns:1fr;}}
@media(max-width:768px){.sidebar{display:none;}.stat-grid{grid-template-columns:1fr;}.page-content{padding:18px;}.topbar{padding:0 18px;}}
</style>
</head>

<body>
<div class="shell">

  <!-- SIDEBAR -->
  <aside class="sidebar">
    <div class="sb-brand">
      <div class="sb-logo">U</div>
      <div>
        <div class="sb-title">{{ $site_name ?? 'UniPortal' }}</div>
        <div class="sb-sub">Laravel Admin Panel</div>
      </div>
    </div>

    <div class="sidebar-menu">
      <button class="sb-item active" data-page="dashboard" data-title="Admin Dashboard" data-sub="Welcome back, manage your university portal."><span class="sb-icon">🏠</span> Dashboard</button>
      <button class="sb-item" data-page="approvals" data-title="Event Approvals" data-sub="Review and approve pending event requests."><span class="sb-icon">📋</span> Event Approvals</button>
      <button class="sb-item" data-page="events" data-title="Events Management" data-sub="Create, edit, and manage all university events."><span class="sb-icon">📅</span> Events Management</button>
      <button class="sb-item" data-page="users" data-title="User Management" data-sub="Manage all registered users and their roles."><span class="sb-icon">👥</span> User Management</button>
      <button class="sb-item" data-page="organizers" data-title="Organizers" data-sub="Review and manage organizer applications."><span class="sb-icon">🏢</span> Organizers</button>
      <button class="sb-item" data-page="notifications" data-title="Notifications" data-sub="Send and manage platform notifications."><span class="sb-icon">🔔</span> Notifications</button>
      <button class="sb-item" data-page="analytics" data-title="Reports & Analytics" data-sub="View performance metrics and engagement reports."><span class="sb-icon">📊</span> Reports & Analytics</button>
      <button class="sb-item" data-page="logs" data-title="Activity Logs" data-sub="Track all admin and user activity on the platform."><span class="sb-icon">📝</span> Activity Logs</button>
      <button class="sb-item" data-page="messages" data-title="Messages" data-sub="Read and respond to user messages.">
        <span class="sb-icon">
          💬<span class="sb-badge {{ $totalUnreadMessages > 0 ? 'active' : '' }}" id="msgBadge">{{ $totalUnreadMessages > 0 ? $totalUnreadMessages : '' }}</span>
        </span> Messages
      </button>
      <button class="sb-item" data-page="media" data-title="Media Library" data-sub="Manage uploaded images and files."><span class="sb-icon">📁</span> Media Library</button>
      <button class="sb-item" data-page="tickets" data-title="Tickets" data-sub="View and manage event ticket records."><span class="sb-icon">🎟</span> Tickets</button>
      <button class="sb-item" data-page="payments" data-title="Payments" data-sub="Monitor transactions and payment records."><span class="sb-icon">💳</span> Payments</button>
      <button class="sb-item" data-page="website" data-title="Website Settings" data-sub="Configure public-facing website options."><span class="sb-icon">🌐</span> Website Settings</button>
      <button class="sb-item" data-page="security" data-title="Security" data-sub="Manage access control, roles, and security settings."><span class="sb-icon">🔐</span> Security</button>
      <button class="sb-item" data-page="settings" data-title="System Settings" data-sub="Configure system preferences and global settings."><span class="sb-icon">⚙️</span> System Settings</button>
    </div>

    <div class="logout-wrap">
      <form id="logoutForm" method="POST" action="{{ route('logout') }}">
        @csrf
      </form>
      <button class="logout-btn" onclick="handleLogout()"><span>🚪</span> Logout</button>
    </div>
  </aside>

  <!-- MAIN -->
  <div class="main">
    <div class="topbar">
      <div class="topbar-left">
        <h2 id="pageTitle">Admin Dashboard</h2>
        <p id="pageSub">Welcome back, manage your university portal.</p>
      </div>
      <div class="top-actions">
        <!-- COLOUR PALETTE PICKER -->
        <div style="position:relative;">
          <button class="theme-btn" id="paletteBtn" onclick="togglePalette()" title="Choose accent colour">🎨</button>
          <div id="paletteDrop" style="display:none;position:absolute;top:54px;right:0;background:var(--surface);border:1px solid var(--border);border-radius:16px;padding:14px;box-shadow:0 16px 40px rgba(0,0,0,.18);z-index:999;width:220px;">
            <div style="font-size:12px;font-weight:700;color:var(--muted);margin-bottom:10px;letter-spacing:.06em;">ACCENT COLOUR</div>
            <div style="display:grid;grid-template-columns:repeat(5,1fr);gap:8px;margin-bottom:14px;">
              <div class="pal-swatch accent-swatch" data-accent="#6c63ff" data-blue="#4ea8ff" style="background:#6c63ff;" title="Purple"></div>
              <div class="pal-swatch accent-swatch" data-accent="#00c9a7" data-blue="#00e5bf" style="background:#00c9a7;" title="Teal"></div>
              <div class="pal-swatch accent-swatch" data-accent="#f5a623" data-blue="#f7c948" style="background:#f5a623;" title="Amber"></div>
              <div class="pal-swatch accent-swatch" data-accent="#f25f7e" data-blue="#ff8ca4" style="background:#f25f7e;" title="Rose"></div>
              <div class="pal-swatch accent-swatch" data-accent="#4ea8ff" data-blue="#82c4ff" style="background:#4ea8ff;" title="Blue"></div>
              <div class="pal-swatch accent-swatch" data-accent="#e040fb" data-blue="#ea80fc" style="background:#e040fb;" title="Violet"></div>
              <div class="pal-swatch accent-swatch" data-accent="#ff6b35" data-blue="#ff9a6c" style="background:#ff6b35;" title="Orange"></div>
              <div class="pal-swatch accent-swatch" data-accent="#00bcd4" data-blue="#4dd0e1" style="background:#00bcd4;" title="Cyan"></div>
              <div class="pal-swatch accent-swatch" data-accent="#43a047" data-blue="#66bb6a" style="background:#43a047;" title="Green"></div>
              <div class="pal-swatch accent-swatch" data-accent="#ef5350" data-blue="#ef9a9a" style="background:#ef5350;" title="Red"></div>
            </div>

            <div style="font-size:12px;font-weight:700;color:var(--muted);margin-bottom:10px;letter-spacing:.06em;">PAGE BACKGROUND</div>
            <div style="display:grid;grid-template-columns:repeat(5,1fr);gap:8px;margin-bottom:6px;">
              <div class="pal-swatch bg-swatch" data-bg="#f5f7fb" style="background:#f5f7fb;border:2px solid #bbb;" title="Default Light"></div>
              <div class="pal-swatch bg-swatch" data-bg="#c7d8f8" style="background:#c7d8f8;" title="Blue"></div>
              <div class="pal-swatch bg-swatch" data-bg="#d5c8f7" style="background:#d5c8f7;" title="Lavender"></div>
              <div class="pal-swatch bg-swatch" data-bg="#b8f0da" style="background:#b8f0da;" title="Mint"></div>
              <div class="pal-swatch bg-swatch" data-bg="#fcd9a0" style="background:#fcd9a0;" title="Amber"></div>
              <div class="pal-swatch bg-swatch" data-bg="#f9b8c8" style="background:#f9b8c8;" title="Blush"></div>
              <div class="pal-swatch bg-swatch" data-bg="#a8dff5" style="background:#a8dff5;" title="Sky"></div>
              <div class="pal-swatch bg-swatch" data-bg="#e8e0c8" style="background:#e8e0c8;" title="Cream"></div>
              <div class="pal-swatch bg-swatch" data-bg="#b8dba8" style="background:#b8dba8;" title="Sage"></div>
              <div class="pal-swatch bg-swatch" data-bg="#f7b8a0" style="background:#f7b8a0;" title="Peach"></div>
            </div>
            <div style="display:grid;grid-template-columns:repeat(5,1fr);gap:8px;margin-bottom:14px;">
              <div class="pal-swatch bg-swatch" data-bg="#1a1a4e" style="background:#1a1a4e;border:2px solid #3a3aaa;" title="Dark Navy"></div>
              <div class="pal-swatch bg-swatch" data-bg="#2d1b4e" style="background:#2d1b4e;border:2px solid #7c4dcc;" title="Deep Violet"></div>
              <div class="pal-swatch bg-swatch" data-bg="#1a3a1a" style="background:#1a3a1a;border:2px solid #3a8a3a;" title="Dark Forest"></div>
              <div class="pal-swatch bg-swatch" data-bg="#3a1a1a" style="background:#3a1a1a;border:2px solid #aa3a3a;" title="Dark Crimson"></div>
              <div class="pal-swatch bg-swatch" data-bg="#1a3040" style="background:#1a3040;border:2px solid #3a88bb;" title="Dark Ocean"></div>
              <div class="pal-swatch bg-swatch" data-bg="#2e1a00" style="background:#2e1a00;border:2px solid #a05a00;" title="Dark Amber"></div>
              <div class="pal-swatch bg-swatch" data-bg="#002e2e" style="background:#002e2e;border:2px solid #00908a;" title="Dark Teal"></div>
              <div class="pal-swatch bg-swatch" data-bg="#1e1e3a" style="background:#1e1e3a;border:2px solid #5a5ab0;" title="Midnight Blue"></div>
              <div class="pal-swatch bg-swatch" data-bg="#2a1a2e" style="background:#2a1a2e;border:2px solid #8a3aaa;" title="Dark Plum"></div>
              <div class="pal-swatch bg-swatch" data-bg="#1a2a10" style="background:#1a2a10;border:2px solid #5a8a30;" title="Dark Olive"></div>
            </div>

            <div style="font-size:12px;font-weight:700;color:var(--muted);margin-bottom:10px;letter-spacing:.06em;">TOPBAR STYLE</div>
            <div style="display:flex;flex-direction:column;gap:6px;">
              <button class="top-preset" data-grad="linear-gradient(135deg,#1a1040 0%,#2d1b69 50%,#1a3a5c 100%)" style="background:linear-gradient(135deg,#1a1040,#2d1b69,#1a3a5c);">Purple Night</button>
              <button class="top-preset" data-grad="linear-gradient(135deg,#0a2e1a 0%,#0d4a2a 100%)" style="background:linear-gradient(135deg,#0a2e1a,#0d4a2a);">Forest Dark</button>
              <button class="top-preset" data-grad="linear-gradient(135deg,#1a1a2e 0%,#16213e 50%,#0f3460 100%)" style="background:linear-gradient(135deg,#1a1a2e,#16213e,#0f3460);">Ocean Deep</button>
              <button class="top-preset" data-grad="linear-gradient(135deg,#2c1810 0%,#4a2c17 50%,#7c4a1e 100%)" style="background:linear-gradient(135deg,#2c1810,#4a2c17,#7c4a1e);">Warm Ember</button>
              <button class="top-preset" data-grad="linear-gradient(135deg,#0d0d0d 0%,#1a1a1a 100%)" style="background:linear-gradient(135deg,#0d0d0d,#1a1a1a);">Pure Black</button>
            </div>
          </div>
        </div>
        <button class="theme-btn" id="themeToggle" onclick="toggleTheme()">🌙</button>
        <div class="profile">
          <div class="profile-avatar">A</div>
          <div class="profile-info">
            <strong>Admin User</strong>
            <span>Super Administrator</span>
          </div>
        </div>
      </div>
    </div>

    <div class="page-content">

      <!-- DASHBOARD -->
      <div class="page-section {{ ($activePage ?? 'dashboard') === 'dashboard' ? 'active' : '' }}" id="page-dashboard">
        <div class="stat-grid">
          <div class="stat-card">
            <div class="stat-icon" style="background:rgba(108,99,255,.15)">👥</div>
            <div class="stat-title">Total Users</div>
            <div class="stat-value" style="color:var(--accent)">{{ $stats['total_users'] }}</div>
          </div>
          <div class="stat-card">
            <div class="stat-icon" style="background:rgba(0,201,167,.15)">✅</div>
            <div class="stat-title">Approved Users</div>
            <div class="stat-value" style="color:var(--green)">{{ $stats['approved_users'] }}</div>
          </div>
          <div class="stat-card">
            <div class="stat-icon" style="background:rgba(245,166,35,.15)">⏳</div>
            <div class="stat-title">Pending Users</div>
            <div class="stat-value" style="color:var(--yellow)">{{ $stats['pending_users'] }}</div>
          </div>
          <div class="stat-card">
            <div class="stat-icon" style="background:rgba(78,168,255,.15)">🎉</div>
            <div class="stat-title">Events Published</div>
            <div class="stat-value" style="color:var(--blue)">{{ $stats['total_events'] }}</div>
          </div>
        </div>
        <div class="grid-2">
          <div class="card">
            <div class="card-header"><div class="card-title">User Management</div></div>
            <div class="card-body">
              <table>
                <thead><tr><th>User</th><th>Role</th><th>Status</th><th>Reason</th><th>Actions</th></tr></thead>
                <tbody>
                @forelse($recentUsers->take(5) as $user)
                  <tr>
                    <td><div class="user-cell"><div class="user-avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</div><div><strong>{{ $user->name }}</strong><div style="font-size:12px;color:var(--muted)">{{ $user->email }}</div></div></div></td>
                    <td>{{ $user->role_label }}</td>
                    <td><span class="badge {{ $user->approval_status }}">{{ ucfirst($user->approval_status) }}</span></td>
                    <td style="max-width:220px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;color:var(--muted);font-size:13px;" title="{{ $user->disapproval_reason }}">
                        @if($user->disapproval_reason)
                          <span style="margin-right:6px;">📝</span>{{ $user->disapproval_reason }}
                        @else
                          —
                        @endif
                    </td>
                    <td>
                      <div class="actions">
                        @if($user->approval_status !== 'approved' && $user->role !== 'admin')
                        <form method="POST" action="{{ route('admin.users.approve', $user->id) }}" style="display:inline;">
                          @csrf @method('PATCH')
                          <button type="submit" class="btn btn-approve">Approve</button>
                        </form>
                        @endif
                        @if($user->approval_status !== 'disapproved' && $user->role !== 'admin')
                          <button type="button" class="btn btn-disapprove" onclick="openUserRejectModal({{ $user->id }}, '{{ addslashes($user->name) }}')">Disapprove</button>
                        @endif
                        @if($user->role !== 'admin')
                        <form method="POST" action="{{ route('admin.users.delete', $user->id) }}" style="display:inline;" onsubmit="return confirm('Delete {{ addslashes($user->name) }}?');">
                          @csrf @method('DELETE')
                          <button type="submit" class="btn btn-delete">Delete</button>
                        </form>
                        @endif
                      </div>
                    </td>
                  </tr>
                @empty
                  <tr><td colspan="5" style="text-align:center;color:var(--muted);padding:24px;">No users found yet.</td></tr>
                @endforelse
                </tbody>
              </table>
            </div>
          </div>
          <div class="card">
            <div class="card-header"><div class="card-title">Recent Activity</div></div>
            <div class="card-body">
              @php
                $recentActivity = [];
                foreach($recentUsers->take(5) as $user) {
                  $recentActivity[] = ['icon'=>'👤','title'=>'User Registered','description'=>$user->name.' registered as '.ucfirst(str_replace('_',' ',$user->role))];
                }
                foreach($pendingEvents->take(3) as $event) {
                  $recentActivity[] = ['icon'=>'📅','title'=>'Event Created','description'=>'Event "'.$event->title.'" created by '.($event->organizer->name ?? 'Unknown')];
                }
              @endphp
              @forelse($recentActivity as $activity)
              <div class="activity-item"><strong>{{ $activity['icon'] }} {{ $activity['title'] }}</strong><span>{{ $activity['description'] }}</span></div>
              @empty
              <div class="activity-item" style="color:#999;">No recent activity</div>
              @endforelse
            </div>
          </div>
        </div>
      </div>

      <!-- EVENT APPROVALS -->
      <div class="page-section" id="page-approvals">
        <div class="section-header"><div><h3>Event Approvals</h3><p>Review pending event submissions from organizers.</p></div></div>
        <div class="card">
          <div class="card-header"><div class="card-title">Pending Approvals</div><span class="badge pending">{{ count($pendingEvents) }} Pending</span></div>
          <div class="card-body">
            <table>
              <thead><tr><th>Event</th><th>Organizer</th><th>Date</th><th>Status</th><th>Actions</th></tr></thead>
              <tbody>
                @forelse($pendingEvents as $event)
                <tr>
                  <td><strong>{{ $event->title }}</strong></td>
                  <td>{{ $event->organizer->name ?? $event->organizer_name }}</td>
                  <td>{{ $event->event_date->format('M d, Y') ?? 'N/A' }}</td>
                  <td><span class="badge pending">Draft</span></td>
                  <td>
                    <div class="actions">
                      <form method="POST" action="{{ route('admin.events.approve', $event->id) }}" style="display:inline;">
                        @csrf @method('PATCH')
                        <button type="submit" class="btn btn-approve">Approve</button>
                      </form>
                      <form method="POST" action="{{ route('admin.events.reject', $event->id) }}" style="display:inline;">
                        @csrf @method('PATCH')
                        <button type="submit" class="btn btn-disapprove">Reject</button>
                      </form>
                    </div>
                  </td>
                </tr>
                @empty
                <tr><td colspan="5" style="text-align:center;padding:20px;color:#999;">No pending events for approval</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- EVENTS MANAGEMENT -->
      <div class="page-section" id="page-events">
        <div class="section-header"><div><h3>Events Management</h3><p>Manage all university events.</p></div><button class="btn-new" onclick="showCreateEvent()">+ Create Event</button></div>
        <div id="createEventForm" style="display:none;margin-bottom:24px;">
          <div class="card">
            <div class="card-header"><div class="card-title">Create New Event</div></div>
            <div class="card-body">
              <div class="form-grid">
                <div class="form-field"><label>Event Title</label><input type="text" placeholder="Enter event title"/></div>
                <div class="form-field"><label>Category</label><select><option>Academic</option><option>Cultural</option><option>Sports</option><option>Technical</option></select></div>
                <div class="form-field"><label>Date</label><input type="date"/></div>
                <div class="form-field"><label>Venue</label><input type="text" placeholder="Enter venue"/></div>
                <div class="form-field" style="grid-column:1/-1"><label>Description</label><textarea placeholder="Event description..."></textarea></div>
              </div>
              <button class="btn-submit">Publish Event</button>
            </div>
          </div>
        </div>
        <div class="card">
          <div class="card-header"><div class="card-title">All Events</div></div>
          <div class="card-body">
            <table>
              <thead><tr><th>Event</th><th>Organizer</th><th>Category</th><th>Date</th><th>Status</th><th>Actions</th></tr></thead>
              <tbody>
                @forelse($allEvents->take(10) as $event)
                <tr>
                  <td>
                    <div style="display:flex;align-items:center;gap:12px;">
                      @if($event->banner_image)
                        <img src="{{ asset('storage/' . $event->banner_image) }}" alt="{{ $event->title }} banner" style="width:72px;height:48px;object-fit:cover;border-radius:8px;border:1px solid rgba(0,0,0,.08);" />
                      @endif
                      <div>
                        <strong>{{ $event->title }}</strong>
                        <div style="font-size:12px;color:var(--muted);max-width:220px;line-height:1.4;">{{ \Illuminate\Support\Str::limit($event->description ?? 'No description available', 50) }}</div>
                      </div>
                    </div>
                  </td>
                  <td>{{ $event->organizer->name ?? ($event->organizer_name ?? 'Admin') }}</td>
                  <td>{{ $event->category ?? 'N/A' }}</td>
                  <td>{{ $event->event_date ? $event->event_date->format('M d, Y') : 'N/A' }}</td>
                  <td><span class="badge {{ $event->status === 'published' ? 'published' : ($event->status === 'draft' ? 'pending' : 'disapproved') }}">{{ ucfirst($event->status) }}</span></td>
                  <td>
                    <div class="actions">
                      <button type="button" class="btn btn-primary" onclick="openEventDetailsModal('{{ addslashes($event->title) }}', '{{ addslashes($event->organizer->name ?? ($event->organizer_name ?? 'Admin')) }}', '{{ ucfirst($event->status) }}', '{{ $event->event_date ? $event->event_date->format('M d, Y') : 'N/A' }}', '{{ addslashes($event->category ?? 'N/A') }}', '{{ addslashes($event->venue ?? 'N/A') }}', '{{ addslashes($event->description ?? 'No description available') }}', '{{ $event->banner_image ? asset('storage/' . $event->banner_image) : '' }}', '{{ addslashes($event->disapproval_reason ?? '') }}')">Details</button>
                      @if($event->status === 'cancelled')
                        <form method="POST" action="{{ route('admin.events.approve', $event->id) }}" style="display:inline;">
                          @csrf @method('PATCH')
                          <button type="submit" class="btn btn-approve">Approve</button>
                        </form>
                      @else
                        <button type="button" class="btn btn-disapprove" onclick="openEventDisapproveModal({{ $event->id }}, '{{ addslashes($event->title) }}')">Disapprove</button>
                      @endif
                      <form method="POST" action="{{ route('admin.events.destroy', $event->id) }}" style="display:inline;" onsubmit="return confirm('Delete event {{ addslashes($event->title) }}?');">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-delete">Delete</button>
                      </form>
                    </div>
                  </td>
                </tr>
                @empty
                <tr><td colspan="6" style="text-align:center;padding:20px;color:#999;">No events found</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- USER MANAGEMENT -->
      <div class="page-section" id="page-users">
        <div class="section-header"><div><h3>User Management</h3><p>Manage all registered users.</p></div><button class="btn-new">+ Add User</button></div>
        <div class="card">
          <div class="card-header"><div class="card-title">All Users</div></div>
          <div class="card-body">
            <table>
              <thead><tr><th>User</th><th>Role</th><th>Joined</th><th>Status</th><th>Reason</th><th>Actions</th></tr></thead>
              <tbody>
                @forelse($dashboardUsers as $user)
                <tr>
                  <td>
                    <div class="user-cell">
                      <div class="user-avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
                      <div>
                        <strong>{{ $user->name }}</strong>
                        <div style="font-size:12px;color:var(--muted)">{{ $user->email }}</div>
                      </div>
                    </div>
                  </td>
                  <td>{{ $user->role_label }}</td>
                  <td>{{ $user->created_at->format('M Y') }}</td>
                  <td><span class="badge {{ $user->approval_status }}">{{ ucfirst($user->approval_status) }}</span></td>
                  <td style="max-width:220px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;color:var(--muted);font-size:13px;" title="{{ $user->disapproval_reason }}">
                    @if($user->disapproval_reason)
                      <span style="margin-right:6px;">📝</span>{{ $user->disapproval_reason }}
                    @else —
                    @endif
                  </td>
                  <td>
                    <div class="actions">
                      @if($user->approval_status !== 'approved' && $user->role !== 'admin')
                      <form method="POST" action="{{ route('admin.users.approve', $user->id) }}">
                        @csrf @method('PATCH')
                        <button type="submit" class="btn btn-approve">Approve</button>
                      </form>
                      @endif
                      @if($user->approval_status !== 'disapproved' && $user->role !== 'admin')
                        <button type="button" class="btn btn-disapprove" onclick="openUserRejectModal({{ $user->id }}, '{{ addslashes($user->name) }}')">Disapprove</button>
                      @endif
                      @if($user->role !== 'admin')
                      <form method="POST" action="{{ route('admin.users.delete', $user->id) }}" onsubmit="return confirm('Delete {{ addslashes($user->name) }}?');">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-delete">Delete</button>
                      </form>
                      @endif
                    </div>
                  </td>
                </tr>
                @empty
                <tr><td colspan="6" style="text-align:center;color:var(--muted);padding:24px;">No users found.</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- ORGANIZERS -->
      <div class="page-section {{ ($activePage ?? 'dashboard') === 'organizers' ? 'active' : '' }}" id="page-organizers">
        <div class="section-header"><div><h3>Organizers</h3><p>Review organizer applications and manage approvals.</p></div></div>
        @php
          $activeOrganizers = $organizers->where('approval_status', 'approved')->count();
          $pendingOrganizers = $organizers->where('approval_status', 'pending')->count();
          $rejectedOrganizers = $organizers->where('approval_status', 'disapproved')->count();
        @endphp
        <div class="stat-grid" style="grid-template-columns:repeat(3,1fr);">
          <div class="stat-card"><div class="stat-icon" style="background:rgba(0,201,167,.15)">✅</div><div class="stat-title">Active Organizers</div><div class="stat-value" style="color:var(--green)">{{ $activeOrganizers }}</div></div>
          <div class="stat-card"><div class="stat-icon" style="background:rgba(245,166,35,.15)">⏳</div><div class="stat-title">Pending Applications</div><div class="stat-value" style="color:var(--yellow)">{{ $pendingOrganizers }}</div></div>
          <div class="stat-card"><div class="stat-icon" style="background:rgba(242,95,126,.15)">❌</div><div class="stat-title">Rejected</div><div class="stat-value" style="color:var(--red)">{{ $rejectedOrganizers }}</div></div>
        </div>
        <div class="card">
          <div class="card-header"><div class="card-title">Organizer Applications</div></div>
          <div class="card-body">
            <table>
              <thead><tr><th>Organizer</th><th>Role</th><th>Status</th><th>Actions</th></tr></thead>
              <tbody>
                @forelse($dashboardOrganizers as $org)
                <tr>
                  <td>
                    <div class="user-cell">
                      <div class="user-avatar">{{ strtoupper(substr($org->name, 0, 1)) }}</div>
                      <div><strong>{{ $org->name }}</strong><div style="font-size:12px;color:var(--muted)">{{ $org->email }}</div></div>
                    </div>
                  </td>
                  <td>{{ $org->role_label ?? ucfirst(str_replace('_', ' ', $org->role)) }}</td>
                  <td><span class="badge {{ $org->approval_status === 'approved' ? 'approved' : ($org->approval_status === 'pending' ? 'pending' : 'disapproved') }}">{{ ucfirst($org->approval_status) }}</span></td>
                  <td>
                    <div class="actions">
                      @if($org->approval_status === 'pending')
                        <form method="POST" action="{{ route('admin.organizers.approve', $org->id) }}" style="display:inline;">
                          @csrf @method('PATCH')
                          <button class="btn btn-approve">Approve</button>
                        </form>
                        <button class="btn btn-disapprove" onclick="openOrganizerRejectModal({{ $org->id }}, '{{ addslashes($org->name) }}')">Disapprove</button>
                      @else
                        <form method="POST" action="{{ route('admin.organizers.delete', $org->id) }}" style="display:inline;" onsubmit="return confirm('Remove {{ addslashes($org->name) }}?')">
                          @csrf @method('DELETE')
                          <button class="btn btn-delete">Remove</button>
                        </form>
                      @endif
                    </div>
                  </td>
                </tr>
                @empty
                <tr><td colspan="4" style="text-align:center;padding:20px;color:#999;">No organizers found</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- NOTIFICATIONS -->
      <div class="page-section" id="page-notifications">
        <div class="section-header"><div><h3>Notifications</h3><p>Send platform-wide or targeted notifications.</p></div></div>
        <div class="grid-2">
          <div>
            <div class="card" style="margin-bottom:22px;">
              <div class="card-header"><div class="card-title">Send Notification</div></div>
              <div class="card-body">
                <form method="POST" action="{{ route('admin.notifications.send') }}">
                @csrf
                <div class="form-grid" style="grid-template-columns:1fr;">
                  <div class="form-field"><label>Title</label><input type="text" name="title" required placeholder="Notification title"/></div>
                  <div class="form-field"><label>Target Audience</label><select name="target_audience" required><option value="all">All Users</option><option value="organizers">Organizers Only</option><option value="students">Students Only</option></select></div>
                  <div class="form-field"><label>Message</label><textarea name="message" required placeholder="Write your notification message..."></textarea></div>
                </div>
                <button type="submit" class="btn-submit">📢 Send Notification</button>
              </form>
              </div>
            </div>
          </div>
          <div class="card">
            <div class="card-header"><div class="card-title">Recent Activity</div></div>
            <div class="card-body">
              @php $recentEvents = Event::latest()->take(4)->get(); @endphp
              @forelse($recentEvents as $event)
              <div class="notif-item">
                <div class="notif-icon" style="background:rgba(108,99,255,.15)">📅</div>
                <div class="notif-body">
                  <strong>Event: {{ $event->title }}</strong>
                  <span>Status: {{ ucfirst($event->status) }}</span>
                  <span class="notif-time">{{ $event->created_at->diffForHumans() }}</span>
                </div>
              </div>
              @empty
              <div class="notif-item" style="color:#999;">No recent events</div>
              @endforelse
            </div>
          </div>
        </div>
      </div>

      <!-- ANALYTICS -->
      <div class="page-section" id="page-analytics">
        <div class="section-header"><div><h3>Reports & Analytics</h3><p>Platform performance overview.</p></div></div>
        @php
          $totalEvents = Event::count();
          $publishedEvents = Event::where('status', 'published')->count();
          $avgEventsPerOrganizer = $organizers->count() > 0 ? round($totalEvents / $organizers->count(), 1) : 0;
          $eventGrowthPercent = round(($publishedEvents / max($totalEvents, 1)) * 100);
        @endphp
        <div class="stat-grid">
          <div class="stat-card"><div class="stat-icon" style="background:rgba(108,99,255,.15)">📅</div><div class="stat-title">Total Events</div><div class="stat-value" style="color:var(--accent)">{{ $totalEvents }}</div></div>
          <div class="stat-card"><div class="stat-icon" style="background:rgba(0,201,167,.15)">✅</div><div class="stat-title">Published Events</div><div class="stat-value" style="color:var(--green)">{{ $publishedEvents }}</div></div>
          <div class="stat-card"><div class="stat-icon" style="background:rgba(245,166,35,.15)">👥</div><div class="stat-title">Total Users</div><div class="stat-value" style="color:var(--yellow)">{{ User::count() }}</div></div>
          <div class="stat-card"><div class="stat-icon" style="background:rgba(78,168,255,.15)">🎯</div><div class="stat-title">Event Coverage</div><div class="stat-value" style="color:var(--blue)">{{ $eventGrowthPercent }}%</div></div>
        </div>
        <div class="grid-2">
          <div class="chart-placeholder card">
            <div class="card-header"><div class="card-title">Events by Category</div></div>
            <div class="card-body">
              @php
                $categories = Event::selectRaw('category, COUNT(*) as count')->groupBy('category')->get();
                $maxCategory = $categories->max('count');
              @endphp
              <div class="bar-wrap">
                @forelse($categories->take(5) as $cat)
                <div class="bar-row">
                  <span class="bar-label">{{ $cat->category ?? 'Uncategorized' }}</span>
                  <div class="bar-track"><div class="bar-fill" style="width:{{ ($cat->count / max($maxCategory, 1)) * 100 }}%;background:var(--accent)"></div></div>
                  <span class="bar-val">{{ $cat->count }}</span>
                </div>
                @empty
                <div style="text-align:center;color:#999;">No events with categories</div>
                @endforelse
              </div>
            </div>
          </div>
          <div class="card">
            <div class="card-header"><div class="card-title">Latest Events</div></div>
            <div class="card-body">
              <table>
                <thead><tr><th>Event</th><th>Status</th></tr></thead>
                <tbody>
                  @forelse(Event::latest()->take(4)->get() as $event)
                  <tr><td><strong>{{ $event->title }}</strong></td><td><span class="badge {{ $event->status === 'published' ? 'approved' : 'pending' }}">{{ ucfirst($event->status) }}</span></td></tr>
                  @empty
                  <tr><td colspan="2" style="text-align:center;color:#999;">No events</td></tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

      <!-- LOGS -->
      <div class="page-section" id="page-logs">
        <div class="section-header"><div><h3>Activity Logs</h3><p>Full audit trail of all system activity.</p></div></div>
        <div class="card">
          <div class="card-header"><div class="card-title">All Activity</div></div>
          <div class="card-body">
            @php
              $allLogs = [];
              foreach(User::latest()->take(5)->get() as $user) {
                $allLogs[] = ['icon'=>'👤','title'=>'User Registered','description'=>$user->name.' registered','time'=>$user->created_at->diffForHumans()];
              }
              foreach(Event::latest()->take(3)->get() as $event) {
                $allLogs[] = ['icon'=>'📅','title'=>'Event Created','description'=>'Event "'.$event->title.'" created','time'=>$event->created_at->diffForHumans()];
              }
            @endphp
            @forelse($allLogs as $log)
            <div class="log-item">
              <div class="log-icon" style="background:rgba(108,99,255,.15)">{{ $log['icon'] }}</div>
              <div class="log-body">
                <strong>{{ $log['title'] }} — {{ $log['description'] }}</strong>
                <span>System · {{ $log['time'] }}</span>
              </div>
            </div>
            @empty
            <div style="text-align:center;color:#999;padding:20px;">No activity logs</div>
            @endforelse
          </div>
        </div>
      </div>

      <!-- ─── MESSAGES ─── -->
      <div class="page-section" id="page-messages">
        <div class="section-header"><div><h3>Messages</h3><p>Communicate with users and organizers.</p></div></div>
        @php
          $defaultRecipient = $messageRecipients->first() ?? ($conversations->first()?->user ?? null);
        @endphp
        <div class="msg-layout">

          <!-- LEFT: Conversation List -->
          <div class="msg-list" id="msgList">
            @forelse($messageRecipients as $recipient)
              @php
                $conversation = $conversations->firstWhere(fn($item) => $item->user->id === $recipient->id);
                $unreadCount = $conversation ? $conversation->messages->where('sender_id', '!=', auth()->id())->where('is_read', false)->count() : 0;
                $lastMessage = $conversation?->lastMessage?->body;
              @endphp
              <div class="msg-item {{ $loop->first ? 'active' : '' }} {{ $unreadCount > 0 ? 'has-unread' : '' }}"
                   data-user-id="{{ $recipient->id }}"
                   data-user-name="{{ $recipient->name }}"
                   data-user-role="{{ $recipient->role }}"
                   onclick="selectMsg(this)">
                <div class="msg-item-row">
                  <div class="msg-item-text">
                    <strong>{{ $recipient->name }} <span style="font-weight:400;color:var(--muted);font-size:12px;">#{{ $recipient->id }}{{ $recipient->role ? ' • ' . ucfirst($recipient->role) : '' }}</span></strong>
                    <span>{{ $lastMessage ? Str::limit($lastMessage, 32) : 'No messages yet' }}</span>
                  </div>
                  @if($unreadCount > 0)
                    <div class="msg-badge">{{ $unreadCount }}</div>
                  @endif
                </div>
              </div>
            @empty
              <div class="msg-item active" style="cursor:default;">
                <strong style="color:var(--muted);">No users or organizers available</strong>
                <span>There are no recipients available for messaging.</span>
              </div>
            @endforelse
          </div>

          <!-- RIGHT: Chat Panel -->
          <div class="msg-panel">
            <div class="msg-header">
              <div class="msg-header-avatar" id="msgHeaderAvatar">?</div>
              <div class="msg-header-info">
                <strong id="msgWith">Select a conversation</strong>
                <span id="msgWithSub">Choose a user from the left panel</span>
              </div>
            </div>

            <div class="msg-body" id="msgBody">
              <div style="text-align:center;color:var(--muted);padding:40px 20px;margin:auto;">
                <div style="font-size:40px;margin-bottom:12px;">💬</div>
                <div style="font-size:15px;font-weight:600;">Select a conversation</div>
                <div style="font-size:13px;margin-top:6px;">Click on a user in the left panel to view messages</div>
              </div>
            </div>

            <form method="POST" action="{{ route('messages.send') }}" id="msgSendForm">
              @csrf
              <input type="hidden" id="msgRecipientId" name="recipient_id" value="{{ $defaultRecipient?->id ?? '' }}" />
              <div class="msg-input-row">
                <input class="msg-input" id="msgInput" name="body" type="text" placeholder="Type a message..." autocomplete="off" />
                <button class="msg-send" type="submit">Send ➤</button>
              </div>
            </form>
          </div>
        </div>
      </div>

      <!-- ATTENDEES -->
      <div class="page-section" id="page-attendees">
        <div class="section-header"><div><h3>Attendee Registrations</h3><p>Recent attendee registrations for organizer events.</p></div></div>
        <div class="card">
          <div class="card-header"><div class="card-title">Recent Registrations</div></div>
          <div class="card-body">
            <table>
              <thead><tr><th>Attendee</th><th>Event</th><th>Organizer</th><th>Notes</th><th>Status</th><th>Registered</th></tr></thead>
              <tbody>
                @forelse($registrations as $registration)
                <tr>
                  <td>{{ $registration->user->name }}</td>
                  <td>{{ $registration->event->title }}</td>
                  <td>{{ $registration->event->organizer->name ?? ($registration->event->organizer_name ?? 'Admin') }}</td>
                  <td>{{ Str::limit($registration->notes, 40) ?: '—' }}</td>
                  <td><span class="badge {{ $registration->status === 'confirmed' ? 'approved' : 'pending' }}">{{ ucfirst($registration->status) }}</span></td>
                  <td>{{ $registration->created_at->format('M d, Y') }}</td>
                </tr>
                @empty
                <tr><td colspan="6" style="text-align:center;padding:24px;color:var(--muted);">No attendee registrations yet.</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- MEDIA -->
      <div class="page-section" id="page-media">
        <div class="section-header"><div><h3>Media Library</h3><p>Manage all uploaded images and files.</p></div><button class="btn-new">+ Upload File</button></div>
        <div class="media-grid">
          <div class="media-card"><div class="media-thumb">🖼️</div><div class="media-info"><strong>banner.jpg</strong><span>2.4 MB · Image</span></div></div>
          <div class="media-card"><div class="media-thumb">📄</div><div class="media-info"><strong>schedule.pdf</strong><span>1.1 MB · PDF</span></div></div>
          <div class="media-card"><div class="media-thumb">🖼️</div><div class="media-info"><strong>event_poster.png</strong><span>3.8 MB · Image</span></div></div>
          <div class="media-card"><div class="media-thumb">🎥</div><div class="media-info"><strong>promo.mp4</strong><span>14 MB · Video</span></div></div>
          <div class="media-card"><div class="media-thumb">🖼️</div><div class="media-info"><strong>logo.svg</strong><span>48 KB · SVG</span></div></div>
          <div class="media-card"><div class="media-thumb">📊</div><div class="media-info"><strong>report.xlsx</strong><span>980 KB · Spreadsheet</span></div></div>
          <div class="media-card"><div class="media-thumb">🖼️</div><div class="media-info"><strong>gallery1.jpg</strong><span>5.2 MB · Image</span></div></div>
          <div class="media-card"><div class="media-thumb">📄</div><div class="media-info"><strong>rules.docx</strong><span>220 KB · Document</span></div></div>
          <div class="media-card"><div class="media-thumb">🖼️</div><div class="media-info"><strong>cover.jpg</strong><span>1.8 MB · Image</span></div></div>
          <div class="media-card"><div class="media-thumb">🎵</div><div class="media-info"><strong>theme.mp3</strong><span>6.4 MB · Audio</span></div></div>
        </div>
      </div>

      <!-- TICKETS -->
      <div class="page-section" id="page-tickets">
        <div class="section-header"><div><h3>Tickets</h3><p>View all event ticket records.</p></div></div>
        <div class="stat-grid" style="grid-template-columns:repeat(3,1fr);">
          <div class="stat-card"><div class="stat-icon" style="background:rgba(0,201,167,.15)">🎟</div><div class="stat-title">Total Tickets Sold</div><div class="stat-value" style="color:var(--green)">{{ $totalTickets ?? 0 }}</div></div>
          <div class="stat-card"><div class="stat-icon" style="background:rgba(108,99,255,.15)">💰</div><div class="stat-title">Revenue</div><div class="stat-value" style="color:var(--accent)">₹{{ number_format($totalRevenue ?? 0) }}</div></div>
          <div class="stat-card"><div class="stat-icon" style="background:rgba(78,168,255,.15)">📅</div><div class="stat-title">Upcoming Events</div><div class="stat-value" style="color:var(--blue)">{{ $upcomingEvents ?? 0 }}</div></div>
        </div>
        <div class="card">
          <div class="card-header"><div class="card-title">Ticket Records</div></div>
          <div class="card-body">
            @forelse($ticketedEvents as $event)
            <div class="ticket-card">
              <div class="ticket-info">
                <strong>{{ $event->title }}</strong>
                <span>{{ $event->event_date?->format('M d, Y') ?? 'TBD' }} · {{ $event->venue ?? 'Unknown venue' }}</span>
              </div>
              <div class="ticket-meta">
                <strong>{{ $event->tickets_sold }}</strong>
                <span>Tickets Sold</span>
                <span class="badge {{ $event->status === 'published' ? 'approved' : ($event->status === 'draft' ? 'pending' : 'disapproved') }}" style="margin-top:8px">{{ ucfirst($event->status) }}</span>
              </div>
            </div>
            @empty
            <p style="color:var(--muted);text-align:center;padding:32px">No ticket records found.</p>
            @endforelse
          </div>
        </div>
      </div>

      <!-- PAYMENTS -->
      <div class="page-section" id="page-payments">
        <div class="section-header"><div><h3>Payments</h3><p>Monitor all platform transactions.</p></div></div>
        <div class="stat-grid" style="grid-template-columns:repeat(3,1fr);">
          <div class="stat-card"><div class="stat-icon" style="background:rgba(0,201,167,.15)">💰</div><div class="stat-title">Total Revenue</div><div class="stat-value" style="color:var(--green)">₹{{ number_format($totalRevenue ?? 0, 2) }}</div></div>
          <div class="stat-card"><div class="stat-icon" style="background:rgba(245,166,35,.15)">⏳</div><div class="stat-title">Pending Payouts</div><div class="stat-value" style="color:var(--yellow)">₹{{ number_format($pendingPayout ?? 0, 2) }}</div></div>
          <div class="stat-card"><div class="stat-icon" style="background:rgba(242,95,126,.15)">↩️</div><div class="stat-title">Refunds</div><div class="stat-value" style="color:var(--red)">₹{{ number_format($totalRefunds ?? 0, 2) }}</div></div>
        </div>
        <div class="card">
          <div class="card-header"><div class="card-title">Recent Transactions</div></div>
          <div class="card-body">
            @if(isset($payments) && $payments->count() > 0)
                @foreach($payments as $payment)
                <div class="payment-row">
                    <div>
                        <strong>{{ $payment->description ?? 'Ticket Payment' }}</strong>
                        <div style="font-size:12px;color:var(--muted)">{{ $payment->user->email ?? 'Unknown user' }} · {{ $payment->created_at->format('d M Y') }}</div>
                    </div>
                    <div style="text-align:right">
                        <strong style="color:{{ $payment->status === 'completed' ? 'var(--green)' : ($payment->status === 'pending' ? 'var(--yellow)' : 'var(--red)') }}">
                            {{ $payment->status === 'completed' ? '+' : ($payment->status === 'refunded' ? '-' : '') }}₹{{ number_format($payment->amount, 2) }}
                        </strong>
                        <div><span class="badge {{ $payment->status }}">{{ ucfirst($payment->status) }}</span></div>
                    </div>
                </div>
                @endforeach
            @else
                <div class="payment-row">
                    <div><strong>No transactions yet</strong><div style="font-size:12px;color:var(--muted)">Once users buy tickets, payments will appear here.</div></div>
                    <div style="text-align:right"><strong style="color:var(--green)">₹0.00</strong><div><span class="badge pending">Pending</span></div></div>
                </div>
            @endif
          </div>
        </div>
      </div>

      <!-- WEBSITE SETTINGS -->
      <div class="page-section" id="page-website">
        <div class="section-header"><div><h3>Website Settings</h3><p>Configure the public-facing website.</p></div></div>
        <div class="card">
          <div class="card-header"><div class="card-title">General Configuration</div></div>
          <div class="card-body">
            <form id="websiteSettingsForm" method="POST" action="{{ route('admin.settings.save') }}">
              @csrf
              <div class="form-grid">
                <div class="form-field"><label>Site Name</label><input type="text" name="site_name" value="{{ $site_name ?? 'UniPortal' }}"/></div>
                <div class="form-field"><label>Contact Email</label><input type="email" name="contact_email" value="admin@uni.edu"/></div>
                <div class="form-field"><label>University Name</label><input type="text" name="university_name" value="State University"/></div>
                <div class="form-field"><label>Time Zone</label><select name="time_zone"><option>Asia/Kolkata (IST)</option><option>UTC</option><option>America/New_York</option></select></div>
                <div class="form-field" style="grid-column:1/-1"><label>Site Description</label><textarea name="site_description">{{ $site_description ?? 'University event management platform with approval-based organizer system.' }}</textarea></div>
              </div>
              <button type="submit" class="btn-submit">💾 Save Settings</button>
            </form>
          </div>
        </div>
      </div>

      <!-- SECURITY -->
      <div class="page-section" id="page-security">
        <div class="section-header"><div><h3>Security</h3><p>Manage roles, access, and security settings.</p></div></div>
        <div class="settings-grid">
          <div class="setting-card">
            <h4>🔐 Access Control</h4>
            <div class="security-item"><div class="security-info"><strong>Two-Factor Authentication</strong><span>Require 2FA for all admins</span></div><button class="toggle on" onclick="this.classList.toggle('on')"></button></div>
            <div class="security-item"><div class="security-info"><strong>IP Whitelist</strong><span>Restrict admin access by IP</span></div><button class="toggle" onclick="this.classList.toggle('on')"></button></div>
          </div>
          <div class="setting-card">
            <h4>⏱️ Session Timeout</h4>
            <p style="font-size:13px;color:var(--muted);margin-bottom:14px;">Auto logout users after inactivity.</p>
            <form method="POST" action="{{ route('admin.settings.security') }}" id="securitySettingsForm">
              @csrf
              <div class="form-field" style="margin-bottom:12px">
                <label>Session Timeout (minutes)</label>
                <input type="number" name="session_timeout_minutes" value="{{ $session_timeout_minutes ?? 30 }}" min="1" max="480" step="1"/>
              </div>
              <small style="color:var(--muted);display:block;margin-bottom:12px;">⚠️ Minimum 1, Maximum 480 minutes (8 hours)</small>
              <button type="submit" class="btn-submit">💾 Update Timeout</button>
            </form>
          </div>
          <div class="setting-card">
            <h4>🛡️ Security Log</h4>
            <div class="log-item"><div class="log-icon" style="background:rgba(242,95,126,.15)">🔴</div><div class="log-body"><strong>Failed Login × 3 — unknown IP</strong><span>Today 08:44 AM</span></div></div>
            <div class="log-item"><div class="log-icon" style="background:rgba(0,201,167,.15)">🟢</div><div class="log-body"><strong>Admin Login Successful</strong><span>Today 09:00 AM</span></div></div>
            <div class="log-item"><div class="log-icon" style="background:rgba(245,166,35,.15)">🟡</div><div class="log-body"><strong>Password Changed — Admin User</strong><span>Yesterday 4:30 PM</span></div></div>
          </div>
        </div>
      </div>

      <!-- SYSTEM SETTINGS -->
      <div class="page-section" id="page-settings">
        <div class="section-header"><div><h3>System Settings</h3><p>Configure system-wide preferences.</p></div></div>
        <div class="settings-grid">
          <div class="setting-card">
            <h4>⚙️ General</h4>
            <form method="POST" action="{{ route('admin.settings.maintenance') }}">
              @csrf
              <input type="hidden" id="maintenanceEnabled" name="enabled" value="{{ $maintenanceMode ? '0' : '1' }}" />
              <div class="toggle-row">
                <span>Maintenance Mode</span>
                <button type="button" class="toggle {{ $maintenanceMode ? 'on' : '' }}" onclick="toggleMaintenanceMode(this)"></button>
              </div>
              <p style="font-size:13px;color:var(--muted);margin-top:12px;">
                {{ $maintenanceMode ? 'Maintenance is enabled. Users and organizers will see the maintenance alert.' : 'Maintenance is disabled. Users and organizers can access the system normally.' }}
              </p>
            </form>
            <div class="toggle-row"><span>User Registration</span><button class="toggle on" onclick="this.classList.toggle('on')"></button></div>
            <div class="toggle-row"><span>Email Notifications</span><button class="toggle on" onclick="this.classList.toggle('on')"></button></div>
            <div class="toggle-row"><span>Event Auto-approval</span><button class="toggle" onclick="this.classList.toggle('on')"></button></div>
          </div>
          <div class="setting-card">
            <h4>📧 Email Configuration</h4>
            <div class="form-field" style="margin-bottom:12px"><label>SMTP Host</label><input type="text" value="smtp.mailtrap.io"/></div>
            <div class="form-field" style="margin-bottom:12px"><label>SMTP Port</label><input type="text" value="587"/></div>
            <div class="form-field"><label>From Address</label><input type="email" value="noreply@uni.edu"/></div>
            <button class="btn-submit" style="margin-top:16px">💾 Save</button>
          </div>
          <div class="setting-card">
            <h4>🗃️ Database</h4>
            <div class="toggle-row"><span>Auto Backups</span><button class="toggle on" onclick="this.classList.toggle('on')"></button></div>
            <div class="toggle-row"><span>Query Logging</span><button class="toggle" onclick="this.classList.toggle('on')"></button></div>
            <div style="margin-top:16px"><button class="btn-submit">🔄 Run Backup Now</button></div>
          </div>
          <div class="setting-card">
            <h4>🌐 API Settings</h4>
            <div class="form-field" style="margin-bottom:12px"><label>API Rate Limit (req/min)</label><input type="number" value="60"/></div>
            <div class="toggle-row"><span>Enable Public API</span><button class="toggle on" onclick="this.classList.toggle('on')"></button></div>
            <div style="margin-top:16px"><button class="btn-submit">🔑 Regenerate API Key</button></div>
          </div>
        </div>
      </div>

    </div><!-- end page-content -->
  </div>
</div>

<!-- ─── EDIT MESSAGE MODAL ─── -->
<div id="editMessageModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.55);z-index:1200;align-items:center;justify-content:center;">
  <div style="background:var(--surface);border-radius:16px;width:min(92%,520px);padding:28px;box-shadow:0 18px 50px rgba(0,0,0,.25);">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:18px;">
      <div>
        <h3 style="margin:0;font-size:20px;font-weight:700;">Edit Message</h3>
        <p style="margin:6px 0 0;font-size:13px;color:var(--muted);">Update the text of your sent message.</p>
      </div>
      <button type="button" onclick="closeEditMessageModal()" style="border:none;background:none;font-size:22px;cursor:pointer;color:var(--muted);transition:color .2s,transform .2s;" onmouseover="this.style.color='var(--red)';this.style.transform='scale(1.2)'" onmouseout="this.style.color='var(--muted)';this.style.transform='scale(1)'">×</button>
    </div>
    <form id="editMessageForm" method="POST" action="">
      @csrf @method('PATCH')
      <label style="display:block;font-size:13px;font-weight:700;color:var(--muted);margin-bottom:10px;">Message</label>
      <textarea id="editMessageBody" name="body" required maxlength="2000" style="width:100%;min-height:140px;padding:14px;border:1px solid var(--border);border-radius:14px;background:var(--card);color:var(--text);font-family:inherit;font-size:14px;resize:vertical;outline:none;transition:border-color .2s,box-shadow .2s;" onfocus="this.style.borderColor='var(--accent)';this.style.boxShadow='0 0 0 3px rgba(108,99,255,.12)'" onblur="this.style.borderColor='var(--border)';this.style.boxShadow='none'"></textarea>
      <div style="display:flex;justify-content:flex-end;gap:12px;margin-top:18px;flex-wrap:wrap;">
        <button type="button" onclick="closeEditMessageModal()" style="padding:12px 18px;border:1px solid var(--border);border-radius:12px;background:transparent;color:var(--text);cursor:pointer;transition:border-color .2s,background .2s;" onmouseover="this.style.background='var(--bg)'" onmouseout="this.style.background='transparent'">Cancel</button>
        <button type="button" onclick="deleteMessage()" style="padding:12px 18px;border:1px solid var(--red);border-radius:12px;background:var(--red);color:#fff;cursor:pointer;transition:transform .18s,box-shadow .18s;" onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 6px 18px rgba(242,95,126,.35)'" onmouseout="this.style.transform='';this.style.boxShadow=''">Delete</button>
        <button type="submit" style="padding:12px 18px;border:none;border-radius:12px;background:var(--accent);color:#fff;cursor:pointer;transition:transform .18s,box-shadow .18s;" onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 6px 18px rgba(108,99,255,.35)'" onmouseout="this.style.transform='';this.style.boxShadow=''">Save changes</button>
      </div>
    </form>
  </div>
</div>

<!-- ─── ORGANIZER DISAPPROVE MODAL ─── -->
<div id="organizerRejectModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.65);z-index:999;align-items:center;justify-content:center;">
  <div style="background:#0f172a;color:#f8fafc;border-radius:12px;padding:24px;max-width:450px;width:90%;box-shadow:0 18px 40px rgba(0,0,0,.35);border:1px solid rgba(148,163,184,.18);">
    <h3 style="font-size:18px;font-weight:600;margin-bottom:8px;color:#f87171;">Disapprove Organizer</h3>
    <p style="font-size:12px;color:#cbd5e1;margin-bottom:16px;">This reason will be shown to the organizer</p>
    <p style="font-size:14px;color:#f8fafc;margin-bottom:16px;">You are about to disapprove <strong id="orgRejectUserName" style="color:#f87171;"></strong>. Write a clear reason so they understand what to fix.</p>
    <form id="orgRejectForm" method="POST">
      @csrf @method('PATCH')
      <label style="font-size:12px;font-weight:600;color:#f8fafc;display:block;margin-bottom:8px;">Reason *</label>
      <textarea id="orgRejectReason" name="disapproval_reason" required maxlength="1000" placeholder="e.g. Application documents incomplete. Please resubmit with required certifications."
                style="width:100%;padding:10px;border:1px solid rgba(148,163,184,.35);border-radius:8px;background:#111827;color:#f8fafc;font-family:inherit;font-size:14px;resize:none;min-height:80px;outline:none;transition:border-color .2s,box-shadow .2s;"
                onfocus="this.style.borderColor='rgba(59,130,246,.9)';this.style.boxShadow='0 0 0 3px rgba(59,130,246,.15)'"
                onblur="this.style.borderColor='rgba(148,163,184,.35)';this.style.boxShadow='none'"></textarea>
      <div style="font-size:12px;color:var(--muted);margin:8px 0 16px;display:flex;justify-content:space-between;">
        <span>The organizer will see this message.</span>
        <span><span id="orgCharCount">0</span> / 1000</span>
      </div>
      <div style="display:flex;gap:12px;">
        <button type="button" onclick="closeOrganizerRejectModal()" style="flex:1;padding:10px;border:1px solid var(--border);background:transparent;border-radius:8px;color:var(--text);font-weight:600;cursor:pointer;transition:background .2s;" onmouseover="this.style.background='var(--bg)'" onmouseout="this.style.background='transparent'">Cancel</button>
        <button type="submit" style="flex:1;padding:10px;background:var(--red);color:white;border:none;border-radius:8px;font-weight:600;cursor:pointer;transition:transform .18s,box-shadow .18s;" onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 6px 18px rgba(242,95,126,.35)'" onmouseout="this.style.transform='';this.style.boxShadow=''">Confirm Disapprove</button>
      </div>
    </form>
  </div>
</div>

<!-- ─── USER DISAPPROVE MODAL ─── -->
<div id="userRejectModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.65);z-index:1000;align-items:center;justify-content:center;">
  <div style="background:#0f172a;color:#f8fafc;border-radius:14px;width:min(95%,480px);margin:24px;padding:28px;box-shadow:0 20px 50px rgba(0,0,0,.28);border:1px solid rgba(148,163,184,.18);">
    <div style="display:flex;align-items:center;gap:12px;margin-bottom:18px;">
      <div style="width:42px;height:42px;border-radius:12px;background:rgba(239,68,68,.15);display:flex;align-items:center;justify-content:center;">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:20px;height:20px;color:#f87171;"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
      </div>
      <div>
        <h3 style="margin:0;font-size:18px;font-weight:700;color:#f8fafc;">Disapprove User</h3>
        <p style="margin:4px 0 0;font-size:13px;color:#cbd5e1;">This reason will be shown to the user.</p>
      </div>
    </div>
    <p style="font-size:14px;color:#f8fafc;margin-bottom:18px;">You are about to disapprove <strong id="userRejectName" style="color:#f87171;"></strong>. Please provide a clear reason.</p>
    <form id="userRejectForm" method="POST" action="">
      @csrf @method('PATCH')
      <label style="display:block;font-size:12px;font-weight:700;color:#cbd5e1;margin-bottom:8px;">Reason <span style="color:#f87171;">*</span></label>
      <textarea id="userRejectReason" name="disapproval_reason" required maxlength="1000"
                oninput="document.getElementById('userRejectCount').textContent = this.value.length"
                style="width:100%;min-height:110px;padding:14px;border:1px solid rgba(148,163,184,.35);border-radius:14px;background:#111827;color:#f8fafc;font-size:14px;line-height:1.6;resize:none;outline:none;transition:border-color .2s,box-shadow .2s;"
                onfocus="this.style.borderColor='rgba(59,130,246,.9)';this.style.boxShadow='0 0 0 3px rgba(59,130,246,.15)'"
                onblur="this.style.borderColor='rgba(148,163,184,.35)';this.style.boxShadow='none'"
                placeholder="e.g. Documents were incomplete, or the profile details did not match the registered institution."></textarea>
      <div style="display:flex;justify-content:space-between;align-items:center;margin:10px 0 18px;font-size:12px;color:var(--muted);">
        <span>The user will see this message.</span>
        <span><span id="userRejectCount">0</span> / 1000</span>
      </div>
      <div style="display:flex;gap:12px;flex-wrap:wrap;">
        <button type="button" onclick="closeUserRejectModal()" style="flex:1;min-width:120px;padding:12px;border:1px solid rgba(148,163,184,.4);border-radius:12px;background:transparent;color:var(--text);font-weight:700;cursor:pointer;transition:background .2s;" onmouseover="this.style.background='var(--bg)'" onmouseout="this.style.background='transparent'">Cancel</button>
        <button type="submit" style="flex:1;min-width:120px;padding:12px;border:none;border-radius:12px;background:var(--red);color:#fff;font-weight:700;cursor:pointer;transition:transform .18s,box-shadow .18s;" onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 6px 18px rgba(242,95,126,.35)'" onmouseout="this.style.transform='';this.style.boxShadow=''">Confirm Disapprove</button>
      </div>
    </form>
  </div>
</div>

<!-- ─── EVENT DETAILS MODAL ─── -->
<div id="eventDetailsModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.65);z-index:1000;align-items:center;justify-content:center;">
  <div style="background:#0f172a;color:#f8fafc;border-radius:14px;width:min(95%,600px);max-height:90vh;overflow-y:auto;margin:24px;padding:28px;box-shadow:0 24px 60px rgba(0,0,0,.28);border:1px solid rgba(148,163,184,.18);">
    <div style="display:flex;align-items:center;gap:12px;margin-bottom:18px;">
      <div style="width:42px;height:42px;border-radius:12px;background:rgba(108,99,255,.15);display:flex;align-items:center;justify-content:center;">
        📅
      </div>
      <div>
        <h3 id="eventDetailsTitle" style="margin:0;font-size:18px;font-weight:700;color:var(--text);">Event Details</h3>
        <p style="margin:4px 0 0;font-size:13px;color:var(--muted);">Full event information</p>
      </div>
      <button type="button" onclick="closeEventDetailsModal()" style="margin-left:auto;width:32px;height:32px;border-radius:8px;background:transparent;border:none;color:var(--muted);cursor:pointer;font-size:18px;" onmouseover="this.style.background='rgba(148,163,184,.15)'" onmouseout="this.style.background='transparent'">×</button>
    </div>
    <div id="eventDetailsBanner" style="width:100%;height:200px;border-radius:12px;background:#fff;display:flex;align-items:center;justify-content:center;color:#9ca3af;font-size:14px;margin-bottom:20px;overflow:hidden;border:1px solid rgba(148,163,184,.2);">
      <span>No banner uploaded</span>
    </div>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:20px;">
      <div>
        <label style="font-size:12px;font-weight:700;color:var(--muted);margin-bottom:4px;display:block;">Organizer</label>
        <div id="eventDetailsOrganizer" style="font-size:14px;color:var(--text);">-</div>
      </div>
      <div>
        <label style="font-size:12px;font-weight:700;color:var(--muted);margin-bottom:4px;display:block;">Status</label>
        <div id="eventDetailsStatus" style="font-size:14px;color:var(--text);">-</div>
      </div>
      <div>
        <label style="font-size:12px;font-weight:700;color:var(--muted);margin-bottom:4px;display:block;">Date</label>
        <div id="eventDetailsDate" style="font-size:14px;color:var(--text);">-</div>
      </div>
      <div>
        <label style="font-size:12px;font-weight:700;color:var(--muted);margin-bottom:4px;display:block;">Category</label>
        <div id="eventDetailsCategory" style="font-size:14px;color:var(--text);">-</div>
      </div>
    </div>
    <div style="margin-bottom:20px;">
      <label style="font-size:12px;font-weight:700;color:var(--muted);margin-bottom:4px;display:block;">Venue</label>
      <div id="eventDetailsVenue" style="font-size:14px;color:var(--text);">-</div>
    </div>
    <div>
      <label style="font-size:12px;font-weight:700;color:var(--muted);margin-bottom:4px;display:block;">Description</label>
      <div id="eventDetailsDescription" style="font-size:14px;color:var(--text);line-height:1.6;">-</div>
    </div>
    <div id="eventDetailsDisapprovalSection" style="display:none;padding:14px;background:rgba(248,113,113,.1);border-radius:10px;border:1px solid rgba(248,113,113,.2);margin-bottom:20px;">
      <label style="font-size:12px;font-weight:700;color:#f87171;margin-bottom:4px;display:block;">Disapproval Reason</label>
      <div id="eventDetailsDisapprovalReason" style="font-size:14px;color:var(--text);line-height:1.6;">-</div>
    </div>
    <div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:24px;">
      <button type="button" onclick="closeEventDetailsModal()" style="flex:1;min-width:120px;padding:12px;border:1px solid rgba(148,163,184,.4);border-radius:12px;background:transparent;color:var(--text);font-weight:700;cursor:pointer;transition:background .2s;" onmouseover="this.style.background='var(--bg)'" onmouseout="this.style.background='transparent'">Close</button>
    </div>
  </div>
</div>

<!-- ─── EVENT DISAPPROVE MODAL ─── -->
<div id="eventDisapproveModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.65);z-index:1000;align-items:center;justify-content:center;">
  <div style="background:#0f172a;color:#f8fafc;border-radius:14px;width:min(95%,480px);margin:24px;padding:28px;box-shadow:0 20px 50px rgba(0,0,0,.28);border:1px solid rgba(148,163,184,.18);">
    <div style="display:flex;align-items:center;gap:12px;margin-bottom:18px;">
      <div style="width:42px;height:42px;border-radius:12px;background:rgba(239,68,68,.15);display:flex;align-items:center;justify-content:center;">
        📛
      </div>
      <div>
        <h3 style="margin:0;font-size:18px;font-weight:700;color:#f8fafc;">Disapprove Event</h3>
        <p style="margin:4px 0 0;font-size:13px;color:#cbd5e1;">Organizer will see this reason.</p>
      </div>
    </div>
    <p style="font-size:14px;color:#f8fafc;margin-bottom:18px;">You are about to disapprove <strong id="eventDisapproveTitle" style="color:#f87171;"></strong>. Please provide a clear reason.</p>
    <form id="eventDisapproveForm" method="POST" action="">
      @csrf @method('PATCH')
      <label style="display:block;font-size:12px;font-weight:700;color:#cbd5e1;margin-bottom:8px;">Disapproval Reason <span style="color:#f87171;">*</span></label>
      <textarea id="eventDisapproveReason" name="disapproval_reason" required maxlength="1000"
                oninput="document.getElementById('eventDisapproveCount').textContent = this.value.length"
                style="width:100%;min-height:110px;padding:14px;border:1px solid rgba(148,163,184,.35);border-radius:14px;background:#111827;color:#f8fafc;font-size:14px;line-height:1.6;resize:none;outline:none;transition:border-color .2s,box-shadow .2s;"
                onfocus="this.style.borderColor='rgba(59,130,246,.9)';this.style.boxShadow='0 0 0 3px rgba(59,130,246,.15)'"
                onblur="this.style.borderColor='rgba(148,163,184,.35)';this.style.boxShadow='none'"
                placeholder="e.g. Event violates guidelines, incomplete information, or scheduling conflict."></textarea>
      <div style="display:flex;justify-content:space-between;align-items:center;margin:10px 0 18px;font-size:12px;color:#cbd5e1;">
        <span>The organizer will see this message.</span>
        <span><span id="eventDisapproveCount">0</span> / 1000</span>
      </div>
      <div style="display:flex;gap:12px;flex-wrap:wrap;">
        <button type="button" onclick="closeEventDisapproveModal()" style="flex:1;min-width:120px;padding:12px;border:1px solid rgba(148,163,184,.35);border-radius:12px;background:transparent;color:#f8fafc;font-weight:700;cursor:pointer;transition:background .2s;" onmouseover="this.style.background='rgba(148,163,184,.15)'" onmouseout="this.style.background='transparent'">Cancel</button>
        <button type="submit" style="flex:1;min-width:120px;padding:12px;border:none;border-radius:12px;background:#f87171;color:#fff;font-weight:700;cursor:pointer;transition:transform .18s,box-shadow .18s;" onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 6px 18px rgba(248,113,113,.35)'" onmouseout="this.style.transform='';this.style.boxShadow=''">Confirm Disapprove</button>
      </div>
    </form>
  </div>
</div>

<script>
// ─── CURRENT USER ───
const currentUserId = {{ auth()->id() }};
const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';

// ─── COLOUR PALETTE ───
function togglePalette(){
  const drop = document.getElementById('paletteDrop');
  drop.style.display = drop.style.display === 'none' ? 'block' : 'none';
}
document.addEventListener('click', function(e){
  if(!e.target.closest('#paletteBtn') && !e.target.closest('#paletteDrop')){
    const drop = document.getElementById('paletteDrop');
    if(drop) drop.style.display = 'none';
  }
});

// ─── ACCENT SWATCHES ───
document.querySelectorAll('.accent-swatch').forEach(swatch => {
  swatch.addEventListener('click', function(){
    const accent = this.dataset.accent;
    const blue = this.dataset.blue;
    document.documentElement.style.setProperty('--accent', accent);
    document.documentElement.style.setProperty('--blue', blue);
    document.documentElement.style.setProperty('--scroll-thumb', accent);
    document.documentElement.style.setProperty('--sidebar-active', `linear-gradient(135deg,${accent},${blue})`);
    document.querySelectorAll('.accent-swatch').forEach(s => s.classList.remove('active'));
    this.classList.add('active');
    localStorage.setItem('accentColor', accent);
    localStorage.setItem('blueColor', blue);
  });
});

// ─── BACKGROUND SWATCHES ───
function isColorDark(hex) {
  const r = parseInt(hex.slice(1,3),16);
  const g = parseInt(hex.slice(3,5),16);
  const b = parseInt(hex.slice(5,7),16);
  return (r * 0.299 + g * 0.587 + b * 0.114) < 80;
}
function applyBgColor(bg) {
  const root = document.documentElement;
  root.style.setProperty('--bg', bg);
  if (isColorDark(bg)) {
    root.style.setProperty('--text', '#f0f4ff');
    root.style.setProperty('--muted', '#a8b4d0');
    root.style.setProperty('--card', 'rgba(255,255,255,0.07)');
    root.style.setProperty('--surface', 'rgba(255,255,255,0.07)');
    root.style.setProperty('--border', 'rgba(255,255,255,0.12)');
    root.style.setProperty('--shadow', '0 10px 30px rgba(0,0,0,0.4)');
  } else {
    root.style.setProperty('--text', '#111827');
    root.style.setProperty('--muted', '#7b8198');
    root.style.setProperty('--card', '#ffffff');
    root.style.setProperty('--surface', '#ffffff');
    root.style.setProperty('--border', '#e7eaf2');
    root.style.setProperty('--shadow', '0 10px 30px rgba(15,23,42,0.08)');
  }
}
document.querySelectorAll('.bg-swatch').forEach(swatch => {
  swatch.addEventListener('click', function(){
    const bg = this.dataset.bg;
    applyBgColor(bg);
    localStorage.setItem('bgColor', bg);
    document.querySelectorAll('.bg-swatch').forEach(s => s.classList.remove('active'));
    this.classList.add('active');
  });
});

document.querySelectorAll('.top-preset').forEach(btn => {
  btn.addEventListener('click', function(){
    const grad = this.dataset.grad;
    document.querySelector('.topbar').style.background = grad;
    localStorage.setItem('topbarGrad', grad);
  });
});

// ─── RESTORE SAVED PREFERENCES ───
(function(){
  const accent = localStorage.getItem('accentColor');
  const blue   = localStorage.getItem('blueColor');
  const grad   = localStorage.getItem('topbarGrad');
  const bg     = localStorage.getItem('bgColor');
  if(accent){
    document.documentElement.style.setProperty('--accent', accent);
    document.documentElement.style.setProperty('--blue', blue);
    document.documentElement.style.setProperty('--scroll-thumb', accent);
    document.documentElement.style.setProperty('--sidebar-active', `linear-gradient(135deg,${accent},${blue})`);
    const match = document.querySelector(`.accent-swatch[data-accent="${accent}"]`);
    if(match) match.classList.add('active');
  }
  if(grad){ const tb = document.querySelector('.topbar'); if(tb) tb.style.background = grad; }
  if(bg){
    applyBgColor(bg);
    const match = document.querySelector(`.bg-swatch[data-bg="${bg}"]`);
    if(match) match.classList.add('active');
  }
})();

// ─── THEME ───
function toggleTheme(){
  const html = document.documentElement;
  const next = html.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
  html.setAttribute('data-theme', next);
  localStorage.setItem('theme', next);
  document.getElementById('themeToggle').textContent = next === 'dark' ? '☀️' : '🌙';
}
(function(){
  const saved = localStorage.getItem('theme') || 'light';
  document.documentElement.setAttribute('data-theme', saved);
  document.getElementById('themeToggle').textContent = saved === 'dark' ? '☀️' : '🌙';
})();

// ─── SIDEBAR NAVIGATION ───
document.querySelectorAll('.sb-item').forEach(item => {
  item.addEventListener('click', function() {
    document.querySelectorAll('.sb-item').forEach(b => b.classList.remove('active'));
    this.classList.add('active');
    document.getElementById('pageTitle').textContent = this.dataset.title;
    document.getElementById('pageSub').textContent   = this.dataset.sub;
    const currentActive = document.querySelector('.page-section.active');
    if(currentActive){
      currentActive.style.opacity = '0';
      currentActive.style.transform = 'translateY(10px)';
      setTimeout(() => {
        currentActive.classList.remove('active');
        currentActive.style.opacity = '';
        currentActive.style.transform = '';
        const target = document.getElementById('page-' + this.dataset.page);
        if(target) target.classList.add('active');
      }, 120);
    } else {
      const target = document.getElementById('page-' + this.dataset.page);
      if(target) target.classList.add('active');
    }
  });
});

(function() {
  const initialPage = "{{ session('activePage', $activePage ?? 'dashboard') }}";
  const initialButton = document.querySelector(`.sb-item[data-page="${initialPage}"]`);
  if(initialButton) initialButton.click();
})();

// ─── TABLE HELPERS ───
function changeStatus(button, text, cls) {
  const row = button.closest('tr');
  const badge = row.querySelector('.badge');
  badge.textContent = text;
  badge.className = 'badge ' + cls;
}
function deleteUser(button) {
  if(confirm('Are you sure you want to delete this record?')) button.closest('tr').remove();
}

// ─── CREATE EVENT FORM TOGGLE ───
function showCreateEvent() {
  const f = document.getElementById('createEventForm');
  f.style.display = f.style.display === 'none' ? 'block' : 'none';
}

// ─── SIDEBAR BADGE HELPERS ───
function getSidebarBadgeCount() {
  const badge = document.getElementById('msgBadge');
  return badge ? (parseInt(badge.textContent) || 0) : 0;
}
function setSidebarBadgeCount(count) {
  const badge = document.getElementById('msgBadge');
  if(!badge) return;
  if(count > 0){
    badge.textContent = count;
    badge.classList.add('active');
  } else {
    badge.textContent = '';
    badge.classList.remove('active');
  }
}
function updateSidebarBadge(delta) {
  setSidebarBadgeCount(Math.max(0, getSidebarBadgeCount() + delta));
}

function getDateKey(date) {
  return date.toISOString().slice(0, 10);
}

function formatDateSeparator(date) {
  const today = new Date();
  const dateOnly = new Date(date.getFullYear(), date.getMonth(), date.getDate());
  const todayOnly = new Date(today.getFullYear(), today.getMonth(), today.getDate());
  const diff = Math.round((dateOnly - todayOnly) / 86400000);

  if (diff === 0) return 'Today';
  if (diff === -1) return 'Yesterday';
  return date.toLocaleDateString('en-US', { weekday: 'short', month: 'short', day: 'numeric' });
}

// ─── RENDER CONVERSATION ───
function renderConversation(messages) {
  const body = document.getElementById('msgBody');
  body.innerHTML = '';

  if(!messages || messages.length === 0){
    body.innerHTML = '<div style="text-align:center;color:var(--muted);padding:40px 20px;margin:auto;"><div style="font-size:32px;margin-bottom:10px;">🗨️</div><div style="font-size:14px;">No messages yet. Start the conversation!</div></div>';
    return;
  }

  const sorted = [...messages].sort((a, b) => new Date(a.created_at) - new Date(b.created_at));
  let lastDateKey = '';

  sorted.forEach(msg => {
    const messageDate = new Date(msg.created_at + 'Z');
    const currentDateKey = getDateKey(messageDate);
    if (currentDateKey !== lastDateKey) {
      const separator = document.createElement('div');
      separator.className = 'msg-date-separator';
      separator.textContent = formatDateSeparator(messageDate);
      body.appendChild(separator);
      lastDateKey = currentDateKey;
    }

    const isSent = msg.sender_id === currentUserId;
    const wrapper = document.createElement('div');
    wrapper.className = 'msg-wrapper ' + (isSent ? 'sent' : 'received');

    const content = document.createElement('div');
    content.className = 'msg-content';

    if (isSent) {
      const label = document.createElement('div');
      label.className = 'msg-label';
      label.textContent = 'You:';
      content.appendChild(label);
    }

    const bubble = document.createElement('div');
    bubble.className = 'bubble ' + (isSent ? 'out' : 'in');
    bubble.textContent = msg.body;

    if(!isSent && !msg.is_read){
      const dot = document.createElement('span');
      dot.className = 'unread-dot';
      dot.title = 'Unread';
      bubble.appendChild(dot);
    }
    content.appendChild(bubble);

    if(isSent){
      bubble.style.cursor = 'pointer';
      bubble.title = 'Click to edit';
      bubble.onclick = () => openEditMessageModal(msg.id, msg.body);
    }

    const time = document.createElement('div');
    time.className = 'msg-time';
    time.textContent = messageDate.toLocaleTimeString('en-US', { hour: 'numeric', minute: '2-digit', hour12: true });
    content.appendChild(time);

    wrapper.appendChild(content);
    body.appendChild(wrapper);
  });

  requestAnimationFrame(() => { body.scrollTop = body.scrollHeight; });
}

function updateMessagePreview(userId, preview) {
  const itemSpan = document.querySelector(`.msg-item[data-user-id="${userId}"] .msg-item-text > span:last-child`);
  if(itemSpan) {
    itemSpan.textContent = preview ? preview : 'No messages yet';
  }
}

function fetchConversation(userId) {
  const url = `/messages/conversation/${userId}`;
  return fetch(url, {
    headers: {
      'Accept': 'application/json',
      'X-CSRF-TOKEN': csrfToken,
    }
  }).then(response => response.json()).then(payload => {
    const recipientInput = document.getElementById('msgRecipientId');
    if(recipientInput) recipientInput.value = userId;

    document.getElementById('msgWith').textContent = payload.recipient.name;
    document.getElementById('msgWithSub').textContent = payload.recipient.role ? `${payload.recipient.role.charAt(0).toUpperCase() + payload.recipient.role.slice(1)} • ID: ${payload.recipient.id}` : `User ID: ${payload.recipient.id}`;
    const avatarEl = document.getElementById('msgHeaderAvatar');
    if(avatarEl) avatarEl.textContent = payload.recipient.name.charAt(0).toUpperCase();

    renderConversation(payload.messages || []);
    const lastMessage = payload.messages?.length ? payload.messages[payload.messages.length - 1] : null;
    const lastMessageBody = lastMessage ? lastMessage.body : '';
    updateMessagePreview(userId, lastMessageBody);
    return payload;
  }).catch(err => {
    console.error('Conversation fetch failed:', err);
    document.getElementById('msgBody').innerHTML = '<div style="text-align:center;color:var(--muted);padding:40px 20px;margin:auto;"><div style="font-size:32px;margin-bottom:10px;">⚠️</div><div style="font-size:14px;">Unable to load messages right now.</div></div>';
    return { messages: [] };
  });
}

function selectMsg(el) {
  document.querySelectorAll('.msg-item').forEach(m => m.classList.remove('active'));
  el.classList.add('active');

  const userId = el.dataset.userId || '';
  const name = el.dataset.userName || 'Unknown';
  const role = el.dataset.userRole || '';
  document.getElementById('msgWith').textContent = name;
  document.getElementById('msgWithSub').textContent = role ? `${role.charAt(0).toUpperCase() + role.slice(1)} • ID: ${userId}` : `User ID: ${userId}`;
  const avatarEl = document.getElementById('msgHeaderAvatar');
  if(avatarEl) avatarEl.textContent = name.charAt(0).toUpperCase();

  const recipientInput = document.getElementById('msgRecipientId');
  if(recipientInput && userId) recipientInput.value = userId;

  document.getElementById('msgBody').innerHTML = '';
  if(userId){
    fetchConversation(userId).then(payload => {
      const unread = (payload.messages || []).filter(m => m.sender_id !== currentUserId && !m.is_read);
      if(unread.length > 0){
        unread.forEach(msg => {
          fetch(`/messages/${msg.id}`, {
            method: 'PATCH',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
            body: JSON.stringify({ is_read: true })
          }).catch(err => console.error('Mark-read failed:', err));
        });
        el.classList.remove('has-unread');
        const itemBadge = el.querySelector('.msg-badge');
        if(itemBadge) itemBadge.remove();
        updateSidebarBadge(-unread.length);
      }
    });
  }
}

// ─── EDIT MESSAGE MODAL ───
function openEditMessageModal(messageId, messageBody){
  const modal = document.getElementById('editMessageModal');
  modal.dataset.messageId = messageId;
  document.getElementById('editMessageForm').action = `/messages/${messageId}`;
  document.getElementById('editMessageBody').value = messageBody;
  modal.style.display = 'flex';
  setTimeout(() => document.getElementById('editMessageBody').focus(), 60);
}
function closeEditMessageModal(){
  document.getElementById('editMessageModal').style.display = 'none';
}

function deleteMessage(){
  const modal = document.getElementById('editMessageModal');
  const messageId = modal.dataset.messageId;
  const recipientId = document.getElementById('msgRecipientId').value;
  if(!messageId || !recipientId) return;

  if(!confirm('Are you sure you want to delete this message?')) return;

  fetch(`/messages/${messageId}`, {
    method: 'DELETE',
    headers: {
      'X-CSRF-TOKEN': csrfToken,
    }
  }).then(response => {
    if(response.ok){
      closeEditMessageModal();
      fetchConversation(recipientId);
    } else {
      alert('Failed to delete message.');
    }
  }).catch(err => {
    console.error('Delete failed:', err);
    alert('Error deleting message.');
  });
}

// ─── ORGANIZER REJECT MODAL ───
function openOrganizerRejectModal(userId, userName){
  const modal = document.getElementById('organizerRejectModal');
  document.getElementById('orgRejectForm').action = `/admin/organizers/${userId}/disapprove`;
  document.getElementById('orgRejectUserName').textContent = userName;
  document.getElementById('orgRejectReason').value = '';
  document.getElementById('orgCharCount').textContent = '0';
  modal.style.display = 'flex';
  setTimeout(() => document.getElementById('orgRejectReason').focus(), 60);
}
function closeOrganizerRejectModal(){
  document.getElementById('organizerRejectModal').style.display = 'none';
}
document.getElementById('orgRejectReason')?.addEventListener('input', function(){
  document.getElementById('orgCharCount').textContent = this.value.length;
});

// ─── USER REJECT MODAL ───
function openUserRejectModal(userId, userName){
  document.getElementById('userRejectName').textContent = userName;
  document.getElementById('userRejectForm').action = `/admin/users/${userId}/disapprove`;
  document.getElementById('userRejectReason').value = '';
  document.getElementById('userRejectCount').textContent = '0';
  const modal = document.getElementById('userRejectModal');
  modal.style.display = 'flex';
  setTimeout(() => document.getElementById('userRejectReason').focus(), 60);
}
function closeUserRejectModal(){
  document.getElementById('userRejectModal').style.display = 'none';
}

// ─── EVENT DETAILS MODAL ───
function openEventDetailsModal(title, organizer, status, date, category, venue, description, bannerUrl, disapprovalReason){
  document.getElementById('eventDetailsTitle').textContent = title;
  document.getElementById('eventDetailsOrganizer').textContent = organizer;
  document.getElementById('eventDetailsStatus').textContent = status;
  document.getElementById('eventDetailsDate').textContent = date;
  document.getElementById('eventDetailsCategory').textContent = category;
  document.getElementById('eventDetailsVenue').textContent = venue;
  document.getElementById('eventDetailsDescription').textContent = description;
  const disapprovalSection = document.getElementById('eventDetailsDisapprovalSection');
  if(disapprovalReason){
    document.getElementById('eventDetailsDisapprovalReason').textContent = disapprovalReason;
    disapprovalSection.style.display = 'block';
  } else {
    disapprovalSection.style.display = 'none';
  }
  const bannerEl = document.getElementById('eventDetailsBanner');
  if(bannerUrl){
    bannerEl.innerHTML = `<img src="${bannerUrl}" alt="Event banner" style="width:100%;height:100%;object-fit:cover;" />`;
  } else {
    bannerEl.innerHTML = '<span>No banner uploaded</span>';
  }
  const modal = document.getElementById('eventDetailsModal');
  modal.style.display = 'flex';
}
function closeEventDetailsModal(){
  document.getElementById('eventDetailsModal').style.display = 'none';
}

// ─── EVENT DISAPPROVE MODAL ───
function openEventDisapproveModal(eventId, eventTitle){
  document.getElementById('eventDisapproveTitle').textContent = eventTitle;
  document.getElementById('eventDisapproveForm').action = `/admin/events/${eventId}/reject`;
  document.getElementById('eventDisapproveReason').value = '';
  document.getElementById('eventDisapproveCount').textContent = '0';
  const modal = document.getElementById('eventDisapproveModal');
  modal.style.display = 'flex';
  setTimeout(() => document.getElementById('eventDisapproveReason').focus(), 60);
}
function closeEventDisapproveModal(){
  document.getElementById('eventDisapproveModal').style.display = 'none';
}

// ─── MAINTENANCE MODE ───
function toggleMaintenanceMode(button){
  const input = document.getElementById('maintenanceEnabled');
  input.value = button.classList.contains('on') ? '0' : '1';
  button.classList.toggle('on');
  button.closest('form').submit();
}

// ─── LOGOUT ───
function handleLogout(){
  if(confirm('Are you sure you want to logout?')) document.getElementById('logoutForm').submit();
}

// ─── DOM READY: Auto-load first conversation ───
document.addEventListener('DOMContentLoaded', function(){
  // If we land directly on the messages page
  function initFirstConversation(){
    const firstItem = document.querySelector('#page-messages .msg-item[data-user-id]');
    if(firstItem) selectMsg(firstItem);
  }

  if(document.querySelector('#page-messages.active')){
    setTimeout(initFirstConversation, 100);
  }

  // Also trigger when clicking Messages in sidebar
  document.querySelectorAll('.sb-item[data-page="messages"]').forEach(btn => {
    btn.addEventListener('click', () => setTimeout(initFirstConversation, 200));
  });

  // Close modals on outside click
  ['editMessageModal','organizerRejectModal','userRejectModal','eventDetailsModal','eventDisapproveModal'].forEach(id => {
    const modal = document.getElementById(id);
    if(modal) modal.addEventListener('click', function(e){ if(e.target === this) this.style.display = 'none'; });
  });

  // ESC key closes modals
  document.addEventListener('keydown', function(e){
    if(e.key === 'Escape'){
      ['editMessageModal','organizerRejectModal','userRejectModal','eventDetailsModal','eventDisapproveModal'].forEach(id => {
        const m = document.getElementById(id);
        if(m && m.style.display === 'flex') m.style.display = 'none';
      });
    }
  });

  const sendForm = document.getElementById('msgSendForm');
  if(sendForm){
    sendForm.addEventListener('submit', function(event){
      event.preventDefault();
      const formData = new FormData(sendForm);
      const recipientId = formData.get('recipient_id');
      const body = (formData.get('body') || '').trim();
      if(!recipientId || !body){
        return;
      }

      fetch(sendForm.action, {
        method: 'POST',
        headers: {
          'X-CSRF-TOKEN': csrfToken,
          'Accept': 'application/json'
        },
        body: formData
      }).then(response => response.json()).then(() => {
        document.getElementById('msgInput').value = '';
        if(recipientId){
          updateMessagePreview(recipientId, body);
          fetchConversation(recipientId).then(() => {
            const activeItem = document.querySelector('.msg-item.active');
            if(activeItem) activeItem.classList.remove('has-unread');
          });
        }
      }).catch(err => {
        console.error('Message send failed:', err);
      });
    });
  }

  // Maintenance Mode Toggle
  function toggleMaintenanceMode(btn) {
    btn.classList.toggle('on');
    const enabled = btn.classList.contains('on') ? '1' : '0';
    document.getElementById('maintenanceEnabled').value = enabled;
    document.querySelector('#page-settings form').submit();
  }
});
</script>
</body>
</html>