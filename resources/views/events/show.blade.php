<x-app-layout>
<style>
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500&display=swap');
:root{--bg:#0d0d14;--card:rgba(15,23,42,.93);--border:rgba(255,255,255,.08);--text:#fff;--muted:rgba(255,255,255,.4);--contact-bg:rgba(255,255,255,.03);}
.light{--bg:#f1f5f9;--card:#ffffff;--border:#e2e8f0;--text:#1e293b;--muted:#64748b;--contact-bg:#f8fafc;}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
body{background:var(--bg)!important;font-family:'DM Sans',sans-serif;transition:background .3s;}
.shell{min-height:100vh;background:var(--bg);padding:32px 24px;transition:background .3s;position:relative;overflow:hidden;}
.orb{position:fixed;border-radius:50%;pointer-events:none;filter:blur(100px);opacity:.08;z-index:0;}
.orb-a{width:520px;height:520px;background:#5e3bea;top:-160px;left:-110px;}
.orb-b{width:420px;height:420px;background:#00c896;bottom:-110px;right:-90px;}
.content{position:relative;z-index:1;max-width:840px;margin:0 auto;}
.hd{display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;flex-wrap:wrap;gap:12px;}
.btn-back{display:inline-flex;align-items:center;gap:6px;padding:9px 18px;border-radius:10px;border:1px solid var(--border);color:var(--muted);text-decoration:none;font-size:13px;background:transparent;transition:all .2s;}
.btn-back:hover{background:rgba(94,59,234,.1);border-color:rgba(94,59,234,.4);color:#a78bfa;}
.dm-btn{width:44px;height:25px;border-radius:999px;border:none;cursor:pointer;background:rgba(255,255,255,.12);display:flex;align-items:center;padding:3px;transition:background .3s;}
.light .dm-btn{background:#cbd5e1;}
.dm-knob{width:19px;height:19px;border-radius:50%;background:#fff;transition:transform .3s;font-size:11px;display:flex;align-items:center;justify-content:center;}
.light .dm-knob{transform:translateX(19px);background:#5e3bea;color:#fff;}
.card{background:var(--card);border:1px solid var(--border);border-radius:22px;overflow:hidden;box-shadow:0 20px 60px rgba(0,0,0,.28);transition:background .3s,border .3s;}

/* Hero */
.hero{padding:36px 36px 28px;border-bottom:1px solid var(--border);}
.hero-top{display:flex;align-items:flex-start;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:14px;}
.cat-pill{display:inline-block;padding:4px 13px;border-radius:999px;font-size:11.5px;font-weight:600;background:rgba(94,59,234,.12);color:#a78bfa;border:1px solid rgba(94,59,234,.22);}
.badge{display:inline-block;padding:4px 11px;border-radius:999px;font-size:11px;font-weight:700;}
.b-published{background:rgba(0,200,150,.12);color:#00c896;border:1px solid rgba(0,200,150,.25);}
.b-draft{background:rgba(250,204,21,.12);color:#f5d000;border:1px solid rgba(250,204,21,.25);}
.light .b-draft{color:#b45309;}
.b-cancelled{background:rgba(232,93,117,.12);color:#e85d75;border:1px solid rgba(232,93,117,.25);}
.title{font-family:'Playfair Display',serif;font-size:29px;font-weight:700;color:var(--text);line-height:1.25;margin-bottom:12px;}
.desc{font-size:14.5px;color:var(--muted);line-height:1.8;}

/* Body */
.body{padding:28px 36px;}
.info-grid{display:grid;grid-template-columns:1fr 1fr;gap:18px;margin-bottom:28px;}
.info-block{display:flex;align-items:flex-start;gap:13px;}
.info-ico{width:42px;height:42px;border-radius:11px;display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0;background:rgba(94,59,234,.1);border:1px solid rgba(94,59,234,.18);}
.info-lbl{font-size:10.5px;color:var(--muted);text-transform:uppercase;letter-spacing:.07em;font-weight:700;margin-bottom:3px;}
.info-val{font-size:14px;color:var(--text);font-weight:500;line-height:1.4;}

/* Contact section */
.sec-title{font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.09em;margin-bottom:16px;padding:20px 0 10px;border-top:1px solid var(--border);display:flex;align-items:center;gap:7px;}
.contact-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(155px,1fr));gap:12px;}
.contact-card{background:var(--contact-bg);border:1px solid var(--border);border-radius:13px;padding:15px;text-decoration:none;transition:all .2s;display:block;}
.contact-card:hover{background:rgba(94,59,234,.1);border-color:rgba(94,59,234,.4);transform:translateY(-2px);}
.c-ico{font-size:24px;margin-bottom:7px;}
.c-lbl{font-size:10px;color:var(--muted);text-transform:uppercase;letter-spacing:.07em;font-weight:700;}
.c-val{font-size:12.5px;color:var(--text);font-weight:500;margin-top:3px;word-break:break-all;line-height:1.4;}

/* Actions */
.actions{display:flex;gap:10px;flex-wrap:wrap;padding-top:22px;margin-top:20px;border-top:1px solid var(--border);}
.act{display:inline-flex;align-items:center;gap:6px;padding:10px 20px;border-radius:10px;font-size:13px;font-weight:500;text-decoration:none;border:1px solid var(--border);color:var(--muted);background:transparent;cursor:pointer;font-family:'DM Sans',sans-serif;transition:all .2s;}
.act:hover{background:rgba(94,59,234,.1);border-color:rgba(94,59,234,.4);color:#a78bfa;}
.act.primary{background:linear-gradient(135deg,#5e3bea,#00c896);border:none;color:#fff;box-shadow:0 4px 16px rgba(94,59,234,.3);}
.act.danger:hover{background:rgba(232,93,117,.1);border-color:rgba(232,93,117,.35);color:#e85d75;}
.contact-form{display:flex;flex-direction:column;gap:12px;border:1px solid var(--border);border-radius:18px;padding:18px;background:rgba(255,255,255,.03);}
.contact-form label{font-size:13px;color:var(--muted);font-weight:700;}
.contact-form textarea{width:100%;min-height:110px;border:1px solid var(--border);border-radius:14px;padding:14px;background:var(--bg);color:var(--text);resize:vertical;font-family:'DM Sans',sans-serif;font-size:14px;}

@media(max-width:600px){.info-grid{grid-template-columns:1fr;}.hero,.body{padding:22px 18px;}}
</style>

<div class="shell" id="shell">
    <div class="orb orb-a"></div><div class="orb orb-b"></div>
    <div class="content">
        <div class="hd">
            <a href="{{ url()->previous() }}" class="btn-back">← Back</a>
            <div style="display:flex;gap:10px;align-items:center;">
                <button class="dm-btn" onclick="toggleMode()"><div class="dm-knob" id="dmKnob">🌙</div></button>
                <span class="badge b-{{ $event->status }}">{{ ucfirst($event->status) }}</span>
            </div>
        </div>

        <div class="card">
            <div class="hero">
                <div class="hero-top">
                    <span class="cat-pill">{{ $event->category }}</span>
                </div>
                <h1 class="title">{{ $event->title }}</h1>
                <p class="desc">{{ $event->description }}</p>
                <div style="margin-top:14px;display:flex;flex-wrap:wrap;gap:10px;align-items:center;">
                    <div style="font-size:14px;color:var(--text);font-weight:600;">Ticket Price:</div>
                    <div style="font-size:18px;font-weight:700;color:#38bdf8;">{{ $event->ticket_price > 0 ? '₹'.number_format($event->ticket_price, 2) : 'Free' }}</div>
                </div>
            </div>

            <div class="body">
                <div class="info-grid">
                    <div class="info-block"><div class="info-ico">📆</div><div><div class="info-lbl">Date</div><div class="info-val">{{ \Carbon\Carbon::parse($event->event_date)->format('l, d F Y') }}</div></div></div>
                    <div class="info-block"><div class="info-ico">🕐</div><div><div class="info-lbl">Time</div><div class="info-val">{{ \Carbon\Carbon::parse($event->event_time)->format('h:i A') }}</div></div></div>
                    <div class="info-block"><div class="info-ico">🏛️</div><div><div class="info-lbl">Venue</div><div class="info-val">{{ $event->venue }}</div></div></div>
                    <div class="info-block"><div class="info-ico">📍</div><div><div class="info-lbl">Location</div><div class="info-val">{{ $event->location }}</div></div></div>
                    <div class="info-block"><div class="info-ico">🧑‍💼</div><div><div class="info-lbl">Organizer</div><div class="info-val">{{ $event->organizer_name }}</div></div></div>
                    <div class="info-block"><div class="info-ico">📋</div><div><div class="info-lbl">Posted On</div><div class="info-val">{{ $event->created_at->format('d M Y') }}</div></div></div>
                </div>

                @if($registrationClosed)
                    <div class="contact-form" style="background:rgba(248,113,113,.08);border-color:rgba(248,113,113,.25);color:#b91c1c;">
                        <p style="margin:0;font-weight:700;">This event is now closed for registration.</p>
                        <p style="margin:.65rem 0 0;color:var(--muted);">The event date has passed, so new registrations are no longer accepted.</p>
                    </div>
                @endif

                {{-- Contact --}}
                @if($event->contact_email || $event->contact_phone || $event->contact_website || $event->contact_social)
                <div class="sec-title">📬 Contact the Organizer</div>
                <div class="contact-grid">
                    @if($event->contact_email)
                    <a href="mailto:{{ $event->contact_email }}" class="contact-card">
                        <div class="c-ico">✉️</div><div class="c-lbl">Email</div><div class="c-val">{{ $event->contact_email }}</div>
                    </a>
                    @endif
                    @if($event->contact_phone)
                    <a href="tel:{{ $event->contact_phone }}" class="contact-card">
                        <div class="c-ico">📞</div><div class="c-lbl">Phone</div><div class="c-val">{{ $event->contact_phone }}</div>
                    </a>
                    @endif
                    @if($event->contact_website)
                    <a href="{{ $event->contact_website }}" target="_blank" class="contact-card">
                        <div class="c-ico">🌐</div><div class="c-lbl">Website</div><div class="c-val">{{ $event->contact_website }}</div>
                    </a>
                    @endif
                    @if($event->contact_social)
                    <a href="{{ Str::startsWith($event->contact_social,'http') ? $event->contact_social : 'https://'.$event->contact_social }}" target="_blank" class="contact-card">
                        <div class="c-ico">📱</div><div class="c-lbl">Social Media</div><div class="c-val">{{ $event->contact_social }}</div>
                    </a>
                    @endif
                </div>
                @endif

                @if(auth()->check() && auth()->id() !== $event->event_organizer_id && $event->status === 'published')
                    <div class="actions" style="flex-direction:column;align-items:stretch;gap:18px;">
                        @if($registrationClosed)
                        <div class="contact-form" style="background:rgba(248,113,113,.08);border-color:rgba(248,113,113,.25);color:#b91c1c;">
                            <p style="margin:0;font-weight:700;">Registration has been closed.</p>
                            <p style="margin:.65rem 0 0;color:var(--muted);">
                                The event date has passed, so ticket registration is no longer available.
                            </p>
                        </div>
                        @endif

                        @if(! $registrationClosed)
                        <form method="POST" action="{{ route('events.register', $event) }}" class="contact-form">
                            @csrf
                            <div>
                                <label class="c-lbl">Booking details</label>
                                <textarea name="notes" rows="4" placeholder="Add a note for the organizer: seating request, guest count, accessibility needs..." class="form-field-input"></textarea>
                            </div>
                            @if($registered)
                                <button class="act" disabled>✅ Registered</button>
                            @else
                                <button class="act primary">✅ Register</button>
                            @endif
                        </form>
                        @endif

                        <form method="POST" action="{{ route('messages.send') }}" class="contact-form">
                            @csrf
                            <input type="hidden" name="recipient_id" value="{{ $event->event_organizer_id }}" />
                            <div>
                                <label class="c-lbl">Message Organizer</label>
                                <textarea name="body" rows="4" placeholder="Send a quick note or ask a question about this event." class="form-field-input"></textarea>
                            </div>
                            <button class="act">✉️ Send Message</button>
                        </form>

                        @if(!empty($adminUser))
                        <form method="POST" action="{{ route('messages.send') }}" class="contact-form">
                            @csrf
                            <input type="hidden" name="recipient_id" value="{{ $adminUser->id }}" />
                            <div>
                                <label class="c-lbl">Report Issue to Admin</label>
                                <textarea name="body" rows="4" placeholder="Report a problem or request support." class="form-field-input"></textarea>
                            </div>
                            <button class="act">⚠️ Report Issue</button>
                        </form>
                        @endif
                    </div>
                @endif

                {{-- Owner actions only --}}
                @if(auth()->id() === $event->event_organizer_id)
                <div class="actions">
                    <a href="{{ route('events.edit',$event) }}" class="act primary">✏️ Edit</a>
                    @if($event->status !== 'published')
                        <form method="POST" action="{{ route('events.publish',$event) }}">@csrf @method('PATCH')<button class="act">🚀 Publish</button></form>
                    @else
                        <form method="POST" action="{{ route('events.unpublish',$event) }}">@csrf @method('PATCH')<button class="act">⏸ Unpublish</button></form>
                    @endif
                    <form method="POST" action="{{ route('events.destroy',$event) }}" onsubmit="return confirm('Delete this event?')">
                        @csrf @method('DELETE')<button class="act danger">🗑 Delete</button>
                    </form>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
function toggleMode(){const s=document.getElementById('shell');s.classList.toggle('light');const l=s.classList.contains('light');document.getElementById('dmKnob').textContent=l?'🌞':'🌙';localStorage.setItem('uniportal_mode',l?'light':'dark');}
if(localStorage.getItem('uniportal_mode')==='light'){document.getElementById('shell').classList.add('light');document.getElementById('dmKnob').textContent='🌞';}
</script>
</x-app-layout>