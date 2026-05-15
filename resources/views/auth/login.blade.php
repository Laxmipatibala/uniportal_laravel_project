<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login | {{ $site_name ?? 'UniPortal' }}</title>

{{-- @vite(['resources/css/app.css','resources/js/app.js']) --}}

<style>
*{margin:0;padding:0;box-sizing:border-box;}
html,body{width:100%;height:100%;background:#050816;font-family:"Times New Roman",Times,serif;}
h1,h2,h3,h4,p,label,input,button,a{font-family:"Times New Roman",Times,serif;}

body{
  display:flex;align-items:center;justify-content:center;padding:40px;
  background:radial-gradient(circle at top left,#312e81 0%,transparent 35%),
    radial-gradient(circle at bottom right,#0f766e 0%,transparent 35%),#050816;
  position:relative;
}

.home-link{
  position:absolute;
  top:18px;
  right:20px;
  display:inline-flex;
  align-items:center;
  justify-content:center;
  width:48px;
  height:48px;
  border-radius:14px;
  background:rgba(255,255,255,0.08);
  color:#fff;
  text-decoration:none;
  font-size:20px;
  transition:background .2s, transform .2s;
}
.home-link:hover{
  background:rgba(255,255,255,0.16);
  transform:translateY(-1px);
}

.auth-container{
  width:100%;max-width:1150px;height:calc(100vh - 80px);
  display:grid;grid-template-columns:380px 1fr;
  border-radius:24px;overflow:hidden;background:#070b1d;
  border:1px solid rgba(255,255,255,0.06);box-shadow:0 25px 80px rgba(0,0,0,0.45);
  transition:all 0.4s cubic-bezier(0.23, 1, 0.320, 1);
  transform:scale(1);
  cursor:pointer;
}

.auth-container:hover{
  border-color:#6366f1;
  background:linear-gradient(135deg, rgba(99,102,241,0.05), rgba(6,182,212,0.03));
  box-shadow:0 35px 100px rgba(99,102,241,0.25), 0 0 30px rgba(6,182,212,0.15);
  transform:scale(1.01) translateY(-10px);
}

/* LEFT */
.left-panel{
  padding:50px;
  background:linear-gradient(180deg,rgba(99,102,241,0.12),rgba(14,165,233,0.06));
  position:relative;
}
.left-panel::before{
  content:"";position:absolute;inset:0;
  background-image:linear-gradient(rgba(255,255,255,0.03) 1px,transparent 1px),
    linear-gradient(90deg,rgba(255,255,255,0.03) 1px,transparent 1px);
  background-size:45px 45px;
}
.left-content{position:relative;z-index:2;}
.logo{width:55px;height:55px;border-radius:16px;display:flex;align-items:center;justify-content:center;font-size:22px;background:linear-gradient(135deg,#6366f1,#06b6d4);color:white;}
.left-title{margin-top:25px;font-size:38px;font-weight:600;color:white;letter-spacing:-0.5px;}
.left-desc{margin-top:15px;font-size:15px;line-height:1.7;color:#9ca3af;}
.feature-list{margin-top:32px;display:flex;flex-direction:column;gap:18px;}
.feature{display:flex;gap:14px;align-items:flex-start;}
.feature-icon{width:42px;height:42px;border-radius:12px;background:rgba(99,102,241,0.15);display:flex;align-items:center;justify-content:center;font-size:16px;}
.feature-text h4{color:white;font-size:15px;font-weight:600;}
.feature-text p{color:#94a3b8;font-size:13px;margin-top:3px;line-height:1.5;}

/* RIGHT */
.right-panel{
  display:flex;
  align-items:center;
  justify-content:center;
  padding:24px 50px;
}
.form-box{
  width:100%;max-width:460px;padding:28px 36px;border-radius:16px;
  border:1px solid rgba(99,102,241,0.2);
  background:linear-gradient(135deg, rgba(99,102,241,0.03), rgba(6,182,212,0.02));
  box-shadow:0 8px 20px rgba(0,0,0,0.2);
}

.form-header h2{font-size:30px;color:white;font-weight:600;}
.form-header p{margin-top:6px;color:#9ca3af;}

/* ALERTS */
.alert{padding:14px 18px;border-radius:12px;font-size:14px;margin-bottom:18px;}
.alert-error{background:rgba(242,95,126,.15);color:#f25f7e;border:1px solid rgba(242,95,126,.3);transition:opacity 0.5s ease-out;}
.alert-success{background:rgba(0,201,167,.15);color:#00c9a7;border:1px solid rgba(0,201,167,.3);}

.form{margin-top:18px;display:grid;gap:12px;}

.field label{
  display:block;margin-bottom:6px;color:#9ca3af;font-size:12px;text-transform:uppercase;
  letter-spacing:1px;
}

.input{
  width:100%;height:48px;padding:0 16px;border-radius:14px;
  background:rgba(255,255,255,0.03);border:1px solid rgba(255,255,255,0.08);
  color:white;font-size:15px;outline:none;transition:0.3s;
}
.input:focus{border-color:#6366f1;box-shadow:0 0 0 3px rgba(99,102,241,0.15);}
.input.invalid{border-color:#f25f7e;box-shadow:0 0 0 3px rgba(242,95,126,0.15);}
.input.valid{border-color:#00c9a7;box-shadow:0 0 0 3px rgba(0,201,167,0.1);}
.field-error{display:none;margin-top:6px;font-size:12px;color:#f25f7e;}
.field-error.show{display:block;}
.pwd-wrapper{position:relative;}
.pwd-wrapper .input{padding-right:46px;}
.pwd-toggle{position:absolute;right:14px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:#9ca3af;font-size:18px;line-height:1;padding:0;margin:0;width:auto;height:auto;}
.pwd-toggle:hover{color:#fff;}
.options{margin-top:6px;display:flex;justify-content:space-between;color:#9ca3af;font-size:14px;}
.options a{color:#818cf8;text-decoration:none;}
.btn{
  width:100%;height:50px;margin-top:14px;border:none;border-radius:14px;
  background:linear-gradient(90deg,#6366f1,#06b6d4);color:white;
  font-size:16px;font-weight:600;cursor:pointer;transition:0.3s;
}
.btn:hover{transform:translateY(-3px);box-shadow:0 15px 35px rgba(99,102,241,0.3);}
.btn:disabled{opacity:.6;cursor:not-allowed;transform:none;}
.footer{margin-top:14px;text-align:center;color:#9ca3af;}
.footer a{color:#818cf8;text-decoration:none;font-weight:600;}

/* Role Selection Styles */
.role-selection{margin-bottom:12px;}
.role-selection label{display:block;margin-bottom:10px;color:#e5e7eb;font-size:14px;font-weight:500;}
.role-icons{display:flex;gap:12px;}
.role-icon{
  flex:1;padding:12px 10px;border-radius:12px;border:2px solid rgba(255,255,255,0.1);
  background:rgba(255,255,255,0.02);cursor:pointer;transition:all 0.3s ease;
  text-align:center;transform:scale(1);
}

/* Hover State - Light Blue */
.role-icon:hover{
  border-color:#6366f1;
  background:linear-gradient(135deg, rgba(99,102,241,0.12), rgba(6,182,212,0.08));
  transform:scale(1.05);
  box-shadow:0 8px 20px rgba(99,102,241,0.15);
}

.role-icon:hover .role-emoji{
  transform:scale(1.15) rotate(5deg);
}

.role-icon:hover .role-icon-inner span:not(.role-emoji){
  color:#6366f1;
  font-weight:600;
}

.role-icon:active{transform:scale(0.98);}

/* Active/Selected State - Vibrant Blue/Cyan */
.role-icon.active{
  border-color:#0ea5e9;
  background:linear-gradient(135deg, rgba(14,165,233,0.25), rgba(6,182,212,0.20));
  box-shadow:0 0 20px rgba(14,165,233,0.4), 0 8px 30px rgba(6,182,212,0.2);
  transform:scale(1.08);
}

.role-icon.active .role-emoji{
  transform:scale(1.25) rotate(-5deg);
  animation:bounce 0.6s ease;
}

.role-icon.active .role-icon-inner span:not(.role-emoji){
  color:#0ea5e9;
  font-weight:700;
}

/* Active icon when hovered - enhance further */
.role-icon.active:hover{
  border-color:#06b6d4;
  background:linear-gradient(135deg, rgba(6,182,212,0.30), rgba(14,165,233,0.25));
  box-shadow:0 0 25px rgba(6,182,212,0.5), 0 12px 35px rgba(14,165,233,0.3);
  transform:scale(1.12);
}

.role-icon.active:hover .role-emoji{
  transform:scale(1.35) rotate(-5deg);
}

@keyframes bounce{
  0%, 100% { transform:scale(1.25) rotate(-5deg); }
  50% { transform:scale(1.35) rotate(-5deg); }
}

@media(max-width:1000px){
  body{padding:20px;}
  .auth-container{grid-template-columns:1fr;height:calc(100vh - 40px);}
  .left-panel{display:none;}
  .right-panel{padding:20px;}
  .role-icons{flex-direction:column;gap:10px;}
  .role-icon{max-width:none;}
}
</style>
</head>

<body>

<a href="{{ url('/') }}" class="home-link" title="Go to homepage">🏠</a>

<div class="auth-container">

  <!-- LEFT -->
  <div class="left-panel">
    <div class="left-content">
      <div class="logo">🚀</div>
      <h1 class="left-title">{{ $site_name ?? 'UniPortal' }}</h1>
      <p class="left-desc">University event management platform with approval-based organizer system.</p>
      <div class="feature-list">
        <div class="feature"><div class="feature-icon">📅</div><div class="feature-text"><h4>Event Management</h4><p>Create and manage university events easily</p></div></div>
        <div class="feature"><div class="feature-icon">👥</div><div class="feature-text"><h4>Organizer Approval</h4><p>Only approved users can publish events</p></div></div>
        <div class="feature"><div class="feature-icon">🔔</div><div class="feature-text"><h4>Live Notifications</h4><p>Instant updates for all new events</p></div></div>
        <div class="feature"><div class="feature-icon">📊</div><div class="feature-text"><h4>Analytics Dashboard</h4><p>Track engagement and event performance</p></div></div>
        <div class="feature"><div class="feature-icon">🛡️</div><div class="feature-text"><h4>Secure System</h4><p>Role-based authentication and access control</p></div></div>
      </div>
    </div>
  </div>

  <!-- RIGHT -->
  <div class="right-panel">
    <div class="form-box">

      <div class="form-header">
        <h2>Welcome Back</h2>
        <p>Login to continue</p>
      </div>

      {{-- ✅ Fix: show flash messages for logout, warnings, and errors --}}
      @if (session('status') === 'logged-out')
        <div class="alert alert-success">✅ You have been successfully logged out.</div>
      @endif
      @if (session('success'))
        <div class="alert alert-success">✅ {{ session('success') }}</div>
      @endif
      @if (session('warning'))
        <div class="alert alert-error">⚠️ {{ session('warning') }}</div>
      @endif
      @if (session('error'))
        <div class="alert alert-error">❌ {{ session('error') }}</div>
      @endif

      {{-- Laravel validation errors --}}
      @if ($errors->any())
        <div class="alert alert-error">{{ $errors->first() }}</div>
      @endif

      {{--
        ✅ Standard Laravel login form — POST to the named login route with @csrf.
        The controller (AuthenticatedSessionController) handles auth and redirects.
      --}}
      <form method="POST" action="{{ route('login') }}" class="form">
        @csrf

        {{-- Role Selection --}}
        <div class="role-selection">
          <label>Login as:</label>
          <div class="role-icons">
            <div class="role-icon active" data-role="user" onclick="selectRole('user')">
              <div class="role-icon-inner">
                <span class="role-emoji">👤</span>
                <span>User</span>
              </div>
            </div>
            <div class="role-icon" data-role="event_organizer" onclick="selectRole('event_organizer')">
              <div class="role-icon-inner">
                <span class="role-emoji">🎭</span>
                <span>Event Organizer</span>
              </div>
            </div>
            <div class="role-icon" data-role="admin" onclick="selectRole('admin')">
              <div class="role-icon-inner">
                <span class="role-emoji">🛡️</span>
                <span>Admin</span>
              </div>
            </div>
          </div>
        </div>
        <input type="hidden" name="login_role" id="loginRole" value="user" />

        <div class="field">
          <label for="email">Email</label>
          <input type="email" id="email" name="email" class="input" value="{{ old('email') }}" placeholder="admin@uni.edu" autocomplete="email"/>
          <span class="field-error" id="email-error"></span>
        </div>

        <div class="field">
          <label for="password">Password</label>
          <div class="pwd-wrapper">
            <input type="password" id="password" name="password" class="input" placeholder="••••••••" autocomplete="current-password"/>
            <button type="button" class="pwd-toggle" id="pwd-toggle" aria-label="Toggle password visibility">&#128065;</button>
          </div>
          <span class="field-error" id="password-error"></span>
        </div>

        <div class="options">
          <label>
            <input type="checkbox" name="remember"/>
            Remember me
          </label>
          @if (Route::has('password.request'))
            <a href="{{ route('password.request') }}">Forgot?</a>
          @endif
        </div>

        <button class="btn" type="submit">Login</button>

      </form>

      <div class="footer">
        Don't have an account?
        @if (Route::has('register'))
          <a href="{{ route('register') }}">Register</a>
        @endif
      </div>

    </div>
  </div>

</div>

<script>
function selectRole(role) {
  document.querySelectorAll('.role-icon').forEach(icon => {
    icon.classList.remove('active');
  });
  document.querySelector(`[data-role="${role}"]`).classList.add('active');
  document.getElementById('loginRole').value = role;
}

function showError(input, errorEl, msg) {
  input.classList.remove('valid');
  input.classList.add('invalid');
  errorEl.textContent = msg;
  errorEl.classList.add('show');
}

function showValid(input, errorEl) {
  input.classList.remove('invalid');
  input.classList.add('valid');
  errorEl.classList.remove('show');
}

function validateEmail() {
  const input = document.getElementById('email');
  const errorEl = document.getElementById('email-error');
  const val = input.value.trim();
  if (!val) {
    showError(input, errorEl, 'Email is required.');
    return false;
  }
  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  if (!emailRegex.test(val)) {
    showError(input, errorEl, 'Enter a valid email address.');
    return false;
  }
  showValid(input, errorEl);
  return true;
}

function validatePassword() {
  const input = document.getElementById('password');
  const errorEl = document.getElementById('password-error');
  const val = input.value;
  if (!val) {
    showError(input, errorEl, 'Password is required.');
    return false;
  }
  if (val.length < 6) {
    showError(input, errorEl, 'Password must be at least 6 characters.');
    return false;
  }
  showValid(input, errorEl);
  return true;
}

document.addEventListener('DOMContentLoaded', function() {
  selectRole('user');

  const emailInput = document.getElementById('email');
  const passwordInput = document.getElementById('password');
  const pwdToggle = document.getElementById('pwd-toggle');

  // Real-time validation on blur
  emailInput.addEventListener('blur', validateEmail);
  emailInput.addEventListener('input', function() {
    if (this.classList.contains('invalid')) validateEmail();
  });

  passwordInput.addEventListener('blur', validatePassword);
  passwordInput.addEventListener('input', function() {
    if (this.classList.contains('invalid')) validatePassword();
  });

  // Password show/hide toggle
  pwdToggle.addEventListener('click', function() {
    const isText = passwordInput.type === 'text';
    passwordInput.type = isText ? 'password' : 'text';
    this.textContent = isText ? '\u{1F441}' : '\u{1F648}';
  });

  // Block form submit if invalid
  document.querySelector('.form').addEventListener('submit', function(e) {
    const emailOk = validateEmail();
    const pwdOk = validatePassword();
    if (!emailOk || !pwdOk) {
      e.preventDefault();
    }
  });

  // Auto-hide server-side error alerts after 3s
  const errorAlerts = document.querySelectorAll('.alert-error');
  errorAlerts.forEach(alert => {
    setTimeout(() => {
      alert.style.transition = 'opacity 0.5s ease-out';
      alert.style.opacity = '0';
      setTimeout(() => { alert.style.display = 'none'; }, 500);
    }, 3000);
  });
});
</script>

</body>
</html>