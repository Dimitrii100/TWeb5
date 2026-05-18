<?php
require_once 'config.php';

$pageTitle = 'Acasă';

// Preluăm ultimele 4 cărți din DB pentru lista de recomandări
$carti = db()->query(
    'SELECT c.titlu, a.nume AS autor, c.gen
     FROM carti c JOIN autori a ON c.autor_id = a.id
     ORDER BY c.id DESC LIMIT 4'
)->fetchAll();

$extraStyle = <<<CSS
<style>
    .hero-section { display: grid; grid-template-columns: 1fr 1fr; gap: 52px; align-items: center; margin-bottom: 64px; padding-bottom: 64px; border-bottom: 1px solid var(--parchment); }
    .hero-text h2 { font-family: 'Playfair Display', serif; font-size: clamp(1.8rem, 3vw, 2.6rem); font-weight: 700; color: var(--brown-dark); line-height: 1.2; margin-bottom: 20px; }
    .hero-text h2 em { color: var(--gold); font-style: italic; }
    .hero-text p { font-size: 1.1rem; color: var(--brown-dark); margin-bottom: 16px; font-weight: 300; }
    .book-visual { width: 100%; height: 320px; background: linear-gradient(135deg, var(--brown-dark), var(--brown-mid)); border-radius: 4px 12px 12px 4px; display: flex; align-items: center; justify-content: center; position: relative; box-shadow: -8px 8px 30px rgba(26,18,9,0.35); overflow: hidden; cursor: pointer; transition: transform 0.4s, box-shadow 0.4s; }
    .book-visual:hover { transform: rotate(-1deg) scale(1.02); box-shadow: -12px 14px 40px rgba(26,18,9,0.45); }
    .book-visual::before { content:''; position:absolute; left:0; top:0; bottom:0; width:20px; background:linear-gradient(to right,rgba(0,0,0,0.4),transparent); }
    .book-visual::after { content:''; position:absolute; inset:12px; border:1px solid rgba(200,151,58,0.35); border-radius:2px 10px 10px 2px; pointer-events:none; }
    .book-icon { font-size: 80px; opacity: 0.35; user-select: none; }
    .book-title-overlay { position: absolute; bottom: 24px; left: 28px; right: 24px; }
    .book-title-overlay span { display: block; font-family: 'Playfair Display', serif; font-size: 1.4rem; font-weight: 700; color: var(--gold-light); line-height: 1.2; }
    .book-title-overlay small { font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.15em; color: var(--brown-light); opacity: 0.8; }
    .section-title { font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.2em; color: var(--brown-light); margin-bottom: 28px; padding-bottom: 12px; border-bottom: 1px solid var(--parchment); }
    .cards-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 28px; margin-bottom: 64px; }
    .card { background: var(--parchment); border: 1px solid rgba(122,79,58,0.15); border-radius: 8px; padding: 32px 24px; transition: transform 0.3s, box-shadow 0.3s; position: relative; overflow: hidden; }
    .card::before { content:''; position:absolute; top:0; left:0; right:0; height:3px; background:linear-gradient(90deg,var(--gold),var(--brown-light)); transform:scaleX(0); transition:transform 0.3s; }
    .card:hover { transform: translateY(-6px); box-shadow: 0 20px 50px var(--shadow); }
    .card:hover::before { transform: scaleX(1); }
    .card-icon { font-size: 2.2rem; margin-bottom: 16px; display: block; }
    .card h3 { font-family: 'Playfair Display', serif; font-size: 1.3rem; color: var(--brown-dark); margin-bottom: 10px; }
    .card p { font-size: 0.95rem; color: var(--brown-mid); line-height: 1.6; margin-bottom: 20px; }
    .card-link { font-size: 0.85rem; color: var(--gold); text-decoration: none; font-weight: 600; letter-spacing: 0.05em; transition: color 0.2s; }
    .card-link:hover { color: var(--brown-dark); }
    .quote-block { background: var(--parchment); border-left: 4px solid var(--gold); padding: 32px 40px; margin-bottom: 64px; border-radius: 0 8px 8px 0; }
    .quote-block blockquote { font-family: 'Playfair Display', serif; font-size: 1.25rem; font-style: italic; color: var(--brown-dark); line-height: 1.6; }
    .quote-block cite { display: block; margin-top: 16px; font-size: 0.85rem; letter-spacing: 0.12em; text-transform: uppercase; color: var(--gold-light); font-style: normal; font-weight: 600; }
    .book-item { display: flex; gap: 24px; padding: 24px 0; border-bottom: 1px solid rgba(122,79,58,0.15); align-items: flex-start; transition: background 0.2s, padding-left 0.2s; border-radius: 4px; }
    .book-item:hover { background: rgba(200,151,58,0.05); padding-left: 12px; }
    .book-item:last-child { border-bottom: none; }
    .book-num { font-family: 'Playfair Display', serif; font-size: 2rem; font-weight: 900; color: var(--gold); opacity: 0.5; min-width: 48px; line-height: 1; }
    .book-info h4 { font-family: 'Playfair Display', serif; font-size: 1.15rem; color: var(--brown-dark); margin-bottom: 4px; }
    .book-info p { font-size: 0.9rem; color: var(--brown-mid); }
    .book-info .tag { display: inline-block; padding: 2px 10px; background: var(--parchment); border: 1px solid var(--brown-light); border-radius: 20px; font-size: 0.75rem; color: var(--brown-mid); margin-top: 6px; letter-spacing: 0.05em; }
    .reveal { opacity: 0; transform: translateY(32px); transition: opacity 0.7s, transform 0.7s; }
    .reveal.revealed { opacity: 1; transform: translateY(0); }
    @media (max-width: 700px) { .hero-section { grid-template-columns: 1fr; } .cards-grid { grid-template-columns: 1fr; } }
</style>
CSS;

require_once 'partials/header.php';
?>

<div class="hero-section reveal">
    <div class="hero-text">
        <h2>Descoperă magia <em>paginilor</em> scrise</h2>
        <p>Cărțile sunt porți deschise spre lumi necunoscute, spre minți strălucite și spre versiuni mai bune ale noastre.</p>
        <p>Explorează colecția noastră de cărți clasice și contemporane, cunoaște autorii care au marcat literatura universală și găsește-ți următoarea lectură de suflet.</p>
    </div>
    <div class="hero-image">
        <div class="book-visual" id="hero-book" onclick="flipBook()">
            <div class="book-icon" id="book-icon">📖</div>
            <div class="book-title-overlay">
                <span id="book-overlay-title">Opera Omnia</span>
                <small id="book-overlay-sub">Biblioteca universală</small>
            </div>
        </div>
    </div>
</div>

<div class="section-title reveal" style="transition-delay:0.1s">Explorează</div>
<div class="cards-grid">
    <div class="card reveal" style="transition-delay:0.15s">
        <div class="card-icon">📚</div>
        <h3>Cărți</h3>
        <p>De la romane clasice la proză contemporană — o selecție vastă pentru orice gust literar.</p>
        <a href="carti.php" class="card-link">Răsfoiește →</a>
    </div>
    <div class="card reveal" style="transition-delay:0.25s">
        <div class="card-icon">✒️</div>
        <h3>Autori</h3>
        <p>Cunoaște scriitorii care au transformat cuvintele în capodopere literare nemuritoare.</p>
        <a href="autori.php" class="card-link">Descoperă →</a>
    </div>
    <div class="card reveal" style="transition-delay:0.35s">
        <div class="card-icon">✉️</div>
        <h3>Contact</h3>
        <p>Ai o recomandare sau o întrebare? Suntem bucuroși să discutăm despre cărți cu tine.</p>
        <a href="contact.php" class="card-link">Scrie-ne →</a>
    </div>
</div>

<div class="quote-block reveal">
    <blockquote id="quote-text">„O carte este un vis pe care îl ții în mâini. Fiecare pagină este o invitație de a vedea lumea prin ochii altcuiva."</blockquote>
    <cite>— <span id="quote-author">Aforism literar</span></cite>
</div>

<div class="featured-list reveal">
    <div class="section-title">Recomandări literare — din baza de date</div>
    <?php foreach ($carti as $i => $carte): ?>
    <div class="book-item">
        <div class="book-num"><?= str_pad($i + 1, 2, '0', STR_PAD_LEFT) ?></div>
        <div class="book-info">
            <h4><?= htmlspecialchars($carte['titlu']) ?> — <?= htmlspecialchars($carte['autor']) ?></h4>
            <span class="tag"><?= htmlspecialchars($carte['gen']) ?></span>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?php require_once 'partials/footer.php'; ?>
