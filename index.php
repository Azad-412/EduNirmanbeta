<?php
declare(strict_types=1);
require_once __DIR__ . "/auth.php";
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>EduNirmanbeta</title>
  <style>
    :root{
      --bg:#0b1220;
      --card:#0f1a33;
      --text:#eaf0ff;
      --muted:#a9b5d6;
      --accent:#4f8cff;
      --accent2:#7c4dff;
      --border:rgba(255,255,255,.10);
      --shadow: 0 18px 60px rgba(0,0,0,.45);
      --radius:18px;
      --font: ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, Arial, "Noto Sans", "Liberation Sans", sans-serif;
    }
    *{box-sizing:border-box}
    body{
      margin:0;
      min-height:100vh;
      font-family:var(--font);
      color:var(--text);
      background:
        radial-gradient(900px 600px at 20% 15%, rgba(79,140,255,.35), transparent 55%),
        radial-gradient(700px 500px at 85% 25%, rgba(124,77,255,.28), transparent 60%),
        radial-gradient(900px 700px at 40% 95%, rgba(0,220,255,.15), transparent 60%),
        linear-gradient(180deg, #070c17 0%, var(--bg) 100%);
      display:grid;
      place-items:center;
      padding:28px 16px;
    }
    .wrap{width:min(980px, 100%);}
    .card{
      background: linear-gradient(180deg, rgba(255,255,255,.06), rgba(255,255,255,.03));
      border:1px solid var(--border);
      border-radius:var(--radius);
      box-shadow:var(--shadow);
      overflow:hidden;
    }
    .hero{
      padding:44px 28px;
      display:grid;
      gap:18px;
      position:relative;
    }
    .badge{
      width:fit-content;
      padding:8px 12px;
      border-radius:999px;
      border:1px solid var(--border);
      color:var(--muted);
      background: rgba(255,255,255,.04);
      font-size:13px;
    }
    h1{
      margin:0;
      letter-spacing:-0.02em;
      line-height:1.04;
      font-size: clamp(34px, 5vw, 58px);
      background: linear-gradient(90deg, #eaf0ff 0%, #b9ccff 35%, #d2c3ff 70%, #ffffff 100%);
      -webkit-background-clip:text;
      background-clip:text;
      color:transparent;
    }
    p{margin:0;color:var(--muted);font-size:16px;line-height:1.6;max-width:68ch}
    .actions{
      display:flex;
      gap:12px;
      flex-wrap:wrap;
      align-items:center;
      margin-top:8px;
    }
    .btn{
      appearance:none;
      border:1px solid var(--border);
      background: rgba(255,255,255,.06);
      color:var(--text);
      padding:12px 16px;
      border-radius:14px;
      font-weight:700;
      cursor:pointer;
      transition: transform .15s ease, background .15s ease, border-color .15s ease;
      text-decoration:none;
      display:inline-flex;
      align-items:center;
      gap:10px;
    }
    .btn:hover{transform: translateY(-1px); background: rgba(255,255,255,.10); border-color: rgba(255,255,255,.18);}
    .btn.primary{
      border-color: rgba(79,140,255,.55);
      background: linear-gradient(135deg, rgba(79,140,255,.35), rgba(124,77,255,.25));
    }
    .grid{
      display:grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap:14px;
      padding:18px 18px 24px;
      border-top:1px solid var(--border);
      background: rgba(0,0,0,.12);
    }
    .mini{
      border:1px solid var(--border);
      border-radius:16px;
      padding:14px;
      background: rgba(255,255,255,.04);
    }
    .mini strong{display:block;font-size:14px;margin-bottom:6px}
    .mini span{display:block;color:var(--muted);font-size:13px;line-height:1.45}
    @media (max-width:860px){ .grid{grid-template-columns:1fr;}}
  </style>
</head>
<body>
  <div class="wrap">
    <div class="card">
      <div class="hero">
        <div class="badge">Modern Education Platform</div>
        <h1>EduNirmanbeta</h1>
        <p>Prepare smarter for IELTS and other competitive exams with structured learning paths, progress tracking, and a clean, distraction-free dashboard.</p>
        <div class="actions">
          <a class="btn primary" href="home.php">Enter Website</a>
          <?php if (is_logged_in()): ?>
            <a class="btn" href="dashboard.php">Go to Dashboard</a>
          <?php else: ?>
            <a class="btn" href="signup.php">Create Account</a>
            <a class="btn" href="login.php">Login</a>
          <?php endif; ?>
        </div>
      </div>
      <div class="grid" aria-label="Highlights">
        <div class="mini">
          <strong>Interactive & responsive</strong>
          <span>Works smoothly on mobile, tablet, and desktop.</span>
        </div>
        <div class="mini">
          <strong>Progress unlocking</strong>
          <span>Complete Videos → PDFs → Demo Exam → Final Exam.</span>
        </div>
        <div class="mini">
          <strong>Student-only dashboard</strong>
          <span>Secure login, sessions, and progress saved in MySQL.</span>
        </div>
      </div>
    </div>
  </div>
</body>
</html>

