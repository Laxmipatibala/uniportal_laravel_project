{{-- ============================================================
     UniPortal — Organizer Dashboard
     resources/views/organizer/dashboard.blade.php
     Standalone: no x-app-layout, no white navbar, dark by default
     ============================================================ --}}

<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>UniPortal — Organizer Dashboard</title>

  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@600;700;800&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>

  @vite(['resources/css/app.css', 'resources/js/app.js'])
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
  <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
  <meta name="csrf-token" content="{{ csrf_token() }}">

<style>
/* ── Reset & Root ─────────────────────────────────────────── */
*,*::before,*::after{margin:0;padding:0;box-sizing:border-box;}

:root{
  --bg:#0f172a;--surface:#131c31;--card:#18233d;--sidebar:#070b14;
  --sidebar-hover:rgba(255,255,255,.08);
  --sidebar-active:linear-gradient(135deg,#6c63ff,#4ea8ff);
  --border:#28334d;--text:#f4f7ff;--muted:#a3afd1;
  --accent:#6c63ff;--green:#00c9a7;--yellow:#f5a623;
  --red:#f25f7e;--blue:#4ea8ff;
  --shadow:0 10px 30px rgba(0,0,0,.35);
}
html[data-theme="light"]{
  --bg:#f5f7fb;--surface:#ffffff;--card:#ffffff;--sidebar:#0d111f;
  --border:#e7eaf2;--text:#111827;--muted:#7b8198;
  --shadow:0 10px 30px rgba(15,23,42,.08);
}

html, body {
  height: 100%;
  width: 100%;
  overflow: hidden;
}
body{font-family:'DM Sans',sans-serif;background:var(--bg);color:var(--text);overflow:hidden;}

/* ── Shell ────────────────────────────────────────────────── */
.shell{display:flex;height:100vh;}

/* ── Sidebar ──────────────────────────────────────────────── */
.sidebar{
  width:260px;background:var(--sidebar);color:#fff;
  display:flex;flex-direction:column;flex-shrink:0;
}
.sb-brand{
  padding:24px;display:flex;align-items:center;gap:14px;
  border-bottom:1px solid rgba(255,255,255,.08);
}
.sb-logo{
  width:50px;height:50px;border-radius:16px;
  background:linear-gradient(135deg,#6c63ff,#00c9a7);
  display:flex;align-items:center;justify-content:center;
  font-size:22px;font-weight:800;flex-shrink:0;
}
.sb-title{font-family:'Syne',sans-serif;font-size:20px;font-weight:800;}
.sb-sub{opacity:.6;font-size:12px;margin-top:2px;}

.sidebar-menu{flex:1;overflow-y:auto;padding:18px 12px;}
.sb-item{
  width:100%;border:none;background:none;
  color:rgba(255,255,255,.75);padding:14px 16px;margin-bottom:8px;
  border-radius:14px;cursor:pointer;font-size:15px;font-weight:600;
  display:flex;align-items:center;gap:14px;transition:.25s;text-align:left;
  font-family:'DM Sans',sans-serif;
}
.sb-item:hover{background:var(--sidebar-hover);color:#fff;}
.sb-item.active{background:var(--sidebar-active);color:#fff;}
.sb-badge{display:none;align-items:center;justify-content:center;min-width:22px;height:22px;padding:0 8px;border-radius:999px;background:#ef4444;color:#fff;font-size:11px;font-weight:700;flex-shrink:0;margin-left:auto;}
.sb-badge.active{display:inline-flex;}

.logout-wrap{padding:20px;border-top:1px solid rgba(255,255,255,.08);}
#logoutForm{display:none;}
.logout-btn{
  width:100%;border:none;background:rgba(242,95,126,.15);
  color:#ff8ca4;padding:14px;border-radius:14px;
  cursor:pointer;font-weight:700;font-size:14px;
  transition:.2s;font-family:'DM Sans',sans-serif;
}
.logout-btn:hover{background:#f25f7e;color:#fff;}

/* ── Main ─────────────────────────────────────────────────── */
.main{flex:1;display:flex;flex-direction:column;overflow:hidden;}

/* ── Topbar ───────────────────────────────────────────────── */
.topbar{
  height:80px;background:var(--surface);border-bottom:1px solid var(--border);
  padding:0 28px;display:flex;align-items:center;justify-content:space-between;
  flex-shrink:0;
}
.topbar-left h2{font-family:'Syne',sans-serif;font-size:28px;}
.topbar-left p{color:var(--muted);font-size:14px;margin-top:4px;}
.top-actions{display:flex;align-items:center;gap:16px;}
.theme-btn{
  width:46px;height:46px;border-radius:14px;
  border:1px solid var(--border);background:var(--card);
  color:var(--text);cursor:pointer;font-size:18px;
}
.profile{
  display:flex;align-items:center;gap:12px;background:var(--card);
  border:1px solid var(--border);padding:8px 14px;border-radius:16px;
  box-shadow:var(--shadow);
}
.profile-avatar{
  width:42px;height:42px;border-radius:50%;
  background:linear-gradient(135deg,#6c63ff,#4ea8ff);
  display:flex;align-items:center;justify-content:center;
  color:#fff;font-weight:800;font-size:14px;
}
.profile-info strong{display:block;font-size:14px;}
.profile-info span{color:var(--muted);font-size:12px;}

/* ── Page Layout ─────────────────────────────────────────── */
.page-content{flex:1;overflow-y:auto;padding:28px;}
.page-section{display:none;}
.page-section.active{display:block;}
.maintenance-banner{background:rgba(248,113,113,.12);border:1px solid rgba(248,113,113,.3);color:#991b1b;padding:16px 18px;border-radius:16px;margin-bottom:20px;}

/* ── Alert Bar ────────────────────────────────────────────── */
.alert-bar{
  background:rgba(0,201,167,.1);border:1px solid rgba(0,201,167,.25);
  color:var(--green);padding:13px 18px;border-radius:14px;
  margin-bottom:22px;font-size:13.5px;font-weight:600;
  display:flex;align-items:center;gap:10px;
}

/* ── Stat Grid ────────────────────────────────────────────── */
.stat-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:20px;margin-bottom:24px;}
.stat-card{
  background:var(--card);border:1px solid var(--border);
  border-radius:22px;padding:24px;box-shadow:var(--shadow);
  transition:.25s;cursor:default;
}
.stat-card:hover{transform:translateY(-4px);}
.stat-icon{
  width:52px;height:52px;border-radius:16px;
  display:flex;align-items:center;justify-content:center;
  font-size:22px;margin-bottom:18px;
}
.stat-title{color:var(--muted);font-size:14px;}
.stat-value{font-size:38px;font-weight:800;font-family:'Syne',sans-serif;margin-top:10px;}

/* ── Grid Layouts ─────────────────────────────────────────── */
.grid-2{display:grid;grid-template-columns:2fr 1fr;gap:22px;}
.grid-2-equal{display:grid;grid-template-columns:1fr 1fr;gap:20px;}

/* ── Card ─────────────────────────────────────────────────── */
.card{
  background:var(--card);border:1px solid var(--border);
  border-radius:22px;overflow:hidden;box-shadow:var(--shadow);
}
.card-header{
  padding:20px 24px;border-bottom:1px solid var(--border);
  display:flex;align-items:center;justify-content:space-between;
  flex-wrap:wrap;gap:10px;
}
.card-title{font-size:18px;font-family:'Syne',sans-serif;font-weight:700;}
.card-body{padding:24px;}

/* ── Table ────────────────────────────────────────────────── */
table{width:100%;border-collapse:collapse;}
th,td{padding:16px 20px;border-bottom:1px solid var(--border);}
th{text-align:left;color:var(--muted);font-size:12px;text-transform:uppercase;letter-spacing:.04em;}
tr:last-child td{border-bottom:none;}
tr:hover td{background:rgba(108,99,255,.04);}

/* ── Badges ───────────────────────────────────────────────── */
.badge{
  display:inline-flex;align-items:center;justify-content:center;
  padding:6px 14px;border-radius:999px;font-size:12px;font-weight:700;
}
.approved{background:rgba(0,201,167,.15);color:var(--green);}
.pending{background:rgba(245,166,35,.15);color:var(--yellow);}
.disapproved{background:rgba(242,95,126,.15);color:var(--red);}
.published{background:rgba(78,168,255,.15);color:var(--blue);}
.draft-b{background:rgba(242,95,126,.15);color:var(--red);}
.cat-pill{
  display:inline-block;padding:4px 10px;border-radius:999px;
  font-size:12px;font-weight:600;
  background:rgba(108,99,255,.1);color:var(--accent);
}

/* ── Buttons ──────────────────────────────────────────────── */
.actions{display:flex;gap:8px;flex-wrap:wrap;}
.btn{
  border:none;padding:8px 12px;border-radius:10px;
  cursor:pointer;font-size:12px;font-weight:700;
  transition:.2s;font-family:'DM Sans',sans-serif;
}
.btn:hover{opacity:.8;}
.btn-approve{background:rgba(0,201,167,.12);color:var(--green);}
.btn-disapprove{background:rgba(245,166,35,.12);color:var(--yellow);}
.btn-delete{background:rgba(242,95,126,.12);color:var(--red);}
.btn-primary{background:rgba(108,99,255,.12);color:var(--accent);}
.btn-blue{background:rgba(78,168,255,.12);color:var(--blue);}

.section-header{
  margin-bottom:24px;display:flex;
  align-items:center;justify-content:space-between;
}
.section-header h3{font-family:'Syne',sans-serif;font-size:22px;}
.section-header p{color:var(--muted);font-size:14px;margin-top:4px;}
.btn-new{
  border:none;background:linear-gradient(135deg,#6c63ff,#4ea8ff);
  color:#fff;padding:12px 22px;border-radius:14px;
  cursor:pointer;font-size:14px;font-weight:700;
  font-family:'DM Sans',sans-serif;
}

/* ── Search + Filter Tabs ─────────────────────────────────── */
.search-filter-row{display:flex;align-items:center;gap:12px;margin-bottom:16px;flex-wrap:wrap;}
.search-wrap{position:relative;}
.search-ico{position:absolute;left:12px;top:50%;transform:translateY(-50%);font-size:14px;pointer-events:none;}
.search-inp{
  padding:10px 14px 10px 36px;border-radius:12px;
  border:1px solid var(--border);background:var(--bg);
  color:var(--text);font-size:14px;font-family:'DM Sans',sans-serif;
  outline:none;width:220px;transition:.2s;
}
.search-inp:focus{border-color:var(--accent);}
.tabs-filter{display:flex;gap:6px;}
.tab-f{
  border:1px solid var(--border);background:transparent;
  color:var(--muted);padding:8px 16px;border-radius:10px;
  cursor:pointer;font-size:13px;font-weight:600;transition:.2s;
  font-family:'DM Sans',sans-serif;
}
.tab-f.on,.tab-f:hover{
  background:rgba(108,99,255,.1);
  border-color:rgba(108,99,255,.4);color:var(--accent);
}

/* ── Form ─────────────────────────────────────────────────── */
.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px;}
.form-field{display:flex;flex-direction:column;gap:8px;}
.form-field label{font-size:13px;color:var(--muted);font-weight:600;}
.field-help{font-size:12px;color:var(--muted);margin-top:4px;}
.flatpickr-time .numInputWrapper{position:relative;}
.flatpickr-time .numInputWrapper:nth-of-type(1)::before,
.flatpickr-time .numInputWrapper:nth-of-type(2)::before {
  content: '';
  position: absolute;
  top: -1.4rem;
  left: 0;
  right: 0;
  text-align: center;
  font-size: 12px;
  font-weight: 700;
  color: var(--muted);
}
.flatpickr-time .numInputWrapper:nth-of-type(1)::before {content: 'Hr';}
.flatpickr-time .numInputWrapper:nth-of-type(2)::before {content: 'Min';}
.date-time-preview{font-size:13px;color:var(--text);background:rgba(255,255,255,.03);border:1px solid rgba(255,255,255,.08);border-radius:12px;padding:12px;display:flex;align-items:center;gap:8px;flex-wrap:wrap;}
.form-field input,
.form-field select,
.form-field textarea{
  background:var(--bg);border:1px solid var(--border);
  border-radius:12px;padding:12px 16px;color:var(--text);
  font-size:14px;font-family:'DM Sans',sans-serif;outline:none;
}
.form-field input:focus,
.form-field select:focus,
.form-field textarea:focus{border-color:var(--accent);}
.form-field textarea{resize:vertical;min-height:100px;}
.btn-submit{
  border:none;background:linear-gradient(135deg,#6c63ff,#4ea8ff);
  color:#fff;padding:14px 28px;border-radius:14px;
  cursor:pointer;font-size:15px;font-weight:700;
  font-family:'DM Sans',sans-serif;
}
.btn-draft{
  border:none;background:rgba(245,166,35,.12);color:var(--yellow);
  padding:14px 22px;border-radius:14px;cursor:pointer;
  font-size:14px;font-weight:700;font-family:'DM Sans',sans-serif;
}
.form-actions{display:flex;gap:12px;flex-wrap:wrap;align-items:center;}

/* ── Activity ─────────────────────────────────────────────── */
.activity-item{padding:18px 0;border-bottom:1px solid var(--border);}
.activity-item:last-child{border-bottom:none;}
.activity-item strong{display:block;margin-bottom:6px;font-size:14px;}
.activity-item span{color:var(--muted);font-size:13px;}

/* ── Notification ─────────────────────────────────────────── */
.notif-item{
  padding:18px;border-radius:16px;border:1px solid var(--border);
  margin-bottom:12px;display:flex;gap:16px;align-items:flex-start;
}
.notif-icon{
  width:44px;height:44px;border-radius:14px;
  display:flex;align-items:center;justify-content:center;
  font-size:20px;flex-shrink:0;
}
.notif-body strong{display:block;margin-bottom:4px;font-size:15px;}
.notif-body span{color:var(--muted);font-size:13px;}
.notif-time{color:var(--muted);font-size:12px;margin-top:6px;display:block;}

/* ── Analytics bars ───────────────────────────────────────── */
.bar-wrap{display:flex;flex-direction:column;gap:14px;}
.bar-row{display:flex;align-items:center;gap:14px;}
.bar-label{width:100px;font-size:13px;color:var(--muted);}
.bar-track{flex:1;background:var(--border);border-radius:999px;height:10px;overflow:hidden;}
.bar-fill{height:100%;border-radius:999px;}
.bar-val{width:40px;font-size:13px;font-weight:700;text-align:right;}

/* ── Ticket Cards ─────────────────────────────────────────── */
.ticket-card{
  background:var(--card);border:1px solid var(--border);
  border-radius:18px;padding:20px;margin-bottom:14px;
  display:flex;justify-content:space-between;align-items:center;
}
.ticket-info strong{display:block;font-size:16px;}
.ticket-info span{font-size:13px;color:var(--muted);}
.ticket-meta{text-align:right;}
.ticket-meta strong{font-size:22px;font-family:'Syne',sans-serif;color:var(--accent);}
.ticket-meta span{font-size:12px;color:var(--muted);display:block;}

/* ── Payments ─────────────────────────────────────────────── */
.payment-row{
  display:flex;justify-content:space-between;align-items:center;
  padding:16px 0;border-bottom:1px solid var(--border);
}
.payment-row:last-child{border-bottom:none;}

/* ── Messages ─────────────────────────────────────────────── */
.msg-layout{
  display:grid;grid-template-columns:280px 1fr;
  height:calc(100vh - 230px);border-radius:22px;
  overflow:hidden;border:1px solid var(--border);
  align-items:flex-start;
}
.msg-list{background:var(--card);border-right:1px solid var(--border);overflow-y:auto;overflow-x:hidden;height:100%;max-height:100%;min-height:0;}
.msg-item{
  padding:16px 20px;cursor:pointer;
  border-bottom:1px solid var(--border);transition:.2s;
}
.msg-item:hover,.msg-item.active{background:rgba(108,99,255,.07);}
.msg-item strong{display:block;font-size:14px;}
.msg-item span{font-size:12px;color:var(--muted);}
.msg-panel{background:var(--card);display:flex;flex-direction:column;min-height:0;height:100%;}
.msg-header{padding:20px 24px;border-bottom:1px solid var(--border);display:flex;align-items:center;gap:14px;}
.msg-header-avatar{width:44px;height:44px;border-radius:50%;background:rgba(108,99,255,.12);color:var(--accent);display:flex;align-items:center;justify-content:center;font-size:18px;font-weight:700;}
.msg-header-info span{display:block;font-size:13px;color:var(--muted);margin-top:4px;}
.msg-body{
  flex:1;min-height:0;padding:24px;overflow-y:auto;
  display:flex;flex-direction:column;gap:14px;
}
.msg-item-row{display:flex;align-items:center;justify-content:space-between;gap:12px;}
.msg-item-text{flex:1;min-width:0;}
.msg-item-text strong{display:block;font-size:14px;}
.msg-item-text span{display:block;font-size:12px;color:var(--muted);overflow:hidden;text-overflow:ellipsis;white-space:nowrap;}
.msg-badge{background:var(--accent);color:#fff;min-width:28px;height:28px;display:inline-flex;align-items:center;justify-content:center;border-radius:999px;font-size:12px;font-weight:700;padding:0 10px;}
.msg-item.has-unread strong{font-weight:700;}
.msg-wrapper{display:flex;margin-bottom:8px;gap:8px;}
.msg-wrapper.sent{justify-content:flex-end;}
.msg-wrapper.received{justify-content:flex-start;}
.msg-content{display:flex;flex-direction:column;gap:3px;max-width:95%;min-width:0;}
.msg-wrapper.sent .msg-content{align-items:flex-end;}
.msg-wrapper.received .msg-content{align-items:flex-start;}
.msg-label{font-size:11px;color:var(--muted);font-weight:600;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:2px;}
.msg-wrapper.sent .msg-label{color:#2563eb;}
.msg-time{font-size:11px;color:var(--muted);margin-top:2px;}
.msg-wrapper.sent .msg-time{color:rgba(16,185,129,.8);}
.msg-date-separator{margin:18px auto 12px;display:block;width:max-content;padding:4px 14px;border-radius:999px;background:rgba(107,114,128,.09);color:var(--muted);font-size:12px;letter-spacing:0.4px;text-align:center;}
.unread-dot{width:8px;height:8px;background:#ef4444;border-radius:50%;display:inline-block;margin-left:6px;vertical-align:middle;}
.bubble{
  max-width:100%;padding:12px 16px;
  border-radius:18px;font-size:14px;line-height:1.7;white-space:pre-wrap;word-break:normal;overflow-wrap:break-word;
}
.bubble.in{background:none;color:#dc2626;border:none;padding:0;border-radius:18px;align-self:flex-start;}
.bubble.out{
  background:none;
  color:#10b981;border:none;padding:0;border-radius:18px;align-self:flex-end;
}
.msg-input-row{
  padding:16px 24px;border-top:1px solid var(--border);
  display:flex;gap:12px;
}
.msg-input{
  flex:1;background:var(--bg);border:1px solid var(--border);
  border-radius:14px;padding:12px 16px;color:var(--text);
  font-family:'DM Sans',sans-serif;font-size:14px;outline:none;
}
.msg-send{
  border:none;background:linear-gradient(135deg,#6c63ff,#4ea8ff);
  color:#fff;padding:12px 22px;border-radius:14px;
  cursor:pointer;font-weight:700;font-size:14px;
  font-family:'DM Sans',sans-serif;
}
.msg-send{
  border:none;background:linear-gradient(135deg,#6c63ff,#4ea8ff);
  color:#fff;padding:12px 22px;border-radius:14px;
  cursor:pointer;font-weight:700;font-size:14px;
  font-family:'DM Sans',sans-serif;
}

/* ── Settings / Profile ───────────────────────────────────── */
.setting-card{
  background:var(--card);border:1px solid var(--border);
  border-radius:22px;padding:24px;box-shadow:var(--shadow);
  margin-bottom:20px;
}
.setting-card h4{font-size:16px;font-family:'Syne',sans-serif;margin-bottom:18px;}
.toggle-row{
  display:flex;justify-content:space-between;align-items:center;
  padding:12px 0;border-bottom:1px solid var(--border);
}
.toggle-row:last-child{border-bottom:none;}
.toggle-row span{font-size:14px;}
.toggle{
  width:44px;height:24px;border-radius:999px;
  background:var(--border);border:none;cursor:pointer;
  position:relative;transition:.2s;
}
.toggle.on{background:var(--green);}
.toggle::after{
  content:'';position:absolute;width:18px;height:18px;
  background:#fff;border-radius:50%;top:3px;left:3px;transition:.2s;
}
.toggle.on::after{left:23px;}

/* ── Approval Request Cards ───────────────────────────────── */
.req-card{
  background:var(--card);border:1px solid var(--border);
  border-radius:16px;padding:18px;margin-bottom:12px;
}
.req-card-header{
  display:flex;align-items:center;
  justify-content:space-between;margin-bottom:8px;
}
.req-card-header strong{font-size:15px;}
.req-card p{font-size:13px;color:var(--muted);line-height:1.5;}

/* ── Attendee ─────────────────────────────────────────────── */
.user-cell{display:flex;align-items:center;gap:12px;}
.user-avatar{
  width:42px;height:42px;border-radius:50%;
  background:linear-gradient(135deg,#6c63ff,#4ea8ff);
  color:#fff;display:flex;align-items:center;
  justify-content:center;font-weight:700;font-size:14px;flex-shrink:0;
}

/* ── Log Items ────────────────────────────────────────────── */
.log-item{display:flex;gap:16px;padding:14px 0;border-bottom:1px solid var(--border);align-items:flex-start;}
.log-item:last-child{border-bottom:none;}
.log-icon{width:36px;height:36px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:16px;flex-shrink:0;}
.log-body strong{font-size:14px;display:block;}
.log-body span{font-size:12px;color:var(--muted);}

/* ── Responsive ───────────────────────────────────────────── */
@media(max-width:1200px){
  .stat-grid{grid-template-columns:repeat(2,1fr);}
  .grid-2,.grid-2-equal{grid-template-columns:1fr;}
}
@media(max-width:768px){
  .sidebar{display:none;}
  .stat-grid{grid-template-columns:1fr;}
  .page-content{padding:18px;}
  .topbar{padding:0 18px;}
  .msg-layout{grid-template-columns:1fr;}
}
</style>

<div class="shell">
  @php
    $activePage = old('activePage', session('activePage', 'dashboard'));
    $pageTitles = [
      'dashboard' => 'My Dashboard',
      'events' => 'My Events',
      'create' => 'Create Event',
      'approvals' => 'Approval Status',
      'attendees' => 'Attendees',
      'tickets' => 'Tickets',
      'payments' => 'Payments',
      'analytics' => 'Analytics',
      'messages' => 'Messages',
      'notifications' => 'Notifications',
      'profile' => 'My Profile',
    ];
    $pageSubs = [
      'dashboard' => 'Welcome back — manage your events and activity.',
      'events' => 'Create, manage and publish your events.',
      'create' => 'Submit a new event for admin approval.',
      'approvals' => 'Track the status of your submitted events.',
      'attendees' => 'View and manage event registrations.',
      'tickets' => 'Monitor ticket sales for your events.',
      'payments' => 'View your revenue and payouts.',
      'analytics' => 'Event performance and engagement stats.',
      'messages' => 'Communicate with admin and attendees.',
      'notifications' => 'Your platform notifications.',
      'profile' => 'Manage your organizer profile and settings.',
    ];
    $pageTitle = $pageTitles[$activePage] ?? $pageTitles['dashboard'];
    $pageSub = $pageSubs[$activePage] ?? $pageSubs['dashboard'];
  @endphp

  {{-- ═══════════════════════════════════════════════════════
       SIDEBAR
  ════════════════════════════════════════════════════════ --}}
  <aside class="sidebar">
    <div class="sb-brand">
      <div class="sb-logo">U</div>
      <div>
        <div class="sb-title">UniPortal</div>
        <div class="sb-sub">Organizer Panel</div>
      </div>
    </div>

    <div class="sidebar-menu">
      <button class="sb-item {{ $activePage === 'dashboard' ? 'active' : '' }}"
        data-page="dashboard"
        data-title="My Dashboard"
        data-sub="Welcome back — manage your events and activity.">
        🏠 Dashboard
      </button>
      <button class="sb-item {{ $activePage === 'events' ? 'active' : '' }}"
        data-page="events"
        data-title="My Events"
        data-sub="Create, manage and publish your events.">
        📅 My Events
      </button>
      <button class="sb-item {{ $activePage === 'create' ? 'active' : '' }}"
        data-page="create"
        data-title="Create Event"
        data-sub="Submit a new event for admin approval.">
        ➕ Create Event
      </button>
      <button class="sb-item {{ $activePage === 'approvals' ? 'active' : '' }}"
        data-page="approvals"
        data-title="Approval Status"
        data-sub="Track the status of your submitted events.">
        📋 Approval Status
      </button>
      <button class="sb-item {{ $activePage === 'attendees' ? 'active' : '' }}"
        data-page="attendees"
        data-title="Attendees"
        data-sub="View and manage event registrations.">
        👥 Attendees
      </button>
      <button class="sb-item {{ $activePage === 'tickets' ? 'active' : '' }}"
        data-page="tickets"
        data-title="Tickets"
        data-sub="Monitor ticket sales for your events.">
        🎟 Tickets
      </button>
      <button class="sb-item {{ $activePage === 'payments' ? 'active' : '' }}"
        data-page="payments"
        data-title="Payments"
        data-sub="View your revenue and payouts.">
        💳 Payments
      </button>
      <button class="sb-item {{ $activePage === 'analytics' ? 'active' : '' }}"
        data-page="analytics"
        data-title="Analytics"
        data-sub="Event performance and engagement stats.">
        📊 Analytics
      </button>
      @php
        $totalUnreadMessages = ($conversations ?? collect())->sum(function($conv) {
          return $conv->messages->where('sender_id', '!=', auth()->id())->where('is_read', false)->count();
        });
      @endphp
      <button class="sb-item {{ $activePage === 'messages' ? 'active' : '' }}"
        data-page="messages"
        data-title="Messages"
        data-sub="Communicate with admin and attendees.">
        💬 Messages
        <span class="sb-badge {{ $totalUnreadMessages > 0 ? 'active' : '' }}" id="msgBadge">{{ $totalUnreadMessages > 0 ? $totalUnreadMessages : '' }}</span>
      </button>
      <button class="sb-item {{ $activePage === 'notifications' ? 'active' : '' }}"
        data-page="notifications"
        data-title="Notifications"
        data-sub="Your platform notifications.">
        🔔 Notifications
      </button>
      <button class="sb-item {{ $activePage === 'profile' ? 'active' : '' }}"
        data-page="profile"
        data-title="My Profile"
        data-sub="Manage your organizer profile and settings.">
        ⚙️ My Profile
      </button>
    </div>

    <div class="logout-wrap">
      <form id="logoutForm" method="POST" action="{{ route('logout') }}">
        @csrf
      </form>
      <button class="logout-btn" onclick="handleLogout()">🚪 Logout</button>
    </div>
  </aside>

  {{-- ═══════════════════════════════════════════════════════
       MAIN
  ════════════════════════════════════════════════════════ --}}
  <div class="main">

    {{-- Topbar --}}
    <div class="topbar">
      <div class="topbar-left">
        <h2 id="pageTitle">{{ $pageTitle }}</h2>
        <p id="pageSub">{{ $pageSub }}</p>
      </div>
      <div class="top-actions">
        <button class="theme-btn" id="themeToggle" onclick="toggleTheme()">☀️</button>
        <div class="profile">
          <div class="profile-avatar">
            @if(auth()->user()->profile_photo)
              <img src="{{ asset('storage/' . auth()->user()->profile_photo) }}" alt="Profile photo" style="width:100%;height:100%;border-radius:inherit;object-fit:cover;" />
            @else
              {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
            @endif
          </div>
          <div class="profile-info">
            <strong>{{ auth()->user()->name }}</strong>
            <span>Event Organizer</span>
          </div>
        </div>
      </div>
    </div>

    <div class="page-content">

      {{-- ══════════════════════════════════════════════════
           1. DASHBOARD
      ═══════════════════════════════════════════════════ --}}
      <div class="page-section {{ $activePage === 'dashboard' ? 'active' : '' }}" id="page-dashboard">

        @if(session('success'))
          <div class="alert-bar">✓ {{ session('success') }}</div>
        @endif

        @if($maintenanceMode)
          <div class="maintenance-banner">
            <strong>Site is Under maintenance — try later on.</strong>
            <p style="margin:6px 0 0;color:inherit;">Maintenance mode is active. Organizer pages and messages will show this notice until the admin disables maintenance mode.</p>
          </div>
        @endif

        {{-- Stats --}}
        <div class="stat-grid">
          <div class="stat-card">
            <div class="stat-icon" style="background:rgba(108,99,255,.15)">📅</div>
            <div class="stat-title">Total Events</div>
            <div class="stat-value" style="color:var(--accent)">{{ $events->count() }}</div>
          </div>
          <div class="stat-card">
            <div class="stat-icon" style="background:rgba(78,168,255,.15)">🚀</div>
            <div class="stat-title">Published</div>
            <div class="stat-value" style="color:var(--blue)">{{ $events->where('status','published')->count() }}</div>
          </div>
          <div class="stat-card">
            <div class="stat-icon" style="background:rgba(245,166,35,.15)">⏳</div>
            <div class="stat-title">Pending Approval</div>
            <div class="stat-value" style="color:var(--yellow)">{{ $events->where('status','pending')->count() }}</div>
          </div>
          <div class="stat-card">
            <div class="stat-icon" style="background:rgba(0,201,167,.15)">🎟</div>
            <div class="stat-title">Tickets Sold</div>
            <div class="stat-value" style="color:var(--green)">{{ $totalTickets ?? 0 }}</div>
          </div>
        </div>

        {{-- Grid --}}
        <div class="grid-2">
          <div class="card">
            <div class="card-header">
              <div class="card-title">My Recent Events</div>
              <button class="btn btn-primary" onclick="navTo('events')">View All →</button>
            </div>
            <div class="card-body" style="padding:0">
              <table>
                <thead>
                  <tr>
                    <th>Event</th><th>Date</th><th>Status</th><th>Tickets</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse($events->take(5) as $event)
                  <tr>
                    <td><strong>{{ $event->title }}</strong></td>
                    <td>{{ \Carbon\Carbon::parse($event->event_date)->format('d M Y') }}</td>
                    <td>
                      <span class="badge {{ $event->status }}">{{ ucfirst($event->status) }}</span>
                    </td>
                    <td>{{ $event->tickets_sold ?? 0 }}</td>
                  </tr>
                  @empty
                  <tr>
                    <td colspan="4" style="text-align:center;color:var(--muted);padding:32px">
                      No events yet. <button class="btn btn-primary" onclick="navTo('create')">Create one →</button>
                    </td>
                  </tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </div>

          <div class="card">
            <div class="card-header"><div class="card-title">Recent Activity</div></div>
            <div class="card-body">
              @php
                $activities = [
                  ['icon'=>'📅','title'=>'Recent Events','description'=>'You have '.$events->count().' event(s) created'],
                  ['icon'=>'✅','title'=>'Published Events','description'=>$events->where('status','published')->count().' event(s) are live'],
                  ['icon'=>'⏳','title'=>'Pending Approval','description'=>$events->where('status','draft')->count().' event(s) awaiting admin review'],
                  ['icon'=>'📝','title'=>'Last Activity','description'=>$events->sortByDesc('created_at')->first() ? 'Latest event: '.$events->sortByDesc('created_at')->first()->title : 'No events created yet'],
                ];
              @endphp
              @foreach($activities as $activity)
              <div class="activity-item">
                <strong>{{ $activity['icon'] }} {{ $activity['title'] }}</strong>
                <span>{{ $activity['description'] }}</span>
              </div>
              @endforeach
            </div>
          </div>
        </div>
      </div>

      {{-- ══════════════════════════════════════════════════
           2. MY EVENTS
      ═══════════════════════════════════════════════════ --}}
      <div class="page-section" id="page-events">
        <div class="section-header">
          <div>
            <h3>My Events</h3>
            <p>Create, manage, and publish your events.</p>
          </div>
          <button class="btn-new" onclick="navTo('create')">+ Create Event</button>
        </div>

        <div class="search-filter-row">
          <div class="search-wrap">
            <span class="search-ico">🔍</span>
            <input class="search-inp" type="text" placeholder="Search events…"
              oninput="searchEventsTable(this.value)"/>
          </div>
          <div class="tabs-filter">
            <button class="tab-f on" onclick="filterEventsTab('all',this)">All</button>
            <button class="tab-f" onclick="filterEventsTab('published',this)">Published</button>
            <button class="tab-f" onclick="filterEventsTab('pending',this)">Pending</button>
            <button class="tab-f" onclick="filterEventsTab('draft',this)">Draft</button>
            <button class="tab-f" onclick="filterEventsTab('cancelled',this)">Cancelled</button>
          </div>
        </div>

        <div class="card">
          <div class="card-body" style="padding:0">
            @if($events->isEmpty())
              <div style="text-align:center;padding:64px 20px;color:var(--muted)">
                <div style="font-size:52px;margin-bottom:14px">🎪</div>
                <p style="margin-bottom:20px">No events yet. Create your first one!</p>
                <button class="btn-new" onclick="navTo('create')">Create Event</button>
              </div>
            @else
            <table>
              <thead>
                <tr>
                  <th>Title</th><th>Category</th><th>Date & Time</th>
                  <th>Venue</th><th>Tickets</th><th>Status</th><th>Actions</th>
                </tr>
              </thead>
              <tbody id="eventsTableBody">
                @foreach($events as $event)
                <tr data-status="{{ $event->status }}"
                    data-title="{{ strtolower($event->title) }}">
                  <td><strong>{{ $event->title }}</strong></td>
                  <td><span class="cat-pill">{{ $event->category }}</span></td>
                  <td>
                    {{ \Carbon\Carbon::parse($event->event_date)->format('d M Y') }}<br>
                    <small style="color:var(--muted)">
                      {{ \Carbon\Carbon::parse($event->event_time)->format('h:i A') }}
                    </small>
                  </td>
                  <td>
                    {{ $event->venue }}<br>
                    <small style="color:var(--muted)">{{ $event->location }}</small>
                  </td>
                  <td>{{ $event->tickets_sold ?? 0 }}</td>
                  <td>
                    <span class="badge {{ $event->status }}">{{ ucfirst($event->status) }}</span>
                  </td>
                  <td>
                    <div class="actions">
                      <a href="{{ route('events.show', $event) }}" class="btn btn-blue">👁 View</a>
                      <a href="{{ route('events.edit', $event) }}" class="btn btn-primary">✏️ Edit</a>

                      @if($event->status === 'draft')
                        <form method="POST" action="{{ route('events.publish', $event) }}" style="display:inline">
                          @csrf @method('PATCH')
                          <button class="btn btn-approve">📋 Submit</button>
                        </form>
                      @endif

                      @if($event->status === 'published')
                        <form method="POST" action="{{ route('events.unpublish', $event) }}" style="display:inline">
                          @csrf @method('PATCH')
                          <button class="btn btn-disapprove">⏸ Unpublish</button>
                        </form>
                      @endif

                      <form method="POST" action="{{ route('events.destroy', $event) }}" style="display:inline"
                        onsubmit="return confirm('Delete «{{ $event->title }}»?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-delete">🗑 Delete</button>
                      </form>
                    </div>
                  </td>
                </tr>
                @endforeach
              </tbody>
            </table>
            @endif
          </div>
        </div>
      </div>

      {{-- ══════════════════════════════════════════════════
           3. CREATE EVENT
      ═══════════════════════════════════════════════════ --}}
      <div class="page-section" id="page-create">
        <div class="section-header">
          <div>
            <h3>Create New Event</h3>
            <p>Submit an event for admin review and approval.</p>
          </div>
        </div>

        <div class="card">
          <div class="card-header"><div class="card-title">Event Details</div></div>
          <div class="card-body">
            <form method="POST" action="{{ route('events.store') }}" enctype="multipart/form-data">
              @csrf

              @if($errors->any())
                <div class="alert-bar" style="background:rgba(242,95,126,.1);border-color:rgba(242,95,126,.25);color:var(--red);margin-bottom:20px">
                  ⚠️ Please fix the errors below.
                </div>
              @endif

              <div class="form-grid">
                <div class="form-field">
                  <label>Event Title *</label>
                  <input type="text" name="title" value="{{ old('title') }}"
                    placeholder="e.g. Annual Music Festival" required/>
                  @error('title')<span style="color:var(--red);font-size:12px">{{ $message }}</span>@enderror
                </div>
                <div class="form-field">
                  <label>Category *</label>
                  <select name="category" required>
                    @php $categories = ['Cultural','Academic','Sports','Technical','Social','Business']; @endphp
                    @foreach($categories as $cat)
                      <option value="{{ $cat }}" {{ old('category') == $cat || (!old('category') && $loop->first) ? 'selected' : '' }}>
                        {{ $cat }}
                      </option>
                    @endforeach
                  </select>
                </div>
                <div class="form-field">
                  <label>Event Date *</label>
                  <input id="eventDateInput" type="text" name="event_date" value="{{ old('event_date') }}" placeholder="Click to choose date" required/>
                  <span class="field-help">📅 Click the field to open the calendar picker.</span>
                </div>
                <div class="form-field">
                  <label>Event Time *</label>
                  <div class="time-input-row">
                    <span class="time-part-label">Hr</span>
                    <span class="time-part-label">Min</span>
                  </div>
                  <input id="eventTimeInput" type="text" name="event_time" value="{{ old('event_time') }}" placeholder="Click to choose time" required/>
                  <span class="field-help">🕒 Click the field to open the time picker (24‑hour). Choose hour and minute.</span>
                </div>
                <div class="form-field" style="grid-column:1/-1">
                  <div class="date-time-preview" id="dateTimePreview">
                    <strong>Event date/time preview:</strong>
                    <span id="previewDate">{{ old('event_date') ? \Carbon\Carbon::parse(old('event_date'))->format('l, d M Y') : 'Select a date' }}</span>
                    ·
                    <span id="previewTime">{{ old('event_time') ? \Carbon\Carbon::createFromFormat('H:i', old('event_time'))->format('h:i A') : 'Select a time' }}</span>
                  </div>
                </div>
                <div class="form-field">
                  <label>Venue *</label>
                  <input type="text" name="venue" value="{{ old('venue') }}"
                    placeholder="e.g. Main Auditorium" required/>
                </div>
                <div class="form-field">
                  <label>Location *</label>
                  <input type="text" name="location" value="{{ old('location') }}"
                    placeholder="e.g. Block A, Ground Floor" required/>
                </div>
                <div class="form-field">
                  <label>Expected Attendees</label>
                  <input type="number" name="expected_attendees" value="{{ old('expected_attendees') }}"
                    placeholder="e.g. 200" min="1"/>
                </div>
                <div class="form-field">
                  <label>Ticket Price (₹)</label>
                  <input type="number" name="ticket_price" value="{{ old('ticket_price', 0) }}"
                    placeholder="0 for free" min="0"/>
                </div>
                <div class="form-field" style="grid-column:1/-1">
                  <label>Event Description *</label>
                  <textarea name="description" rows="4"
                    placeholder="Describe your event in detail…" required>{{ old('description') }}</textarea>
                </div>
                <div class="form-field" style="grid-column:1/-1">
                  <label>Banner Image</label>
                  <input type="file" name="banner_image" accept="image/*"/>
                </div>
              </div>

              <div class="form-actions">
                <button type="submit" name="action" value="submit" class="btn-submit">
                  📋 Submit for Approval
                </button>
                <button type="submit" name="action" value="draft" class="btn-draft">
                  💾 Save as Draft
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>

      {{-- ══════════════════════════════════════════════════
           4. APPROVAL STATUS
      ═══════════════════════════════════════════════════ --}}
      <div class="page-section" id="page-approvals">
        <div class="section-header">
          <div><h3>Approval Status</h3><p>Track all your submitted event requests.</p></div>
        </div>

        <div class="stat-grid" style="grid-template-columns:repeat(3,1fr)">
          <div class="stat-card">
            <div class="stat-icon" style="background:rgba(0,201,167,.15)">✅</div>
            <div class="stat-title">Approved</div>
            <div class="stat-value" style="color:var(--green)">
              {{ $events->where('status','published')->count() }}
            </div>
          </div>
          <div class="stat-card">
            <div class="stat-icon" style="background:rgba(245,166,35,.15)">⏳</div>
            <div class="stat-title">Pending Review</div>
            <div class="stat-value" style="color:var(--yellow)">
              {{ $events->where('status','pending')->count() }}
            </div>
          </div>
          <div class="stat-card">
            <div class="stat-icon" style="background:rgba(242,95,126,.15)">❌</div>
            <div class="stat-title">Rejected</div>
            <div class="stat-value" style="color:var(--red)">
              {{ $events->where('status','cancelled')->count() }}
            </div>
          </div>
        </div>

        <div class="card">
          <div class="card-header"><div class="card-title">Submission History</div></div>
          <div class="card-body">
            @forelse($events->sortByDesc('created_at') as $event)
            <div class="req-card">
              <div class="req-card-header">
                <strong>{{ $event->title }}</strong>
                <span class="badge {{ $event->status }}">{{ ucfirst($event->status) }}</span>
              </div>
              <p>
                Submitted {{ $event->created_at->format('d M Y') }}
                @if($event->approved_at)
                  · Reviewed {{ \Carbon\Carbon::parse($event->approved_at)->format('d M Y') }}
                @else
                  · Awaiting admin review · Usually takes 1–2 business days
                @endif
                @if($event->admin_note)
                  <br><em style="color:var(--muted)">"{{ $event->admin_note }}"</em>
                @endif
              </p>
            </div>
            @empty
            <p style="color:var(--muted);text-align:center;padding:32px">No submissions yet.</p>
            @endforelse
          </div>
        </div>
      </div>

      {{-- ══════════════════════════════════════════════════
           5. ATTENDEES
      ═══════════════════════════════════════════════════ --}}
      <div class="page-section" id="page-attendees">
        <div class="section-header">
          <div><h3>Attendees</h3><p>View registrations across your events.</p></div>
        </div>

        <div class="card">
          <div class="card-header">
            <div class="card-title">Registrations</div>
            <select id="eventFilter" onchange="filterAttendees(this.value)"
              style="background:var(--bg);border:1px solid var(--border);border-radius:10px;padding:8px 14px;color:var(--text);font-size:13px;outline:none;">
              <option value="all">All Events</option>
              @foreach($events->where('status','published') as $event)
                <option value="{{ $event->id }}">{{ $event->title }}</option>
              @endforeach
            </select>
          </div>
          <div class="card-body" style="padding:0">
            <table>
              <thead>
                <tr>
                  <th>Attendee</th><th>Event</th><th>Notes</th><th>Registered</th>
                  <th>Ticket #</th><th>Status</th><th>Actions</th>
                </tr>
              </thead>
              <tbody id="attendeesBody">
                @forelse($attendees ?? [] as $reg)
                <tr data-event="{{ $reg->event_id }}">
                  <td>
                    <div class="user-cell">
                      <div class="user-avatar">{{ strtoupper(substr($reg->user->name,0,1)) }}</div>
                      <div>
                        <strong>{{ $reg->user->name }}</strong>
                        <div style="font-size:12px;color:var(--muted)">{{ $reg->user->email }}</div>
                      </div>
                    </div>
                  </td>
                  <td>{{ $reg->event->title }}</td>
                  <td>{{ Str::limit($reg->notes, 35) ?: '—' }}</td>
                  <td>{{ $reg->created_at->format('d M Y') }}</td>
                  <td>#TKT-{{ str_pad($reg->id,4,'0',STR_PAD_LEFT) }}</td>
                  <td><span class="badge {{ $reg->status }}">{{ ucfirst($reg->status) }}</span></td>
                  <td>
                    <div class="actions">
                      <a href="{{ route('organizer.attendees.show', $reg) }}" class="btn btn-blue">👁 View</a>
                      @if($reg->status === 'pending')
                        <form method="POST" action="{{ route('organizer.attendees.confirm', $reg) }}" style="display:inline">
                          @csrf @method('PATCH')
                          <button class="btn btn-approve">✅ Confirm</button>
                        </form>
                        <button type="button" class="btn btn-disapprove" onclick="openAttendeeDisapproveModal({{ $reg->id }}, '{{ $reg->user->name }}')">
                          👎 Disapprove
                        </button>
                      @elseif($reg->status === 'confirmed')
                        <button type="button" class="btn btn-disapprove" onclick="openAttendeeDisapproveModal({{ $reg->id }}, '{{ $reg->user->name }}')">
                          👎 Disapprove
                        </button>
                      @elseif($reg->status === 'cancelled')
                        <form method="POST" action="{{ route('organizer.attendees.approve', $reg) }}" style="display:inline">
                          @csrf @method('PATCH')
                          <button class="btn btn-approve">✅ Approve</button>
                        </form>
                      @endif
                      <form method="POST" action="{{ route('organizer.attendees.remove', $reg) }}" style="display:inline"
                        onsubmit="return confirm('Remove this attendee?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-delete">🗑 Remove</button>
                      </form>
                    </div>
                  </td>
                </tr>
                @if($reg->status === 'cancelled' && $reg->disapproval_reason)
                <tr style="background:rgba(239,68,68,.05)">
                  <td colspan="7" style="padding:12px 16px">
                    <div style="background:#0f172a;border-left:3px solid #ef4444;border-radius:6px;padding:12px;color:#f8fafc">
                      <div style="font-weight:600;font-size:13px;margin-bottom:4px">Disapproval Reason</div>
                      <div style="font-size:13px;color:#cbd5e1">{{ $reg->disapproval_reason }}</div>
                    </div>
                  </td>
                </tr>
                @endif
                @empty
                <tr>
                  <td colspan="7" style="text-align:center;color:var(--muted);padding:32px">
                    No attendees yet.
                  </td>
                </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>

      {{-- ══════════════════════════════════════════════════
           6. TICKETS
      ═══════════════════════════════════════════════════ --}}
      <div class="page-section" id="page-tickets">
        <div class="section-header">
          <div><h3>Tickets</h3><p>Monitor ticket sales for your events.</p></div>
        </div>

        <div class="stat-grid" style="grid-template-columns:repeat(3,1fr)">
          <div class="stat-card">
            <div class="stat-icon" style="background:rgba(0,201,167,.15)">🎟</div>
            <div class="stat-title">Total Sold</div>
            <div class="stat-value" style="color:var(--green)">{{ $totalTickets ?? 0 }}</div>
          </div>
          <div class="stat-card">
            <div class="stat-icon" style="background:rgba(108,99,255,.15)">💰</div>
            <div class="stat-title">Revenue</div>
            <div class="stat-value" style="color:var(--accent)">₹{{ number_format($totalRevenue ?? 0) }}</div>
          </div>
          <div class="stat-card">
            <div class="stat-icon" style="background:rgba(78,168,255,.15)">📅</div>
            <div class="stat-title">Upcoming Events</div>
            <div class="stat-value" style="color:var(--blue)">
              {{ $events->where('status','published')->where('event_date','>=',now()->toDateString())->count() }}
            </div>
          </div>
        </div>

        <div class="card">
          <div class="card-header"><div class="card-title">Ticket Records</div></div>
          <div class="card-body">
            @forelse($events->whereIn('status',['published','approved']) as $event)
            <div class="ticket-card">
              <div class="ticket-info">
                <strong>{{ $event->title }}</strong>
                <span>
                  {{ \Carbon\Carbon::parse($event->event_date)->format('d M Y') }}
                  · {{ $event->venue }}
                </span>
              </div>
              <div class="ticket-meta">
                <strong>{{ $event->tickets_sold ?? 0 }}</strong>
                <span>Tickets Sold</span>
                <span class="badge approved" style="margin-top:8px">Active</span>
              </div>
            </div>
            @empty
            <p style="color:var(--muted);text-align:center;padding:32px">No ticket records found.</p>
            @endforelse
          </div>
        </div>
      </div>

      {{-- ══════════════════════════════════════════════════
           7. PAYMENTS
      ═══════════════════════════════════════════════════ --}}
      <div class="page-section" id="page-payments">
        <div class="section-header">
          <div><h3>Payments</h3><p>Your revenue and payout history.</p></div>
        </div>

        <div class="stat-grid" style="grid-template-columns:repeat(3,1fr)">
          <div class="stat-card">
            <div class="stat-icon" style="background:rgba(0,201,167,.15)">💰</div>
            <div class="stat-title">Total Earned</div>
            <div class="stat-value" style="color:var(--green)">₹{{ number_format($totalRevenue ?? 0) }}</div>
          </div>
          <div class="stat-card">
            <div class="stat-icon" style="background:rgba(245,166,35,.15)">⏳</div>
            <div class="stat-title">Pending Payout</div>
            <div class="stat-value" style="color:var(--yellow)">₹{{ number_format($pendingPayout ?? 0) }}</div>
          </div>
          <div class="stat-card">
            <div class="stat-icon" style="background:rgba(242,95,126,.15)">↩️</div>
            <div class="stat-title">Refunds</div>
            <div class="stat-value" style="color:var(--red)">₹{{ number_format($totalRefunds ?? 0) }}</div>
          </div>
        </div>

        <div class="card">
          <div class="card-header"><div class="card-title">Recent Transactions</div></div>
          <div class="card-body">
            @forelse($payments ?? [] as $payment)
            <div class="payment-row">
              <div>
                <strong>{{ $payment->description }}</strong>
                <div style="font-size:12px;color:var(--muted)">
                  {{ $payment->user->email ?? '' }} · {{ $payment->created_at->format('d M Y') }}
                </div>
              </div>
              <div style="text-align:right">
                <strong style="color:{{ $payment->type === 'refund' ? 'var(--red)' : 'var(--green)' }}">
                  {{ $payment->type === 'refund' ? '-' : '+' }}₹{{ number_format($payment->amount) }}
                </strong>
                <div>
                  <span class="badge {{ $payment->status }}">{{ ucfirst($payment->status) }}</span>
                </div>
              </div>
            </div>
            @empty
            <div class="payment-row">
              <div><strong>Ticket Sales — Music Fest</strong>
                <div style="font-size:12px;color:var(--muted)">Apr 2, 2025 · 142 tickets</div></div>
              <div style="text-align:right">
                <strong style="color:var(--green)">+₹14,200</strong>
                <div><span class="badge approved">Paid</span></div>
              </div>
            </div>
            <div class="payment-row">
              <div><strong>Ticket Sales — Jazz Night</strong>
                <div style="font-size:12px;color:var(--muted)">Apr 14, 2025 · 89 tickets</div></div>
              <div style="text-align:right">
                <strong style="color:var(--yellow)">₹8,900</strong>
                <div><span class="badge pending">Pending</span></div>
              </div>
            </div>
            @endforelse
          </div>
        </div>
      </div>

      {{-- ══════════════════════════════════════════════════
           8. ANALYTICS
      ═══════════════════════════════════════════════════ --}}
      <div class="page-section" id="page-analytics">
        <div class="section-header">
          <div><h3>Analytics</h3><p>Your event performance overview.</p></div>
        </div>

        <div class="stat-grid">
          <div class="stat-card">
            <div class="stat-icon" style="background:rgba(108,99,255,.15)">👁️</div>
            <div class="stat-title">Profile Views</div>
            <div class="stat-value" style="color:var(--accent)">{{ $profileViews ?? '—' }}</div>
          </div>
          <div class="stat-card">
            <div class="stat-icon" style="background:rgba(0,201,167,.15)">🎟</div>
            <div class="stat-title">Tickets Sold</div>
            <div class="stat-value" style="color:var(--green)">{{ $totalTickets ?? 0 }}</div>
          </div>
          <div class="stat-card">
            <div class="stat-icon" style="background:rgba(245,166,35,.15)">💰</div>
            <div class="stat-title">Revenue</div>
            <div class="stat-value" style="color:var(--yellow)">₹{{ number_format($totalRevenue ?? 0) }}</div>
          </div>
          <div class="stat-card">
            <div class="stat-icon" style="background:rgba(78,168,255,.15)">📈</div>
            <div class="stat-title">Growth</div>
            <div class="stat-value" style="color:var(--blue)">{{ $growth ?? '+0%' }}</div>
          </div>
        </div>

        <div class="grid-2">
          <div class="card">
            <div class="card-header"><div class="card-title">Attendance by Event</div></div>
            <div class="card-body">
              <div class="bar-wrap">
                @php
                  $maxTickets = $events->max('tickets_sold') ?: 1;
                  $barColors  = ['var(--accent)','var(--green)','var(--blue)','var(--yellow)','var(--red)'];
                  $i = 0;
                @endphp
                @forelse($events->sortByDesc('tickets_sold')->take(6) as $event)
                <div class="bar-row">
                  <span class="bar-label" title="{{ $event->title }}">
                    {{ Str::limit($event->title, 12) }}
                  </span>
                  <div class="bar-track">
                    <div class="bar-fill"
                      style="width:{{ ($event->tickets_sold / $maxTickets) * 100 }}%;background:{{ $barColors[$i % 5] }}">
                    </div>
                  </div>
                  <span class="bar-val">{{ $event->tickets_sold ?? 0 }}</span>
                </div>
                @php $i++; @endphp
                @empty
                <p style="color:var(--muted);text-align:center;padding:24px">No data yet.</p>
                @endforelse
              </div>
            </div>
          </div>

          <div class="card">
            <div class="card-header"><div class="card-title">Top Events</div></div>
            <div class="card-body" style="padding:0">
              <table>
                <thead><tr><th>Event</th><th>Attendees</th></tr></thead>
                <tbody>
                  @forelse($events->sortByDesc('tickets_sold')->take(5) as $event)
                  <tr>
                    <td><strong>{{ $event->title }}</strong></td>
                    <td><span class="badge approved">{{ $event->tickets_sold ?? 0 }}</span></td>
                  </tr>
                  @empty
                  <tr><td colspan="2" style="color:var(--muted);text-align:center;padding:24px">No data yet.</td></tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

      {{-- ══════════════════════════════════════════════════
           9. MESSAGES
      ═══════════════════════════════════════════════════ --}}
      <div class="page-section" id="page-messages">
        <div class="section-header">
          <div>
            <h3>Messages</h3>
            <p>Communicate with admin and attendees.</p>
          </div>
        </div>

        <div class="msg-layout">
          <div class="msg-list">
            @php $activeConversation = null; @endphp
            @forelse($conversations ?? [] as $conv)
            @php $unreadCount = $conv->messages->where('sender_id', '!=', auth()->id())->where('is_read', false)->count(); @endphp
            <div class="msg-item {{ $unreadCount > 0 ? 'has-unread' : '' }}"
                 data-user-id="{{ $conv->user->id }}"
                 data-user-name="{{ $conv->user->name }}"
                 data-user-role="{{ ($conv->is_attendee ?? false) ? 'attendee' : 'admin' }}"
                 data-conversation="{{ e(json_encode(['messages' => $conv->messages->map(fn($message) => [
                        'id' => $message->id,
                        'body' => $message->body,
                        'sender_id' => $message->sender_id,
                        'sender_name' => $message->sender->name ?? '',
                        'created_at' => $message->created_at->format('M d, Y H:i'),
                     ]), 'lastMessage' => $conv->lastMessage?->body])) }}"
                 onclick="selectMsg(this)">
              <div class="msg-item-row">
                <div class="msg-item-text">
                  <strong>{{ $conv->user->name }}{{ ($conv->is_attendee ?? false) ? ' 👤' : '' }}</strong>
                  <span>{{ Str::limit($conv->lastMessage?->body, 30) }}</span>
                </div>
                @if($unreadCount > 0)
                  <div class="msg-badge">{{ $unreadCount }}</div>
                @endif
              </div>
            </div>
            @empty
            <div class="msg-item active" style="cursor:default;">
              <strong style="color:var(--muted);">No recent messages</strong>
              <span>Open a conversation from the left panel.</span>
            </div>
            @endforelse
          </div>

          <div class="msg-panel">
            <div class="msg-header">
              <div class="msg-header-avatar" id="msgHeaderAvatar">S</div>
              <div class="msg-header-info">
                <strong id="msgWith">Select a conversation</strong>
                <span id="msgWithSub">Click a sender on the left to open chat.</span>
              </div>
            </div>
            <div class="msg-body" id="msgBody">
              <div class="chat-placeholder" style="text-align:center;color:var(--muted);padding:40px 20px;margin:auto;">
                <div style="font-size:32px;margin-bottom:10px;">🗨️</div>
                <div style="font-size:14px;">Click a user from the left panel to open the conversation.</div>
              </div>
            </div>
            <form id="msgSendForm" method="POST" action="{{ route('messages.send') }}">
              @csrf
              <input id="msgRecipientId" type="hidden" name="recipient_id" value="" />
              <div class="msg-input-row">
                <input id="msgInput" class="msg-input" name="body" type="text" placeholder="Type a message…" autocomplete="off" />
                <button class="msg-send" type="submit">Send</button>
              </div>
            </form>
          </div>
        </div>
      </div>

      {{-- ══════════════════════════════════════════════════
           10. NOTIFICATIONS
      ═══════════════════════════════════════════════════ --}}
      <div class="page-section" id="page-notifications">
        <div class="section-header">
          <div><h3>Notifications</h3><p>Your recent platform notifications.</p></div>
          <button class="btn btn-primary" onclick="markAllRead()">✅ Mark all read</button>
        </div>

        <div class="card">
          <div class="card-body">
            @forelse($notifications ?? [] as $notif)
            <div class="notif-item">
              <div class="notif-icon" style="background:rgba(108,99,255,.15)">{{ $notif->icon ?? '📢' }}</div>
              <div class="notif-body">
                <strong>{{ $notif->title }}</strong>
                <span>{{ $notif->body }}</span>
                <span class="notif-time">{{ $notif->created_at->diffForHumans() }}</span>
              </div>
            </div>
            @empty
            <div class="notif-item">
              <div class="notif-icon" style="background:rgba(0,201,167,.15)">✅</div>
              <div class="notif-body">
                <strong>Event Approved</strong>
                <span>Annual Music Fest approved by Admin</span>
                <span class="notif-time">2 hours ago</span>
              </div>
            </div>
            <div class="notif-item">
              <div class="notif-icon" style="background:rgba(78,168,255,.15)">🎟</div>
              <div class="notif-body">
                <strong>New Ticket Sale</strong>
                <span>12 new tickets sold for Jazz Night Vol. 2</span>
                <span class="notif-time">5 hours ago</span>
              </div>
            </div>
            <div class="notif-item">
              <div class="notif-icon" style="background:rgba(245,166,35,.15)">⚠️</div>
              <div class="notif-body">
                <strong>Pending Review</strong>
                <span>Open Mic Event is still under admin review</span>
                <span class="notif-time">1 day ago</span>
              </div>
            </div>
            <div class="notif-item">
              <div class="notif-icon" style="background:rgba(108,99,255,.15)">📢</div>
              <div class="notif-body">
                <strong>Platform Update</strong>
                <span>New organizer features available in your dashboard</span>
                <span class="notif-time">2 days ago</span>
              </div>
            </div>
            <div class="notif-item">
              <div class="notif-icon" style="background:rgba(0,201,167,.15)">💰</div>
              <div class="notif-body">
                <strong>Payout Processed</strong>
                <span>₹25,500 has been transferred to your account</span>
                <span class="notif-time">3 days ago</span>
              </div>
            </div>
            @endforelse
          </div>
        </div>
      </div>

      {{-- ══════════════════════════════════════════════════
           11. MY PROFILE
      ═══════════════════════════════════════════════════ --}}
      <div class="page-section {{ $activePage === 'profile' ? 'active' : '' }}" id="page-profile">
        <div class="section-header">
          <div><h3>My Profile</h3><p>Manage your organizer details and preferences.</p></div>
        </div>

        <div class="grid-2-equal">

          <div class="card">
            <div class="card-header"><div class="card-title">Personal Info</div></div>
            <div class="card-body">
              <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                @csrf @method('PATCH')
                <input type="hidden" name="activePage" value="profile" />

                @if(session('status') === 'profile-updated')
                  <div class="alert-bar">✅ Profile saved successfully.</div>
                @endif

                <div class="form-grid" style="grid-template-columns:1fr">
                  <div class="form-field">
                    <label>Full Name</label>
                    <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" required/>
                    @error('name')<div class="ferr">{{ $message }}</div>@enderror
                  </div>
                  <div class="form-field">
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" required/>
                    @error('email')<div class="ferr">{{ $message }}</div>@enderror
                  </div>
                  <div class="form-field">
                    <label>Phone</label>
                    <input type="text" name="phone" value="{{ old('phone', auth()->user()->phone ?? '') }}" placeholder="+91 xxxxx xxxxx"/>
                    @error('phone')<div class="ferr">{{ $message }}</div>@enderror
                  </div>
                  <div class="form-field">
                    <label>Organization / Club</label>
                    <input type="text" name="organization" value="{{ old('organization', auth()->user()->organization ?? '') }}" placeholder="e.g. Music Society"/>
                    @error('organization')<div class="ferr">{{ $message }}</div>@enderror
                  </div>
                  <div class="form-field">
                    <label>Bio</label>
                    <textarea name="bio" rows="3" placeholder="Tell us about yourself…">{{ old('bio', auth()->user()->bio ?? '') }}</textarea>
                    @error('bio')<div class="ferr">{{ $message }}</div>@enderror
                  </div>
                  <div class="form-field">
                    <label>Profile Photo</label>
                    <input type="file" name="profile_photo" accept="image/*"/>
                    @error('profile_photo')<div class="ferr">{{ $message }}</div>@enderror
                  </div>
                </div>
                <button type="submit" class="btn-submit">💾 Save Profile</button>
              </form>
            </div>
          </div>

          <div>
            <div class="setting-card">
              <h4>🔔 Notification Preferences</h4>
              <form method="POST" action="{{ route('organizer.notifications.prefs') }}">
                @csrf
                <input type="hidden" name="activePage" value="profile" />
                <div class="toggle-row">
                  <span>Email on event approval</span>
                  <button type="button" class="toggle {{ auth()->user()->notif_approval ? 'on' : '' }}"
                    onclick="togglePref(this,'notif_approval')"></button>
                </div>
                <div class="toggle-row">
                  <span>Ticket sale alerts</span>
                  <button type="button" class="toggle {{ auth()->user()->notif_tickets ? 'on' : '' }}"
                    onclick="togglePref(this,'notif_tickets')"></button>
                </div>
                <div class="toggle-row">
                  <span>Payout notifications</span>
                  <button type="button" class="toggle {{ auth()->user()->notif_payouts ? 'on' : '' }}"
                    onclick="togglePref(this,'notif_payouts')"></button>
                </div>
                <div class="toggle-row">
                  <span>Message alerts</span>
                  <button type="button" class="toggle {{ auth()->user()->notif_messages ? 'on' : '' }}"
                    onclick="togglePref(this,'notif_messages')"></button>
                </div>
              </form>
            </div>

            <div class="setting-card">
              <h4>🔐 Change Password</h4>
              <form method="POST" action="{{ route('password.update') }}">
                @csrf @method('PUT')
                <input type="hidden" name="activePage" value="profile" />

                @if(session('status') === 'password-updated')
                  <div class="alert-bar">✅ Password updated successfully.</div>
                @endif

                <div class="form-field" style="margin-bottom:12px">
                  <label>Current Password</label>
                  <input type="password" name="current_password" placeholder="••••••••"/>
                  @error('current_password')<div class="ferr">{{ $message }}</div>@enderror
                </div>
                <div class="form-field" style="margin-bottom:12px">
                  <label>New Password</label>
                  <input type="password" name="password" placeholder="••••••••"/>
                  @error('password')<div class="ferr">{{ $message }}</div>@enderror
                </div>
                <div class="form-field" style="margin-bottom:16px">
                  <label>Confirm New Password</label>
                  <input type="password" name="password_confirmation" placeholder="••••••••"/>
                </div>
                <button type="submit" class="btn-submit">🔒 Update Password</button>
              </form>
            </div>
          </div>
        </div>
      </div>

    </div>{{-- end page-content --}}
  </div>{{-- end main --}}

  {{-- ══════════════════════════════════════════════════
       ATTENDEE DISAPPROVE MODAL
  ═══════════════════════════════════════════════════ --}}
  <div id="attendeeDisapproveOverlay" style="display:none;position:fixed;top:0;left:0;right:0;bottom:0;background:rgba(0,0,0,.65);z-index:999;backdrop-filter:blur(2px);" onclick="closeAttendeeDisapproveModal()"></div>
  <div id="attendeeDisapproveModal" style="display:none;position:fixed;top:50%;left:50%;transform:translate(-50%,-50%);background:#0f172a;border:1px solid var(--border);border-radius:12px;box-shadow:0 20px 60px rgba(0,0,0,.5);z-index:1000;width:90%;max-width:500px;padding:0;overflow:hidden;">
    <div style="padding:24px;border-bottom:1px solid var(--border);display:flex;justify-content:space-between;align-items:center;">
      <div style="font-size:18px;font-weight:600">Disapprove Attendee</div>
      <button type="button" onclick="closeAttendeeDisapproveModal()" style="background:none;border:none;color:var(--muted);font-size:24px;cursor:pointer;padding:0">×</button>
    </div>
    <div style="padding:24px">
      <div id="attendeeDisapproveInfo" style="margin-bottom:20px;padding:12px;background:rgba(108,99,255,.1);border-radius:8px;color:var(--text);font-size:13px">
        Are you sure you want to disapprove <strong id="disapproveAttendeeNameDisplay"></strong>? This action will reject their registration.
      </div>
      <form id="attendeeDisapproveForm" method="POST">
        @csrf
        <div style="margin-bottom:16px">
          <label style="display:block;font-weight:500;margin-bottom:8px;color:var(--text);font-size:13px">Disapproval Reason</label>
          <textarea name="disapproval_reason" placeholder="Briefly explain why this attendee is being disapproved..." style="width:100%;border:1px solid var(--border);background:var(--surface);color:var(--text);border-radius:6px;padding:10px;font-family:inherit;font-size:13px;min-height:100px;resize:vertical;outline:none" maxlength="1000" required></textarea>
          <div style="margin-top:4px;font-size:11px;color:var(--muted);text-align:right">
            <span id="disapproveCharCount">0</span>/1000
          </div>
        </div>
        <div style="padding:16px 24px;border-top:1px solid var(--border);display:flex;gap:12px;justify-content:flex-end">
          <button type="button" onclick="closeAttendeeDisapproveModal()" class="btn" style="background:var(--surface);color:var(--text)">Cancel</button>
          <button type="submit" onclick="return submitAttendeeDisapprove()" class="btn btn-disapprove">👎 Disapprove</button>
        </div>
      </form>
  </div>

</div>{{-- end shell --}}

{{-- ═══════════════════════════════════════════════════════════
     JAVASCRIPT
════════════════════════════════════════════════════════════ --}}
<script>
// ── Theme — dark by default, persists per user preference ──────
function toggleTheme() {
  const html = document.documentElement;
  const next = html.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
  html.setAttribute('data-theme', next);
  localStorage.setItem('up_theme', next);
  document.getElementById('themeToggle').textContent = next === 'dark' ? '☀️' : '🌙';
}
(function () {
  // Default is dark; only switch to light if user explicitly chose it
  const saved = localStorage.getItem('up_theme') || 'dark';
  document.documentElement.setAttribute('data-theme', saved);
  document.getElementById('themeToggle').textContent = saved === 'dark' ? '☀️' : '🌙';
})();

// ── Sidebar Navigation ─────────────────────────────────────────
document.querySelectorAll('.sb-item').forEach(item => {
  item.addEventListener('click', function () {
    document.querySelectorAll('.sb-item').forEach(b => b.classList.remove('active'));
    this.classList.add('active');
    document.getElementById('pageTitle').textContent = this.dataset.title;
    document.getElementById('pageSub').textContent   = this.dataset.sub;
    document.querySelectorAll('.page-section').forEach(s => s.classList.remove('active'));
    const target = document.getElementById('page-' + this.dataset.page);
    if (target) target.classList.add('active');
  });
});

const currentActiveButton = document.querySelector('.sb-item.active');
if (currentActiveButton) {
  const targetSection = document.getElementById('page-' + currentActiveButton.dataset.page);
  document.querySelectorAll('.page-section').forEach(s => s.classList.remove('active'));
  if (targetSection) {
    targetSection.classList.add('active');
    document.getElementById('pageTitle').textContent = currentActiveButton.dataset.title;
    document.getElementById('pageSub').textContent   = currentActiveButton.dataset.sub;
  }
}

function navTo(page) {
  const btn = document.querySelector('[data-page="' + page + '"]');
  if (btn) btn.click();
}

// ── Logout ─────────────────────────────────────────────────────
function handleLogout() {
  if (confirm('Are you sure you want to logout?')) {
    document.getElementById('logoutForm').submit();
  }
}

// ── Events Table Filter ────────────────────────────────────────
let evCurrentTab = 'all';

function filterEventsTab(status, btn) {
  evCurrentTab = status;
  document.querySelectorAll('.tab-f').forEach(t => t.classList.remove('on'));
  btn.classList.add('on');
  applyEventsFilter();
}

function searchEventsTable(q) {
  applyEventsFilter(q.toLowerCase());
}

function applyEventsFilter(q = '') {
  const rows = document.querySelectorAll('#eventsTableBody tr');
  rows.forEach(row => {
    const matchTab    = evCurrentTab === 'all' || row.dataset.status === evCurrentTab;
    const matchSearch = !q || row.dataset.title.includes(q);
    row.style.display = (matchTab && matchSearch) ? '' : 'none';
  });
}

// ── Attendees Filter ───────────────────────────────────────────
function filterAttendees(eventId) {
  document.querySelectorAll('#attendeesBody tr').forEach(row => {
    row.style.display = (eventId === 'all' || row.dataset.event == eventId) ? '' : 'none';
  });
}

function updateDateTimePreview() {
  const dateInput = document.getElementById('eventDateInput');
  const timeInput = document.getElementById('eventTimeInput');
  const previewDate = document.getElementById('previewDate');
  const previewTime = document.getElementById('previewTime');

  if (dateInput && previewDate) {
    previewDate.textContent = dateInput.value
      ? new Date(dateInput.value).toLocaleDateString(undefined, {
          weekday: 'long', year: 'numeric', month: 'short', day: '2-digit'
        })
      : 'Select a date';
  }

  if (timeInput && previewTime) {
    previewTime.textContent = timeInput.value
      ? timeInput.value.replace(/^([0-9]{2}):([0-9]{2})$/, (match, hh, mm) => {
          const hour = parseInt(hh, 10);
          const suffix = hour >= 12 ? 'PM' : 'AM';
          const displayHour = hour % 12 === 0 ? 12 : hour % 12;
          return `${displayHour}:${mm} ${suffix}`;
        })
      : 'Select a time';
  }
}

document.getElementById('eventDateInput')?.addEventListener('change', updateDateTimePreview);
document.getElementById('eventTimeInput')?.addEventListener('change', updateDateTimePreview);

updateDateTimePreview();

// Initialize Flatpickr popup pickers
flatpickr("#eventDateInput", {
  dateFormat: "Y-m-d",
  allowInput: false,
  clickOpens: true,
  onChange: function(selectedDates, dateStr) {
    updateDateTimePreview();
  }
});

flatpickr("#eventTimeInput", {
  enableTime: true,
  noCalendar: true,
  dateFormat: "H:i",
  time_24hr: true,
  minuteIncrement: 1,
  scrollInput: true,
  allowInput: false,
  clickOpens: true,
  onChange: function(selectedDates, timeStr) {
    updateDateTimePreview();
  }
});

// ── Messages ───────────────────────────────────────────────────
const currentUserId = {{ auth()->id() }};
const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';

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
      const unreadMessages = (payload.messages || []).filter(m => m.sender_id !== currentUserId && !m.is_read);
      const unreadCount = payload.unread ?? unreadMessages.length;

      if(unreadMessages.length > 0){
        unreadMessages.forEach(msg => {
          fetch(`/messages/${msg.id}`, {
            method: 'PATCH',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
            body: JSON.stringify({ is_read: true })
          }).catch(err => console.error('Mark-read failed:', err));
        });

        const renderedMessages = payload.messages.map(msg => {
          if (msg.sender_id !== currentUserId) {
            return { ...msg, is_read: true };
          }
          return msg;
        });

        renderConversation(renderedMessages);
      }

      el.classList.remove('has-unread');
      const itemBadge = el.querySelector('.msg-badge');
      if(itemBadge) itemBadge.remove();

      if(unreadCount > 0){
        updateSidebarBadge(-unreadCount);
      }
    });
  }
}

function openEditMessageModal(messageId, messageBody) {
  const modal = document.getElementById('editMessageModal');
  modal.dataset.messageId = messageId;
  document.getElementById('editMessageForm').action = `/messages/${messageId}`;
  document.getElementById('editMessageBody').value = messageBody;
  modal.style.display = 'flex';
  setTimeout(() => document.getElementById('editMessageBody').focus(), 60);
}

function closeEditMessageModal() {
  document.getElementById('editMessageModal').style.display = 'none';
}

function deleteMessage() {
  const modal = document.getElementById('editMessageModal');
  const messageId = modal.dataset.messageId;
  const recipientId = document.getElementById('msgRecipientId')?.value;
  if (!messageId) return;

  if (!confirm('Delete this message? This action cannot be undone.')) {
    return;
  }

  fetch(`/messages/${messageId}`, {
    method: 'DELETE',
    headers: {
      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
      'Accept': 'application/json'
    }
  }).then(response => {
    if (!response.ok) {
      throw new Error('Delete failed');
    }
    return response.json();
  }).then(() => {
    closeEditMessageModal();
    if (recipientId) {
      fetchConversation(recipientId);
    }
  }).catch(err => {
    console.error(err);
    alert('Unable to delete message.');
  });
}

document.getElementById('msgInput')?.addEventListener('keydown', e => {
  if (e.key === 'Enter') return;
});

const messageForm = document.getElementById('msgSendForm');
if (messageForm) {
  messageForm.addEventListener('submit', function(event) {
    event.preventDefault();
    const formData = new FormData(this);
    const recipientId = formData.get('recipient_id');
    const body = (formData.get('body') || '').trim();
    if (!recipientId || !body) return;

    fetch(this.action, {
      method: 'POST',
      headers: {
        'Accept': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
      },
      body: formData
    }).then(response => response.json()).then(data => {
      if (data.success) {
        document.getElementById('msgInput').value = '';
        const activeItem = document.querySelector('.msg-item.active');
        const itemRecipientId = activeItem?.dataset.userId;
        if (itemRecipientId) {
          updateMessagePreview(itemRecipientId, body);
          selectMsg(activeItem);
        }
      }
    }).catch(err => {
      console.error('Message send failed:', err);
    });
  });
}

// ── Notification toggle prefs (AJAX) ──────────────────────────
function togglePref(btn, field) {
  btn.classList.toggle('on');
  const val = btn.classList.contains('on') ? 1 : 0;
  fetch('{{ route("organizer.notifications.prefs") }}', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': '{{ csrf_token() }}'
    },
    body: JSON.stringify({ field, value: val })
  });
}

// ── Mark all notifications read ────────────────────────────────
function markAllRead() {
  fetch('{{ route("organizer.notifications.markAllRead") }}', {
    method: 'POST',
    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
  }).then(() => {
    document.querySelectorAll('.notif-item').forEach(n => {
      n.style.opacity = '.5';
    });
  });
}

// ── Attendee Disapprove Modal ──────────────────────────────────
let currentAttendeeDisapproveId = null;

function openAttendeeDisapproveModal(registrationId, attendeeName) {
  currentAttendeeDisapproveId = registrationId;
  document.getElementById('disapproveAttendeeNameDisplay').textContent = attendeeName;
  document.getElementById('attendeeDisapproveModal').style.display = 'block';
  document.getElementById('attendeeDisapproveOverlay').style.display = 'block';
  document.getElementById('attendeeDisapproveForm').style.display = 'block';
  document.querySelector('#attendeeDisapproveForm textarea').value = '';
  updateDisapprovCharCount();
  
  // Close on ESC key
  document.addEventListener('keydown', handleAttendeeDisapproveEsc);
}

function closeAttendeeDisapproveModal() {
  document.getElementById('attendeeDisapproveModal').style.display = 'none';
  document.getElementById('attendeeDisapproveOverlay').style.display = 'none';
  currentAttendeeDisapproveId = null;
  document.removeEventListener('keydown', handleAttendeeDisapproveEsc);
}

function handleAttendeeDisapproveEsc(e) {
  if (e.key === 'Escape') {
    closeAttendeeDisapproveModal();
  }
}

function updateDisapprovCharCount() {
  const textarea = document.querySelector('#attendeeDisapproveForm textarea');
  const count = textarea.value.length;
  document.getElementById('disapproveCharCount').textContent = count;
}

document.querySelector('#attendeeDisapproveForm textarea')?.addEventListener('input', updateDisapprovCharCount);

function submitAttendeeDisapprove() {
  if (!currentAttendeeDisapproveId) return false;
  
  const reason = document.querySelector('#attendeeDisapproveForm textarea').value.trim();
  if (!reason) {
    alert('Please provide a disapproval reason.');
    return false;
  }
  
  document.getElementById('attendeeDisapproveForm').action = 
    `{{ route('organizer.attendees.disapprove', ':id') }}`.replace(':id', currentAttendeeDisapproveId);
  return true;
}

</script>

<div id="editMessageModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.55);z-index:1200;align-items:center;justify-content:center;">
  <div style="background:#fff;border-radius:18px;max-width:520px;width:92%;padding:28px;box-shadow:0 20px 50px rgba(0,0,0,.25);margin:auto;">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:18px;">
      <div>
        <h3 style="margin:0;font-size:20px;font-weight:700;color:#111;">Edit Message</h3>
        <p style="margin:6px 0 0;font-size:13px;color:#6b7280;">Update the text of your sent message.</p>
      </div>
      <button type="button" onclick="closeEditMessageModal()" style="border:none;background:none;font-size:24px;cursor:pointer;color:#6b7280;line-height:1;">&times;</button>
    </div>
    <form id="editMessageForm" method="POST" action="">
      @csrf
      @method('PATCH')
      <label style="display:block;font-size:13px;font-weight:700;color:#4b5563;margin-bottom:10px;">Message</label>
      <textarea id="editMessageBody" name="body" required maxlength="2000" style="width:100%;min-height:140px;padding:14px;border:1px solid #d1d5db;border-radius:14px;background:#f8fafc;color:#111;font-family:inherit;font-size:14px;resize:vertical;outline:none;"></textarea>
      <div style="display:flex;justify-content:flex-end;gap:12px;margin-top:18px;flex-wrap:wrap;">
        <button type="button" onclick="closeEditMessageModal()" style="padding:12px 18px;border:1px solid #d1d5db;border-radius:12px;background:transparent;color:#111;cursor:pointer;">Cancel</button>
        <button type="button" onclick="deleteMessage()" style="padding:12px 18px;border:1px solid #ef4444;border-radius:12px;background:#ef4444;color:#fff;cursor:pointer;">Delete</button>
        <button type="submit" style="padding:12px 18px;border:none;border-radius:12px;background:#4f46e5;color:#fff;cursor:pointer;">Save changes</button>
      </div>
    </form>
  </div>
</div>

</html>