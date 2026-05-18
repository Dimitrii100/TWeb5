<?php
require_once '../config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = db()->prepare('SELECT * FROM admin_users WHERE username = :u LIMIT 1');
    $stmt->execute([':u' => $username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_user']      = $username;
        header('Location: index.php');
        exit;
    } else {
        $error = 'Utilizator sau parolă incorectă.';
    }
}
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — Lumea Cărților</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Crimson+Pro:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root { --cream:#f5f0e8; --brown-dark:#3d2b1f; --brown-mid:#7a4f3a; --gold:#c8973a; --gold-light:#e8c070; --red:#8b2020; }
        * { margin:0; padding:0; box-sizing:border-box; }
        body { background:var(--brown-dark); min-height:100vh; display:flex; align-items:center; justify-content:center; font-family:'Crimson Pro',serif; }
        .login-box { background:var(--cream); padding:52px 48px; border-radius:12px; width:100%; max-width:420px; box-shadow:0 32px 80px rgba(0,0,0,0.5); }
        .login-box h1 { font-family:'Playfair Display',serif; font-size:1.8rem; color:var(--brown-dark); text-align:center; margin-bottom:8px; }
        .login-box h1 span { color:var(--gold); font-style:italic; }
        .subtitle { text-align:center; font-size:0.85rem; color:var(--brown-mid); letter-spacing:0.1em; text-transform:uppercase; margin-bottom:36px; }
        .form-group { margin-bottom:20px; }
        .form-group label { display:block; font-size:0.78rem; letter-spacing:0.12em; text-transform:uppercase; color:var(--brown-mid); font-weight:600; margin-bottom:8px; }
        .form-group input { width:100%; padding:12px 16px; background:#ede4d0; border:1px solid rgba(122,79,58,0.3); border-radius:6px; font-family:'Crimson Pro',serif; font-size:1rem; color:var(--brown-dark); outline:none; transition:border-color 0.2s,box-shadow 0.2s; }
        .form-group input:focus { border-color:var(--gold); box-shadow:0 0 0 3px rgba(200,151,58,0.15); }
        .btn { width:100%; padding:14px; background:var(--brown-dark); color:#ede4d0; border:none; border-radius:6px; font-family:'Crimson Pro',serif; font-size:1rem; font-weight:600; letter-spacing:0.1em; text-transform:uppercase; cursor:pointer; transition:background 0.3s; margin-top:8px; }
        .btn:hover { background:var(--gold); color:var(--brown-dark); }
        .error-box { background:#fdf0f0; border:1px solid var(--red); color:var(--red); padding:12px 16px; border-radius:6px; font-size:0.9rem; margin-bottom:20px; text-align:center; }
        .back-link { display:block; text-align:center; margin-top:24px; font-size:0.85rem; color:var(--brown-mid); text-decoration:none; }
        .back-link:hover { color:var(--gold); }
    </style>
</head>
<body>
<div class="login-box">
    <h1>Lumea <span>Cărților</span></h1>
    <p class="subtitle">Panou de administrare</p>
    <?php if ($error): ?>
    <div class="error-box">⚠ <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="post">
        <div class="form-group">
            <label for="username">Utilizator</label>
            <input type="text" id="username" name="username" autocomplete="username" required>
        </div>
        <div class="form-group">
            <label for="password">Parolă</label>
            <input type="password" id="password" name="password" autocomplete="current-password" required>
        </div>
        <button type="submit" class="btn">Autentificare →</button>
    </form>
    <a href="../index.php" class="back-link">← Înapoi la site</a>
</div>
</body>
</html>
