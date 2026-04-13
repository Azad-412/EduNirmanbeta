<?php
declare(strict_types=1);
require_once __DIR__ . "/auth.php";
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Home | EduNirmanbeta</title>
  <style>
    :root{
      --bg:#0b1220;
      --card:#0f1a33;
      --text:#eaf0ff;
      --muted:#a9b5d6;
      --accent:#4f8cff;
      --accent2:#7c4dff;
      --border:rgba(255,255,255,.10);
      --shadow: 0 18px 60px rgba(0,0,0,.35);
      --radius:16px;
      --font: ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, Arial, "Noto Sans", "Liberation Sans", sans-serif;
      --max: 1100px;
    }
    *{box-sizing:border-box}
    body{
      margin:0;
      font-family:var(--font);
      color:var(--text);
      background:
        radial-gradient(900px 600px at 20% 15%, rgba(79,140,255,.28), transparent 55%),
        radial-gradient(700px 500px at 85% 20%, rgba(124,77,255,.22), transparent 60%),
        linear-gradient(180deg, #070c17 0%, var(--bg) 100%);
      min-height:100vh;
    }
    .container{width:min(var(--max), 100%); margin:0 auto; padding:18px 16px 42px;}
    .nav{
      display:flex;
      align-items:center;
      justify-content:space-between;
      gap:14px;
      padding:14px 14px;
      border:1px solid var(--border);
      border-radius:18px;
      background: rgba(255,255,255,.05);
      box-shadow: var(--shadow);
      position:sticky;
      top:12px;
      backdrop-filter: blur(10px);
      z-index:10;
    }
    .brand{
      display:flex; align-items:center; gap:10px;
      text-decoration:none; color:var(--text);
      font-weight:900; letter-spacing:-0.02em;
    }
    .dot{width:10px;height:10px;border-radius:50%; background: linear-gradient(135deg, var(--accent), var(--accent2)); box-shadow: 0 0 0 4px rgba(79,140,255,.15);}
    .links{display:flex; gap:10px; flex-wrap:wrap; justify-content:flex-end;}
    .links a{
      color:var(--muted);
      text-decoration:none;
      font-weight:700;
      font-size:14px;
      padding:10px 12px;
      border-radius:12px;
      border:1px solid transparent;
      transition: background .15s ease, color .15s ease, border-color .15s ease;
    }
    .links a:hover{background: rgba(255,255,255,.06); color:var(--text); border-color: rgba(255,255,255,.12);}
    .links a.primary{color:var(--text); border-color: rgba(79,140,255,.45); background: rgba(79,140,255,.12);}
    .hero{
      margin-top:20px;
      border:1px solid var(--border);
      border-radius:24px;
      background: linear-gradient(135deg, rgba(79,140,255,.18), rgba(124,77,255,.12));
      box-shadow: var(--shadow);
      overflow:hidden;
    }
    .hero-inner{
      padding:28px 18px;
      display:grid;
      grid-template-columns: 1.4fr .9fr;
      gap:18px;
      align-items:center;
    }
    h1{
      margin:0 0 10px;
      letter-spacing:-0.03em;
      font-size: clamp(30px, 4.4vw, 52px);
      line-height:1.05;
    }
    .sub{margin:0; color: rgba(234,240,255,.78); line-height:1.65; max-width:70ch;}
    .cta{display:flex; gap:10px; flex-wrap:wrap; margin-top:14px;}
    .btn{
      display:inline-flex; align-items:center; justify-content:center;
      gap:10px;
      padding:12px 14px;
      border-radius:14px;
      border:1px solid var(--border);
      background: rgba(255,255,255,.06);
      color:var(--text);
      text-decoration:none;
      font-weight:800;
      transition: transform .15s ease, background .15s ease, border-color .15s ease;
    }
    .btn:hover{transform: translateY(-1px); background: rgba(255,255,255,.10); border-color: rgba(255,255,255,.18);}
    .btn.primary{border-color: rgba(79,140,255,.55); background: rgba(79,140,255,.18);}
    .panel{
      border:1px solid var(--border);
      border-radius:18px;
      background: rgba(0,0,0,.18);
      padding:14px;
    }
    .stat{display:flex; justify-content:space-between; gap:12px; padding:10px 10px; border-radius:14px; background: rgba(255,255,255,.04); border:1px solid rgba(255,255,255,.08);}
    .stat + .stat{margin-top:10px}
    .stat b{font-size:14px}
    .stat span{color:var(--muted); font-size:13px}
    .section{margin-top:18px}
    .grid{
      display:grid;
      grid-template-columns: repeat(4, minmax(0, 1fr));
      gap:14px;
      margin-top:14px;
    }
    .course{
      border:1px solid var(--border);
      border-radius:18px;
      background: rgba(255,255,255,.04);
      padding:14px;
      box-shadow: 0 12px 40px rgba(0,0,0,.22);
      display:grid;
      gap:10px;
    }
    .pill{width:fit-content; padding:7px 10px; border-radius:999px; border:1px solid rgba(255,255,255,.12); background: rgba(255,255,255,.04); color:var(--muted); font-size:12px; font-weight:800;}
    .course h3{margin:0; font-size:16px}
    .course p{margin:0; color:var(--muted); font-size:13px; line-height:1.55}
    .course a{margin-top:6px}
    footer{margin-top:22px; color: rgba(169,181,214,.75); font-size:12px}
    @media (max-width:960px){
      .hero-inner{grid-template-columns: 1fr;}
      .grid{grid-template-columns: repeat(2, minmax(0, 1fr));}
    }
    @media (max-width:520px){
      .grid{grid-template-columns: 1fr;}
      .links{gap:6px}
      .links a{padding:9px 10px}
    }
  </style>
</head>
<body>
  <div class="container">
    <nav class="nav" aria-label="Primary">
      <a class="brand" href="home.php"><span class="dot"></span>EduNirmanbeta</a>
      <div class="links">
        <a href="home.php" class="primary">Home</a>
        <a href="ielts.php">IELTS</a>
        <a href="sat.php">SAT</a>
        <a href="gre.php">GRE</a>
        <a href="toefl.php">TOEFL</a>
        <a href="contact.php">Contact</a>
        <?php if (is_logged_in()): ?>
          <a href="dashboard.php">Dashboard</a>
          <a href="logout.php">Logout</a>
        <?php else: ?>
          <a href="login.php">Login</a>
          <a href="signup.php">Sign Up</a>
        <?php endif; ?>
      </div>
    </nav>

    <section class="hero">
      <div class="hero-inner">
        <div>
          <h1>Learn with a clear path. Track real progress.</h1>
          <p class="sub">EduNirmanbeta is a clean, student-first platform built for structured exam preparation. Start with IELTS modules and unlock content step-by-step.</p>
          <div class="cta">
            <?php if (is_logged_in()): ?>
              <a class="btn primary" href="dashboard.php">Open Dashboard</a>
            <?php else: ?>
              <a class="btn primary" href="signup.php">Get Started</a>
              <a class="btn" href="login.php">I already have an account</a>
            <?php endif; ?>
            <a class="btn" href="contact.php">Contact Us</a>
          </div>
        </div>
        
      </div>
    </section>

    <section class="section" aria-label="Explore courses">
      <h2 style="margin:0; font-size:18px; letter-spacing:-0.01em;">Explore</h2>
      <div class="grid">
        <div class="course">
          <div class="pill">Recommended</div>
          <h3>IELTS Preparation</h3>
          <p>Reading, Listening, Speaking, Writing — each with Videos, PDFs, Demo Exam, Final Exam.</p>
          <a class="btn primary" href="ielts.php">View IELTS</a>
        </div>
        <div class="course">
          <div class="pill">Coming soon</div>
          <h3>GRE</h3>
          <p>Stay connected — GRE content will appear inside the dashboard as it launches.</p>
          <a class="btn" href="gre.php">View GRE</a>
        </div>
        <div class="course">
          <div class="pill">Coming soon</div>
          <h3>SAT</h3>
          <p>Foundation to advanced practice plans, launching soon for students.</p>
          <a class="btn" href="sat.php">View SAT</a>
        </div>
        <div class="course">
          <div class="pill">Coming soon</div>
          <h3>TOEFL</h3>
          <p>Clean and structured TOEFL prep content is on the way.</p>
          <a class="btn" href="toefl.php">View TOEFL</a>
        </div>
      </div>
    </section>

    <footer>
      © <?php echo date("Y"); ?> EduNirmanbeta. 
    </footer>
  </div>
</body>
</html>

