<x-app-layout>
<style>
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500&display=swap');

:root { --bg:#0d0d14; --card:rgba(15,23,42,.93); --border:rgba(255,255,255,.08); --text:#fff; --muted:rgba(255,255,255,.38); --inp:rgba(255,255,255,.045); --inp-b:rgba(255,255,255,.09); --sec-b:rgba(255,255,255,.06); }
.light { --bg:#f1f5f9; --card:#ffffff; --border:#e2e8f0; --text:#1e293b; --muted:#64748b; --inp:#f8fafc; --inp-b:#cbd5e0; --sec-b:#f1f5f9; }

*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
body{background:var(--bg)!important;font-family:'DM Sans',sans-serif;transition:background .3s;}

.shell{min-height:100vh;background:var(--bg);padding:32px 24px;transition:background .3s;position:relative;overflow:hidden;}
.orb{position:fixed;border-radius:50%;pointer-events:none;filter:blur(100px);opacity:.08;z-index:0;}
.orb-a{width:520px;height:520px;background:#5e3bea;top:-160px;left:-110px;}
.orb-b{width:420px;height:420px;background:#00c896;bottom:-110px;right:-90px;}
.content{position:relative;z-index:1;max-width:820px;margin:0 auto;}

/* Header */
.hd{display:flex;align-items:center;justify-content:space-between;margin-bottom:28px;flex-wrap:wrap;gap:12px;}
.hd h1{font-family:'Playfair Display',serif;font-size:25px;font-weight:700;color:var(--text);}
.hd-right{display:flex;gap:10px;align-items:center;}
.btn-back{display:inline-flex;align-items:center;gap:6px;padding:9px 18px;border-radius:10px;border:1px solid var(--border);color:var(--muted);text-decoration:none;font-size:13px;background:transparent;transition:all .2s;}
.btn-back:hover{background:rgba(94,59,234,.1);border-color:rgba(94,59,234,.4);color:#a78bfa;}
.dm-btn{width:44px;height:25px;border-radius:999px;border:none;cursor:pointer;background:rgba(255,255,255,.12);display:flex;align-items:center;padding:3px;transition:background .3s;}
.light .dm-btn{background:#cbd5e1;}
.dm-knob{width:19px;height:19px;border-radius:50%;background:#fff;transition:transform .3s;font-size:11px;display:flex;align-items:center;justify-content:center;}
.light .dm-knob{transform:translateX(19px);background:#5e3bea;color:#fff;}

/* Card */
.card{background:var(--card);border:1px solid var(--border);border-radius:22px;padding:38px;box-shadow:0 20px 60px rgba(0,0,0,.28);transition:background .3s,border .3s;}

/* Section */
.sec{margin-bottom:30px;}
.sec-title{font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.09em;margin-bottom:16px;padding-bottom:10px;border-bottom:1px solid var(--sec-b);display:flex;align-items:center;gap:7px;}

/* Grid */
.grid{display:grid;grid-template-columns:1fr 1fr;gap:15px;}
.grp{display:flex;flex-direction:column;gap:6px;}
.grp.full{grid-column:1/-1;}
.lbl{font-size:11px;font-weight:600;color:var(--muted);text-transform:uppercase;letter-spacing:.06em;}
.req{color:#e85d75;margin-left:2px;}

/* Inputs */
.wrap{position:relative;}
.ico{position:absolute;left:12px;top:50%;transform:translateY(-50%);font-size:14px;pointer-events:none;}
.inp,.sel,.ta{
    width:100%;background:var(--inp);border:1px solid var(--inp-b);border-radius:11px;
    padding:11px 12px 11px 38px;font-size:13.5px;color:var(--text);
    font-family:'DM Sans',sans-serif;outline:none;-webkit-appearance:none;
    transition:border .3s,background .3s,box-shadow .3s;
}
.ta{padding:11px 14px;min-height:115px;resize:vertical;}
.inp::placeholder,.ta::placeholder{color:var(--muted);}
.inp:focus,.sel:focus,.ta:focus{border-color:#5e3bea;background:rgba(94,59,234,.05);box-shadow:0 0 0 3px rgba(94,59,234,.12);}
.ferr{font-size:11.5px;color:#e85d75;margin-top:4px;}

/* Category chips */
.chips{display:flex;flex-wrap:wrap;gap:8px;}
.chip{padding:7px 16px;border-radius:999px;border:1px solid var(--inp-b);background:transparent;cursor:pointer;font-size:13px;font-weight:500;color:var(--muted);font-family:'DM Sans',sans-serif;transition:all .2s;}
.chip:hover,.chip.on{background:rgba(94,59,234,.14);border-color:rgba(94,59,234,.45);color:#a78bfa;}
.chip input{display:none;}

/* Status cards */
.statuses{display:flex;gap:10px;}
.scard{flex:1;border:1px solid var(--inp-b);border-radius:13px;padding:13px 16px;cursor:pointer;display:flex;align-items:center;gap:11px;background:transparent;transition:all .2s;}
.scard:hover,.scard.on{border-color:rgba(94,59,234,.5);background:rgba(94,59,234,.08);}
.scard input{display:none;}
.scard .sico{font-size:20px;}
.scard h5{font-size:13px;font-weight:600;color:var(--text);margin-bottom:2px;}
.scard p{font-size:11px;color:var(--muted);}

/* Submit */
.submit-btn{width:100%;margin-top:22px;padding:14px;background:linear-gradient(135deg,#5e3bea,#00c896);border:none;border-radius:13px;font-size:15px;font-weight:700;color:#fff;cursor:pointer;font-family:'DM Sans',sans-serif;letter-spacing:.02em;transition:transform .2s,box-shadow .2s;box-shadow:0 4px 20px rgba(94,59,234,.35);}
.submit-btn:hover{transform:translateY(-2px);box-shadow:0 8px 28px rgba(94,59,234,.52);}

@media(max-width:600px){.grid{grid-template-columns:1fr;}.statuses{flex-direction:column;}}
</style>

<div class="shell" id="shell">
    <div class="orb orb-a"></div>
    <div class="orb orb-b"></div>

    <div class="content">
        <div class="hd">
            <h1>✨ Create New Event</h1>
            <div class="hd-right">
                <button class="dm-btn" onclick="toggleMode()"><div class="dm-knob" id="dmKnob">🌙</div></button>
                <a href="{{ route('dashboard') }}" class="btn-back">← Back</a>
            </div>
        </div>

        <div class="card">
            <form method="POST" action="{{ route('events.store') }}" enctype="multipart/form-data">
                @csrf

                {{-- Basic Info --}}
                <div class="sec">
                    <div class="sec-title">📌 Basic Information</div>
                    <div class="grid">
                        <div class="grp full">
                            <label class="lbl">Event Title <span class="req">*</span></label>
                            <div class="wrap"><span class="ico">🎯</span>
                                <input class="inp" type="text" name="title" value="{{ old('title') }}" placeholder="e.g. Annual Tech Symposium 2025" required />
                            </div>
                            @error('title')<div class="ferr">{{ $message }}</div>@enderror
                        </div>
                        <div class="grp full">
                            <label class="lbl">Description <span class="req">*</span></label>
                            <textarea class="ta" name="description" placeholder="Describe your event — agenda, speakers, what attendees can expect…" required>{{ old('description') }}</textarea>
                            @error('description')<div class="ferr">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>

                {{-- Category --}}
                <div class="sec">
                    <div class="sec-title">🏷️ Category <span class="req">*</span></div>
                    <div class="chips">
                        @foreach(['Academic','Cultural','Sports','Technical','Workshop','Seminar','Other'] as $cat)
                            <label class="chip {{ old('category')==$cat ? 'on' : '' }}">
                                <input type="radio" name="category" value="{{ $cat }}" {{ old('category')==$cat ? 'checked' : '' }} required />
                                {{ $cat }}
                            </label>
                        @endforeach
                    </div>
                    @error('category')<div class="ferr" style="margin-top:8px">{{ $message }}</div>@enderror
                </div>

                {{-- Date / Time / Location --}}
                <div class="sec">
                    <div class="sec-title">📅 Date, Time & Location</div>
                    <div class="grid">
                        <div class="grp">
                            <label class="lbl">Event Date <span class="req">*</span></label>
                            <div class="wrap"><span class="ico">📆</span>
                                <input class="inp" type="date" name="event_date" value="{{ old('event_date') }}" required />
                            </div>
                            @error('event_date')<div class="ferr">{{ $message }}</div>@enderror
                        </div>
                        <div class="grp">
                            <label class="lbl">Event Time <span class="req">*</span></label>
                            <div class="wrap"><span class="ico">🕐</span>
                                <input class="inp" type="time" name="event_time" value="{{ old('event_time') }}" required />
                            </div>
                            @error('event_time')<div class="ferr">{{ $message }}</div>@enderror
                        </div>
                        <div class="grp">
                            <label class="lbl">Venue <span class="req">*</span></label>
                            <div class="wrap"><span class="ico">🏛️</span>
                                <input class="inp" type="text" name="venue" value="{{ old('venue') }}" placeholder="e.g. Main Auditorium" required />
                            </div>
                            @error('venue')<div class="ferr">{{ $message }}</div>@enderror
                        </div>
                        <div class="grp">
                            <label class="lbl">City / Location <span class="req">*</span></label>
                            <div class="wrap"><span class="ico">📍</span>
                                <input class="inp" type="text" name="location" value="{{ old('location') }}" placeholder="e.g. Prayagraj, UP" required />
                            </div>
                            @error('location')<div class="ferr">{{ $message }}</div>@enderror
                        </div>
                        <div class="grp">
                            <label class="lbl">Ticket Price (₹) <span class="req">*</span></label>
                            <div class="wrap"><span class="ico">💳</span>
                                <input class="inp" type="number" name="ticket_price" value="{{ old('ticket_price', 0) }}" min="0" step="0.01" required />
                            </div>
                            @error('ticket_price')<div class="ferr">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>

                {{-- Organizer & Contact --}}
                <div class="sec">
                    <div class="sec-title">👤 Organizer & Contact Details</div>
                    <div class="grid">
                        <div class="grp full">
                            <label class="lbl">Organizer Name <span class="req">*</span></label>
                            <div class="wrap"><span class="ico">🧑‍💼</span>
                                <input class="inp" type="text" name="organizer_name" value="{{ old('organizer_name', auth()->user()->name) }}" placeholder="Your name or organization" required />
                            </div>
                            @error('organizer_name')<div class="ferr">{{ $message }}</div>@enderror
                        </div>
                        <div class="grp">
                            <label class="lbl">Contact Email</label>
                            <div class="wrap"><span class="ico">✉️</span>
                                <input class="inp" type="email" name="contact_email" value="{{ old('contact_email', auth()->user()->email) }}" placeholder="contact@example.com" />
                            </div>
                            @error('contact_email')<div class="ferr">{{ $message }}</div>@enderror
                        </div>
                        <div class="grp">
                            <label class="lbl">Contact Phone</label>
                            <div class="wrap"><span class="ico">📞</span>
                                <input class="inp" type="text" name="contact_phone" value="{{ old('contact_phone') }}" placeholder="+91 XXXXX XXXXX" />
                            </div>
                            @error('contact_phone')<div class="ferr">{{ $message }}</div>@enderror
                        </div>
                        <div class="grp">
                            <label class="lbl">Website</label>
                            <div class="wrap"><span class="ico">🌐</span>
                                <input class="inp" type="url" name="contact_website" value="{{ old('contact_website') }}" placeholder="https://yoursite.com" />
                            </div>
                            @error('contact_website')<div class="ferr">{{ $message }}</div>@enderror
                        </div>
                        <div class="grp">
                            <label class="lbl">Social Media</label>
                            <div class="wrap"><span class="ico">📱</span>
                                <input class="inp" type="text" name="contact_social" value="{{ old('contact_social') }}" placeholder="@handle or profile link" />
                            </div>
                            @error('contact_social')<div class="ferr">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>

                {{-- Status --}}
                <div class="sec">
                    <div class="sec-title">🚦 Publish Status <span class="req">*</span></div>
                    <div class="statuses">
                        <label class="scard {{ old('status','draft')=='draft' ? 'on' : '' }}">
                            <input type="radio" name="status" value="draft" {{ old('status','draft')=='draft' ? 'checked' : '' }} required />
                            <span class="sico">📝</span>
                            <div><h5>Save as Draft</h5><p>Only you can see it</p></div>
                        </label>
                        <label class="scard {{ old('status')=='published' ? 'on' : '' }}">
                            <input type="radio" name="status" value="published" {{ old('status')=='published' ? 'checked' : '' }} />
                            <span class="sico">🚀</span>
                            <div><h5>Publish Now</h5><p>Visible to all approved users</p></div>
                        </label>
                    </div>
                    @error('status')<div class="ferr" style="margin-top:8px">{{ $message }}</div>@enderror
                </div>

                <button type="submit" class="submit-btn">🎉 Create Event</button>
            </form>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('.chip').forEach(l=>{
    l.addEventListener('click',()=>{
        document.querySelectorAll('.chip').forEach(x=>x.classList.remove('on'));
        l.classList.add('on'); l.querySelector('input').checked=true;
    });
});
document.querySelectorAll('.scard').forEach(c=>{
    c.addEventListener('click',()=>{
        document.querySelectorAll('.scard').forEach(x=>x.classList.remove('on'));
        c.classList.add('on'); c.querySelector('input').checked=true;
    });
});
function toggleMode(){
    const s=document.getElementById('shell');
    s.classList.toggle('light');
    const l=s.classList.contains('light');
    document.getElementById('dmKnob').textContent=l?'🌞':'🌙';
    localStorage.setItem('uniportal_mode',l?'light':'dark');
}
if(localStorage.getItem('uniportal_mode')==='light'){
    document.getElementById('shell').classList.add('light');
    document.getElementById('dmKnob').textContent='🌞';
}
</script>
</x-app-layout>