<?php
declare(strict_types=1);
require_once __DIR__ . "/auth.php";
require_login();

$module = strtolower(trim((string)($_GET["module"] ?? "")));
$allowed = [
    "reading" => "Reading",
    "listening" => "Listening",
    "speaking" => "Speaking",
    "writing" => "Writing",
];
if (!isset($allowed[$module])) {
    header("Location: dashboard_ielts.php");
    exit;
}

$userId = current_user_id();
ensure_progress_rows_for_user($userId);
$p = get_progress($userId, $module);

$videoDone = (int)$p["video_complete"] === 1;
$pdfDone = (int)$p["pdf_complete"] === 1;
$demoDone = (int)$p["demo_exam_complete"] === 1;
$finalDone = (int)$p["final_exam_complete"] === 1;

$steps = [
    [
        "key" => "video",
        "label" => "Video Lessons",
        "desc" => "Watch guided lessons and learn strategies.",
        "unlocked" => true,
        "done" => $videoDone,
    ],
    [
        "key" => "pdf",
        "label" => "PDF Materials",
        "desc" => "Download notes and practice materials.",
        "unlocked" => $videoDone,
        "done" => $pdfDone,
    ],
    [
        "key" => "demo",
        "label" => "Demo Exam",
        "desc" => "Attempt a practice test to check readiness.",
        "unlocked" => $videoDone && $pdfDone,
        "done" => $demoDone,
    ],
    [
        "key" => "final",
        "label" => "Final Exam",
        "desc" => "Complete the final assessment for this module.",
        "unlocked" => $videoDone && $pdfDone && $demoDone,
        "done" => $finalDone,
    ],
];

$pct = (int)round(((int)$videoDone + (int)$pdfDone + (int)$demoDone + (int)$finalDone) / 4 * 100);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?php echo h($allowed[$module]); ?> | IELTS | EduNirmanbeta</title>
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
    .nav{display:flex;align-items:center;justify-content:space-between;gap:14px;padding:14px;border:1px solid var(--border);border-radius:18px;background:rgba(255,255,255,.05);box-shadow:var(--shadow);position:sticky;top:12px;z-index:10;backdrop-filter:blur(10px);}
    .brand{display:flex;align-items:center;gap:10px;text-decoration:none;color:var(--text);font-weight:900}
    .dot{width:10px;height:10px;border-radius:50%;background:linear-gradient(135deg,var(--accent),var(--accent2));box-shadow:0 0 0 4px rgba(79,140,255,.15);}
    .links{display:flex;gap:10px;flex-wrap:wrap;justify-content:flex-end;}
    .links a{color:var(--muted);text-decoration:none;font-weight:900;font-size:14px;padding:10px 12px;border-radius:12px;border:1px solid transparent;}
    .links a:hover{background:rgba(255,255,255,.06);color:var(--text);border-color:rgba(255,255,255,.12);}
    .links a.primary{color:var(--text);border-color:rgba(79,140,255,.45);background:rgba(79,140,255,.12);}
    .hero{margin-top:18px;border:1px solid var(--border);border-radius:24px;background:rgba(255,255,255,.04);box-shadow:var(--shadow);padding:20px 18px;}
    h1{margin:0 0 6px;letter-spacing:-0.02em;font-size:clamp(26px,3.4vw,40px);}
    p{margin:0;color:rgba(169,181,214,.95);line-height:1.7;max-width:85ch;}
    .pill{width:fit-content;padding:7px 10px;border-radius:999px;border:1px solid rgba(255,255,255,.12);background:rgba(255,255,255,.04);color:var(--muted);font-size:12px;font-weight:900}
    .bar{height:10px;border-radius:999px;background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.10);overflow:hidden;margin-top:10px}
    .bar > i{display:block;height:100%;background:linear-gradient(90deg,var(--accent),var(--accent2));width:0%}
    .grid{margin-top:14px;display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px;}
    .card{border:1px solid var(--border);border-radius:18px;background:rgba(0,0,0,.14);padding:14px;display:grid;gap:10px;min-height:170px}
    .card h3{margin:0;font-size:16px}
    .card p{margin:0;color:var(--muted);font-size:13px;line-height:1.55}
    .status{display:flex;gap:8px;align-items:center;color:rgba(169,181,214,.9);font-weight:900;font-size:12px}
    .dot2{width:9px;height:9px;border-radius:50%;background:rgba(255,255,255,.25)}
    .dot2.done{background:rgba(70, 220, 140, .95)}
    .dot2.locked{background:rgba(255, 120, 120, .95)}
    .btn{display:inline-flex;align-items:center;justify-content:center;padding:12px 14px;border-radius:14px;border:1px solid var(--border);background:rgba(255,255,255,.06);color:var(--text);text-decoration:none;font-weight:900;transition:transform .15s ease,background .15s ease,border-color .15s ease;width:fit-content;}
    .btn:hover{transform:translateY(-1px);background:rgba(255,255,255,.10);border-color:rgba(255,255,255,.18);}
    .btn.primary{border-color:rgba(79,140,255,.55);background:rgba(79,140,255,.18);}
    .btn[aria-disabled="true"]{opacity:.55;cursor:not-allowed;pointer-events:none}
    @media (max-width:980px){.grid{grid-template-columns:repeat(2,minmax(0,1fr));}}
    @media (max-width:520px){.grid{grid-template-columns:1fr;}}
  </style>
</head>
<body>
  <div class="container">
    <nav class="nav">
      <a class="brand" href="dashboard.php"><span class="dot"></span>EduNirmanbeta</a>
      <div class="links">
        <a href="dashboard.php">Dashboard</a>
        <a href="dashboard_ielts.php" class="primary">IELTS</a>
        <a href="dashboard_gre.php">GRE</a>
        <a href="dashboard_sat.php">SAT</a>
        <a href="dashboard_toefl.php">TOEFL</a>
        <a href="logout.php">Logout</a>
      </div>
    </nav>

    <section class="hero">
      <div class="pill">IELTS • <?php echo h($allowed[$module]); ?></div>
      <h1><?php echo h($allowed[$module]); ?> Module</h1>
      <p>Unlock order: Video Lessons → PDF Materials → Demo Exam → Final Exam. Your completion is saved to MySQL.</p>
      <div style="display:flex;justify-content:space-between;gap:12px;align-items:center;margin-top:10px;">
        <strong>Completion</strong>
        <span style="color:rgba(169,181,214,.95);font-weight:900;"><?php echo (int)$pct; ?>%</span>
      </div>
      <div class="bar" aria-hidden="true"><i style="width:<?php echo (int)$pct; ?>%"></i></div>

      <div class="grid">
        <?php foreach ($steps as $s): ?>
          <div class="card">
            <div class="pill"><?php echo $s["done"] ? "Completed" : ($s["unlocked"] ? "Unlocked" : "Locked"); ?></div>
            <h3><?php echo h($s["label"]); ?></h3>
            <p><?php echo h($s["desc"]); ?></p>
            <div class="status">
              <span class="dot2 <?php echo $s["done"] ? "done" : ($s["unlocked"] ? "" : "locked"); ?>"></span>
              <?php echo $s["done"] ? "Done" : ($s["unlocked"] ? "Ready" : "Locked"); ?>
            </div>
            <a class="btn primary" href="ielts_step.php?module=<?php echo urlencode($module); ?>&step=<?php echo urlencode($s["key"]); ?>"
              <?php echo $s["unlocked"] ? "" : "aria-disabled=\"true\""; ?>>
              Open
            </a>
          </div>
        <?php endforeach; ?>
      </div>

      <div style="margin-top:14px;">
        <a class="btn" href="dashboard_ielts.php">Back to IELTS Modules</a>
      </div>
    </section>
  </div>

  <script>
    // Client-side notice for locked buttons (server-side already blocks access).
    document.querySelectorAll('a[aria-disabled="true"]').forEach(a => {
      a.addEventListener('click', (e) => {
        e.preventDefault();
        alert('This step is locked. Complete the previous step to unlock it.');
      });
    });
  </script>
</body>
</html>

