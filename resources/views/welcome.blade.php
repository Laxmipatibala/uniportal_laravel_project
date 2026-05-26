<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{{ $site_name ?? 'UniPortal' }} — University Event Management</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,800;0,900;1,700;1,800&family=Space+Grotesk:wght@300;400;500;600;700&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
<style>
*{box-sizing:border-box;margin:0;padding:0}
:root{
  --bg:#060b18;--bg2:#0d1528;--bg3:#111e36;
  --surface:#0f1c33;--surface2:#162440;
  --border:rgba(255,255,255,.07);--border2:rgba(255,255,255,.13);
  --text:#e8edf5;--text2:#8a97b0;--text3:#5a6a85;
  --accent:#22d3ee;--accent2:#0ea5e9;
  --accent-soft:rgba(34,211,238,.12);--glow:rgba(34,211,238,.18);
  --font-display:'Playfair Display',serif;
  --font-body:'Space Grotesk',sans-serif;
  --font-mono:'DM Mono',monospace;
}
.theme-violet{--accent:#a78bfa;--accent2:#7c3aed;--accent-soft:rgba(167,139,250,.12);--glow:rgba(167,139,250,.18)}
.theme-emerald{--accent:#34d399;--accent2:#059669;--accent-soft:rgba(52,211,153,.12);--glow:rgba(52,211,153,.18)}
.theme-rose{--accent:#fb7185;--accent2:#e11d48;--accent-soft:rgba(251,113,133,.12);--glow:rgba(251,113,133,.18)}
.theme-amber{--accent:#fbbf24;--accent2:#d97706;--accent-soft:rgba(251,191,36,.12);--glow:rgba(251,191,36,.18)}

/* ── LIGHT MODE ── */
.light-mode{
  --bg:#f0f4ff;--bg2:#e8eeff;--bg3:#dde6ff;
  --surface:#ffffff;--surface2:#f5f7ff;
  --border:rgba(0,0,0,.07);--border2:rgba(0,0,0,.13);
  --text:#0f1c33;--text2:#4a5a7a;--text3:#8a97b0;
}
/* light mode nav */
.light-mode nav{background:rgba(240,244,255,.9)!important}
/* light mode surface text should stay dark */
.light-mode .stat-n,
.light-mode .pc-title,
.light-mode .mc-title,
.light-mode .ab-title,
.light-mode .fc-title,
.light-mode .feat-card h3,
.light-mode .step-card h3,
.light-mode .about-left h2,
.light-mode .av-title,
.light-mode .testi-name,
.light-mode .sec-header h2,
.light-mode .cta-box h2,
.light-mode .as-num{color:var(--accent)}
.light-mode .feat-card p,
.light-mode .step-card p,
.light-mode .about-left p,
.light-mode .av-text,
.light-mode .testi-text,
.light-mode .hero-sub,
.light-mode .sec-header p{color:var(--text2)}

html{scroll-behavior:smooth}
body{
  font-family:var(--font-body);
  background:var(--bg);color:var(--text);
  overflow-x:hidden;
  transition:background .4s,color .4s;
  min-height:100vh;
  cursor:auto;
}

/* ── PARTICLE CANVAS BG ── */
#particle-canvas{
  position:fixed;inset:0;
  width:100%;height:100%;
  pointer-events:none;z-index:0;
  opacity:.55;
  transition:opacity .4s;
}
.light-mode #particle-canvas{opacity:.25}

/* ── ORBS ── */
.orb{position:fixed;border-radius:50%;filter:blur(100px);pointer-events:none;z-index:0;transition:background .5s}
.orb1{width:600px;height:600px;top:-150px;left:-150px;background:var(--glow);animation:drift1 14s ease-in-out infinite}
.orb2{width:500px;height:500px;bottom:-120px;right:-120px;background:var(--glow);animation:drift2 16s ease-in-out infinite}
@keyframes drift1{0%,100%{transform:translate(0,0)}50%{transform:translate(70px,50px)}}
@keyframes drift2{0%,100%{transform:translate(0,0)}50%{transform:translate(-60px,-40px)}}

/* ── NAV ── */
nav{
  position:sticky;top:0;z-index:100;
  display:flex;align-items:center;justify-content:space-between;
  padding:16px 40px;
  background:rgba(6,11,24,.78);
  backdrop-filter:blur(20px);-webkit-backdrop-filter:blur(20px);
  border-bottom:0.5px solid var(--border2);
  transition:background .4s;
}
.logo{
  font-family:var(--font-display);font-size:26px;font-weight:800;
  color:var(--text);text-decoration:none;font-style:italic;letter-spacing:-.5px;
}
.logo span{color:var(--accent);font-style:normal}
.nav-links{display:flex;gap:32px}
.nav-a{
  font-size:13px;font-weight:500;letter-spacing:.04em;
  color:var(--text2);cursor:pointer;position:relative;
  padding-bottom:3px;transition:color .2s;text-decoration:none;
  font-family:var(--font-mono);
}
.nav-a::after{content:'';position:absolute;bottom:0;left:0;width:0;height:1.5px;background:var(--accent);transition:width .25s;border-radius:99px}
.nav-a:hover,.nav-a.act{color:var(--accent)}
.nav-a:hover::after,.nav-a.act::after{width:100%}
.nav-right{display:flex;align-items:center;gap:10px}
.mode-btn{
  width:36px;height:36px;border-radius:50%;
  border:0.5px solid var(--border2);background:var(--surface);
  color:var(--text2);cursor:pointer;
  display:flex;align-items:center;justify-content:center;
  font-size:16px;transition:all .2s;
}
.mode-btn:hover{background:var(--accent-soft);color:var(--accent);border-color:var(--accent)}
.btn-login{
  padding:8px 18px;border-radius:8px;
  border:0.5px solid var(--border2);background:transparent;
  color:var(--text);font-family:var(--font-body);font-size:13px;font-weight:600;
  cursor:pointer;transition:all .2s;text-decoration:none;display:inline-flex;align-items:center;
  letter-spacing:.03em;
}
.btn-login:hover{background:var(--surface);border-color:var(--accent);color:var(--accent)}
.btn-register{
  padding:8px 20px;border-radius:8px;
  background:var(--accent);color:#060b18;
  font-family:var(--font-body);font-size:13px;font-weight:700;
  border:none;cursor:pointer;transition:all .2s;text-decoration:none;
  display:inline-flex;align-items:center;letter-spacing:.03em;
}
.btn-register:hover{opacity:.85;transform:translateY(-1px)}

/* ── HERO ── */
.hero{
  position:relative;z-index:1;
  display:grid;grid-template-columns:1fr 1fr;
  gap:48px;align-items:center;
  padding:80px 40px 64px;
  max-width:1200px;margin:0 auto;
}
.hero-badge{
  display:inline-flex;align-items:center;gap:8px;
  background:var(--accent-soft);border:0.5px solid var(--accent);
  border-radius:30px;padding:5px 16px;
  font-size:11px;color:var(--accent);
  margin-bottom:24px;
  font-family:var(--font-mono);letter-spacing:.08em;text-transform:uppercase;
  animation:fadeUp .7s ease both;
}
.pdot{width:7px;height:7px;background:var(--accent);border-radius:50%;animation:pulse 2s infinite}
@keyframes pulse{0%,100%{opacity:1;transform:scale(1)}50%{opacity:.35;transform:scale(.6)}}
.hero h1{
  font-family:var(--font-display);
  font-size:58px;font-weight:900;line-height:1.05;
  color:var(--text);margin-bottom:20px;
  animation:fadeUp .8s .1s ease both;
  letter-spacing:-1.5px;
}
.hero h1 em{font-style:italic;color:var(--accent)}
.hero-sub{
  font-size:16px;color:var(--text2);line-height:1.8;font-weight:400;
  max-width:460px;margin-bottom:32px;
  animation:fadeUp .8s .2s ease both;
}
.hero-btns{display:flex;gap:14px;flex-wrap:wrap;margin-bottom:48px;animation:fadeUp .8s .3s ease both}
.hbtn{
  padding:13px 28px;border-radius:10px;
  font-family:var(--font-body);font-size:14px;font-weight:700;
  cursor:pointer;transition:all .22s;
  display:inline-flex;align-items:center;gap:8px;text-decoration:none;
  letter-spacing:.02em;
}
.hbtn-solid{background:var(--accent);color:#060b18;border:none}
.hbtn-solid:hover{opacity:.85;transform:translateY(-2px)}
.hbtn-ghost{background:transparent;color:var(--text);border:0.5px solid var(--border2)}
.hbtn-ghost:hover{background:var(--surface);border-color:var(--accent);color:var(--accent)}
.stats{display:grid;grid-template-columns:repeat(3,1fr);gap:14px;animation:fadeUp .8s .4s ease both}
.stat{
  background:var(--surface);border:0.5px solid var(--border2);
  border-radius:14px;padding:18px;
  cursor:default;transition:all .25s;position:relative;overflow:hidden;
}
.stat::before{content:'';position:absolute;inset:0;background:var(--accent-soft);opacity:0;transition:opacity .2s}
.stat:hover::before{opacity:1}
.stat:hover{border-color:var(--accent);transform:translateY(-4px)}
.stat-n{font-family:var(--font-display);font-size:30px;font-weight:800;color:var(--accent);position:relative}
.stat-l{font-size:12px;color:var(--text2);margin-top:5px;position:relative;font-family:var(--font-mono);letter-spacing:.04em}

/* ── PREVIEW CARD ── */
.hero-right{position:relative;animation:fadeUp .8s .25s ease both}
.preview-card{
  background:var(--surface);border:0.5px solid var(--border2);
  border-radius:22px;padding:24px;transition:border-color .3s;
}
.preview-card:hover{border-color:var(--accent)}
.pc-top{display:flex;align-items:center;justify-content:space-between;margin-bottom:20px}
.pc-title{font-family:var(--font-display);font-size:18px;font-weight:700;color:var(--text)}
.pc-sub{font-size:12px;color:var(--text3);margin-top:3px;font-family:var(--font-mono)}
.pc-icon{
  width:44px;height:44px;border-radius:11px;
  background:var(--accent-soft);border:0.5px solid var(--accent);
  display:flex;align-items:center;justify-content:center;
  color:var(--accent);font-size:20px;
}
.search-box{
  background:var(--surface2);border:0.5px solid var(--border2);
  border-radius:9px;padding:10px 15px;
  display:flex;align-items:center;gap:10px;
  margin-bottom:18px;transition:border-color .2s;
}
.search-box:focus-within{border-color:var(--accent)}
.search-box input{
  background:none;border:none;outline:none;
  color:var(--text);font-size:13px;width:100%;
  font-family:var(--font-body);
}
.search-box input::placeholder{color:var(--text3)}
.mini-grid{display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:16px}
.mini-card{
  background:var(--surface2);border:0.5px solid var(--border2);
  border-radius:13px;padding:16px;
  cursor:pointer;transition:all .22s;position:relative;overflow:hidden;
}
.mini-card::before{content:'';position:absolute;inset:0;background:var(--accent-soft);opacity:0;transition:opacity .2s}
.mini-card:hover::before{opacity:1}
.mini-card:hover{border-color:var(--accent);transform:scale(1.03)}
.mc-icon{font-size:24px;color:var(--accent);margin-bottom:9px;position:relative}
.mc-title{font-family:var(--font-display);font-size:14px;font-weight:700;color:var(--text);position:relative}
.mc-sub{font-size:11px;color:var(--text2);margin-top:3px;position:relative;font-family:var(--font-mono)}
.analytics-box{background:var(--surface2);border:0.5px solid var(--border2);border-radius:13px;padding:16px}
.ab-top{display:flex;justify-content:space-between;align-items:center;margin-bottom:14px}
.ab-title{font-family:var(--font-display);font-size:14px;font-weight:700;color:var(--text)}
.ab-badge{font-size:11px;color:#10b981;background:rgba(16,185,129,.15);padding:3px 10px;border-radius:20px;font-family:var(--font-mono)}
.bar-row{margin-bottom:11px}
.bar-meta{display:flex;justify-content:space-between;font-size:11px;color:var(--text2);margin-bottom:6px;font-family:var(--font-mono)}
.bar-track{height:5px;background:var(--bg3);border-radius:99px;overflow:hidden;cursor:pointer}
.bar-fill{height:100%;border-radius:99px;transition:width .9s cubic-bezier(.4,0,.2,1)}
.bf-a{background:var(--accent)}
.bf-b{background:#a78bfa}
.bf-c{background:#fbbf24}
.float-card{
  position:absolute;bottom:-20px;left:-24px;
  background:var(--surface);border:0.5px solid var(--border2);
  border-radius:14px;padding:13px 18px;
  display:flex;align-items:center;gap:12px;
  animation:floatBounce 3.5s ease-in-out infinite;
  z-index:5;box-shadow:0 8px 32px rgba(0,0,0,.35);
}
@keyframes floatBounce{0%,100%{transform:translateY(0)}50%{transform:translateY(-10px)}}
.fc-icon{
  width:40px;height:40px;border-radius:9px;
  background:var(--accent-soft);border:0.5px solid var(--accent);
  display:flex;align-items:center;justify-content:center;
  color:var(--accent);font-size:18px;
}
.fc-title{font-family:var(--font-display);font-size:13px;font-weight:700;color:var(--text)}
.fc-sub{font-size:11px;color:var(--text2);font-family:var(--font-mono)}

/* ── SECTION COMMON ── */
.section{position:relative;z-index:1;padding:72px 40px;max-width:1200px;margin:0 auto}
.sec-header{text-align:center;margin-bottom:48px}
.sec-header h2{
  font-family:var(--font-display);
  font-size:44px;font-weight:900;color:var(--text);margin-bottom:10px;letter-spacing:-1px;
}
.sec-header p{font-size:15px;color:var(--text2);font-weight:400}
.sec-line{width:52px;height:3px;background:var(--accent);border-radius:99px;margin:14px auto 0;transition:background .4s}
.sep{height:0.5px;background:var(--border2);margin:0 40px}

/* ── FEATURES ── */
.feat-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}
.feat-card{
  background:var(--surface);border:0.5px solid var(--border2);
  border-radius:18px;padding:28px;
  cursor:pointer;transition:all .3s cubic-bezier(.34,1.56,.64,1);
  position:relative;overflow:hidden;
}
.feat-card::before{content:'';position:absolute;inset:0;background:var(--accent-soft);opacity:0;transition:opacity .25s}
.feat-card:hover::before{opacity:1}
.feat-card:hover{border-color:var(--accent);transform:translateY(-8px) rotate(-0.5deg)}
.feat-card:hover .fi{transform:rotate(12deg) scale(1.15)}
.fi{
  width:52px;height:52px;border-radius:14px;
  background:var(--accent-soft);border:0.5px solid var(--accent);
  display:flex;align-items:center;justify-content:center;
  color:var(--accent);font-size:24px;
  margin-bottom:18px;transition:transform .3s cubic-bezier(.34,1.56,.64,1);position:relative;
}
.feat-card h3{font-family:var(--font-display);font-size:18px;font-weight:700;color:var(--text);margin-bottom:10px;position:relative;letter-spacing:-.3px}
.feat-card p{font-size:13px;color:var(--text2);line-height:1.7;position:relative}

/* ── HOW IT WORKS ── */
.how-section{
  background:var(--bg2);
  border-top:0.5px solid var(--border2);border-bottom:0.5px solid var(--border2);
  padding:72px 0;transition:background .4s;
}
.how-inner{max-width:1200px;margin:0 auto;padding:0 40px}
.how-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}
.step-card{
  text-align:center;background:var(--surface);
  border:0.5px solid var(--border2);
  border-radius:18px;padding:32px 22px;
  transition:all .3s cubic-bezier(.34,1.56,.64,1);cursor:default;
  position:relative;overflow:hidden;
}
.step-card::before{content:'';position:absolute;inset:0;background:var(--accent-soft);opacity:0;transition:opacity .2s}
.step-card:hover::before{opacity:1}
.step-card:hover{border-color:var(--accent);transform:translateY(-6px)}
.step-num-wrap{
  width:56px;height:56px;border-radius:50%;
  border:1.5px solid var(--accent);background:var(--accent-soft);
  display:flex;align-items:center;justify-content:center;
  margin:0 auto 18px;position:relative;
}
.step-num{font-family:var(--font-display);font-size:24px;font-weight:900;color:var(--accent);position:relative;font-style:italic}
.step-card h3{font-family:var(--font-display);font-size:18px;font-weight:700;color:var(--text);margin-bottom:10px;position:relative;letter-spacing:-.3px}
.step-card p{font-size:13px;color:var(--text2);line-height:1.7;position:relative}

/* ── ABOUT ── */
.about-section{
  background:var(--bg2);
  border-top:0.5px solid var(--border2);border-bottom:0.5px solid var(--border2);
  padding:72px 0;transition:background .4s;
}
.about-inner{max-width:1200px;margin:0 auto;padding:0 40px}
.about-grid{display:grid;grid-template-columns:1fr 1fr;gap:64px;align-items:center}
.about-badge{
  display:inline-flex;align-items:center;gap:8px;
  background:var(--accent-soft);border:0.5px solid var(--accent);
  border-radius:30px;padding:5px 16px;
  font-size:11px;color:var(--accent);margin-bottom:22px;
  font-family:var(--font-mono);letter-spacing:.06em;text-transform:uppercase;
}
.about-left h2{
  font-family:var(--font-display);
  font-size:40px;font-weight:900;color:var(--text);line-height:1.15;margin-bottom:18px;letter-spacing:-.8px;
}
.about-left h2 em{font-style:italic;color:var(--accent)}
.about-left p{font-size:14px;color:var(--text2);line-height:1.85;margin-bottom:16px}
.about-vals{display:flex;flex-direction:column;gap:14px;margin-top:28px}
.about-val{
  display:flex;align-items:flex-start;gap:16px;
  background:var(--surface);border:0.5px solid var(--border2);
  border-radius:14px;padding:18px 20px;
  transition:all .3s cubic-bezier(.34,1.56,.64,1);cursor:default;
}
.about-val:hover{border-color:var(--accent);transform:translateX(8px)}
.av-icon{
  width:42px;height:42px;min-width:42px;border-radius:11px;
  background:var(--accent-soft);border:0.5px solid var(--accent);
  display:flex;align-items:center;justify-content:center;
  color:var(--accent);font-size:20px;
}
.av-title{font-family:var(--font-display);font-size:15px;font-weight:700;color:var(--text);margin-bottom:4px;letter-spacing:-.2px}
.av-text{font-size:12px;color:var(--text2);line-height:1.6}
.about-right{position:relative}
.about-img-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px}

/* ── ABOUT IMAGE CARDS ── */
.about-img-card{
  border-radius:18px;overflow:hidden;
  background:var(--surface);border:0.5px solid var(--border2);
  aspect-ratio:1;position:relative;
  transition:all .3s cubic-bezier(.34,1.56,.64,1);cursor:pointer;
}
.about-img-card:hover{border-color:var(--accent);transform:scale(1.04)}
.about-img-card:first-child{grid-column:span 2;aspect-ratio:2/1}
.about-img-card img{
  width:100%;height:100%;object-fit:cover;display:block;
  transition:transform .5s ease;filter:brightness(.72) saturate(1.1);
}
.about-img-card:hover img{transform:scale(1.07);filter:brightness(.85) saturate(1.2)}
.aic-label{
  position:absolute;bottom:14px;left:14px;
  background:rgba(6,11,24,.85);backdrop-filter:blur(10px);
  border:0.5px solid rgba(255,255,255,.15);
  border-radius:8px;padding:6px 14px;
  font-family:var(--font-display);font-size:12px;font-weight:700;color:#e8edf5;
  font-style:italic;
}
.aic-overlay{
  position:absolute;inset:0;background:var(--accent-soft);
  display:flex;align-items:center;justify-content:center;
  opacity:0;transition:opacity .3s;
}
.about-img-card:hover .aic-overlay{opacity:1}
.aic-view{
  width:42px;height:42px;border-radius:50%;
  background:var(--accent);color:#060b18;
  display:flex;align-items:center;justify-content:center;
  font-size:18px;transform:scale(.7);transition:transform .3s;
}
.about-img-card:hover .aic-view{transform:scale(1)}
.about-float{
  position:absolute;top:-16px;right:-18px;
  background:var(--surface);border:0.5px solid var(--accent);
  border-radius:14px;padding:14px 18px;
  display:flex;align-items:center;gap:12px;
  animation:floatBounce 4s ease-in-out infinite;
  box-shadow:0 8px 32px rgba(0,0,0,.35);z-index:5;
}
.about-float .fc-icon{width:36px;height:36px}
.about-stat-row{display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin-top:14px}
.about-stat{
  background:var(--surface);border:0.5px solid var(--border2);
  border-radius:12px;padding:14px;text-align:center;transition:all .2s;
}
.about-stat:hover{border-color:var(--accent);transform:translateY(-3px)}
.as-num{font-family:var(--font-display);font-size:22px;font-weight:800;color:var(--accent);font-style:italic}
.as-label{font-size:11px;color:var(--text2);margin-top:3px;font-family:var(--font-mono)}

/* ── TESTIMONIALS ── */
.testi-section{position:relative;z-index:1;padding:72px 40px;max-width:1200px;margin:0 auto}
.testi-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}
.testi-card{
  background:var(--surface);border:0.5px solid var(--border2);
  border-radius:20px;padding:28px;
  transition:all .3s cubic-bezier(.34,1.56,.64,1);cursor:default;
  position:relative;overflow:hidden;display:flex;flex-direction:column;
}
.testi-card::before{content:'';position:absolute;inset:0;background:var(--accent-soft);opacity:0;transition:opacity .25s}
.testi-card:hover::before{opacity:1}
.testi-card:hover{border-color:var(--accent);transform:translateY(-7px)}
.testi-quote{
  font-size:48px;color:var(--accent);opacity:.25;
  font-family:var(--font-display);line-height:1;
  margin-bottom:10px;position:relative;font-style:italic;
}
.testi-text{font-size:13px;color:var(--text2);line-height:1.8;margin-bottom:22px;flex:1;position:relative}
.testi-stars{display:flex;gap:3px;margin-bottom:16px;position:relative}
.testi-star{color:var(--accent);font-size:14px}
.testi-author{display:flex;align-items:center;gap:12px;position:relative}
.testi-avatar{
  width:42px;height:42px;min-width:42px;border-radius:50%;
  background:var(--accent-soft);border:1.5px solid var(--accent);
  display:flex;align-items:center;justify-content:center;
  font-family:var(--font-display);font-size:13px;font-weight:800;color:var(--accent);font-style:italic;
}
.testi-name{font-family:var(--font-display);font-size:14px;font-weight:700;color:var(--text);letter-spacing:-.2px}
.testi-role{font-size:11px;color:var(--text3);margin-top:2px;font-family:var(--font-mono)}
.testi-badge{
  background:var(--accent-soft);border:0.5px solid var(--accent);
  border-radius:20px;padding:3px 10px;
  font-size:10px;color:var(--accent);font-family:var(--font-mono);font-weight:600;
  margin-bottom:12px;align-self:flex-start;text-transform:uppercase;letter-spacing:.05em;
}

/* ── GALLERY ── */
.gallery-section{
  background:var(--bg2);
  border-top:0.5px solid var(--border2);border-bottom:0.5px solid var(--border2);
  padding:72px 0;overflow:hidden;
}
.gallery-inner{max-width:1200px;margin:0 auto;padding:0 40px}
.gallery-track-wrap{overflow:hidden;position:relative;margin-top:48px}
.gallery-track-wrap::before,.gallery-track-wrap::after{
  content:'';position:absolute;top:0;bottom:0;width:100px;z-index:10;pointer-events:none;
}
.gallery-track-wrap::before{left:0;background:linear-gradient(to right,var(--bg2),transparent)}
.gallery-track-wrap::after{right:0;background:linear-gradient(to left,var(--bg2),transparent)}
.gallery-track{
  display:flex;gap:18px;
  animation:galleryScroll 45s linear infinite;width:max-content;
}
.gallery-track:hover{animation-play-state:paused}
@keyframes galleryScroll{0%{transform:translateX(0)}100%{transform:translateX(-50%)}}
.gallery-item{
  flex-shrink:0;width:280px;height:190px;
  border-radius:18px;border:0.5px solid var(--border2);
  overflow:hidden;position:relative;cursor:pointer;
  transition:border-color .3s,transform .3s cubic-bezier(.34,1.56,.64,1);
}
.gallery-item:hover{border-color:var(--accent);transform:scale(1.04)}
.gallery-item img{
  width:100%;height:100%;object-fit:cover;display:block;
  transition:transform .5s ease;filter:brightness(.7) saturate(1.15);
}
.gallery-item:hover img{transform:scale(1.1);filter:brightness(.85) saturate(1.25)}
.gi-label{
  position:absolute;bottom:12px;left:12px;right:12px;
  background:rgba(6,11,24,.85);backdrop-filter:blur(10px);
  border:0.5px solid rgba(255,255,255,.12);
  border-radius:8px;padding:6px 12px;
  font-family:var(--font-display);font-size:12px;font-weight:700;color:#e8edf5;
  text-align:center;font-style:italic;transition:background .2s;
}
.gallery-item:hover .gi-label{background:rgba(34,211,238,.2);border-color:var(--accent)}
.gi-overlay{
  position:absolute;inset:0;
  display:flex;align-items:center;justify-content:center;
  opacity:0;transition:opacity .3s;
}
.gallery-item:hover .gi-overlay{opacity:1}
.gi-icon{
  width:48px;height:48px;border-radius:50%;
  background:var(--accent);
  display:flex;align-items:center;justify-content:center;
  color:#060b18;font-size:22px;
  transform:scale(.6);transition:transform .3s cubic-bezier(.34,1.56,.64,1);
  box-shadow:0 0 0 8px rgba(34,211,238,.15);
}
.gallery-item:hover .gi-icon{transform:scale(1)}

/* ── CTA ── */
.cta-wrap{position:relative;z-index:1;padding:72px 40px;max-width:1200px;margin:0 auto}
.cta-box{
  background:var(--surface);border:0.5px solid var(--accent);
  border-radius:28px;padding:64px 40px;
  text-align:center;position:relative;overflow:hidden;
}
.cta-box::before,.cta-box::after{content:'';position:absolute;border-radius:50%;pointer-events:none;background:var(--glow)}
.cta-box::before{top:-100px;right:-100px;width:320px;height:320px}
.cta-box::after{bottom:-80px;left:-80px;width:240px;height:240px}
.cta-box h2{
  font-family:var(--font-display);
  font-size:40px;font-weight:900;color:var(--text);margin-bottom:12px;position:relative;letter-spacing:-1px;
}
.cta-box p{font-size:15px;color:var(--text2);max-width:440px;margin:0 auto 32px;line-height:1.78;position:relative}
.cta-btns{display:flex;gap:14px;justify-content:center;flex-wrap:wrap;position:relative}
.cbtn{
  padding:14px 32px;border-radius:11px;
  font-family:var(--font-body);font-size:14px;font-weight:700;
  cursor:pointer;transition:all .22s;
  display:inline-flex;align-items:center;gap:8px;text-decoration:none;letter-spacing:.03em;
}
.cbtn-solid{background:var(--accent);color:#060b18;border:none}
.cbtn-solid:hover{opacity:.85;transform:translateY(-2px)}
.cbtn-ghost{background:transparent;color:var(--text);border:0.5px solid var(--border2)}
.cbtn-ghost:hover{background:var(--surface2);border-color:var(--accent);color:var(--accent)}

/* ── FOOTER ── */
footer{background:var(--bg2);border-top:0.5px solid var(--border2);position:relative;z-index:1;padding:64px 40px 32px}
.footer-inner{max-width:1200px;margin:0 auto}
.footer-top{display:grid;grid-template-columns:2fr 1fr 1fr 1fr;gap:40px;margin-bottom:48px}
.footer-brand .logo{display:inline-block;margin-bottom:16px}
.footer-brand p{font-size:13px;color:var(--text2);line-height:1.78;max-width:260px;margin-bottom:22px}
.social-row{display:flex;gap:10px}
.social-btn{
  width:38px;height:38px;border-radius:10px;
  border:0.5px solid var(--border2);background:var(--surface);
  display:flex;align-items:center;justify-content:center;
  color:var(--text2);font-size:18px;cursor:pointer;
  text-decoration:none;transition:all .22s;
}
.social-btn:hover{background:var(--accent-soft);border-color:var(--accent);color:var(--accent);transform:translateY(-3px)}
.footer-col h4{
  font-family:var(--font-mono);font-size:11px;font-weight:500;
  color:var(--text);margin-bottom:18px;text-transform:uppercase;letter-spacing:.1em;
}
.footer-links{display:flex;flex-direction:column;gap:10px}
.footer-link{font-size:13px;color:var(--text2);text-decoration:none;display:flex;align-items:center;gap:8px;transition:color .2s}
.footer-link:hover{color:var(--accent)}
.footer-link i{font-size:14px;opacity:.6}
.footer-newsletter{margin-top:20px}
.footer-newsletter p{font-size:12px;color:var(--text2);margin-bottom:10px;font-family:var(--font-mono)}
.nl-row{display:flex;gap:8px}
.nl-input{
  flex:1;background:var(--surface2);border:0.5px solid var(--border2);
  border-radius:8px;padding:9px 14px;
  color:var(--text);font-size:12px;font-family:var(--font-body);
  outline:none;transition:border-color .2s;
}
.nl-input:focus{border-color:var(--accent)}
.nl-input::placeholder{color:var(--text3)}
.nl-btn{
  padding:9px 16px;border-radius:8px;
  background:var(--accent);color:#060b18;border:none;
  font-family:var(--font-body);font-size:12px;font-weight:700;
  cursor:pointer;transition:opacity .2s;white-space:nowrap;
}
.nl-btn:hover{opacity:.85}
.footer-divider{height:0.5px;background:var(--border2);margin-bottom:24px}
.footer-bottom{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px}
.footer-copy{font-size:12px;color:var(--text3);font-family:var(--font-mono)}
.footer-legal{display:flex;gap:20px}
.footer-legal a{font-size:12px;color:var(--text3);text-decoration:none;transition:color .2s;font-family:var(--font-mono)}
.footer-legal a:hover{color:var(--accent)}
.footer-badge{
  display:inline-flex;align-items:center;gap:6px;
  background:var(--accent-soft);border:0.5px solid var(--accent);
  border-radius:20px;padding:3px 12px;
  font-size:11px;color:var(--accent);font-family:var(--font-mono);
}

/* ── PALETTE WIDGET ── */
.palette-widget{
  position:fixed;bottom:28px;left:28px;z-index:200;
  display:flex;flex-direction:column;align-items:flex-start;
}
.palette-toggle{
  width:44px;height:44px;border-radius:50%;
  background:var(--surface);border:0.5px solid var(--border2);
  display:flex;align-items:center;justify-content:center;
  color:var(--accent);font-size:20px;cursor:pointer;transition:all .22s;
  box-shadow:0 4px 20px rgba(0,0,0,.35);
}
.palette-toggle:hover{border-color:var(--accent);transform:scale(1.08)}
.palette-panel{
  position:absolute;bottom:54px;left:0;
  background:var(--surface);border:0.5px solid var(--border2);
  border-radius:14px;padding:14px 16px;
  display:none;flex-direction:column;gap:10px;
  box-shadow:0 8px 32px rgba(0,0,0,.4);min-width:148px;
}
.palette-panel.open{display:flex}
.pal-label{font-size:10px;color:var(--text3);text-transform:uppercase;letter-spacing:.08em;margin-bottom:2px;font-family:var(--font-mono)}
.pal-row{display:flex;gap:8px}
.pal-dot{width:20px;height:20px;border-radius:50%;cursor:pointer;border:2px solid transparent;transition:transform .15s,border-color .15s}
.pal-dot:hover{transform:scale(1.22)}
.pal-dot.active-pal{border-color:var(--text);box-shadow:0 0 0 2px var(--accent)}
.p-cyan{background:#22d3ee}.p-violet{background:#a78bfa}.p-emerald{background:#34d399}.p-rose{background:#fb7185}.p-amber{background:#fbbf24}

/* ── SCROLL REVEAL ── */
.reveal{opacity:0;transform:translateY(32px);transition:opacity .7s ease,transform .7s ease}
.reveal.visible{opacity:1;transform:none}
.reveal-l{opacity:0;transform:translateX(-32px);transition:opacity .7s ease,transform .7s ease}
.reveal-l.visible{opacity:1;transform:none}
.reveal-r{opacity:0;transform:translateX(32px);transition:opacity .7s ease,transform .7s ease}
.reveal-r.visible{opacity:1;transform:none}

/* ── TILT ── */
.tilt{transform-style:preserve-3d;perspective:1000px}

@keyframes fadeUp{from{opacity:0;transform:translateY(24px)}to{opacity:1;transform:translateY(0)}}

::-webkit-scrollbar{width:6px}
::-webkit-scrollbar-track{background:var(--bg)}
::-webkit-scrollbar-thumb{background:var(--accent-soft);border-radius:99px}
::-webkit-scrollbar-thumb:hover{background:var(--accent)}
</style>
</head>
<body>

<div id="lp">
<canvas id="particle-canvas"></canvas>
<div class="orb orb1"></div>
<div class="orb orb2"></div>

<!-- NAV -->
<nav>
  <a href="#" class="logo">{{ $site_name ?? '<span>Uni</span>Portal' }}</a>
  <div class="nav-links">
    <a href="#hero" class="nav-a act">Home</a>
    <a href="#events" class="nav-a">Events</a>
    <a href="#features" class="nav-a">Features</a>
    <a href="#about" class="nav-a">About</a>
    <a href="#gallery" class="nav-a">Gallery</a>
    <a href="#contact" class="nav-a">Contact</a>
  </div>
  <div class="nav-right">
    <button class="mode-btn" id="modeBtn" onclick="toggleMode()" aria-label="Toggle dark/light mode">
      <i class="ti ti-moon" id="modeIcon"></i>
    </button>
    <a href="/login" class="btn-login">
      <i class="ti ti-login" style="font-size:14px;vertical-align:-2px;margin-right:5px"></i>Log In
    </a>
    <a href="/register" class="btn-register">
      <i class="ti ti-user-plus" style="font-size:14px;vertical-align:-2px;margin-right:5px"></i>Register
    </a>
  </div>
</nav>

<!-- HERO -->
<section id="hero">
<div class="hero">
  <div>
    <div class="hero-badge">
      <div class="pdot"></div>
      University Event Management Platform
    </div>
    <h1>The Future Of<br><em>University Events</em></h1>
    <p class="hero-sub">Discover events, collaborate with organizers, create amazing experiences, and connect your campus smarter than ever.</p>
    <div class="hero-btns">
      <a href="/register" class="hbtn hbtn-solid">
        <i class="ti ti-rocket"></i> Get Started
      </a>
      <button class="hbtn hbtn-ghost" onclick="document.getElementById('features').scrollIntoView({behavior:'smooth'})">
        <i class="ti ti-compass"></i> Explore Features
      </button>
    </div>
    <div class="stats">
      <div class="stat tilt">
        <div class="stat-n" id="s1">0</div>
        <div class="stat-l">Students</div>
      </div>
      <div class="stat tilt">
        <div class="stat-n" id="s2">0</div>
        <div class="stat-l">Events</div>
      </div>
      <div class="stat tilt">
        <div class="stat-n">24/7</div>
        <div class="stat-l">Access</div>
      </div>
    </div>
  </div>
  <div class="hero-right">
    <div class="preview-card">
      <div class="pc-top">
        <div>
          <div class="pc-title">Dashboard Preview</div>
          <div class="pc-sub">// live event analytics</div>
        </div>
        <div class="pc-icon"><i class="ti ti-chart-bar"></i></div>
      </div>
      <div class="search-box">
        <i class="ti ti-search" style="color:var(--text3);font-size:16px"></i>
        <input type="text" placeholder="Search upcoming events..." id="hero-search">
      </div>
      <div class="mini-grid">
        <div class="mini-card" onclick="miniPulse(this)">
          <div class="mc-icon"><i class="ti ti-compass"></i></div>
          <div class="mc-title">Discover</div>
          <div class="mc-sub">// trending events nearby</div>
        </div>
        <div class="mini-card" onclick="miniPulse(this)">
          <div class="mc-icon"><i class="ti ti-speakerphone"></i></div>
          <div class="mc-title">Create</div>
          <div class="mc-sub">// publish instantly</div>
        </div>
      </div>
      <div class="analytics-box">
        <div class="ab-top">
          <span class="ab-title">Event Analytics</span>
          <span class="ab-badge">↑ 24%</span>
        </div>
        <div class="bar-row">
          <div class="bar-meta"><span>Tech Events</span><span id="bp1">85%</span></div>
          <div class="bar-track" onclick="randomBar('b1','bp1')">
            <div class="bar-fill bf-a" id="b1" style="width:0%"></div>
          </div>
        </div>
        <div class="bar-row">
          <div class="bar-meta"><span>Cultural</span><span id="bp2">70%</span></div>
          <div class="bar-track" onclick="randomBar('b2','bp2')">
            <div class="bar-fill bf-b" id="b2" style="width:0%"></div>
          </div>
        </div>
        <div class="bar-row">
          <div class="bar-meta"><span>Sports</span><span id="bp3">60%</span></div>
          <div class="bar-track" onclick="randomBar('b3','bp3')">
            <div class="bar-fill bf-c" id="b3" style="width:0%"></div>
          </div>
        </div>
      </div>
    </div>
    <div class="float-card">
      <div class="fc-icon"><i class="ti ti-flame"></i></div>
      <div>
        <div class="fc-title">Trending Now</div>
        <div class="fc-sub">Hackathon 2026</div>
      </div>
    </div>
  </div>
</div>
</section>

<div class="sep"></div>

<!-- FEATURES -->
<section id="features" class="section">
  <div class="sec-header reveal">
    <h2>Platform Features</h2>
    <p>Powerful tools built for modern universities.</p>
    <div class="sec-line"></div>
  </div>
  <div class="feat-grid">
    <div class="feat-card tilt reveal" style="transition-delay:.05s">
      <div class="fi"><i class="ti ti-compass"></i></div>
      <h3>Discover Events</h3>
      <p>Browse events by categories, tags, popularity, and personalised recommendations from your campus.</p>
    </div>
    <div class="feat-card tilt reveal" style="transition-delay:.15s">
      <div class="fi"><i class="ti ti-speakerphone"></i></div>
      <h3>Smart Event Creation</h3>
      <p>Create premium event pages with modern layouts, rich media, and instant publishing for organizers.</p>
    </div>
    <div class="feat-card tilt reveal" style="transition-delay:.25s">
      <div class="fi"><i class="ti ti-lock"></i></div>
      <h3>Secure Access</h3>
      <p>Unique ID login and secure verification system for all students, organizers, and admins.</p>
    </div>
  </div>
</section>

<div class="sep"></div>

<!-- HOW IT WORKS -->
<section id="events" class="how-section">
  <div class="how-inner">
    <div class="sec-header reveal">
      <h2>How It Works</h2>
      <p>Simple process to start your journey.</p>
      <div class="sec-line"></div>
    </div>
    <div class="how-grid">
      <div class="step-card reveal" style="transition-delay:.05s">
        <div class="step-num-wrap"><span class="step-num">1</span></div>
        <h3>Register</h3>
        <p>Create your account as a Student or Event Proposer using your university credentials.</p>
      </div>
      <div class="step-card reveal" style="transition-delay:.15s">
        <div class="step-num-wrap"><span class="step-num">2</span></div>
        <h3>Get Approved</h3>
        <p>Admin verifies your account securely before you gain full platform access.</p>
      </div>
      <div class="step-card reveal" style="transition-delay:.25s">
        <div class="step-num-wrap"><span class="step-num">3</span></div>
        <h3>Start Exploring</h3>
        <p>Join events as a student or create and manage amazing events as an organizer.</p>
      </div>
    </div>
  </div>
</section>

<!-- ABOUT -->
<section id="about" class="about-section">
  <div class="about-inner">
    <div class="about-grid">
      <div class="about-left reveal-l">
        <div class="about-badge">
          <i class="ti ti-info-circle" style="font-size:13px"></i>
          About {{ $site_name ?? 'UniPortal' }}
        </div>
        <h2>Built For<br><em>Campus Communities</em></h2>
        <p>{{ $site_name ?? 'UniPortal' }} was created to eliminate the friction between students who want to attend events and organizers who want to reach them. We believe every campus experience should be seamless, inclusive, and unforgettable.</p>
        <p>From a single departmental seminar to a university-wide hackathon, UniPortal gives every organizer the tools to deliver professional events — and every student the front-row seat they deserve.</p>
        <div class="about-vals">
          <div class="about-val">
            <div class="av-icon"><i class="ti ti-users"></i></div>
            <div>
              <div class="av-title">Student-First Design</div>
              <div class="av-text">Every feature is crafted with the student experience at its core — fast, intuitive, and accessible on any device.</div>
            </div>
          </div>
          <div class="about-val">
            <div class="av-icon"><i class="ti ti-shield-check"></i></div>
            <div>
              <div class="av-title">Trusted &amp; Verified</div>
              <div class="av-text">Admin-controlled verification ensures only genuine university members participate in events.</div>
            </div>
          </div>
          <div class="about-val">
            <div class="av-icon"><i class="ti ti-refresh"></i></div>
            <div>
              <div class="av-title">Real-Time Collaboration</div>
              <div class="av-text">Organizers and students interact on a shared platform — live updates, instant registrations, zero delays.</div>
            </div>
          </div>
        </div>
      </div>
      <div class="about-right reveal-r">
        <div class="about-float">
          <div class="fc-icon"><i class="ti ti-award"></i></div>
          <div>
            <div class="fc-title">Top Rated Platform</div>
            <div class="fc-sub">4.9 / 5.0 student rating</div>
          </div>
        </div>
        <div class="about-img-grid">
          <!-- Main wide card: campus event crowd -->
          <div class="about-img-card">
            <img src="https://images.unsplash.com/photo-1523580494863-6f3031224c94?w=700&auto=format&fit=crop&q=70" alt="University annual tech fest crowd" loading="lazy">
            <div class="aic-overlay"><div class="aic-view"><i class="ti ti-eye"></i></div></div>
            <div class="aic-label">Annual Tech Fest 2026</div>
          </div>
          <!-- Speaker series -->
          <div class="about-img-card">
            <img src="https://images.unsplash.com/photo-1475721027785-f74eccf877e2?w=400&auto=format&fit=crop&q=70" alt="Speaker presenting at podium" loading="lazy">
            <div class="aic-overlay"><div class="aic-view"><i class="ti ti-eye"></i></div></div>
            <div class="aic-label">Speaker Series</div>
          </div>
          <!-- Sports championship -->
          <div class="about-img-card">
            <img src="https://images.unsplash.com/photo-1461896836934-ffe607ba8211?w=400&auto=format&fit=crop&q=70" alt="Sports championship athletes" loading="lazy">
            <div class="aic-overlay"><div class="aic-view"><i class="ti ti-eye"></i></div></div>
            <div class="aic-label">Sports Championship</div>
          </div>
        </div>
        <div class="about-stat-row">
          <div class="about-stat">
            <div class="as-num">50+</div>
            <div class="as-label">Universities</div>
          </div>
          <div class="about-stat">
            <div class="as-num">98%</div>
            <div class="as-label">Satisfaction</div>
          </div>
          <div class="about-stat">
            <div class="as-num">3yr</div>
            <div class="as-label">In Service</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<div class="sep"></div>

<!-- GALLERY -->
<section id="gallery" class="gallery-section">
  <div class="gallery-inner">
    <div class="sec-header reveal">
      <h2>Campus Moments</h2>
      <p>A glimpse into the vibrant events powered by {{ $site_name ?? 'UniPortal' }}.</p>
      <div class="sec-line"></div>
    </div>
  </div>
  <div class="gallery-track-wrap">
    <div class="gallery-track" id="galleryTrack">
      <!-- Set 1 -->
      <div class="gallery-item">
        <img src="https://images.unsplash.com/photo-1504384308090-c894fdcc538d?w=400&auto=format&fit=crop&q=65" alt="Hackathon" loading="lazy">
        <div class="gi-overlay"><div class="gi-icon"><i class="ti ti-eye"></i></div></div>
        <div class="gi-label">Hackathon 2026</div>
      </div>
      <div class="gallery-item">
        <img src="https://images.unsplash.com/photo-1514525253161-7a46d19cd819?w=400&auto=format&fit=crop&q=65" alt="Cultural Fest" loading="lazy">
        <div class="gi-overlay"><div class="gi-icon"><i class="ti ti-eye"></i></div></div>
        <div class="gi-label">Cultural Fest</div>
      </div>
      <div class="gallery-item">
        <img src="https://images.unsplash.com/photo-1461896836934-ffe607ba8211?w=400&auto=format&fit=crop&q=65" alt="Sports Day" loading="lazy">
        <div class="gi-overlay"><div class="gi-icon"><i class="ti ti-eye"></i></div></div>
        <div class="gi-label">Sports Day</div>
      </div>
      <div class="gallery-item">
        <img src="https://images.unsplash.com/photo-1532094349884-543bc11b234d?w=400&auto=format&fit=crop&q=65" alt="Science Expo" loading="lazy">
        <div class="gi-overlay"><div class="gi-icon"><i class="ti ti-eye"></i></div></div>
        <div class="gi-label">Science Expo</div>
      </div>
      <div class="gallery-item">
        <img src="https://images.unsplash.com/photo-1460661419201-fd4cecdf8a8b?w=400&auto=format&fit=crop&q=65" alt="Art Exhibition" loading="lazy">
        <div class="gi-overlay"><div class="gi-icon"><i class="ti ti-eye"></i></div></div>
        <div class="gi-label">Art Exhibition</div>
      </div>
      <div class="gallery-item">
        <img src="https://images.unsplash.com/photo-1475721027785-f74eccf877e2?w=400&auto=format&fit=crop&q=65" alt="Debate Championship" loading="lazy">
        <div class="gi-overlay"><div class="gi-icon"><i class="ti ti-eye"></i></div></div>
        <div class="gi-label">Debate Championship</div>
      </div>
      <div class="gallery-item">
        <img src="https://images.unsplash.com/photo-1485827404703-89b55fcc595e?w=400&auto=format&fit=crop&q=65" alt="Robotics Competition" loading="lazy">
        <div class="gi-overlay"><div class="gi-icon"><i class="ti ti-eye"></i></div></div>
        <div class="gi-label">Robotics Competition</div>
      </div>
      <div class="gallery-item">
        <img src="https://images.unsplash.com/photo-1569163139599-0f4517e36f51?w=400&auto=format&fit=crop&q=65" alt="Green Campus" loading="lazy">
        <div class="gi-overlay"><div class="gi-icon"><i class="ti ti-eye"></i></div></div>
        <div class="gi-label">Green Campus Drive</div>
      </div>
      <div class="gallery-item">
        <img src="https://images.unsplash.com/photo-1481627834876-b7833e8f5570?w=400&auto=format&fit=crop&q=65" alt="Literary Fest" loading="lazy">
        <div class="gi-overlay"><div class="gi-icon"><i class="ti ti-eye"></i></div></div>
        <div class="gi-label">Literary Fest</div>
      </div>
      <div class="gallery-item">
        <img src="https://images.unsplash.com/photo-1554080353-a576cf803bda?w=400&auto=format&fit=crop&q=65" alt="Photography Workshop" loading="lazy">
        <div class="gi-overlay"><div class="gi-icon"><i class="ti ti-eye"></i></div></div>
        <div class="gi-label">Photography Workshop</div>
      </div>
      <!-- Set 2 — duplicated for seamless infinite scroll -->
      <div class="gallery-item">
        <img src="https://images.unsplash.com/photo-1504384308090-c894fdcc538d?w=400&auto=format&fit=crop&q=65" alt="Hackathon" loading="lazy">
        <div class="gi-overlay"><div class="gi-icon"><i class="ti ti-eye"></i></div></div>
        <div class="gi-label">Hackathon 2026</div>
      </div>
      <div class="gallery-item">
        <img src="https://images.unsplash.com/photo-1514525253161-7a46d19cd819?w=400&auto=format&fit=crop&q=65" alt="Cultural Fest" loading="lazy">
        <div class="gi-overlay"><div class="gi-icon"><i class="ti ti-eye"></i></div></div>
        <div class="gi-label">Cultural Fest</div>
      </div>
      <div class="gallery-item">
        <img src="https://images.unsplash.com/photo-1461896836934-ffe607ba8211?w=400&auto=format&fit=crop&q=65" alt="Sports Day" loading="lazy">
        <div class="gi-overlay"><div class="gi-icon"><i class="ti ti-eye"></i></div></div>
        <div class="gi-label">Sports Day</div>
      </div>
      <div class="gallery-item">
        <img src="https://images.unsplash.com/photo-1532094349884-543bc11b234d?w=400&auto=format&fit=crop&q=65" alt="Science Expo" loading="lazy">
        <div class="gi-overlay"><div class="gi-icon"><i class="ti ti-eye"></i></div></div>
        <div class="gi-label">Science Expo</div>
      </div>
      <div class="gallery-item">
        <img src="https://images.unsplash.com/photo-1460661419201-fd4cecdf8a8b?w=400&auto=format&fit=crop&q=65" alt="Art Exhibition" loading="lazy">
        <div class="gi-overlay"><div class="gi-icon"><i class="ti ti-eye"></i></div></div>
        <div class="gi-label">Art Exhibition</div>
      </div>
      <div class="gallery-item">
        <img src="https://images.unsplash.com/photo-1475721027785-f74eccf877e2?w=400&auto=format&fit=crop&q=65" alt="Debate" loading="lazy">
        <div class="gi-overlay"><div class="gi-icon"><i class="ti ti-eye"></i></div></div>
        <div class="gi-label">Debate Championship</div>
      </div>
      <div class="gallery-item">
        <img src="https://images.unsplash.com/photo-1485827404703-89b55fcc595e?w=400&auto=format&fit=crop&q=65" alt="Robotics" loading="lazy">
        <div class="gi-overlay"><div class="gi-icon"><i class="ti ti-eye"></i></div></div>
        <div class="gi-label">Robotics Competition</div>
      </div>
      <div class="gallery-item">
        <img src="https://images.unsplash.com/photo-1569163139599-0f4517e36f51?w=400&auto=format&fit=crop&q=65" alt="Green Campus" loading="lazy">
        <div class="gi-overlay"><div class="gi-icon"><i class="ti ti-eye"></i></div></div>
        <div class="gi-label">Green Campus Drive</div>
      </div>
      <div class="gallery-item">
        <img src="https://images.unsplash.com/photo-1481627834876-b7833e8f5570?w=400&auto=format&fit=crop&q=65" alt="Literary Fest" loading="lazy">
        <div class="gi-overlay"><div class="gi-icon"><i class="ti ti-eye"></i></div></div>
        <div class="gi-label">Literary Fest</div>
      </div>
      <div class="gallery-item">
        <img src="https://images.unsplash.com/photo-1554080353-a576cf803bda?w=400&auto=format&fit=crop&q=65" alt="Photography" loading="lazy">
        <div class="gi-overlay"><div class="gi-icon"><i class="ti ti-eye"></i></div></div>
        <div class="gi-label">Photography Workshop</div>
      </div>
    </div>
  </div>
</section>

<div class="sep"></div>

<!-- TESTIMONIALS -->
<section id="testimonials" class="testi-section">
  <div class="sec-header reveal">
    <h2>What Students Say</h2>
    <p>Real voices from the {{ $site_name ?? 'UniPortal' }} community.</p>
    <div class="sec-line"></div>
  </div>
  <div class="testi-grid">
    <div class="testi-card tilt reveal" style="transition-delay:.05s">
      <div class="testi-badge">Student</div>
      <div class="testi-quote">"</div>
      <p class="testi-text">UniPortal completely transformed how I discover campus events. I used to miss so many things — now I get notified about everything that matches my interests. The interface is genuinely beautiful.</p>
      <div class="testi-stars">
        <i class="ti ti-star-filled testi-star"></i><i class="ti ti-star-filled testi-star"></i><i class="ti ti-star-filled testi-star"></i><i class="ti ti-star-filled testi-star"></i><i class="ti ti-star-filled testi-star"></i>
      </div>
      <div class="testi-author">
        <div class="testi-avatar">AR</div>
        <div>
          <div class="testi-name">Aryan Raj</div>
          <div class="testi-role">B.Tech CSE, 3rd Year</div>
        </div>
      </div>
    </div>
    <div class="testi-card tilt reveal" style="transition-delay:.12s">
      <div class="testi-badge">Organizer</div>
      <div class="testi-quote">"</div>
      <p class="testi-text">As an event organizer, getting approvals and managing registrations used to be a nightmare. UniPortal streamlined everything — from proposal submission to attendee tracking. Our hackathon had 3× more registrations this year.</p>
      <div class="testi-stars">
        <i class="ti ti-star-filled testi-star"></i><i class="ti ti-star-filled testi-star"></i><i class="ti ti-star-filled testi-star"></i><i class="ti ti-star-filled testi-star"></i><i class="ti ti-star-filled testi-star"></i>
      </div>
      <div class="testi-author">
        <div class="testi-avatar">PS</div>
        <div>
          <div class="testi-name">Priya Sharma</div>
          <div class="testi-role">Event Lead, Tech Society</div>
        </div>
      </div>
    </div>
    <div class="testi-card tilt reveal" style="transition-delay:.2s">
      <div class="testi-badge">Admin</div>
      <div class="testi-quote">"</div>
      <p class="testi-text">Managing event approvals across 20+ clubs was chaotic before UniPortal. The admin dashboard gives us full visibility, control, and reporting in one place. It's the infrastructure our university always needed.</p>
      <div class="testi-stars">
        <i class="ti ti-star-filled testi-star"></i><i class="ti ti-star-filled testi-star"></i><i class="ti ti-star-filled testi-star"></i><i class="ti ti-star-filled testi-star"></i><i class="ti ti-star-half testi-star"></i>
      </div>
      <div class="testi-author">
        <div class="testi-avatar">DM</div>
        <div>
          <div class="testi-name">Dr. D. Mehta</div>
          <div class="testi-role">Dean of Student Affairs</div>
        </div>
      </div>
    </div>
    <div class="testi-card tilt reveal" style="transition-delay:.05s">
      <div class="testi-badge">Student</div>
      <div class="testi-quote">"</div>
      <p class="testi-text">The colour themes and dark mode made me actually enjoy checking the platform daily. Small detail but it matters. I've found three internship-adjacent workshops through UniPortal I would never have heard about otherwise.</p>
      <div class="testi-stars">
        <i class="ti ti-star-filled testi-star"></i><i class="ti ti-star-filled testi-star"></i><i class="ti ti-star-filled testi-star"></i><i class="ti ti-star-filled testi-star"></i><i class="ti ti-star-filled testi-star"></i>
      </div>
      <div class="testi-author">
        <div class="testi-avatar">NK</div>
        <div>
          <div class="testi-name">Neha Kapoor</div>
          <div class="testi-role">MBA, 1st Year</div>
        </div>
      </div>
    </div>
    <div class="testi-card tilt reveal" style="transition-delay:.12s">
      <div class="testi-badge">Organizer</div>
      <div class="testi-quote">"</div>
      <p class="testi-text">Publishing our cultural fest on UniPortal took under 10 minutes. The analytics showing real-time registrations kept our entire committee motivated. We sold out 400 seats two weeks before the event.</p>
      <div class="testi-stars">
        <i class="ti ti-star-filled testi-star"></i><i class="ti ti-star-filled testi-star"></i><i class="ti ti-star-filled testi-star"></i><i class="ti ti-star-filled testi-star"></i><i class="ti ti-star-filled testi-star"></i>
      </div>
      <div class="testi-author">
        <div class="testi-avatar">SK</div>
        <div>
          <div class="testi-name">Sameer Khan</div>
          <div class="testi-role">Cultural Fest Director</div>
        </div>
      </div>
    </div>
    <div class="testi-card tilt reveal" style="transition-delay:.2s">
      <div class="testi-badge">Student</div>
      <div class="testi-quote">"</div>
      <p class="testi-text">Registration used to mean standing in queues with printouts. Now it's one tap on my phone. UniPortal feels like it was built by someone who actually goes to university. Best platform we've ever had.</p>
      <div class="testi-stars">
        <i class="ti ti-star-filled testi-star"></i><i class="ti ti-star-filled testi-star"></i><i class="ti ti-star-filled testi-star"></i><i class="ti ti-star-filled testi-star"></i><i class="ti ti-star-filled testi-star"></i>
      </div>
      <div class="testi-author">
        <div class="testi-avatar">RV</div>
        <div>
          <div class="testi-name">Riya Verma</div>
          <div class="testi-role">B.Sc Physics, 2nd Year</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CTA -->
<section id="contact">
<div class="cta-wrap">
  <div class="cta-box reveal">
    <h2>Ready To Experience {{ $site_name ?? 'UniPortal' }}?</h2>
    <p>Join thousands of students and organizers using the smartest event management platform on campus.</p>
    <div class="cta-btns">
      <a href="/register" class="cbtn cbtn-solid">
        <i class="ti ti-rocket"></i> Create Account
      </a>
      <a href="/login" class="cbtn cbtn-ghost">
        <i class="ti ti-login"></i> Log In
      </a>
    </div>
  </div>
</div>
</section>

<!-- FOOTER -->
<footer>
  <div class="footer-inner">
    <div class="footer-top">
      <div class="footer-brand">
        <a href="#" class="logo">{{ $site_name ?? 'UniPortal' }}</a>
        <p>The smartest university event management platform. Connecting students and organizers across campuses everywhere.</p>
        <div class="social-row">
          <a href="#" class="social-btn" title="Instagram"><i class="ti ti-brand-instagram"></i></a>
          <a href="#" class="social-btn" title="Twitter / X"><i class="ti ti-brand-x"></i></a>
          <a href="#" class="social-btn" title="LinkedIn"><i class="ti ti-brand-linkedin"></i></a>
          <a href="#" class="social-btn" title="YouTube"><i class="ti ti-brand-youtube"></i></a>
          <a href="#" class="social-btn" title="GitHub"><i class="ti ti-brand-github"></i></a>
        </div>
        <div class="footer-newsletter" style="margin-top:20px">
          <p>Stay updated with the latest campus events:</p>
          <div class="nl-row">
            <input type="email" class="nl-input" placeholder="your@university.edu">
            <button class="nl-btn">Subscribe</button>
          </div>
        </div>
      </div>
      <div class="footer-col">
        <h4>Platform</h4>
        <div class="footer-links">
          <a href="#features" class="footer-link"><i class="ti ti-chevron-right"></i>Features</a>
          <a href="#events" class="footer-link"><i class="ti ti-chevron-right"></i>How It Works</a>
          <a href="#gallery" class="footer-link"><i class="ti ti-chevron-right"></i>Gallery</a>
          <a href="#about" class="footer-link"><i class="ti ti-chevron-right"></i>About Us</a>
          <a href="#testimonials" class="footer-link"><i class="ti ti-chevron-right"></i>Testimonials</a>
        </div>
      </div>
      <div class="footer-col">
        <h4>Account</h4>
        <div class="footer-links">
          <a href="/register" class="footer-link"><i class="ti ti-chevron-right"></i>Register</a>
          <a href="/login" class="footer-link"><i class="ti ti-chevron-right"></i>Log In</a>
          <a href="#" class="footer-link"><i class="ti ti-chevron-right"></i>Student Portal</a>
          <a href="#" class="footer-link"><i class="ti ti-chevron-right"></i>Organizer Portal</a>
          <a href="#" class="footer-link"><i class="ti ti-chevron-right"></i>Admin Access</a>
        </div>
      </div>
      <div class="footer-col">
        <h4>Support</h4>
        <div class="footer-links">
          <a href="#" class="footer-link"><i class="ti ti-chevron-right"></i>Help Centre</a>
          <a href="#" class="footer-link"><i class="ti ti-chevron-right"></i>Privacy Policy</a>
          <a href="#" class="footer-link"><i class="ti ti-chevron-right"></i>Terms of Service</a>
          <a href="#" class="footer-link"><i class="ti ti-chevron-right"></i>Contact Us</a>
        </div>
        <div style="margin-top:22px">
          <div class="footer-badge">
            <div class="pdot"></div>
            All Systems Operational
          </div>
        </div>
      </div>
    </div>
    <div class="footer-divider"></div>
    <div class="footer-bottom">
      <div class="footer-copy">© {{ date('Y') }} {{ $site_name ?? 'UniPortal' }}. All rights reserved.</div>
      <div class="footer-legal">
        <a href="#">Privacy</a>
        <a href="#">Terms</a>
        <a href="#">Cookies</a>
      </div>
    </div>
  </div>
</footer>

<!-- PALETTE WIDGET -->
<div class="palette-widget">
  <div class="palette-panel" id="palPanel">
    <div class="pal-label">Colour palette</div>
    <div class="pal-row">
      <div class="pal-dot p-cyan active-pal" title="Cyan" onclick="setPalette('','cyan',this)"></div>
      <div class="pal-dot p-violet" title="Violet" onclick="setPalette('theme-violet','violet',this)"></div>
      <div class="pal-dot p-emerald" title="Emerald" onclick="setPalette('theme-emerald','emerald',this)"></div>
      <div class="pal-dot p-rose" title="Rose" onclick="setPalette('theme-rose','rose',this)"></div>
      <div class="pal-dot p-amber" title="Amber" onclick="setPalette('theme-amber','amber',this)"></div>
    </div>
  </div>
  <div class="palette-toggle" id="palToggle" onclick="togglePalette()" title="Change colour palette">
    <i class="ti ti-palette"></i>
  </div>
</div>

</div><!-- #lp -->

<script>
/* ── DARK / LIGHT MODE TOGGLE ── */
var isLight = false;
function toggleMode() {
  var lp   = document.getElementById('lp');
  var icon = document.getElementById('modeIcon');
  isLight  = !isLight;
  lp.classList.toggle('light-mode', isLight);
  icon.className = isLight ? 'ti ti-sun' : 'ti ti-moon';
}

/* ── PALETTE ── */
function setPalette(cls, name, dot) {
  var lp = document.getElementById('lp');
  lp.classList.remove('theme-violet','theme-emerald','theme-rose','theme-amber');
  if (cls) lp.classList.add(cls);
  document.querySelectorAll('.pal-dot').forEach(function(d) { d.classList.remove('active-pal'); });
  dot.classList.add('active-pal');
  animateBars();
}

var palOpen = false;
function togglePalette() {
  palOpen = !palOpen;
  document.getElementById('palPanel').classList.toggle('open', palOpen);
}
document.addEventListener('click', function(e) {
  var widget = document.querySelector('.palette-widget');
  if (!widget.contains(e.target)) {
    palOpen = false;
    document.getElementById('palPanel').classList.remove('open');
  }
});

/* ── MINI CARD PULSE ── */
function miniPulse(card) {
  card.style.borderColor = 'var(--accent)';
  card.style.transform   = 'scale(1.04)';
  setTimeout(function() {
    card.style.borderColor = '';
    card.style.transform   = '';
  }, 600);
}

/* ── ANALYTICS BARS ── */
function randomBar(barId, pctId) {
  var val = Math.floor(Math.random() * 35) + 50;
  document.getElementById(barId).style.width = val + '%';
  document.getElementById(pctId).textContent  = val + '%';
}
function animateBars() {
  var targets = { b1: 85, b2: 70, b3: 60 };
  var pcts    = { b1: 'bp1', b2: 'bp2', b3: 'bp3' };
  Object.keys(targets).forEach(function(id) {
    var el = document.getElementById(id);
    el.style.width = '0%';
    setTimeout(function() {
      el.style.width = targets[id] + '%';
      document.getElementById(pcts[id]).textContent = targets[id] + '%';
    }, 120);
  });
}
var barObserver = new IntersectionObserver(function(entries) {
  entries.forEach(function(entry) { if (entry.isIntersecting) animateBars(); });
}, { threshold: 0.3 });
var ab = document.querySelector('.analytics-box');
if (ab) barObserver.observe(ab);
animateBars();

/* ── STAT COUNTERS ── */
function animateCounter(id, target, suffix) {
  var el = document.getElementById(id);
  if (!el) return;
  var dur = 1800, start = performance.now();
  function step(now) {
    var p    = Math.min((now - start) / dur, 1);
    var ease = 1 - Math.pow(1 - p, 3);
    el.textContent = Math.round(ease * target).toLocaleString() + (suffix || '');
    if (p < 1) requestAnimationFrame(step);
  }
  requestAnimationFrame(step);
}
animateCounter('s1', 10000, 'K+');
animateCounter('s2', 500, '+');

/* ── NAV ACTIVE LINK ── */
document.querySelectorAll('.nav-a').forEach(function(a) {
  a.addEventListener('click', function() {
    document.querySelectorAll('.nav-a').forEach(function(n) { n.classList.remove('act'); });
    a.classList.add('act');
  });
});

/* ── SCROLL REVEAL ── */
var revealObs = new IntersectionObserver(function(entries) {
  entries.forEach(function(entry) {
    if (entry.isIntersecting) entry.target.classList.add('visible');
  });
}, { threshold: 0.12 });
document.querySelectorAll('.reveal,.reveal-l,.reveal-r').forEach(function(el) {
  revealObs.observe(el);
});

/* ── 3-D CARD TILT ── */
document.querySelectorAll('.tilt').forEach(function(card) {
  card.addEventListener('mousemove', function(e) {
    var r = card.getBoundingClientRect();
    var x = (e.clientX - r.left) / r.width  - 0.5;
    var y = (e.clientY - r.top)  / r.height - 0.5;
    card.style.transform =
      'perspective(800px) rotateY(' + (x * 12) + 'deg) rotateX(' + (-y * 12) + 'deg) translateY(-6px)';
  });
  card.addEventListener('mouseleave', function() {
    card.style.transform = '';
  });
});

/* ── INTERACTIVE PARTICLE CONSTELLATION BACKGROUND ── */
(function(){
  var canvas = document.getElementById('particle-canvas');
  var ctx    = canvas.getContext('2d');
  var W, H, particles, mouse = {x: -9999, y: -9999};
  var COUNT  = 88;
  var CONNECT_DIST  = 140;
  var MOUSE_REPEL   = 110;
  var MOUSE_ATTRACT = 200;

  function accentRGB() {
    var lp = document.getElementById('lp');
    if (lp.classList.contains('theme-violet'))  return [167,139,250];
    if (lp.classList.contains('theme-emerald')) return [52,211,153];
    if (lp.classList.contains('theme-rose'))    return [251,113,133];
    if (lp.classList.contains('theme-amber'))   return [251,191,36];
    return [34,211,238];
  }

  function resize() {
    W = canvas.width  = window.innerWidth;
    H = canvas.height = window.innerHeight;
  }

  function Particle() {
    this.reset();
  }
  Particle.prototype.reset = function() {
    this.x   = Math.random() * W;
    this.y   = Math.random() * H;
    this.vx  = (Math.random() - 0.5) * 0.45;
    this.vy  = (Math.random() - 0.5) * 0.45;
    this.r   = Math.random() * 1.8 + 0.6;
    this.baseR = this.r;
    this.alpha = Math.random() * 0.5 + 0.2;
  };
  Particle.prototype.update = function() {
    /* gentle drift */
    this.x += this.vx;
    this.y += this.vy;

    /* mouse repulsion */
    var dx = this.x - mouse.x;
    var dy = this.y - mouse.y;
    var dist = Math.sqrt(dx*dx + dy*dy);
    if (dist < MOUSE_REPEL && dist > 0.1) {
      var force = (MOUSE_REPEL - dist) / MOUSE_REPEL;
      this.x += (dx / dist) * force * 2.8;
      this.y += (dy / dist) * force * 2.8;
    }

    /* wrap edges */
    if (this.x < -10) this.x = W + 10;
    if (this.x > W+10) this.x = -10;
    if (this.y < -10) this.y = H + 10;
    if (this.y > H+10) this.y = -10;
  };

  function init() {
    resize();
    particles = [];
    for (var i = 0; i < COUNT; i++) particles.push(new Particle());
  }

  function draw() {
    ctx.clearRect(0, 0, W, H);
    var rgb = accentRGB();
    var col = 'rgba('+rgb[0]+','+rgb[1]+','+rgb[2]+',';

    /* draw lines between nearby particles */
    for (var i = 0; i < particles.length; i++) {
      var a = particles[i];
      for (var j = i+1; j < particles.length; j++) {
        var b   = particles[j];
        var dx  = a.x - b.x;
        var dy  = a.y - b.y;
        var d   = Math.sqrt(dx*dx + dy*dy);
        if (d < CONNECT_DIST) {
          var op = (1 - d/CONNECT_DIST) * 0.28;
          ctx.beginPath();
          ctx.moveTo(a.x, a.y);
          ctx.lineTo(b.x, b.y);
          ctx.strokeStyle = col + op + ')';
          ctx.lineWidth   = 0.7;
          ctx.stroke();
        }
      }
    }

    /* draw lines from mouse to nearby particles */
    for (var k = 0; k < particles.length; k++) {
      var p  = particles[k];
      var mdx = p.x - mouse.x;
      var mdy = p.y - mouse.y;
      var md  = Math.sqrt(mdx*mdx + mdy*mdy);
      if (md < MOUSE_ATTRACT) {
        var mop = (1 - md/MOUSE_ATTRACT) * 0.55;
        ctx.beginPath();
        ctx.moveTo(mouse.x, mouse.y);
        ctx.lineTo(p.x, p.y);
        ctx.strokeStyle = col + mop + ')';
        ctx.lineWidth   = 0.9;
        ctx.stroke();
      }
    }

    /* draw particles */
    for (var n = 0; n < particles.length; n++) {
      var pt = particles[n];
      pt.update();
      /* pulse size near mouse */
      var pdx = pt.x - mouse.x;
      var pdy = pt.y - mouse.y;
      var pd  = Math.sqrt(pdx*pdx + pdy*pdy);
      var scale = pd < MOUSE_ATTRACT ? 1 + (1 - pd/MOUSE_ATTRACT) * 1.8 : 1;
      ctx.beginPath();
      ctx.arc(pt.x, pt.y, pt.baseR * scale, 0, Math.PI*2);
      ctx.fillStyle = col + (pt.alpha * Math.min(scale, 1.6)) + ')';
      ctx.fill();
    }

    requestAnimationFrame(draw);
  }

  window.addEventListener('resize', function() { resize(); });
  window.addEventListener('mousemove', function(e) { mouse.x = e.clientX; mouse.y = e.clientY; });
  window.addEventListener('mouseleave', function() { mouse.x = -9999; mouse.y = -9999; });

  init();
  draw();
})();
</script>
</body>
</html>