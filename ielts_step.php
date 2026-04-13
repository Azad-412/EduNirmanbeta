<?php
declare(strict_types=1);
require_once __DIR__ . "/auth.php";
require_login();

$module = strtolower(trim((string)($_GET["module"] ?? "")));
$step = strtolower(trim((string)($_GET["step"] ?? "")));

$modules = [
    "reading" => "Reading",
    "listening" => "Listening",
    "speaking" => "Speaking",
    "writing" => "Writing",
];
$steps = [
    "video" => ["col" => "video_complete", "label" => "Video Lessons", "desc" => "Watch the lessons and understand core strategies."],
    "pdf" => ["col" => "pdf_complete", "label" => "PDF Materials", "desc" => "Study notes and complete worksheets."],
    "demo" => ["col" => "demo_exam_complete", "label" => "Demo Exam", "desc" => "Try a demo exam to simulate real conditions."],
    "final" => ["col" => "final_exam_complete", "label" => "Final Exam", "desc" => "Finish the final exam to complete this module."],
];

if (!isset($modules[$module]) || !isset($steps[$step])) {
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

// Unlock rules.
$unlocked = match ($step) {
    "video" => true,
    "pdf" => $videoDone,
    "demo" => $videoDone && $pdfDone,
    "final" => $videoDone && $pdfDone && $demoDone,
    default => false,
};

if (!$unlocked) {
    header("Location: ielts_module.php?module=" . urlencode($module) . "&locked=1");
    exit;
}

$col = $steps[$step]["col"];
$isDone = (int)($p[$col] ?? 0) === 1;

$justCompleted = false;
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["mark_complete"])) {
    if (!$isDone) {
        set_progress_step_complete($userId, $module, $col);
        $isDone = true;
        $justCompleted = true;
    }
}

$nextStep = match ($step) {
    "video" => "pdf",
    "pdf" => "demo",
    "demo" => "final",
    default => null,
};
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?php echo h($modules[$module]); ?> • <?php echo h($steps[$step]["label"]); ?> | EduNirmanbeta</title>
  <style>
    :root{
      --bg:#0b1220;--text:#eaf0ff;--muted:#a9b5d6;--accent:#4f8cff;--accent2:#7c4dff;
      --border:rgba(255,255,255,.10);--shadow:0 18px 60px rgba(0,0,0,.35);
      --font:ui-sans-serif,system-ui,-apple-system,Segoe UI,Roboto,Arial,"Noto Sans",sans-serif;--max:1100px;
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
    .card{margin-top:18px;border:1px solid var(--border);border-radius:24px;background:rgba(255,255,255,.04);box-shadow:var(--shadow);padding:22px 18px;}
    .pill{width:fit-content;padding:7px 10px;border-radius:999px;border:1px solid rgba(255,255,255,.12);background:rgba(255,255,255,.04);color:var(--muted);font-size:12px;font-weight:900}
    h1{margin:10px 0 6px;letter-spacing:-0.02em;font-size:clamp(24px,3.4vw,38px);}
    p{margin:0;color:rgba(169,181,214,.95);line-height:1.7;max-width:88ch;}
    .box{margin-top:14px;border:1px solid rgba(255,255,255,.10);border-radius:18px;background:rgba(0,0,0,.16);padding:14px;display:grid;gap:10px}
    .btn{
      display:inline-flex;align-items:center;justify-content:center;gap:10px;
      padding:12px 14px;border-radius:14px;border:1px solid var(--border);
      background:rgba(255,255,255,.06);color:var(--text);text-decoration:none;font-weight:900;
      transition:transform .15s ease,background .15s ease,border-color .15s ease;cursor:pointer;width:fit-content;
    }
    .btn:hover{transform:translateY(-1px);background:rgba(255,255,255,.10);border-color:rgba(255,255,255,.18);}
    .btn.primary{border-color:rgba(79,140,255,.55);background:rgba(79,140,255,.18);}
    .btn.good{border-color:rgba(70, 220, 140, .45);background:rgba(70, 220, 140, .12);}
    .btn:disabled{opacity:.6;cursor:not-allowed}
    .ok{margin-top:12px;padding:12px 14px;border-radius:16px;border:1px solid rgba(70,220,140,.35);background:rgba(70,220,140,.12);color:rgba(234,255,245,.95);font-weight:900}
    .row{display:flex;gap:10px;flex-wrap:wrap;align-items:center}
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

    <section class="card">
      <div class="pill">IELTS • <?php echo h($modules[$module]); ?></div>
      <h1><?php echo h($steps[$step]["label"]); ?></h1>
      <p><?php echo h($steps[$step]["desc"]); ?></p>

      <?php if ($justCompleted): ?>
        <div class="ok">Marked as completed. Next step is now unlocked (if applicable).</div>
      <?php endif; ?>

      <div class="box">
        <strong style="font-size:14px;">Task area (demo content)</strong>
        <p style="margin:0;color:rgba(169,181,214,.95);font-size:13px;">
          This page simulates the learning content. Click “Mark Complete” when you finish this step.
        </p>
        <div class="row" style="margin-top:4px;">
          <form method="post" action="ielts_step.php?module=<?php echo urlencode($module); ?>&step=<?php echo urlencode($step); ?>">
            <button class="btn good" type="submit" name="mark_complete" value="1" <?php echo $isDone ? "disabled" : ""; ?>>
              <?php echo $isDone ? "Completed" : "Mark Complete"; ?>
            </button>
          </form>
          <a class="btn" href="ielts_module.php?module=<?php echo urlencode($module); ?>">Back to <?php echo h($modules[$module]); ?></a>
          <?php if ($nextStep !== null): ?>
            <a class="btn primary" href="ielts_step.php?module=<?php echo urlencode($module); ?>&step=<?php echo urlencode($nextStep); ?>">Go to Next Step</a>
          <?php else: ?>
            <a class="btn primary" href="dashboard.php#progress">View Progress</a>
          <?php endif; ?>
        </div>
      </div>
    </section>
  </div>
</body>
</html>

