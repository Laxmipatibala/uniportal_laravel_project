<x-guest-layout>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500&display=swap');

    body { background:#0d0d14 !important; padding:0 !important; margin:0 !important; }
    .min-h-screen { background:#0d0d14 !important; padding:0 !important; }
    .w-full.sm\:max-w-md,
    .bg-white,
    .dark\:bg-gray-800,
    [class*="shadow"],
    [class*="rounded-lg"] {
        background:transparent !important;
        box-shadow:none !important;
        max-width:100% !important;
        padding:0 !important;
    }

    /* Hide Laravel default logo/header above the card */
    .min-h-screen > .flex.flex-col.sm\:justify-center > .mb-6,
    .min-h-screen > .flex.flex-col.sm\:justify-center > a,
    .min-h-screen > div > a,
    x-authentication-card-logo,
    .authentication-card-logo,
    .mb-6 { display:none !important; }

    .rp-shell {
        min-height:100vh; width:100%;
        background:#0d0d14;
        display:flex; align-items:center; justify-content:center;
        padding:20px 14px;
        position:relative; overflow:hidden;
        font-family:'DM Sans',sans-serif;
        box-sizing:border-box;
    }

    .rp-orb { position:fixed; border-radius:50%; pointer-events:none; filter:blur(90px); opacity:.14; animation:rpFloat 14s ease-in-out infinite; z-index:0; }
    .rp-orb-a { width:480px; height:480px; background:#5e3bea; top:-130px; left:-90px; }
    .rp-orb-b { width:360px; height:360px; background:#00c896; bottom:-70px; right:-50px; animation-delay:-5s; }
    .rp-orb-c { width:240px; height:240px; background:#e85d75; top:40%; left:40%; animation-delay:-9s; }
    @keyframes rpFloat { 0%,100%{transform:translate(0,0) scale(1)} 40%{transform:translate(26px,-34px) scale(1.05)} 70%{transform:translate(-16px,20px) scale(.95)} }

    .rp-card {
        position:relative; z-index:1;
        display:flex; width:100%; max-width:1020px;
        border-radius:22px; overflow:hidden;
        box-shadow:0 28px 90px rgba(0,0,0,.72),0 0 0 1px rgba(255,255,255,.06);
        animation:rpIn .7s cubic-bezier(.16,1,.3,1) both;
        height:calc(100vh - 40px);
        max-height:760px;
    }
    @keyframes rpIn { from{opacity:0;transform:translateY(32px) scale(.97)} to{opacity:1;transform:translateY(0) scale(1)} }

    .rp-left {
        flex:0 0 340px;
        background:linear-gradient(148deg,#160c38 0%,#0b1e3a 55%,#081f15 100%);
        padding:46px 38px;
        display:flex; flex-direction:column; gap:38px;
        position:relative; overflow:hidden;
    }
    .rp-left::before {
        content:''; position:absolute; inset:0;
        background-image:linear-gradient(rgba(255,255,255,.025) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.025) 1px,transparent 1px);
        background-size:30px 30px;
    }
    .rp-left::after {
        content:''; position:absolute; top:-70px; right:-70px;
        width:260px; height:260px; border-radius:50%;
        background:radial-gradient(circle,rgba(94,59,234,.42) 0%,transparent 68%);
    }

    .rp-brand { position:relative; z-index:1; }
    .rp-icon {
        width:48px; height:48px;
        background:linear-gradient(135deg,#5e3bea,#00c896);
        border-radius:13px;
        display:flex; align-items:center; justify-content:center;
        margin-bottom:16px;
        animation:iconP 3s ease-in-out infinite;
    }
    .rp-icon svg { width:22px; height:22px; }
    @keyframes iconP { 0%,100%{box-shadow:0 6px 26px rgba(94,59,234,.44)} 50%{box-shadow:0 6px 42px rgba(94,59,234,.72)} }
    .rp-brand h1 { font-family:'Playfair Display',serif; font-size:24px; font-weight:700; color:#fff; line-height:1.2; margin:0 0 9px; }
    .rp-brand p  { font-size:13px; color:rgba(255,255,255,.43); line-height:1.6; margin:0; }

    .rp-feats { position:relative; z-index:1; display:flex; flex-direction:column; gap:14px; }
    .rp-feat {
        display:flex; align-items:flex-start; gap:11px;
        animation:featIn .6s cubic-bezier(.16,1,.3,1) both;
    }
    .rp-feat:nth-child(1){animation-delay:.3s}
    .rp-feat:nth-child(2){animation-delay:.45s}
    .rp-feat:nth-child(3){animation-delay:.6s}
    @keyframes featIn{from{opacity:0;transform:translateX(-16px)}to{opacity:1;transform:translateX(0)}}
    .rp-fdot {
        width:32px; height:32px; flex-shrink:0;
        border-radius:9px;
        display:flex; align-items:center; justify-content:center;
        font-size:14px;
    }
    .rp-fdot.v{background:rgba(94,59,234,.2);border:1px solid rgba(94,59,234,.33)}
    .rp-fdot.t{background:rgba(0,200,150,.2);border:1px solid rgba(0,200,150,.33)}
    .rp-fdot.r{background:rgba(232,93,117,.2);border:1px solid rgba(232,93,117,.33)}
    .rp-finfo h4{font-size:12.5px;font-weight:500;color:#fff;margin:0 0 2px}
    .rp-finfo p {font-size:11.5px;color:rgba(255,255,255,.36);line-height:1.4;margin:0}

    .rp-stats { position:relative; z-index:1; display:flex; gap:18px; padding-top:22px; border-top:1px solid rgba(255,255,255,.08); }
    .rp-snum {
        font-family:'Playfair Display',serif; font-size:19px; font-weight:700;
        background:linear-gradient(135deg,#5e3bea,#00c896);
        -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text;
    }
    .rp-slbl-stat { font-size:10.5px; color:rgba(255,255,255,.3); margin-top:2px; }

    .rp-right {
        flex:1; background:#111119;
        padding:36px 42px;
        display:flex; flex-direction:column; justify-content:center;
        overflow:hidden;
    }
    .rp-fhead { margin-bottom:18px; }
    .rp-fhead h2 { font-family:'Playfair Display',serif; font-size:23px; font-weight:700; color:#fff; margin:0 0 4px; }
    .rp-fhead p  { font-size:13px; color:rgba(255,255,255,.36); margin:0; }

    .rp-prog { display:flex; gap:5px; margin-bottom:18px; }
    .rp-pseg { height:3px; flex:1; border-radius:99px; background:rgba(255,255,255,.08); transition:background .4s; }
    .rp-pseg.on { background:linear-gradient(90deg,#5e3bea,#00c896); }

    .rp-grid { display:grid; grid-template-columns:1fr 1fr; gap:11px; }
    .rp-grp  { display:flex; flex-direction:column; gap:4px; }
    .rp-grp.full { grid-column:1/-1; }

    .rp-lbl { font-size:11px; font-weight:500; color:rgba(255,255,255,.43); letter-spacing:.06em; text-transform:uppercase; }

    .rp-wrap { position:relative; }
    .rp-ico  { position:absolute; left:12px; top:50%; transform:translateY(-50%); font-size:13px; pointer-events:none; color:rgba(255,255,255,.2); transition:color .3s; }
    .rp-wrap:focus-within .rp-ico { color:#5e3bea; }

    .rp-inp, .rp-sel {
        width:100%; background:rgba(255,255,255,.04);
        border:1px solid rgba(255,255,255,.09); border-radius:10px;
        padding:9px 12px 9px 36px;
        font-size:13px; color:#fff;
        font-family:'DM Sans',sans-serif;
        outline:none; -webkit-appearance:none; appearance:none;
        transition:border-color .3s,background .3s,box-shadow .3s;
        box-sizing:border-box;
    }
    .rp-inp::placeholder { color:rgba(255,255,255,.17); }
    .rp-inp:focus,.rp-sel:focus { border-color:#5e3bea; background:rgba(94,59,234,.06); box-shadow:0 0 0 3px rgba(94,59,234,.13); }
    .rp-inp.ok  { border-color:#00c896 !important; }
    .rp-inp.err { border-color:#e85d75 !important; }

    .rp-eye { position:absolute; right:11px; top:50%; transform:translateY(-50%); background:none; border:none; cursor:pointer; color:rgba(255,255,255,.26); font-size:12px; padding:0; transition:color .25s; }
    .rp-eye:hover { color:rgba(255,255,255,.68); }

    .rp-str  { display:flex; gap:4px; margin-top:5px; height:3px; }
    .rp-seg  { flex:1; border-radius:99px; background:rgba(255,255,255,.08); transition:background .33s; }
    .rp-slbl { font-size:11px; margin-top:3px; color:rgba(255,255,255,.26); transition:color .3s; }
    .rp-mlbl { font-size:11px; margin-top:4px; }

    .rp-roles { display:grid; grid-template-columns:1fr 1fr; gap:8px; }
    .rp-role {
        border:1px solid rgba(255,255,255,.08); border-radius:10px;
        padding:10px 12px; cursor:pointer;
        display:flex; align-items:center; gap:9px;
        background:rgba(255,255,255,.03);
        transition:border-color .3s,background .3s;
    }
    .rp-role:hover { border-color:rgba(94,59,234,.42); background:rgba(94,59,234,.07); }
    .rp-role.chosen { border-color:#5e3bea; background:rgba(94,59,234,.12); }
    .rp-role input { display:none; }
    .rp-remi { font-size:17px; }
    .rp-rinfo h5 { font-size:12.5px; font-weight:500; color:#fff; margin:0 0 1px; }
    .rp-rinfo p  { font-size:11px; color:rgba(255,255,255,.3); margin:0; }

    .rp-ferr { font-size:11px; color:#e85d75; margin-top:3px; display:none; }
    .rp-ferr.show { display:block; }

    /* Laravel server-side errors keep original display */
    .rp-ferr-srv { font-size:11px; color:#e85d75; margin-top:3px; }

    .rp-sub {
        width:100%; margin-top:16px; padding:11px;
        background:linear-gradient(135deg,#5e3bea 0%,#00c896 100%);
        border:none; border-radius:11px;
        font-size:14px; font-weight:600; color:#fff;
        cursor:pointer; font-family:'DM Sans',sans-serif;
        letter-spacing:.02em; position:relative; overflow:hidden;
        transition:transform .2s,box-shadow .2s;
        box-shadow:0 4px 20px rgba(94,59,234,.36);
    }
    .rp-sub:hover  { transform:translateY(-1px); box-shadow:0 8px 28px rgba(94,59,234,.52); }
    .rp-sub:active { transform:translateY(0); }
    .rp-sub span   { position:relative; z-index:1; }

    .rp-foot { text-align:center; margin-top:11px; font-size:13px; color:rgba(255,255,255,.28); }
    .rp-foot a { color:#5e3bea; text-decoration:none; font-weight:500; transition:color .2s; }
    .rp-foot a:hover { color:#00c896; }

    @media(max-width:760px){
        .rp-card  { flex-direction:column; border-radius:0; height:auto; max-height:none; }
        .rp-left  { flex:none; padding:26px 20px; gap:20px; }
        .rp-feats { display:none; }
        .rp-right { padding:26px 20px; overflow-y:auto; }
        .rp-grid  { grid-template-columns:1fr; }
    }
</style>

<div class="rp-shell">
    <div class="rp-orb rp-orb-a"></div>
    <div class="rp-orb rp-orb-b"></div>
    <div class="rp-orb rp-orb-c"></div>

    <div class="rp-card">

        {{-- LEFT --}}
        <div class="rp-left">
            <div class="rp-brand">
                <div class="rp-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polygon points="12 2 22 8.5 22 15.5 12 22 2 15.5 2 8.5 12 2"/>
                        <line x1="12" y1="22" x2="12" y2="15.5"/>
                        <polyline points="22 8.5 12 15.5 2 8.5"/>
                    </svg>
                </div>
                <h1>Join the<br>{{ $site_name ?? 'UniPortal' }}</h1>
                <p>Create your account and get access to events and opportunities curated for you.</p>
            </div>

            <div class="rp-feats">
                <div class="rp-feat"><div class="rp-fdot v">🎓</div><div class="rp-finfo"><h4>Academic Events</h4><p>Seminars & workshops for your field.</p></div></div>
                <div class="rp-feat"><div class="rp-fdot t">🤝</div><div class="rp-finfo"><h4>Propose Events</h4><p>Submit ideas and get admin approval.</p></div></div>
                <div class="rp-feat"><div class="rp-fdot r">🔒</div><div class="rp-finfo"><h4>Secure & Verified</h4><p>All accounts reviewed before access.</p></div></div>
            </div>

            <div class="rp-stats">
                <div><div class="rp-snum">2.4k+</div><div class="rp-slbl-stat">Users</div></div>
                <div><div class="rp-snum">380+</div><div class="rp-slbl-stat">Events</div></div>
                <div><div class="rp-snum">98%</div><div class="rp-slbl-stat">Satisfaction</div></div>
            </div>
        </div>

        {{-- RIGHT --}}
        <div class="rp-right">
            <div class="rp-fhead">
                <h2>Create Account</h2>
                <p>Fill in your details to get started</p>
            </div>

            <div class="rp-prog">
                <div class="rp-pseg" id="ps1"></div>
                <div class="rp-pseg" id="ps2"></div>
                <div class="rp-pseg" id="ps3"></div>
                <div class="rp-pseg" id="ps4"></div>
            </div>

            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="rp-grid">

                    {{-- Name --}}
                    <div class="rp-grp">
                        <label class="rp-lbl" for="name">Full Name</label>
                        <div class="rp-wrap">
                            <span class="rp-ico">👤</span>
                            <input id="name" class="rp-inp" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="John Doe" />
                        </div>
                        <div class="rp-ferr" id="err-name"></div>
                        @error('name')<div class="rp-ferr-srv">{{ $message }}</div>@enderror
                    </div>

                    {{-- Unique ID --}}
                    <div class="rp-grp">
                        <label class="rp-lbl" for="unique_id">Unique ID</label>
                        <div class="rp-wrap">
                            <span class="rp-ico">🪪</span>
                            <input id="unique_id" class="rp-inp" type="text" name="unique_id" value="{{ old('unique_id') }}" required placeholder="e.g. 12345" readonly style="cursor:default;opacity:.7;" />
                        </div>
                        <div class="rp-ferr" id="err-uid"></div>
                        @error('unique_id')<div class="rp-ferr-srv">{{ $message }}</div>@enderror
                    </div>

                    {{-- Email --}}
                    <div class="rp-grp full">
                        <label class="rp-lbl" for="email">Email Address</label>
                        <div class="rp-wrap">
                            <span class="rp-ico">✉️</span>
                            <input id="email" class="rp-inp" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" placeholder="you@university.edu" />
                        </div>
                        <div class="rp-ferr" id="err-email"></div>
                        @error('email')<div class="rp-ferr-srv">{{ $message }}</div>@enderror
                    </div>

                    {{-- Role --}}
                    <div class="rp-grp full">
                        <label class="rp-lbl">Role</label>
                        <div class="rp-roles">
                            <label class="rp-role {{ old('role','end-user')=='end-user'?'chosen':'' }}">
                                <input type="radio" name="role" value="end-user" {{ old('role','end-user')=='end-user'?'checked':'' }} required />
                                <span class="rp-remi">👥</span>
                                <div class="rp-rinfo"><h5>End User</h5><p>Browse & attend events</p></div>
                            </label>
                            <label class="rp-role {{ old('role')=='event_organizer'?'chosen':'' }}">
                                <input type="radio" name="role" value="event_organizer" {{ old('role')=='event_organizer'?'checked':'' }} required />
                                <span class="rp-remi">✍️</span>
                                <div class="rp-rinfo"><h5>Event Organizer</h5><p>Submit & manage events</p></div>
                            </label>
                        </div>
                        <div class="rp-ferr" id="err-role"></div>
                        @error('role')<div class="rp-ferr-srv">{{ $message }}</div>@enderror
                    </div>

                    {{-- Password --}}
                    <div class="rp-grp">
                        <label class="rp-lbl" for="password">Password</label>
                        <div class="rp-wrap">
                            <span class="rp-ico">🔑</span>
                            <input id="password" class="rp-inp" type="password" name="password" required autocomplete="new-password" placeholder="Min 8 characters" />
                            <button type="button" class="rp-eye" onclick="rpEye('password',this)">👁️</button>
                        </div>
                        <div class="rp-str"><div class="rp-seg" id="sg1"></div><div class="rp-seg" id="sg2"></div><div class="rp-seg" id="sg3"></div><div class="rp-seg" id="sg4"></div></div>
                        <div class="rp-slbl" id="slbl">Enter a password</div>
                        <div class="rp-ferr" id="err-pwd"></div>
                        @error('password')<div class="rp-ferr-srv">{{ $message }}</div>@enderror
                    </div>

                    {{-- Confirm Password --}}
                    <div class="rp-grp">
                        <label class="rp-lbl" for="password_confirmation">Confirm Password</label>
                        <div class="rp-wrap">
                            <span class="rp-ico">🔒</span>
                            <input id="password_confirmation" class="rp-inp" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Repeat password" />
                            <button type="button" class="rp-eye" onclick="rpEye('password_confirmation',this)">👁️</button>
                        </div>
                        <div class="rp-mlbl" id="mlbl"></div>
                        <div class="rp-ferr" id="err-cpwd"></div>
                        @error('password_confirmation')<div class="rp-ferr-srv">{{ $message }}</div>@enderror
                    </div>

                </div>

                <button type="submit" class="rp-sub"><span>Create My Account &rarr;</span></button>

                <div class="rp-foot">
                    Already have an account? <a href="{{ route('login') }}">Sign in here</a>
                </div>
            </form>
        </div>

    </div>
</div>

<script>
(function(){
    var pw=document.getElementById('password'),cf=document.getElementById('password_confirmation');
    var segs=['sg1','sg2','sg3','sg4'].map(function(i){return document.getElementById(i);});
    var slbl=document.getElementById('slbl'),mlbl=document.getElementById('mlbl');
    var cols=['#e85d75','#f0a500','#5e3bea','#00c896'];
    var ltxt=['Too weak','Getting there','Strong','Excellent!'];

    function sc(p){var s=0;if(p.length>=8)s++;if(/[A-Z]/.test(p))s++;if(/[0-9]/.test(p))s++;if(/[^A-Za-z0-9]/.test(p))s++;return s;}

    /* ── helpers ── */
    function showErr(id, msg){ var el=document.getElementById(id); if(el){el.textContent=msg;el.classList.add('show');} }
    function hideErr(id){ var el=document.getElementById(id); if(el){el.textContent='';el.classList.remove('show');} }
    function markOk(el){ el.classList.add('ok'); el.classList.remove('err'); }
    function markErr(el){ el.classList.add('err'); el.classList.remove('ok'); }
    function clearMark(el){ el.classList.remove('ok','err'); }

    /* ── field validators ── */
    function valName(){
        var el=document.getElementById('name'), v=el.value.trim();
        if(!v){ markErr(el); showErr('err-name','Full name is required.'); return false; }
        if(v.length<2){ markErr(el); showErr('err-name','Name must be at least 2 characters.'); return false; }
        markOk(el); hideErr('err-name'); return true;
    }
    function valUID(){
        var el=document.getElementById('unique_id'), v=el.value.trim();
        if(!v){ markErr(el); showErr('err-uid','Unique ID is required.'); return false; }
        markOk(el); hideErr('err-uid'); return true;
    }
    function valEmail(){
        var el=document.getElementById('email'), v=el.value.trim();
        if(!v){ markErr(el); showErr('err-email','Email is required.'); return false; }
        if(!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v)){ markErr(el); showErr('err-email','Enter a valid email address.'); return false; }
        markOk(el); hideErr('err-email'); return true;
    }
    function valRole(){
        var checked=document.querySelector('input[name="role"]:checked');
        if(!checked){ showErr('err-role','Please select a role.'); return false; }
        hideErr('err-role'); return true;
    }
    function valPwd(){
        var v=pw.value;
        if(!v){ markErr(pw); showErr('err-pwd','Password is required.'); return false; }
        if(v.length<8){ markErr(pw); showErr('err-pwd','Password must be at least 8 characters.'); return false; }
        hideErr('err-pwd'); return true;
    }
    function valCPwd(){
        var v=cf.value;
        if(!v){ markErr(cf); showErr('err-cpwd','Please confirm your password.'); return false; }
        if(pw.value!==v){ markErr(cf); showErr('err-cpwd','Passwords do not match.'); return false; }
        hideErr('err-cpwd'); return true;
    }

    /* ── password strength ── */
    pw.addEventListener('input',function(){
        var v=pw.value,s=sc(v);
        segs.forEach(function(seg,i){seg.style.background=i<s?cols[s-1]:'rgba(255,255,255,.08)';});
        slbl.textContent=v.length?(ltxt[s-1]||'Too weak'):'Enter a password';
        slbl.style.color=v.length?cols[s-1]:'rgba(255,255,255,.26)';
        if(pw.classList.contains('err')) valPwd();
        chk(); prog();
    });
    cf.addEventListener('input',function(){ chk(); if(cf.classList.contains('err')) valCPwd(); prog(); });

    /* ── confirm match indicator ── */
    function chk(){
        var p=pw.value,c=cf.value;
        if(!c){mlbl.textContent='';return;}
        if(p===c){mlbl.textContent='✓ Passwords match';mlbl.style.color='#00c896';cf.classList.add('ok');cf.classList.remove('err');}
        else{mlbl.textContent='✗ Does not match';mlbl.style.color='#e85d75';cf.classList.add('err');cf.classList.remove('ok');}
    }

    /* ── eye toggle ── */
    window.rpEye=function(id,btn){
        var i=document.getElementById(id);
        i.type=i.type==='password'?'text':'password';
        btn.textContent=i.type==='password'?'👁️':'🙈';
    };

    /* ── role card click ── */
    document.querySelectorAll('.rp-role').forEach(function(card){
        card.addEventListener('click',function(){
            document.querySelectorAll('.rp-role').forEach(function(c){c.classList.remove('chosen');});
            card.classList.add('chosen');
            card.querySelector('input').checked=true;
            hideErr('err-role');
            prog();
        });
    });

    /* ── blur validation ── */
    document.getElementById('name').addEventListener('blur', valName);
    document.getElementById('unique_id').addEventListener('blur', valUID);
    document.getElementById('email').addEventListener('blur', valEmail);
    pw.addEventListener('blur', valPwd);
    cf.addEventListener('blur', valCPwd);

    /* ── live re-validate on input if already errored ── */
    document.getElementById('name').addEventListener('input', function(){ if(this.classList.contains('err')) valName(); prog(); });
    document.getElementById('unique_id').addEventListener('input', function(){ if(this.classList.contains('err')) valUID(); prog(); });
    document.getElementById('email').addEventListener('input', function(){ if(this.classList.contains('err')) valEmail(); prog(); });

    /* ── progress bar ── */
    function prog(){
        var f=[
            document.getElementById('name').value.trim(),
            document.getElementById('email').value.trim(),
            document.querySelector('input[name="role"]:checked'),
            pw.value.length>=8&&pw.value===cf.value
        ].filter(Boolean).length;
        ['ps1','ps2','ps3','ps4'].forEach(function(id,i){document.getElementById(id).classList.toggle('on',i<f);});
    }

    /* ── block submit if invalid ── */
    document.querySelector('form').addEventListener('submit', function(e){
        var ok = valName() & valUID() & valEmail() & valRole() & valPwd() & valCPwd();
        if(!ok) e.preventDefault();
    });

    prog();

    // Auto-generate 5-digit unique ID on page load
    var uidField = document.getElementById('unique_id');
    if (!uidField.value) {
        uidField.value = Math.floor(10000 + Math.random() * 90000);
        uidField.classList.add('ok');
    }
})();
</script>

</x-guest-layout>