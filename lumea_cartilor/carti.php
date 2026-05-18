<?php
require_once 'config.php';

$pageTitle = 'Cărți';

$stats = db()->query(
    'SELECT COUNT(*) AS total_carti,
            COUNT(DISTINCT gen) AS total_genuri,
            COUNT(DISTINCT autor_id) AS total_autori
     FROM carti'
)->fetch();

$genuri = db()->query('SELECT DISTINCT gen FROM carti ORDER BY gen')->fetchAll(PDO::FETCH_COLUMN);

$carti = db()->query(
    'SELECT c.*, a.nume AS autor_nume
     FROM carti c JOIN autori a ON c.autor_id = a.id
     ORDER BY c.id'
)->fetchAll();

$extraStyle = <<<CSS
<style>
    .page-hero { text-align:center; margin-bottom:56px; padding-bottom:48px; border-bottom:1px solid var(--parchment); animation: fadeInUp 0.6s ease both; }
    .page-hero h2 { font-family:'Playfair Display',serif; font-size:clamp(2rem,4vw,3rem); color:var(--brown-dark); margin-bottom:16px; }
    .page-hero p { max-width:600px; margin:0 auto; color:var(--brown-mid); font-size:1.05rem; font-style:italic; }
    .search-bar { display:flex; gap:12px; margin-bottom:24px; max-width:500px; }
    .search-bar input { flex:1; padding:10px 16px; border:1px solid rgba(122,79,58,0.3); border-radius:6px; background:var(--parchment); font-family:'Crimson Pro',serif; font-size:1rem; color:var(--ink); outline:none; transition:border-color 0.2s,box-shadow 0.2s; }
    .search-bar input:focus { border-color:var(--gold); box-shadow:0 0 0 3px rgba(200,151,58,0.15); }
    .genre-nav { display:flex; gap:12px; flex-wrap:wrap; margin-bottom:40px; }
    .genre-tag { padding:6px 20px; border:1px solid var(--brown-light); border-radius:30px; font-size:0.85rem; color:var(--brown-mid); text-decoration:none; letter-spacing:0.05em; cursor:pointer; transition:all 0.2s; background:none; font-family:'Crimson Pro',serif; }
    .genre-tag:hover { background:var(--brown-dark); color:var(--cream); border-color:var(--brown-dark); }
    .genre-tag.active { background:var(--gold); color:var(--brown-dark); border-color:var(--gold); font-weight:600; }
    .info-block { background:var(--brown-dark); color:var(--parchment); padding:40px 48px; border-radius:8px; display:grid; grid-template-columns:1fr 1fr 1fr; gap:32px; margin-bottom:48px; text-align:center; }
    .info-stat .num { font-family:'Playfair Display',serif; font-size:2.8rem; font-weight:900; color:var(--gold); line-height:1; display:block; }
    .info-stat .label { font-size:0.85rem; letter-spacing:0.1em; text-transform:uppercase; color:var(--brown-light); margin-top:6px; display:block; }
    .books-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(280px,1fr)); gap:32px; margin-bottom:64px; transition:opacity 0.2s; }
    .book-card { background:var(--parchment); border:1px solid rgba(122,79,58,0.2); border-radius:8px; overflow:hidden; transition:transform 0.3s,box-shadow 0.3s; }
    .book-card:hover { transform:translateY(-6px); box-shadow:0 20px 50px var(--shadow); }
    .book-cover { height:180px; display:flex; align-items:center; justify-content:center; font-size:3.5rem; position:relative; overflow:hidden; }
    .book-cover.c1{background:linear-gradient(135deg,#2d1b0e,#5c3320)}
    .book-cover.c2{background:linear-gradient(135deg,#0e2d1b,#1f5c33)}
    .book-cover.c3{background:linear-gradient(135deg,#1b0e2d,#33205c)}
    .book-cover.c4{background:linear-gradient(135deg,#2d1b0e,#8b4513)}
    .book-cover.c5{background:linear-gradient(135deg,#0e1b2d,#1a3a5c)}
    .book-cover.c6{background:linear-gradient(135deg,#2d0e0e,#7a2020)}
    .book-cover::after { content:''; position:absolute; inset:10px; border:1px solid rgba(200,151,58,0.3); border-radius:3px; pointer-events:none; }
    .book-cover-tooltip { position:absolute; bottom:0; left:0; right:0; background:rgba(26,18,9,0.85); color:var(--gold-light); text-align:center; padding:8px; font-size:0.75rem; letter-spacing:0.1em; text-transform:uppercase; transform:translateY(100%); transition:transform 0.3s; }
    .book-card:hover .book-cover-tooltip { transform:translateY(0); }
    .book-body { padding:20px; }
    .book-body h3 { font-family:'Playfair Display',serif; font-size:1.1rem; color:var(--brown-dark); margin-bottom:4px; }
    .book-author { font-size:0.85rem; color:var(--gold); font-style:italic; margin-bottom:10px; }
    .book-desc { font-size:0.9rem; color:var(--brown-mid); line-height:1.55; margin-bottom:14px; }
    .book-genre-tag { display:inline-block; padding:3px 12px; background:rgba(200,151,58,0.12); border:1px solid rgba(200,151,58,0.3); border-radius:20px; font-size:0.75rem; color:var(--brown-mid); letter-spacing:0.05em; }
    .no-results { text-align:center; padding:48px; color:var(--brown-mid); font-style:italic; font-size:1.1rem; display:none; }
    @media (max-width:700px){.info-block{grid-template-columns:1fr}}
</style>
CSS;

require_once 'partials/header.php';
?>

<div class="page-hero">
    <h2>Cărți</h2>
    <p>Există multe tipuri de cărți: educative, artistice, științifice. Fiecare volum este o lume în sine, așteptând să fie descoperită.</p>
</div>

<div class="search-bar">
    <input type="text" id="search-input" placeholder="Caută titlu sau autor...">
</div>

<div class="genre-nav">
    <a class="genre-tag active" data-genre="Toate" href="#">Toate</a>
    <?php foreach ($genuri as $gen): ?>
    <a class="genre-tag" data-genre="<?= htmlspecialchars($gen) ?>" href="#"><?= htmlspecialchars($gen) ?></a>
    <?php endforeach; ?>
</div>

<div class="info-block">
    <div class="info-stat">
        <span class="num"><?= $stats['total_carti'] ?></span>
        <span class="label">Titluri în colecție</span>
    </div>
    <div class="info-stat">
        <span class="num"><?= $stats['total_genuri'] ?></span>
        <span class="label">Genuri literare</span>
    </div>
    <div class="info-stat">
        <span class="num"><?= $stats['total_autori'] ?></span>
        <span class="label">Autori reprezentați</span>
    </div>
</div>

<div id="no-results" class="no-results">📚 Nicio carte găsită.</div>
<div class="books-grid" id="books-grid">
    <?php foreach ($carti as $carte): ?>
    <div class="book-card">
        <div class="book-cover <?= htmlspecialchars($carte['cover_cls']) ?>">
            📖
            <div class="book-cover-tooltip">Apasă pentru detalii</div>
        </div>
        <div class="book-body">
            <h3><?= htmlspecialchars($carte['titlu']) ?></h3>
            <div class="book-author"><?= htmlspecialchars($carte['autor_nume']) ?></div>
            <p class="book-desc"><?= htmlspecialchars($carte['descriere']) ?></p>
            <span class="book-genre-tag"><?= htmlspecialchars($carte['gen']) ?></span>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<script>
var ajaxTimer = null;
var activeGenre = 'Toate';

// Butoane gen
document.querySelectorAll('.genre-tag').forEach(function(btn) {
    btn.addEventListener('click', function(e) {
        e.preventDefault();
        document.querySelectorAll('.genre-tag').forEach(function(b) { b.classList.remove('active'); });
        btn.classList.add('active');
        activeGenre = btn.getAttribute('data-genre');
        loadCarti();
    });
});

// Căutare
document.getElementById('search-input').addEventListener('input', function() {
    clearTimeout(ajaxTimer);
    ajaxTimer = setTimeout(loadCarti, 300);
});

function loadCarti() {
    var query = document.getElementById('search-input').value.trim();
    var grid = document.getElementById('books-grid');
    grid.style.opacity = '0.4';

    var url = 'ajax_carti.php?';
    if (activeGenre && activeGenre !== 'Toate') url += 'gen=' + encodeURIComponent(activeGenre) + '&';
    if (query) url += 'cauta=' + encodeURIComponent(query);

    fetch(url)
        .then(function(r) { return r.json(); })
        .then(function(data) {
            grid.style.opacity = '1';
            var noResults = document.getElementById('no-results');

            if (!data.carti || data.carti.length === 0) {
                grid.innerHTML = '';
                noResults.style.display = 'block';
                return;
            }
            noResults.style.display = 'none';

            grid.innerHTML = data.carti.map(function(c) {
                return '<div class="book-card">' +
                    '<div class="book-cover ' + c.cover_cls + '">📖' +
                    '<div class="book-cover-tooltip">Apasă pentru detalii</div></div>' +
                    '<div class="book-body">' +
                    '<h3>' + escHtml(c.titlu) + '</h3>' +
                    '<div class="book-author">' + escHtml(c.autor_nume) + '</div>' +
                    '<p class="book-desc">' + escHtml(c.descriere) + '</p>' +
                    '<span class="book-genre-tag">' + escHtml(c.gen) + '</span>' +
                    '</div></div>';
            }).join('');
        })
        .catch(function() { grid.style.opacity = '1'; });
}

function escHtml(s) {
    return (s || '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}
</script>

<?php require_once 'partials/footer.php'; ?>
