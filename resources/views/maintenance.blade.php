{{-- ============================================================
     Maintenance Mode Page
     resources/views/maintenance.blade.php
     ============================================================ --}}

<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>{{ $site_name ?? 'UniPortal' }} — Maintenance Mode</title>

  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@600;700;800&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>

  <style>
    *{margin:0;padding:0;box-sizing:border-box;}
    body{
      font-family:'DM Sans',sans-serif;
      background:#0f172a;
      color:#f4f7ff;
      height:100vh;
      display:flex;
      align-items:center;
      justify-content:center;
      text-align:center;
    }
    .maintenance-container{
      max-width:500px;
      padding:40px;
      background:rgba(255,255,255,0.04);
      border:1px solid rgba(255,255,255,0.08);
      border-radius:24px;
      backdrop-filter:blur(12px);
    }
    .maintenance-icon{
      font-size:80px;
      margin-bottom:20px;
    }
    .maintenance-title{
      font-family:'Syne',sans-serif;
      font-size:32px;
      font-weight:700;
      margin-bottom:16px;
    }
    .maintenance-message{
      font-size:18px;
      color:#a3afd1;
      line-height:1.6;
      margin-bottom:30px;
    }
    .back-btn{
      display:inline-block;
      background:linear-gradient(135deg,#6c63ff,#4ea8ff);
      color:#fff;
      padding:12px 24px;
      border-radius:12px;
      text-decoration:none;
      font-weight:600;
      transition:transform 0.2s;
    }
    .back-btn:hover{
      transform:translateY(-2px);
    }
  </style>
</head>
<body>
  <div class="maintenance-container">
    <div class="maintenance-icon">🔧</div>
    <h1 class="maintenance-title">Site is Under Maintenance</h1>
    <p class="maintenance-message">The admin has enabled maintenance mode. Please try again later.</p>
    <form method="POST" action="{{ route('logout') }}" style="display:inline;">
      @csrf
      <button type="submit" class="back-btn">Back to Login</button>
    </form>
  </div>
</body>
</html>