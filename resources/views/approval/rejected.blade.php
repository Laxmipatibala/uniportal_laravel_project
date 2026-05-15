<x-guest-layout>

<!-- Force dark background regardless of guest layout wrapper -->
<style>
body, #app, main, .min-h-screen, [class*="bg-white"], [class*="bg-gray"] {
    background: #0d0f1a !important;
}
</style>

<style>
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

html, body, #app, main, .min-h-screen, [class*="min-h"] {
    height: 100% !important;
    min-height: 100vh !important;
    background: #0d0f1a !important;
    font-family: 'Plus Jakarta Sans', sans-serif;
    overflow: hidden !important;
}

/* ── BACKGROUND ── */
.page {
    position: fixed !important;
    inset: 0 !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    padding: 24px;
    background: #0d0f1a !important;
    z-index: 0;
}

.orb { position: fixed; border-radius: 50%; pointer-events: none; filter: blur(130px); z-index: 0; }
.orb-1 { width: 560px; height: 560px; background: #3b1fa8; opacity: .45; top: -180px; left: -100px; animation: drift 13s ease-in-out infinite; }
.orb-2 { width: 420px; height: 420px; background: #1a0a4a; opacity: .6; bottom: -140px; right: -80px; animation: drift 16s ease-in-out infinite reverse; }
.orb-3 { width: 300px; height: 300px; background: #6c3fc4; opacity: .2; top: 40%; left: 35%; animation: drift 11s ease-in-out infinite 2s; }

.grid-bg {
    position: fixed;
    inset: 0;
    z-index: 0;
    pointer-events: none;
    background-image:
        linear-gradient(rgba(239,68,68,.04) 1px, transparent 1px),
        linear-gradient(90deg, rgba(239,68,68,.04) 1px, transparent 1px);
    background-size: 60px 60px;
}

@keyframes drift {
    0%,100% { transform: translateY(0) scale(1); }
    50%      { transform: translateY(28px) scale(1.07); }
}

#particles { position: fixed; inset: 0; z-index: 0; pointer-events: none; }

/* ── LAYOUT ── */
.card {
    position: relative;
    z-index: 1;
    width: 95vw;
    max-width: 1100px;
    height: min(680px, 92vh);
    display: grid;
    grid-template-columns: 1fr 1.4fr;
    background: #13162a;
    border: 1px solid rgba(255,255,255,.07);
    border-radius: 20px;
    box-shadow: 0 40px 120px rgba(0,0,0,.6);
    overflow: hidden;
    animation: fadeUp .7s ease both;
}

@keyframes fadeUp {
    from { opacity: 0; transform: translateY(32px); }
    to   { opacity: 1; transform: translateY(0); }
}

/* ── LEFT ── */
.left {
    padding: 40px 36px;
    background: linear-gradient(160deg, #1a1d3a 0%, #0f1128 100%);
    border-right: 1px solid rgba(255,255,255,.06);
    display: flex;
    flex-direction: column;
    gap: 12px;
    overflow-y: auto;
}

.left-title {
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 11px;
    font-weight: 700;
    color: rgba(255,255,255,.35);
    letter-spacing: .18em;
    text-transform: uppercase;
    margin-bottom: 6px;
}

.info-card {
    padding: 14px 16px;
    border-radius: 14px;
    background: rgba(255,255,255,.03);
    border: 1px solid rgba(255,255,255,.07);
    cursor: default;
    transition: transform .25s, border-color .25s, background .25s;
}

.info-card:hover {
    transform: translateX(6px);
    border-color: rgba(99,102,241,.4);
    background: rgba(99,102,241,.07);
}

.info-label {
    font-size: 10px;
    font-weight: 700;
    color: rgba(255,255,255,.3);
    text-transform: uppercase;
    letter-spacing: .12em;
}

.info-value {
    margin-top: 4px;
    font-size: 13.5px;
    font-weight: 600;
    font-family: 'Plus Jakarta Sans', sans-serif;
    color: #ffffff;
}

/* Timeline */
.timeline { margin-top: 4px; }

.tl-title {
    font-size: 11px;
    font-weight: 700;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: .1em;
    margin-bottom: 12px;
}

.tl-item {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    margin-bottom: 14px;
    opacity: 0;
    transform: translateX(-12px);
    animation: slideIn .4s ease forwards;
}
.tl-item:nth-child(2) { animation-delay: .1s; }
.tl-item:nth-child(3) { animation-delay: .2s; }
.tl-item:nth-child(4) { animation-delay: .3s; }

@keyframes slideIn {
    to { opacity: 1; transform: translateX(0); }
}

.tl-dot-wrap {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0;
    flex-shrink: 0;
}

.tl-dot {
    width: 10px; height: 10px;
    border-radius: 50%;
    margin-top: 3px;
}
.tl-dot.done  { background: #22c55e; box-shadow: 0 0 6px #22c55e; }
.tl-dot.fail  { background: #ef4444; box-shadow: 0 0 6px #ef4444; }
.tl-dot.skip  { background: #374151; }

.tl-line {
    width: 1px; height: 22px;
    background: rgba(255,255,255,.08);
    margin-top: 2px;
}

.tl-text { font-size: 12.5px; color: rgba(255,255,255,.45); line-height: 1.5; }
.tl-text strong { color: #ffffff; display: block; font-size: 13px; font-weight: 600; }

/* Contact */
.contact-box {
    padding: 14px 16px;
    border-radius: 14px;
    background: rgba(99,102,241,.06);
    border: 1px solid rgba(99,102,241,.2);
    transition: .3s;
}
.contact-box:hover { border-color: rgba(99,102,241,.45); transform: translateY(-2px); }
.contact-title { font-size: 12px; font-weight: 700; color: #a5b4fc; margin-bottom: 8px; letter-spacing: .05em; }
.contact-item  { font-size: 12.5px; color: #94a3b8; margin-bottom: 5px; }
.contact-item span { color: #60a5fa; font-weight: 600; }

/* ── RIGHT ── */
.right {
    padding: 48px 44px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    position: relative;
}

/* X icon with rings */
.icon-wrap {
    position: relative;
    width: 100px; height: 100px;
    margin-bottom: 28px;
}

.ring {
    position: absolute;
    inset: 0;
    border-radius: 50%;
    border: 1.5px solid rgba(239,68,68,.25);
    animation: ringPulse 2.4s ease-out infinite;
}
.ring:nth-child(2) { animation-delay: .8s; }
.ring:nth-child(3) { animation-delay: 1.6s; }

@keyframes ringPulse {
    0%   { transform: scale(1);   opacity: .7; }
    100% { transform: scale(2.2); opacity: 0;  }
}

.icon-inner {
    position: absolute;
    inset: 12px;
    border-radius: 50%;
    background: rgba(239,68,68,.12);
    border: 1px solid rgba(239,68,68,.3);
    display: flex;
    align-items: center;
    justify-content: center;
}

.icon-inner svg {
    width: 36px; height: 36px;
    color: #ef4444;
    animation: wobble 3s ease-in-out infinite;
}

@keyframes wobble {
    0%,100% { transform: rotate(0deg) scale(1); }
    25%      { transform: rotate(-8deg) scale(1.05); }
    75%      { transform: rotate(8deg) scale(1.05); }
}

/* Heading */
.heading {
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 40px;
    font-weight: 800;
    color: #ffffff;
    letter-spacing: -.02em;
    line-height: 1.1;
    margin-bottom: 6px;
}

.user-name {
    font-size: 14px;
    font-weight: 400;
    color: rgba(255,255,255,.5);
    margin-bottom: 18px;
}
.user-name span { color: #a78bfa; font-weight: 600; }

/* Badge */
.badge {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 9px 20px;
    border-radius: 999px;
    background: rgba(239,68,68,.12);
    color: #f87171;
    font-weight: 700;
    font-size: 12.5px;
    border: 1px solid rgba(239,68,68,.28);
    margin-bottom: 22px;
    letter-spacing: .03em;
}

.badge-dot {
    width: 7px; height: 7px;
    border-radius: 50%;
    background: #ef4444;
    animation: blink 1.6s ease-in-out infinite;
    box-shadow: 0 0 5px #ef4444;
}
@keyframes blink { 0%,100% { opacity: 1; } 50% { opacity: .2; } }

/* Reason box */
.reason {
    width: 100%;
    padding: 18px 20px;
    border-radius: 16px;
    text-align: left;
    background: rgba(239,68,68,.07);
    border: 1px solid rgba(239,68,68,.18);
    color: #fecaca;
    font-size: 13px;
    line-height: 1.75;
    margin-bottom: 24px;
    transition: border-color .3s;
}
.reason:hover { border-color: rgba(239,68,68,.35); }
.reason-title {
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-weight: 700;
    font-size: 11px;
    color: #f87171;
    margin-bottom: 8px;
    letter-spacing: .12em;
    text-transform: uppercase;
}
.reason-text {
    color: #fecaca;
    font-size: 13.5px;
    line-height: 1.7;
}
.reason-text.no-reason {
    color: rgba(254,202,202,.55);
    font-style: italic;
}

/* Countdown */
.countdown-row {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 12.5px;
    color: rgba(203,213,225,.4);
    margin-bottom: 20px;
}
#countdown { color: #f87171; font-weight: 700; font-variant-numeric: tabular-nums; }

/* Logout button */
.logout-btn {
    width: 100%;
    padding: 15px;
    border: none;
    border-radius: 12px;
    background: linear-gradient(90deg, #6c3fc4, #ef4444);
    color: #fff;
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 15px;
    font-weight: 700;
    letter-spacing: .02em;
    cursor: pointer;
    position: relative;
    overflow: hidden;
    transition: transform .25s, box-shadow .25s;
}
.logout-btn::before {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(135deg, rgba(255,255,255,.15), transparent);
    opacity: 0;
    transition: opacity .25s;
}
.logout-btn:hover { transform: translateY(-3px); box-shadow: 0 20px 50px rgba(239,68,68,.4); }
.logout-btn:hover::before { opacity: 1; }
.logout-btn:active { transform: translateY(0); }

/* Re-approved flash */
.reapproved-overlay {
    position: fixed;
    inset: 0;
    z-index: 100;
    background: rgba(0,229,192,.06);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    pointer-events: none;
    transition: opacity .5s;
}
.reapproved-overlay.show { opacity: 1; pointer-events: all; }
.reapproved-box {
    background: rgba(15,23,42,.97);
    border: 1px solid rgba(0,229,192,.3);
    border-radius: 24px;
    padding: 48px 52px;
    text-align: center;
    animation: popIn .4s ease;
}
@keyframes popIn { from { transform: scale(.85); opacity: 0; } to { transform: scale(1); opacity: 1; } }
.reapproved-box .emoji { font-size: 52px; margin-bottom: 16px; }
.reapproved-box h2 { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 28px; font-weight: 800; color: #00e5c0; letter-spacing: -.01em; margin-bottom: 8px; }
.reapproved-box p  { color: rgba(238,240,255,.5); font-size: 14px; }

@media (max-width: 700px) {
    .card { grid-template-columns: 1fr; height: auto; max-height: 92vh; overflow-y: auto; }
    .left { display: none; }
    .right { padding: 36px 24px; }
    .heading { font-size: 26px; }
}
</style>

<!-- Re-approved overlay -->
<div class="reapproved-overlay" id="reapprovedOverlay">
    <div class="reapproved-box">
        <div class="emoji">🎉</div>
        <h2>You've Been Approved!</h2>
        <p>Redirecting you to the dashboard…</p>
    </div>
</div>

<canvas id="particles"></canvas>
<div class="grid-bg"></div>

<div class="page">
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>

    <div class="card" id="card">

        <!-- LEFT -->
        <div class="left">

            <div class="left-title">Administrator Console</div>

            <div class="info-card">
                <div class="info-label">System Identity</div>
                <div class="info-value">{{ ($site_name ?? 'UniPortal') . ' Security Engine' }}</div>
            </div>

            <div class="info-card">
                <div class="info-label">Admin Contact</div>
                <div class="info-value">{{ $contact_email ?? 'admin@uniportal.com' }}</div>
            </div>

            <div class="info-card">
                <div class="info-label">Verification Status</div>
                <div class="info-value">Manual Review Enabled</div>
            </div>

            <div class="info-card">
                <div class="info-label">Access Policy</div>
                <div class="info-value">Restricted User Mode</div>
            </div>

            <!-- Timeline -->
            <div class="timeline">
                <div class="tl-title">Review Timeline</div>

                <div class="tl-item">
                    <div class="tl-dot-wrap">
                        <div class="tl-dot done"></div>
                        <div class="tl-line"></div>
                    </div>
                    <div class="tl-text"><strong>Registration Submitted</strong>Account created successfully</div>
                </div>

                <div class="tl-item">
                    <div class="tl-dot-wrap">
                        <div class="tl-dot done"></div>
                        <div class="tl-line"></div>
                    </div>
                    <div class="tl-text"><strong>Admin Review</strong>Account reviewed by administrator</div>
                </div>

                <div class="tl-item">
                    <div class="tl-dot-wrap">
                        <div class="tl-dot fail"></div>
                        <div class="tl-line"></div>
                    </div>
                    <div class="tl-text"><strong>Verification Failed</strong>Credentials could not be verified</div>
                </div>

                <div class="tl-item">
                    <div class="tl-dot-wrap">
                        <div class="tl-dot skip"></div>
                    </div>
                    <div class="tl-text"><strong>Access Granted</strong>Pending re-evaluation</div>
                </div>
            </div>

            <!-- Contact -->
            <div class="contact-box">
                <div class="contact-title">📬 Contact Administrator</div>
                <div class="contact-item">📧 Email: <span>{{ $contact_email ?? 'support@uniportal.com' }}</span></div>
                <div class="contact-item">📞 Phone: <span>+91 98765 43210</span></div>
                <div class="contact-item">⏱ Response: <span>24–48 Hours</span></div>
            </div>

        </div>

        <!-- RIGHT -->
        <div class="right">

            <div class="icon-wrap">
                <div class="ring"></div>
                <div class="ring"></div>
                <div class="ring"></div>
                <div class="icon-inner">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </div>
            </div>

            <div class="heading">Account Disapproved</div>

            <div class="user-name">
                Logged in as: <span>{{ auth()->user()->name }}</span>
            </div>

            <div class="badge">
                <div class="badge-dot"></div>
                <span id="statusBadge">Status: Disapproved</span>
            </div>

            <!-- ── DYNAMIC REASON BOX ── -->
            <div class="reason">
                <div class="reason-title">📋 Reason from Administrator</div>
                @if(auth()->user()->disapproval_reason)
                    <div class="reason-text">{{ auth()->user()->disapproval_reason }}</div>
                @else
                    <div class="reason-text no-reason">
                        No specific reason was provided. Please contact the administrator using the details on the left for clarification.
                    </div>
                @endif
            </div>

            <div class="countdown-row">
                🔄 Checking for status update in <span id="countdown">3s</span>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="logout-btn" type="submit">
                    🔒 &nbsp; Secure Logout
                </button>
            </form>

        </div>

    </div>
</div>

<script>
/* ── PARTICLES ── */
(function () {
    const canvas = document.getElementById('particles');
    const ctx    = canvas.getContext('2d');
    let W, H, pts = [];

    function resize() {
        W = canvas.width  = window.innerWidth;
        H = canvas.height = window.innerHeight;
    }

    function init() {
        pts = Array.from({ length: 55 }, () => ({
            x: Math.random() * W,
            y: Math.random() * H,
            r: Math.random() * 1.4 + .4,
            dx: (Math.random() - .5) * .35,
            dy: (Math.random() - .5) * .35,
            a: Math.random()
        }));
    }

    function draw() {
        ctx.clearRect(0, 0, W, H);
        pts.forEach(p => {
            p.x += p.dx; p.y += p.dy;
            if (p.x < 0 || p.x > W) p.dx *= -1;
            if (p.y < 0 || p.y > H) p.dy *= -1;
            ctx.beginPath();
            ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
            ctx.fillStyle = `rgba(239,68,68,${p.a * .35})`;
            ctx.fill();
        });
        requestAnimationFrame(draw);
    }

    window.addEventListener('resize', () => { resize(); init(); });
    resize(); init(); draw();
})();

/* ── COUNTDOWN + POLLING ── */
let timer = 3;
const countdownEl = document.getElementById('countdown');

function tick() {
    timer--;
    countdownEl.textContent = timer + 's';
    if (timer <= 0) {
        timer = 3;
        poll();
    }
}

setInterval(tick, 1000);

function poll() {
    fetch("{{ route('approval.check') }}")
        .then(r => r.json())
        .then(data => {
            const s = data.approval_status ?? 'disapproved';

            document.getElementById('statusBadge').textContent =
                'Status: ' + (s === 'disapproved' ? 'Disapproved' : s.charAt(0).toUpperCase() + s.slice(1));

            if (s === 'approved') {
                document.getElementById('reapprovedOverlay').classList.add('show');
                setTimeout(() => {
                    window.location.href = "{{ route('dashboard') }}";
                }, 2000);
            }
        })
        .catch(() => {});
}
</script>

</x-guest-layout>