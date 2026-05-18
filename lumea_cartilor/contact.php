<?php
require_once 'config.php';

$pageTitle = 'Contact';

$subjectLabels = [
    'recomandare' => 'Recomandare de carte',
    'informatie'  => 'Solicitare informații',
    'colaborare'  => 'Propunere de colaborare',
    'altele'      => 'Altele',
];

$extraStyle = <<<CSS
<style>
    .page-hero { text-align:center; margin-bottom:56px; animation:fadeInUp 0.6s ease both; }
    .page-hero h2 { font-family:'Playfair Display',serif; font-size:clamp(2rem,4vw,3rem); color:var(--brown-dark); margin-bottom:16px; }
    .page-hero p { max-width:580px; margin:0 auto; color:var(--brown-mid); font-size:1.05rem; font-style:italic; }
    .contact-layout { display:grid; grid-template-columns:1fr 1fr; gap:52px; align-items:start; animation:fadeInUp 0.7s ease 0.1s both; }
    .contact-info-block { background:var(--brown-dark); color:var(--parchment); padding:40px; border-radius:8px; }
    .contact-info-block h3 { font-family:'Playfair Display',serif; font-size:1.5rem; color:var(--gold-light); margin-bottom:28px; }
    .contact-item { display:flex; align-items:flex-start; gap:16px; margin-bottom:24px; padding-bottom:24px; border-bottom:1px solid rgba(200,151,58,0.15); }
    .contact-item:last-child { border-bottom:none; margin-bottom:0; padding-bottom:0; }
    .contact-icon { font-size:1.5rem; flex-shrink:0; margin-top:2px; }
    .contact-item-text strong { display:block; font-size:0.75rem; letter-spacing:0.15em; text-transform:uppercase; color:var(--gold); margin-bottom:4px; }
    .contact-item-text a { color:var(--parchment); text-decoration:none; font-size:1rem; transition:color 0.2s; }
    .contact-item-text a:hover { color:var(--gold-light); }
    .contact-item-text p { color:var(--parchment); font-size:1rem; }
    .contact-form-block h3 { font-family:'Playfair Display',serif; font-size:1.5rem; color:var(--brown-dark); margin-bottom:28px; }
    .form-group { margin-bottom:20px; position:relative; }
    .form-group label { display:block; font-size:0.82rem; letter-spacing:0.12em; text-transform:uppercase; color:var(--brown-mid); font-weight:600; margin-bottom:8px; }
    .form-group input,.form-group textarea,.form-group select { width:100%; padding:12px 16px; background:var(--parchment); border:1px solid rgba(122,79,58,0.3); border-radius:6px; font-family:'Crimson Pro',serif; font-size:1rem; color:var(--ink); transition:border-color 0.2s,box-shadow 0.2s; outline:none; }
    .form-group input:focus,.form-group textarea:focus,.form-group select:focus { border-color:var(--gold); box-shadow:0 0 0 3px rgba(200,151,58,0.15); }
    .form-group input.error,.form-group textarea.error,.form-group select.error { border-color:var(--red-accent); box-shadow:0 0 0 3px rgba(139,32,32,0.12); }
    .form-group input.valid,.form-group textarea.valid,.form-group select.valid { border-color:var(--green-ok); }
    .form-group textarea { height:130px; resize:vertical; }
    .field-error { color:var(--red-accent); font-size:0.82rem; margin-top:6px; font-style:italic; display:none; }
    .field-error.visible { display:block; }
    .char-counter { font-size:0.78rem; color:var(--brown-mid); text-align:right; margin-top:4px; opacity:0.7; }
    .char-counter.warning { color:var(--red-accent); }
    .submit-btn { display:inline-block; padding:14px 40px; background:var(--brown-dark); color:var(--parchment); border:none; border-radius:6px; font-family:'Crimson Pro',serif; font-size:1rem; font-weight:600; letter-spacing:0.1em; text-transform:uppercase; cursor:pointer; transition:background 0.3s,transform 0.2s; }
    .submit-btn:hover:not(:disabled) { background:var(--gold); color:var(--brown-dark); transform:translateY(-2px); }
    .submit-btn:disabled { opacity:0.6; cursor:not-allowed; }
    .success-message { display:none; }
    .success-message.visible { display:block; }
    .success-box { background:linear-gradient(135deg,#1a3a1a,#2a6a2a); color:#d4f0d4; padding:36px 40px; border-radius:8px; text-align:center; }
    .success-box .success-icon { font-size:3rem; margin-bottom:16px; display:block; }
    .success-box h3 { font-family:'Playfair Display',serif; font-size:1.6rem; color:#a8e0a8; margin-bottom:12px; }
    .success-box p { font-size:1rem; opacity:0.9; }
    .summary-content { background:rgba(0,0,0,0.2); border-radius:6px; padding:16px 20px; margin:16px 0; text-align:left; font-size:0.9rem; line-height:1.8; }
    .ornament { text-align:center; font-size:1.5rem; color:var(--gold); opacity:0.5; margin:56px 0; letter-spacing:1rem; }
    @media (max-width:700px){.contact-layout{grid-template-columns:1fr}}
</style>
CSS;

require_once 'partials/header.php';
?>

<div class="page-hero">
    <h2>Contact</h2>
    <p>Suntem bucuroși să discutăm despre cărți, autori și literatură. Scrie-ne oricând!</p>
</div>

<div class="contact-layout">

    <div class="contact-info-block">
        <h3>Informații de contact</h3>
        <div class="contact-item">
            <div class="contact-icon">✉</div>
            <div class="contact-item-text">
                <strong>Email</strong>
                <a href="mailto:contact@lumeacartilor.ro">contact@lumeacartilor.ro</a>
            </div>
        </div>
        <div class="contact-item">
            <div class="contact-icon">☎</div>
            <div class="contact-item-text">
                <strong>Telefon</strong>
                <a href="tel:060000000">060 000 000</a>
            </div>
        </div>
        <div class="contact-item">
            <div class="contact-icon">🕐</div>
            <div class="contact-item-text">
                <strong>Program</strong>
                <p>Luni – Vineri: 9:00 – 18:00</p>
            </div>
        </div>
        <div class="contact-item">
            <div class="contact-icon">📍</div>
            <div class="contact-item-text">
                <strong>Adresă</strong>
                <p>Strada Cărților nr. 1, Chișinău</p>
            </div>
        </div>
    </div>

    <div class="contact-form-block">
        <h3>Trimite-ne un mesaj</h3>

        <!-- Formular — trimitere prin AJAX, fără reload pagină -->
        <div id="contact-form">
            <div class="form-group">
                <label for="name">Numele tău *</label>
                <input type="text" id="name" name="name" placeholder="Ion Popescu">
                <div class="field-error" id="name-error">Numele este obligatoriu (minim 3 caractere).</div>
            </div>

            <div class="form-group">
                <label for="email">Adresa de email *</label>
                <input type="email" id="email" name="email" placeholder="ion@email.com">
                <div class="field-error" id="email-error">Introduceți o adresă de email validă.</div>
            </div>

            <div class="form-group">
                <label for="phone">Telefon (opțional)</label>
                <input type="tel" id="phone" name="phone" placeholder="060 000 000">
                <div class="field-error" id="phone-error">Numărul trebuie să conțină 9 cifre.</div>
            </div>

            <div class="form-group">
                <label for="subject">Subiect *</label>
                <select id="subject" name="subject">
                    <option value="">Alege un subiect...</option>
                    <?php foreach ($subjectLabels as $val => $label): ?>
                    <option value="<?= $val ?>"><?= htmlspecialchars($label) ?></option>
                    <?php endforeach; ?>
                </select>
                <div class="field-error" id="subject-error">Vă rugăm alegeți un subiect.</div>
            </div>

            <div class="form-group">
                <label for="message">Mesajul tău * <span style="font-weight:300;font-style:italic">(minim 20 caractere)</span></label>
                <textarea id="message" name="message" placeholder="Scrie mesajul tău aici..."></textarea>
                <div class="char-counter" id="char-counter">0 / 500 caractere</div>
                <div class="field-error" id="message-error">Mesajul trebuie să conțină cel puțin 20 de caractere.</div>
            </div>

            <button type="button" class="submit-btn" id="submit-btn" onclick="validateAndSubmit()">
                Trimite mesajul →
            </button>
        </div>

        <!-- Confirmare afișată de JS după AJAX reușit -->
        <div id="success-message" class="success-message">
            <div class="success-box">
                <span class="success-icon">📬</span>
                <h3>Mesaj trimis cu succes!</h3>
                <p>Mulțumim! Îți vom răspunde în cel mai scurt timp.</p>
                <div class="summary-content" id="summary-content"></div>
                <p style="margin-top:16px">
                    <a href="#" onclick="resetForm(); return false;" style="color:#a8e0a8">← Trimite alt mesaj</a>
                </p>
            </div>
        </div>
    </div>
</div>

<div class="ornament">✦ ✦ ✦</div>

<?php require_once 'partials/footer.php'; ?>
