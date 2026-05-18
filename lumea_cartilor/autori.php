<?php
require_once 'config.php';

$pageTitle = 'Autori';

// Toți autorii + numărul de cărți al fiecăruia
$autori = db()->query(
    'SELECT a.*, COUNT(c.id) AS nr_carti
     FROM autori a LEFT JOIN carti c ON c.autor_id = a.id
     GROUP BY a.id ORDER BY a.id'
)->fetchAll();

// Cărțile fiecărui autor (indexed după autor_id)
$cartiByAutor = [];
$rows = db()->query('SELECT autor_id, titlu FROM carti ORDER BY id')->fetchAll();
foreach ($rows as $r) {
    $cartiByAutor[$r['autor_id']][] = $r['titlu'];
}

$extraStyle = <<<CSS
<style>
    .page-hero { text-align:center; margin-bottom:56px; padding-bottom:48px; border-bottom:1px solid var(--parchment); animation:fadeInUp 0.6s ease both; }
    .page-hero h2 { font-family:'Playfair Display',serif; font-size:clamp(2rem,4vw,3rem); color:var(--brown-dark); margin-bottom:16px; }
    .page-hero p { max-width:600px; margin:0 auto; color:var(--brown-mid); font-size:1.05rem; font-style:italic; }
    .authors-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(320px,1fr)); gap:36px; margin-bottom:64px; }
    .author-card { background:var(--parchment); border:1px solid rgba(122,79,58,0.2); border-radius:8px; padding:32px 28px; position:relative; overflow:hidden; cursor:pointer; opacity:0; transform:translateY(28px); }
    .author-card.revealed { opacity:1; transform:translateY(0); transition:opacity 0.6s,transform 0.6s,box-shadow 0.3s; }
    .author-card::before { content:''; position:absolute; top:0; left:0; right:0; height:3px; background:linear-gradient(90deg,var(--gold),var(--brown-light)); }
    .author-card:hover { box-shadow:0 20px 50px var(--shadow); }
    .author-avatar { width:72px; height:72px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:2rem; margin-bottom:16px; transition:transform 0.4s; }
    .author-card:hover .author-avatar { transform:rotate(10deg) scale(1.1); }
    .author-avatar.a1{background:linear-gradient(135deg,#2d1b0e,#7a4f3a)}
    .author-avatar.a2{background:linear-gradient(135deg,#1b2d0e,#4f7a3a)}
    .author-avatar.a3{background:linear-gradient(135deg,#0e1b2d,#3a4f7a)}
    .author-avatar.a4{background:linear-gradient(135deg,#2d0e1b,#7a3a4f)}
    .author-card h3 { font-family:'Playfair Display',serif; font-size:1.3rem; color:var(--brown-dark); margin-bottom:4px; }
    .author-years { font-size:0.82rem; color:var(--gold); letter-spacing:0.1em; font-style:italic; margin-bottom:14px; }
    .author-bio { font-size:0.95rem; color:var(--brown-mid); line-height:1.6; margin-bottom:16px; }
    .author-extra { display:none; font-size:0.88rem; color:var(--brown-mid); border-top:1px solid rgba(200,151,58,0.2); padding-top:12px; margin-top:4px; font-style:italic; }
    .author-card.expanded .author-extra { display:block; animation:fadeInUp 0.3s ease; }
    .toggle-hint { font-size:0.75rem; color:var(--gold); letter-spacing:0.08em; text-transform:uppercase; margin-top:12px; opacity:0.8; }
    .author-works { display:flex; flex-wrap:wrap; gap:8px; }
    .author-work-tag { padding:3px 12px; background:rgba(200,151,58,0.1); border:1px solid rgba(200,151,58,0.3); border-radius:20px; font-size:0.78rem; color:var(--brown-mid); font-style:italic; transition:background 0.2s; }
    .author-work-tag:hover { background:rgba(200,151,58,0.25); }
    .quote-strip { background:linear-gradient(135deg,var(--brown-dark),#5c3320); color:var(--parchment); padding:40px 48px; border-radius:8px; text-align:center; margin-bottom:48px; }
    .quote-strip p { font-family:'Playfair Display',serif; font-size:1.3rem; font-style:italic; color:var(--gold-light); }
    .quote-strip cite { display:block; margin-top:12px; font-size:0.82rem; letter-spacing:0.12em; text-transform:uppercase; color:var(--brown-light); font-style:normal; }
    @media (max-width:700px){.authors-grid{grid-template-columns:1fr}}
</style>
CSS;

require_once 'partials/header.php';
?>

<div class="page-hero">
    <h2>Autori</h2>
    <p>Autorii dau viață cărților prin ideile lor. Ei sunt arhitecții lumilor imaginare și cronicarii realității.</p>
</div>

<div class="authors-grid" id="authors-grid">
    <?php foreach ($autori as $autor): ?>
    <div class="author-card" onclick="toggleAuthor(this)">
        <div class="author-avatar <?= htmlspecialchars($autor['avatar_cls']) ?>">✒</div>
        <h3><?= htmlspecialchars($autor['nume']) ?></h3>
        <div class="author-years"><?= htmlspecialchars($autor['ani_viata']) ?></div>
        <p class="author-bio"><?= htmlspecialchars($autor['bio']) ?></p>
        <?php if ($autor['bio_extra']): ?>
        <div class="author-extra"><?= htmlspecialchars($autor['bio_extra']) ?></div>
        <?php endif; ?>
        <div class="author-works">
            <?php foreach ($cartiByAutor[$autor['id']] ?? [] as $titlu): ?>
            <span class="author-work-tag"><?= htmlspecialchars($titlu) ?></span>
            <?php endforeach; ?>
        </div>
        <div class="toggle-hint">↓ Click pentru mai multe detalii</div>
    </div>
    <?php endforeach; ?>
</div>

<div class="quote-strip">
    <p>„Scriitorul este un om care a descoperit că literatura poate fi o formă de luptă, nu numai o formă de artă."</p>
    <cite>— Aforism despre scriitori</cite>
</div>

<?php require_once 'partials/footer.php'; ?>
