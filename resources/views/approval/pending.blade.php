<x-app-layout>
<style>
@import url('https://fonts.googleapis.com/css2?family=Syne:wght@600;700;800&family=DM+Sans:wght@300;400;500&display=swap');

*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

html, body { height: 100%; }

.page {
    min-height: 100vh;
    background: #07080f;
    font-family: 'DM Sans', sans-serif;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 24px;
    position: relative;
    overflow: hidden;
}

/* Orbs */
.orb { position: fixed; border-radius: 50%; pointer-events: none; filter: blur(120px); z-index: 0; }
.orb-1 { width: 550px; height: 550px; background: #6c63ff; opacity: .1; top: -180px; left: -150px; animation: drift 12s ease-in-out infinite; }
.orb-2 { width: 450px; height: 450px; background: #00e5c0; opacity: .08; bottom: -140px; right: -100px; animation: drift 15s ease-in-out infinite reverse; }
.orb-3 { width: 300px; height: 300px; background: #ff5e7d; opacity: .06; top: 50%; left: 50%; transform: translate(-50%,-50%); animation: drift 10s ease-in-out infinite 2s; }

@keyframes drift {
    0%,100% { transform: translateY(0) scale(1); }
    50% { transform: translateY(30px) scale(1.08); }
}

/* Card */
.card {
    position: relative;
    z-index: 1;
    background: rgba(15,23,42,.93);
    backdrop-filter: blur(24px);
    border: 1px solid rgba(255,255,255,.09);
    border-radius: 28px;
    padding: 52px 44px;
    max-width: 480px;
    width: 100%;
    text-align: center;
    box-shadow: 0 40px 100px rgba(0,0,0,.6);
    animation: fadeUp .6s ease both;
}

@keyframes fadeUp {
    from { opacity: 0; transform: translateY(28px); }
    to   { opacity: 1; transform: translateY(0); }
}

/* Spinner ring */
.spinner-wrap { display: flex; justify-content: center; margin-bottom: 32px; }
.spinner {
    width: 72px; height: 72px;
    border-radius: 50%;
    border: 3px solid rgba(108,99,255,.15);
    border-top-color: #6c63ff;
    border-right-color: #00e5c0;
    animation: spin 1.1s linear infinite;
    box-shadow: 0 0 28px rgba(108,99,255,.25);
}
@keyframes spin { to { transform: rotate(360deg); } }

/* Icon inside spinner area — shown on state change */
.state-icon { font-size: 40px; animation: popIn .4s ease; display: none; }
@keyframes popIn { from { transform: scale(.5); opacity: 0; } to { transform: scale(1); opacity: 1; } }

/* Title */
.title {
    font-family: 'Syne', sans-serif;
    font-size: 26px;
    font-weight: 800;
    color: #eef0ff;
    letter-spacing: -.02em;
    margin-bottom: 12px;
}

.subtitle {
    color: rgba(238,240,255,.5);
    font-size: 14.5px;
    line-height: 1.75;
    margin-bottom: 28px;
}

/* Live indicator */
.live-row {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    font-size: 12.5px;
    color: rgba(238,240,255,.45);
    margin-bottom: 20px;
}
.live-dot {
    width: 8px; height: 8px;
    background: #00e5c0;
    border-radius: 50%;
    animation: blink 1.4s ease-in-out infinite;
    box-shadow: 0 0 6px #00e5c0;
}
@keyframes blink { 0%,100% { opacity: 1; } 50% { opacity: .2; } }

/* Status pill */
.status-pill {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 22px;
    border-radius: 999px;
    font-size: 13px;
    font-weight: 700;
    letter-spacing: .03em;
    margin-bottom: 28px;
    transition: all .4s ease;
}
.status-pill.pending {
    background: rgba(255,196,61,.12);
    color: #ffc43d;
    border: 1px solid rgba(255,196,61,.3);
}
.status-pill.approved {
    background: rgba(0,229,192,.12);
    color: #00e5c0;
    border: 1px solid rgba(0,229,192,.3);
}
.status-pill.disapproved, .status-pill.rejected {
    background: rgba(255,94,125,.12);
    color: #ff5e7d;
    border: 1px solid rgba(255,94,125,.3);
}

/* Info box */
.info-box {
    background: rgba(255,255,255,.04);
    border: 1px solid rgba(255,255,255,.08);
    border-radius: 14px;
    padding: 16px 20px;
    font-size: 13.5px;
    color: rgba(238,240,255,.45);
    line-height: 1.7;
}

/* Progress dots */
.progress-dots {
    display: flex;
    justify-content: center;
    gap: 6px;
    margin-top: 24px;
}
.dot {
    width: 6px; height: 6px;
    border-radius: 50%;
    background: rgba(255,255,255,.15);
    animation: dotPulse 1.4s ease-in-out infinite;
}
.dot:nth-child(2) { animation-delay: .2s; }
.dot:nth-child(3) { animation-delay: .4s; }
@keyframes dotPulse { 0%,100% { background: rgba(255,255,255,.15); transform: scale(1); } 50% { background: #6c63ff; transform: scale(1.4); } }

/* Flash highlight on status change */
.card.flash-anim { animation: flashPulse .6s ease; }
@keyframes flashPulse {
    0%   { box-shadow: 0 40px 100px rgba(0,0,0,.6); }
    50%  { box-shadow: 0 0 60px rgba(108,99,255,.5), 0 40px 100px rgba(0,0,0,.6); }
    100% { box-shadow: 0 40px 100px rgba(0,0,0,.6); }
}

@media(max-width:480px) {
    .card { padding: 36px 24px; }
    .title { font-size: 22px; }
}
</style>

<div class="page">
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>

    <div class="card" id="card">

        <div class="spinner-wrap">
            <div class="spinner" id="spinner"></div>
            <div class="state-icon" id="stateIcon"></div>
        </div>

        <div class="title" id="cardTitle">Account Pending Approval</div>

        <div class="subtitle" id="cardSubtitle">
            Thank you for registering on UniPortal.<br>
            Our team is reviewing your account and unique ID.
        </div>

        <div class="live-row">
            <div class="live-dot"></div>
            Live verification system active
        </div>

        <div class="status-pill pending" id="statusPill">
            ⏳ Waiting for admin approval…
        </div>

        <div class="info-box">
            You will be automatically redirected once your account is approved.
            Please keep this page open.
        </div>

        <div class="progress-dots">
            <div class="dot"></div>
            <div class="dot"></div>
            <div class="dot"></div>
        </div>

    </div>
</div>

<script>
let lastStatus = 'pending';

function updateUI(status) {
    const pill    = document.getElementById('statusPill');
    const title   = document.getElementById('cardTitle');
    const subtitle = document.getElementById('cardSubtitle');
    const spinner = document.getElementById('spinner');
    const icon    = document.getElementById('stateIcon');

    pill.className = 'status-pill ' + status;

    if (status === 'approved') {
        pill.textContent = '✅ Approved — redirecting…';
        title.textContent = 'Account Approved!';
        subtitle.textContent = 'Welcome to UniPortal. Taking you to your dashboard now…';
        spinner.style.display = 'none';
        icon.style.display = 'block';
        icon.textContent = '🎉';
    } else if (status === 'disapproved' || status === 'rejected') {
        pill.textContent = '❌ Account Disapproved';
        title.textContent = 'Account Not Approved';
        subtitle.textContent = 'Unfortunately your account was not approved. You will be redirected shortly.';
        spinner.style.display = 'none';
        icon.style.display = 'block';
        icon.textContent = '😔';
    } else {
        pill.textContent = '⏳ Waiting for admin approval…';
    }
}

setInterval(() => {
    fetch("{{ route('approval.check') }}")
        .then(res => res.json())
        .then(data => {
            const status = data.approval_status ?? 'pending';

            if (status !== lastStatus) {
                const card = document.getElementById('card');
                card.classList.add('flash-anim');
                setTimeout(() => card.classList.remove('flash-anim'), 600);
                lastStatus = status;
                updateUI(status);
            }

            if (status === 'approved') {
                setTimeout(() => { window.location.href = "{{ route('dashboard') }}"; }, 1500);
            }

            if (status === 'disapproved' || status === 'rejected') {
                setTimeout(() => { window.location.href = "{{ route('approval.rejected') }}"; }, 1500);
            }
        })
        .catch(() => {}); // fail silently
}, 3000);
</script>

</x-app-layout>