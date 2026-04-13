<?php
declare(strict_types=1);
require_once __DIR__ . "/auth.php";

$sent = false;
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // User-side only: no email sending; just a friendly confirmation.
    $sent = true;
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Contact | EduNirmanbeta</title>
  <style>
    :root{--bg:#0b1220;--text:#eaf0ff;--muted:#a9b5d6;--accent:#4f8cff;--accent2:#7c4dff;--border:rgba(255,255,255,.10);--shadow:0 18px 60px rgba(0,0,0,.35);--font:ui-sans-serif,system-ui,-apple-system,Segoe UI,Roboto,Arial,"Noto Sans",sans-serif;--max:1100px;}
    *{box-sizing:border-box}
    body{margin:0;min-height:100vh;font-family:var(--font);color:var(--text);background:radial-gradient(900px 600px at 20% 15%, rgba(79,140,255,.22), transparent 55%),radial-gradient(700px 520px at 85% 20%, rgba(124,77,255,.18), transparent 60%),linear-gradient(180deg,#070c17 0%,var(--bg) 100%);}
    .container{width:min(var(--max),100%);margin:0 auto;padding:18px 16px 42px;}
    .nav{display:flex;align-items:center;justify-content:space-between;gap:14px;padding:14px;border:1px solid var(--border);border-radius:18px;background:rgba(255,255,255,.05);box-shadow:var(--shadow);position:sticky;top:12px;z-index:10;backdrop-filter:blur(10px);}
    .brand{display:flex;align-items:center;gap:10px;text-decoration:none;color:var(--text);font-weight:900}
    .dot{width:10px;height:10px;border-radius:50%;background:linear-gradient(135deg,var(--accent),var(--accent2));box-shadow:0 0 0 4px rgba(79,140,255,.15);}
    .links{display:flex;gap:10px;flex-wrap:wrap;justify-content:flex-end;}
    .links a{color:var(--muted);text-decoration:none;font-weight:800;font-size:14px;padding:10px 12px;border-radius:12px;border:1px solid transparent;}
    .links a:hover{background:rgba(255,255,255,.06);color:var(--text);border-color:rgba(255,255,255,.12);}
    .links a.primary{color:var(--text);border-color:rgba(79,140,255,.45);background:rgba(79,140,255,.12);}
    .card{margin-top:18px;border:1px solid var(--border);border-radius:24px;background:rgba(255,255,255,.04);box-shadow:var(--shadow);padding:22px 18px;}
    h1{margin:0 0 6px;letter-spacing:-0.02em;font-size:clamp(26px,3.6vw,40px);}
    p{margin:0;color:rgba(169,181,214,.95);line-height:1.7;max-width:80ch;}
    form{margin-top:14px;display:grid;gap:12px;max-width:640px;}
    .row{display:grid;gap:8px;}
    label{font-weight:900;font-size:13px;color:rgba(234,240,255,.9)}
    input, textarea{
      width:100%;
      padding:12px 12px;
      border-radius:14px;
      border:1px solid rgba(255,255,255,.14);
      background: rgba(0,0,0,.22);
      color: var(--text);
      outline:none;
    }
    textarea{min-height:120px; resize:vertical}
    .btn{
      display:inline-flex;align-items:center;justify-content:center;
      padding:12px 14px;border-radius:14px;border:1px solid var(--border);
      background:rgba(255,255,255,.06);color:var(--text);text-decoration:none;font-weight:900;
      transition:transform .15s ease,background .15s ease,border-color .15s ease;cursor:pointer;
      width: fit-content;
    }
    .btn:hover{transform:translateY(-1px);background:rgba(255,255,255,.10);border-color:rgba(255,255,255,.18);}
    .btn.primary{border-color:rgba(79,140,255,.55);background:rgba(79,140,255,.18);}
    .alert{margin-top:12px;padding:12px 14px;border-radius:16px;border:1px solid rgba(79,140,255,.35);background:rgba(79,140,255,.10);color:rgba(234,240,255,.95);}
  </style>
</head>
<body>
  <div class="container">
    <nav class="nav">
      <a class="brand" href="home.php"><span class="dot"></span>EduNirmanbeta</a>
      <div class="links">
        <a href="home.php">Home</a>
        <a href="ielts.php">IELTS</a>
        <a href="sat.php">SAT</a>
        <a href="gre.php">GRE</a>
        <a href="toefl.php">TOEFL</a>
        <a href="contact.php" class="primary">Contact</a>
        <?php if (is_logged_in()): ?>
          <a href="dashboard.php">Dashboard</a>
          <a href="logout.php">Logout</a>
        <?php else: ?>
          <a href="login.php">Login</a>
          <a href="signup.php">Sign Up</a>
        <?php endif; ?>
      </div>
    </nav>

    <section class="card">
      <h1>Contact</h1>
      <p>Send your question. This is a user-side demo contact form (no admin panel).</p>

      <?php if ($sent): ?>
        <div class="alert">Thanks! Your message has been received. We’ll stay connected.</div>
      <?php endif; ?>

      <form method="post" action="contact.php" autocomplete="on">
        <div class="row">
          <label for="name">Name</label>
          <input id="name" name="name" type="text" placeholder="Your name" required />
        </div>
        <div class="row">
          <label for="email">Email</label>
          <input id="email" name="email" type="email" placeholder="you@example.com" required />
        </div>
        <div class="row">
          <label for="message">Message</label>
          <textarea id="message" name="message" placeholder="Type your message..." required></textarea>
        </div>
        <button class="btn primary" type="submit">Send Message</button>
      </form>
    </section>
  </div>
</body>
</html>

