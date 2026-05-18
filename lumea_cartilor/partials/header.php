<?php
// partials/header.php — header + nav comun tuturor paginilor
// $pageTitle trebuie definit înainte de include
if (!isset($pageTitle)) $pageTitle = SITE_NAME;
$activePage = basename($_SERVER['PHP_SELF'], '.php'); // index / carti / autori / contact
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> — <?= SITE_NAME ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;0,900;1,400&family=Crimson+Pro:ital,wght@0,300;0,400;0,600;1,300;1,400&display=swap" rel="stylesheet">
    <style>
        :root {
            --cream: #f5f0e8; --parchment: #ede4d0; --ink: #1a1209;
            --brown-dark: #3d2b1f; --brown-mid: #7a4f3a; --brown-light: #c09060;
            --gold: #c8973a; --gold-light: #e8c070; --red-accent: #8b2020;
            --green-ok: #2a6a2a; --shadow: rgba(26, 18, 9, 0.15);
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background-color: var(--cream); color: var(--ink); font-family: 'Crimson Pro', Georgia, serif; font-size: 18px; line-height: 1.75; background-image: radial-gradient(ellipse at 10% 20%, rgba(200,151,58,0.06) 0%, transparent 60%), radial-gradient(ellipse at 90% 80%, rgba(139,32,32,0.05) 0%, transparent 60%); }
        body::before { content: ''; position: fixed; inset: 0; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='300' height='300'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3CfeColorMatrix type='saturate' values='0'/%3E%3C/filter%3E%3Crect width='300' height='300' filter='url(%23noise)' opacity='0.025'/%3E%3C/svg%3E"); pointer-events: none; z-index: 0; }
        .page-wrapper { position: relative; z-index: 1; max-width: 1100px; margin: 0 auto; padding: 0 24px; }
        .site-header { padding: 48px 0 32px; text-align: center; border-bottom: 1px solid var(--brown-light); }
        .site-header::after { content: '❧'; display: block; font-size: 28px; color: var(--gold); margin-top: 16px; opacity: 0.7; }
        .site-title { font-family: 'Playfair Display', serif; font-size: clamp(2.4rem, 5vw, 4rem); font-weight: 900; color: var(--brown-dark); }
        .site-title a { text-decoration: none; color: inherit; }
        .site-title span { color: var(--gold); font-style: italic; }
        .site-tagline { font-size: 1rem; font-style: italic; color: var(--brown-mid); margin-top: 8px; letter-spacing: 0.08em; text-transform: uppercase; font-weight: 300; }
        .site-nav { background: var(--brown-dark); margin: 0 -24px; padding: 0 24px; }
        .site-nav ul { list-style: none; display: flex; justify-content: center; }
        .site-nav ul li a { display: block; padding: 14px 28px; text-decoration: none; font-family: 'Crimson Pro', serif; font-size: 1rem; font-weight: 600; letter-spacing: 0.12em; text-transform: uppercase; position: relative; transition: color 0.3s, background 0.3s; color: var(--parchment); }
        .site-nav ul li a:hover { color: var(--gold-light); background: rgba(200,151,58,0.12); }
        .site-nav ul li a.active { color: var(--gold); }
        .site-nav ul li a::after { content: ''; position: absolute; bottom: 0; left: 50%; transform: translateX(-50%); width: 0; height: 2px; background: var(--gold); transition: width 0.3s; }
        .site-nav ul li a:hover::after, .site-nav ul li a.active::after { width: 60%; }
        .main-content { padding: 52px 0; }
        .site-footer { background: var(--brown-dark); color: var(--parchment); padding: 40px 24px; text-align: center; margin: 0 -24px; }
        .footer-links { display: flex; justify-content: center; gap: 24px; list-style: none; margin-bottom: 20px; }
        .footer-links a { color: var(--brown-light); text-decoration: none; font-size: 0.9rem; letter-spacing: 0.06em; transition: color 0.2s; }
        .footer-links a:hover { color: var(--gold-light); }
        .site-footer p { font-size: 0.9rem; opacity: 0.6; margin-bottom: 8px; }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(24px); } to { opacity: 1; transform: translateY(0); } }
        @media (max-width: 700px) { .site-nav ul { flex-direction: column; } }
    </style>
    <?php if (isset($extraStyle)) echo $extraStyle; ?>
</head>
<body>

<?php if ($activePage === 'index'): ?>
<div id="reading-progress" style="position:fixed;top:0;left:0;height:3px;width:0;background:linear-gradient(90deg,var(--gold),var(--brown-light));z-index:9999;transition:width 0.1s"></div>
<button id="back-to-top" onclick="scrollToTop()" title="Înapoi sus" style="position:fixed;bottom:32px;right:32px;width:44px;height:44px;background:var(--brown-dark);color:var(--gold);border:none;border-radius:50%;font-size:1.2rem;cursor:pointer;opacity:0;transform:translateY(16px);transition:opacity 0.3s,transform 0.3s;z-index:1000;display:flex;align-items:center;justify-content:center">↑</button>
<?php endif; ?>

<div class="page-wrapper">
    <div class="site-header">
        <h1 class="site-title"><a href="index.php">Lumea <span>Cărților</span></a></h1>
        <p class="site-tagline"><?= SITE_TAGLINE ?></p>
    </div>
    <nav class="site-nav">
        <ul>
            <li><a href="index.php"   class="<?= $activePage==='index'   ? 'active' : '' ?>">Acasă</a></li>
            <li><a href="carti.php"   class="<?= $activePage==='carti'   ? 'active' : '' ?>">Cărți</a></li>
            <li><a href="autori.php"  class="<?= $activePage==='autori'  ? 'active' : '' ?>">Autori</a></li>
            <li><a href="contact.php" class="<?= $activePage==='contact' ? 'active' : '' ?>">Contact</a></li>
            <?php if (!empty($_SESSION['admin_logged_in'])): ?>
            <li><a href="admin/" style="color:var(--gold)">⚙ Admin</a></li>
            <?php endif; ?>
        </ul>
    </nav>
    <main class="main-content">
