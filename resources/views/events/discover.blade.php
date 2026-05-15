<x-app-layout>
<style>
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500&display=swap');
:root{--bg:#0d0d14;--card:rgba(15,23,42,.9);--border:rgba(255,255,255,.08);--text:#fff;--muted:rgba(255,255,255,.4);--foot-bg:rgba(255,255,255,.03);}
.light{--bg:#f1f5f9;--card:#ffffff;--border:#e2e8f0;--text:#1e293b;--muted:#64748b;--foot-bg:#f8fafc;}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
body{background:var(--bg)!important;font-family:'DM Sans',sans-serif;transition:background .3s;}
.shell{min-height:100vh;background:var(--bg);padding:32px 24px;transition:background .3s;position:relative;overflow:hidden;}
.orb{position:fixed;border-radius:50%;pointer-events:none;filter:blur(100px);opacity:.08;z-index:0;}
.orb-a{width:520px;height:520px;background:#5e3bea;top:-160px;left:-110px;}
.orb-b{width:420px;height:420px;background:#00c896;bottom:-110px;right:-90px;}
.content{position:relative;z-index:1;max-width:1140px;margin:0 auto;}

/* Header */
.hd{display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:28px;flex-wrap:wrap;gap:16px;}
.hd-left h1{font-family:'Playfair Display',serif;font-size:27px;font-weight:700;color:var(--text);}
.hd-left p{font-size:13.5px;color:var(--muted);margin-top:5px;}
.hd-right{display:flex;gap:10px;align-items:center;}
.dm-btn{width:44px;height:25px;border-radius:999px;border:none;cursor:pointer;background:rgba(255,255,255,.12);display:flex;align-items:center;padding:3px;transition:background .3s;}
.light .dm-btn{background:#cbd5e1;}
.dm-knob{width:19px;height:19px;border-radius:50%;background:#fff;transition:transform .3s;font-size:11px;display:flex;align-items:center;justify-content:center;}
.light .dm-knob{transform:translateX(19px);background:#5e3bea;color:#fff;}
.btn-primary{display:inline-flex;align-items:center;gap:7px;padding:10px 20px;background:linear-gradient(135deg,#5e3bea,#00c896);border:none;border-radius:11px;color:#fff;font-size:13px;font-weight:600;text-decoration:none;font-family:'DM Sans',sans-serif;box-shadow:0 4px 18px rgba(94,59,234,.3);transition:transform .2s,box-shadow .2s;}
.btn-primary:hover{transform:translateY(-2px);box-shadow:0 8px 24px rgba(94,59,234,.48);}

/* Info banner (non-organizers) */
.banner{background:rgba(94,59,234,.09);border:1px solid rgba(94,59,234,.22);border-radius:13px;padding:14px 18px;margin-bottom:22px;display:flex;align-items:center;gap:10px;font-size:13.5px;color:#a78bfa;}

/* Search + Filters */
.toolbar{display:flex;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:22px;}
.search-wrap{position:relative;flex:1;min-width:180px;max-width:280px;}
.s-ico{position:absolute;left:11px;top:50%;transform:translateY(-50%);font-size:14px;pointer-events:none;}
.s-inp{width:100%;padding:9px 12px 9px 34px;border-radius:10px;border:1px solid var(--border);background:var(--card);color:var(--text);font-size:13px;font-family:'DM Sans',sans-serif;outline:none;transition:border .2s,box-shadow .2s;}
.s-inp:focus{border-color:#5e3bea;box-shadow:0 0 0 3px rgba(94,59,234,.12);}
.filters{display:flex;gap:7px;flex-wrap:wrap;}
.filter{padding:7px 14px;border-radius:999px;border:1px solid var(--border);background:transparent;cursor:pointer;font-size:12.5px;font-weight:500;color:var(--muted);font-family:'DM Sans',sans-serif;transition:all .2s;}
.filter.on,.filter:hover{background:rgba(94,59,234,.13);border-color:rgba(94,59,234,.4);color:#a78bfa;}

/* Event grid */
.grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(295px,1fr));gap:20px;}
.ecard{background:var(--card);border:1px solid var(--border);border-radius:18px;overflow:hidden;transition:transform .25s,box-shadow .25s,background .3s,border .3s;display:flex;flex-direction:column;}
.ecard:hover{transform:translateY(-5px);box-shadow:0 20px 50px rgba(0,0,0,.35);}
.ecard-top{padding:22px 22px 16px;flex:1;}
.cat-pill{display:inline-block;padding:3px 10px;border-radius:999px;font-size:11px;font-weight:600;background:rgba(94,59,234,.1);color:#a78bfa;border:1px solid rgba(94,59,234,.18);margin-bottom:10px;}
.ev-title{font-family:'Playfair Display',serif;font-size:17px;font-weight:700;color:var(--text);margin-bottom:8px;line-height:1.3;}
.ev-desc{font-size:13px;color:var(--muted);line-height:1.65;margin-bottom:14px;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;}
.meta{display:flex;flex-direction:column;gap:5px;}
.meta-row{display:flex;align-items:center;gap:7px;font-size:12.5px;color:var(--muted);}
.ecard-foot{padding:13px 22px;border-top:1px solid var(--border);background:var(--foot-bg);display:flex;align-items:center;justify-content:space-between;}
.organizer{font-size:12px;color:var(--muted);}
.organizer strong{color:var(--text);}
.view-btn{padding:7px 16px;border-radius:9px;background:linear-gradient(135deg,#5e3bea,#00c896);color:#fff;text-decoration:none;font-size:12px;font-weight:600;transition:transform .2s,box-shadow .2s;box-shadow:0 3px 12px rgba(94,59,234,.28);}
.view-btn:hover{transform:translateY(-1px);box-shadow:0 6px 18px rgba(94,59,234,.46);}

/* Empty */
.empty{text-align:center;padding:80px 20px;color:var(--muted);}
.empty .e-ico{font-size:54px;margin-bottom:14px;}
.empty p{font-size:14px;}

/* Count */
.result-count{font-size:13px;color:var(--muted);margin-bottom:16px;}
.result-count span{color:var(--text);font-weight:600;}

@media(max-width:600px){.grid{grid-template-columns:1fr;}.hd{flex-direction:column;}}
</style>

<div class="shell" id="shell">
    <div class="orb orb-a"></div><div class="orb orb-b"></div>
    <div class="content">

        <div class="hd">
            <div class="hd-left">
                <h1>🎪 Discover Events</h1>
                <p>Browse all published events on {{ $site_name ?? 'UniPortal' }}</p>
            </div>
            <div class="hd-right">
                <button class="dm-btn" onclick="toggleMode()"><div class="dm-knob" id="dmKnob">🌙</div></button>
                @if(auth()->user()->isEventOrganizer())
                    <a href="{{ route('events.create') }}" class="btn-primary">＋ Create Event</a>
                @endif
            </div>
        </div>

        @if(! auth()->user()->isEventOrganizer())
        <div class="banner">
            <span style="font-size:18px">ℹ️</span>
            Only Event Organizers can create events. Browse and explore all published events below.
        </div>
        @endif

        <div class="toolbar">
            <div class="search-wrap">
                <span class="s-ico">🔍</span>
                <input class="s-inp" type="text" placeholder="Search events…" oninput="applyFilters()" id="searchBox" />
            </div>
            <div class="filters">
                <button class="filter on" data-cat="all" onclick="setFilter(this)">All</button>
                @foreach(['Academic','Cultural','Sports','Technical','Workshop','Seminar','Other'] as $cat)
                    <button class="filter" data-cat="{{ $cat }}" onclick="setFilter(this)">{{ $cat }}</button>
                @endforeach
            </div>
        </div>

        <div class="result-count" id="resultCount"></div>

        @if($events->isEmpty())
            <div class="empty"><div class="e-ico">📭</div><p>No published events yet. Check back soon!</p></div>
        @else
            <div class="grid" id="evGrid">
                @foreach($events as $event)
                <div class="ecard" data-cat="{{ $event->category }}" data-title="{{ strtolower($event->title) }}" data-desc="{{ strtolower($event->description) }}">
                    <div class="ecard-top">
                        <div class="cat-pill">{{ $event->category }}</div>
                        <h2 class="ev-title">{{ $event->title }}</h2>
                        <p class="ev-desc">{{ $event->description }}</p>
                        <div class="meta">
                            <div class="meta-row"><span>📆</span><span>{{ \Carbon\Carbon::parse($event->event_date)->format('d M Y') }} &middot; {{ \Carbon\Carbon::parse($event->event_time)->format('h:i A') }}</span></div>
                            <div class="meta-row"><span>📍</span><span>{{ $event->venue }}, {{ $event->location }}</span></div>
                        </div>
                    </div>
                    <div class="ecard-foot">
                        <div class="organizer">By <strong>{{ $event->organizer_name }}</strong></div>
                        <a href="{{ route('events.show', $event) }}" class="view-btn">View →</a>
                    </div>
                </div>
                @endforeach
            </div>
        @endif

    </div>
</div>

<script>
let currentCat = 'all';

function setFilter(btn){
    document.querySelectorAll('.filter').forEach(b=>b.classList.remove('on'));
    btn.classList.add('on');
    currentCat = btn.dataset.cat;
    applyFilters();
}

function applyFilters(){
    const q = document.getElementById('searchBox').value.toLowerCase();
    const cards = document.querySelectorAll('#evGrid .ecard');
    let visible = 0;
    cards.forEach(card => {
        const matchCat  = currentCat === 'all' || card.dataset.cat === currentCat;
        const matchSearch = !q || card.dataset.title.includes(q) || card.dataset.desc.includes(q);
        const show = matchCat && matchSearch;
        card.style.display = show ? '' : 'none';
        if(show) visible++;
    });
    const rc = document.getElementById('resultCount');
    if(rc) rc.innerHTML = `Showing <span>${visible}</span> event${visible!==1?'s':''}`;
}

function toggleMode(){const s=document.getElementById('shell');s.classList.toggle('light');const l=s.classList.contains('light');document.getElementById('dmKnob').textContent=l?'🌞':'🌙';localStorage.setItem('uniportal_mode',l?'light':'dark');}
if(localStorage.getItem('uniportal_mode')==='light'){document.getElementById('shell').classList.add('light');document.getElementById('dmKnob').textContent='🌞';}

// Initial count
applyFilters();
</script>
</x-app-layout>