<?php
declare(strict_types=1);
require_once __DIR__ . "/auth.php";

if (is_logged_in()) {
    header("Location: dashboard.php");
    exit;
}

$errors = [];
$name = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim((string)($_POST["name"] ?? ""));
    $email = trim((string)($_POST["email"] ?? ""));
    $password = (string)($_POST["password"] ?? "");
    $confirm = (string)($_POST["confirm_password"] ?? "");

    if ($name === "" || mb_strlen($name) < 2) {
        $errors[] = "Please enter your name (min 2 characters).";
    }
    if ($email === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }
    if (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters.";
    }
    if ($password !== $confirm) {
        $errors[] = "Passwords do not match.";
    }

    if (!$errors) {
        $conn = db();

        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $exists = $stmt->get_result()->fetch_assoc();
        if ($exists) {
            $errors[] = "This email is already registered. Please login.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
            $ins->bind_param("sss", $name, $email, $hash);
            $ins->execute();
            $userId = (int)$conn->insert_id;

            ensure_progress_rows_for_user($userId);

            header("Location: login.php?signup=success");
            exit;
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Sign Up | EduNirmanbeta</title>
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
    .card{margin-top:18px;border:1px solid var(--border);border-radius:24px;background:rgba(255,255,255,.04);box-shadow:var(--shadow);padding:22px 18px;max-width:720px;}
    h1{margin:0 0 8px;letter-spacing:-0.02em;font-size:clamp(26px,3.6vw,40px);}
    p{margin:0;color:rgba(169,181,214,.95);line-height:1.7;}
    form{margin-top:14px;display:grid;gap:12px;}
    .row{display:grid;gap:8px;}
    label{font-weight:900;font-size:13px;color:rgba(234,240,255,.92)}
    input{
      width:100%;padding:12px 12px;border-radius:14px;border:1px solid rgba(255,255,255,.14);
      background:rgba(0,0,0,.22);color:var(--text);outline:none;
    }
    .btn{
      margin-top:4px;display:inline-flex;align-items:center;justify-content:center;
      padding:12px 14px;border-radius:14px;border:1px solid var(--border);
      background:rgba(255,255,255,.06);color:var(--text);text-decoration:none;font-weight:900;
      transition:transform .15s ease,background .15s ease,border-color .15s ease;cursor:pointer;
      width: fit-content;
    }
    .btn:hover{transform:translateY(-1px);background:rgba(255,255,255,.10);border-color:rgba(255,255,255,.18);}
    .btn.primary{border-color:rgba(79,140,255,.55);background:rgba(79,140,255,.18);}
    .alert{margin-top:12px;padding:12px 14px;border-radius:16px;border:1px solid rgba(255,90,90,.30);background:rgba(255,90,90,.10);color:rgba(255,230,230,.95);}
    .hint{margin-top:12px;color:rgba(169,181,214,.85);font-size:13px}
    .hint a{color:rgba(234,240,255,.95);font-weight:900;text-decoration:none;border-bottom:1px solid rgba(234,240,255,.25)}
    .hint a:hover{border-bottom-color:rgba(234,240,255,.55)}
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
        <a href="contact.php">Contact</a>
        <a href="login.php">Login</a>
        <a href="signup.php" class="primary">Sign Up</a>
      </div>
    </nav>

    <section class="card">
      <h1>Create your account</h1>
      <p>Sign up to access the student dashboard and IELTS progress-based modules.</p>

      <?php if ($errors): ?>
        <div class="alert">
          <strong>Please fix the following:</strong>
          <ul style="margin:8px 0 0; padding-left:18px;">
            <?php foreach ($errors as $e): ?>
              <li><?php echo h($e); ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <form method="post" action="signup.php" autocomplete="on" novalidate>
        <div class="row">
          <label for="name">Name</label>
          <input id="name" name="name" type="text" value="<?php echo h($name); ?>" placeholder="Your full name" required />
        </div>
        <div class="row">
          <label for="email">Email</label>
          <input id="email" name="email" type="email" value="<?php echo h($email); ?>" placeholder="you@example.com" required />
        </div>
        <div class="row">
          <label for="password">Password</label>
          <input id="password" name="password" type="password" placeholder="Minimum 6 characters" required />
        </div>
        <div class="row">
          <label for="confirm_password">Confirm Password</label>
          <input id="confirm_password" name="confirm_password" type="password" placeholder="Re-type password" required />
        </div>
        <button class="btn primary" type="submit">Create Account</button>
      </form>

      <div class="hint">Already have an account? <a href="login.php">Login</a></div>
    </section>
  </div>

  <script>
    // Small client-side improvement; server-side validation still runs.
    const form = document.querySelector('form');
    form?.addEventListener('submit', (e) => {
      const pwd = document.getElementById('password')?.value || '';
      const cp = document.getElementById('confirm_password')?.value || '';
      if (pwd && cp && pwd !== cp) {
        e.preventDefault();
        alert('Passwords do not match.');
      }
    });
  </script>
</body>
</html>

