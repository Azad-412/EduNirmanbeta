<?php
declare(strict_types=1);
require_once __DIR__ . "/auth.php";
require_login();

$userId = current_user_id();
ensure_progress_rows_for_user($userId);

$modules = [
    "reading" => "Reading",
    "listening" => "Listening",
    "speaking" => "Speaking",
    "writing" => "Writing",
];

function completion_percent(array $row): int
{
    $done = (int)$row["video_complete"] + (int)$row["pdf_complete"] + (int)$row["demo_exam_complete"] + (int)$row["final_exam_complete"];
    return (int)round(($done / 4) * 100);
}

$progressRows = [];
foreach ($modules as $key => $_label) {
    $progressRows[$key] = get_progress($userId, $key);
}

$overall = (int)round(array_sum(array_map(fn($r) => completion_percent($r), $progressRows)) / 4);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Dashboard | EduNirmanbeta</title>
  <style>
    :root{
      --bg:#0b1220;--text:#eaf0ff;--muted:#a9b5d6;--accent:#4f8cff;--accent2:#7c4dff;
      --border:rgba(255,255,255,.10);--shadow:0 18px 60px rgba(0,0,0,.35);
      --font:ui-sans-serif,system-ui,-apple-system,Segoe UI,Roboto,Arial,"Noto Sans",sans-serif;--max:1200px;
    }
    *{box-sizing:border-box}
    body{
      margin:0;min-height:100vh;font-family:var(--font);color:var(--text);
      background:radial-gradient(900px 600px at 20% 15%, rgba(79,140,255,.24), transparent 55%),
                radial-gradient(700px 520px at 85% 20%, rgba(124,77,255,.18), transparent 60%),
                linear-gradient(180deg,#070c17 0%,var(--bg) 100%);
    }
    .container{width:min(var(--max),100%);margin:0 auto;padding:18px 16px 42px;}
    .nav{
      display:flex;align-items:center;justify-content:space-between;gap:14px;padding:14px;
      border:1px solid var(--border);border-radius:18px;background:rgba(255,255,255,.05);
      box-shadow:var(--shadow);position:sticky;top:12px;z-index:10;backdrop-filter:blur(10px);
    }
    .brand{display:flex;align-items:center;gap:10px;text-decoration:none;color:var(--text);font-weight:900}
    .dot{width:10px;height:10px;border-radius:50%;background:linear-gradient(135deg,var(--accent),var(--accent2));box-shadow:0 0 0 4px rgba(79,140,255,.15);}
    .links{display:flex;gap:10px;flex-wrap:wrap;justify-content:flex-end;}
    .links a{color:var(--muted);text-decoration:none;font-weight:900;font-size:14px;padding:10px 12px;border-radius:12px;border:1px solid transparent;}
    .links a:hover{background:rgba(255,255,255,.06);color:var(--text);border-color:rgba(255,255,255,.12);}
    .links a.primary{color:var(--text);border-color:rgba(79,140,255,.45);background:rgba(79,140,255,.12);}
    .top{
      margin-top:18px;
      display:grid;
      grid-template-columns: 1.15fr .85fr;
      gap:14px;
    }
    .card{
      border:1px solid var(--border);border-radius:22px;background:rgba(255,255,255,.04);
      box-shadow:var(--shadow);padding:18px;
    }
    h1{margin:0 0 6px;letter-spacing:-0.02em;font-size:clamp(26px,3.2vw,40px);}
    p{margin:0;color:rgba(169,181,214,.95);line-height:1.7}
    .pill{width:fit-content;padding:7px 10px;border-radius:999px;border:1px solid rgba(255,255,255,.12);background:rgba(255,255,255,.04);color:var(--muted);font-size:12px;font-weight:900}
    .grid{margin-top:14px;display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px;}
    .course{
      border:1px solid var(--border);border-radius:18px;background:rgba(0,0,0,.14);
      padding:14px;display:grid;gap:10px;min-height:164px;
    }
    .course h3{margin:0;font-size:16px}
    .course p{margin:0;color:var(--muted);font-size:13px;line-height:1.55}
    .btn{
      display:inline-flex;align-items:center;justify-content:center;gap:10px;
      padding:12px 14px;border-radius:14px;border:1px solid var(--border);
      background:rgba(255,255,255,.06);color:var(--text);text-decoration:none;font-weight:900;
      transition:transform .15s ease,background .15s ease,border-color .15s ease; width: fit-content;
    }
    .btn:hover{transform:translateY(-1px);background:rgba(255,255,255,.10);border-color:rgba(255,255,255,.18);}
    .btn.primary{border-color:rgba(79,140,255,.55);background:rgba(79,140,255,.18);}
    .bar{height:10px;border-radius:999px;background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.10);overflow:hidden}
    .bar > i{display:block;height:100%;background:linear-gradient(90deg,var(--accent),var(--accent2));width:0%}
    .row{display:flex;justify-content:space-between;align-items:center;gap:12px}
    .row small{color:rgba(169,181,214,.9);font-weight:900}
    .prog-grid{margin-top:12px;display:grid;gap:10px}
    .prog{
      border:1px solid rgba(255,255,255,.10);border-radius:16px;background:rgba(255,255,255,.03);
      padding:12px;
    }
    @media (max-width:980px){
      .top{grid-template-columns:1fr;}
      .grid{grid-template-columns:repeat(2,minmax(0,1fr));}
    }
    @media (max-width:520px){
      .grid{grid-template-columns:1fr;}
    }
  </style>
</head>
<body>
  <div class="container">
    <nav class="nav" aria-label="Dashboard navigation">
      <a class="brand" href="dashboard.php"><span class="dot"></span>EduNirmanbeta</a>
      <div class="links">
        <a href="home.php">Home</a>
        <a href="dashboard.php" class="primary">Dashboard</a>
        <a href="dashboard_ielts.php">IELTS</a>
        <a href="dashboard_gre.php">GRE</a>
        <a href="dashboard_sat.php">SAT</a>
        <a href="dashboard_toefl.php">TOEFL</a>
        <a href="logout.php">Logout</a>
      </div>
    </nav>

    <section class="top">
      <div class="card">
        <div class="pill">Student Dashboard</div>
        <h1>Hi, <?php echo h((string)($_SESSION["user"]["name"] ?? "Student")); ?>.</h1>
        <p>Your IELTS learning path unlocks step-by-step. Your progress is saved automatically in MySQL.</p>
        <div style="margin-top:14px;display:flex;gap:10px;flex-wrap:wrap;">
          <a class="btn primary" href="dashboard_ielts.php">Continue IELTS</a>
          <a class="btn" href="#progress">View Progress</a>
        </div>
      </div>
      <div class="card">
        <div class="row">
          <strong>IELTS Progress</strong>
          <small><?php echo (int)$overall; ?>%</small>
        </div>
        <div class="bar" aria-hidden="true" style="margin-top:10px;"><i style="width:<?php echo (int)$overall; ?>%"></i></div>
        <p style="margin-top:10px;color:rgba(169,181,214,.95);font-size:13px;">Complete modules to unlock their next steps. Each module is tracked separately.</p>
      </div>
    </section>

    <section class="card" style="margin-top:14px;">
      <div class="row">
        <div>
          <div class="pill">Available Courses</div>
          <h2 style="margin:8px 0 0; letter-spacing:-0.01em;">Choose a course</h2>
        </div>
      </div>
      <div class="grid" style="margin-top:14px;">
        <div class="course">
          <div class="pill">Full access</div>
          <h3>IELTS</h3>
          <p>Reading, Listening, Speaking, Writing with progress-based unlocking.</p>
          <a class="btn primary" href="dashboard_ielts.php">Open IELTS</a>
        </div>
        <div class="course">
          <div class="pill">Course page</div>
          <h3>GRE</h3>
          <p>Coming soon inside the dashboard.</p>
          <a class="btn" href="dashboard_gre.php">Open GRE</a>
        </div>
        <div class="course">
          <div class="pill">Course page</div>
          <h3>SAT</h3>
          <p>Coming soon inside the dashboard.</p>
          <a class="btn" href="dashboard_sat.php">Open SAT</a>
        </div>
        <div class="course">
          <div class="pill">Course page</div>
          <h3>TOEFL</h3>
          <p>Coming soon inside the dashboard.</p>
          <a class="btn" href="dashboard_toefl.php">Open TOEFL</a>
        </div>
      </div>
    </section>

    <section class="card" id="progress" style="margin-top:14px;">
      <div class="pill">Progress Section</div>
      <h2 style="margin:8px 0 8px; letter-spacing:-0.01em;">IELTS Progress</h2>
      <p>Completion is tracked per module (Reading/Listening/Speaking/Writing) and saved in the database.</p>

      <div class="prog-grid">
        <?php foreach ($modules as $key => $label): $row = $progressRows[$key]; $pct = completion_percent($row); ?>
          <div class="prog">
            <div class="row">
              <strong><?php echo h($label); ?> completion</strong>
              <small><?php echo (int)$pct; ?>%</small>
            </div>
            <div class="bar" style="margin-top:10px;"><i style="width:<?php echo (int)$pct; ?>%"></i></div>
            <div style="margin-top:10px;color:rgba(169,181,214,.9);font-size:13px;display:flex;gap:10px;flex-wrap:wrap;">
              <span>Video: <?php echo ((int)$row["video_complete"] ? "Done" : "Pending"); ?></span>
              <span>PDF: <?php echo ((int)$row["pdf_complete"] ? "Done" : "Pending"); ?></span>
              <span>Demo: <?php echo ((int)$row["demo_exam_complete"] ? "Done" : "Pending"); ?></span>
              <span>Final: <?php echo ((int)$row["final_exam_complete"] ? "Done" : "Pending"); ?></span>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </section>
  </div>
</body>
</html>

