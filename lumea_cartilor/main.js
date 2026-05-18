/* ========================================================
   JAVASCRIPT — main.js (cu AJAX real)
   Conține JS pentru: index.php, carti.php, autori.php, contact.php
   ======================================================== */

/* --------------------------------------------------------
   HELPER: rulează o funcție doar dacă elementul există
-------------------------------------------------------- */
function ifExists(selector, fn) {
    var el = typeof selector === 'string' ? document.querySelector(selector) : selector;
    if (el) fn(el);
}

/* ========================================================
   INDEX.PHP
   ======================================================== */

/* -------------------------------------------------------
   EFECT 1: BARA DE PROGRES LA SCROLL
------------------------------------------------------- */
ifExists('#reading-progress', function() {
    function updateReadingProgress() {
        var scrollTop = document.documentElement.scrollTop || document.body.scrollTop;
        var scrollHeight = document.documentElement.scrollHeight - document.documentElement.clientHeight;
        var progress = scrollHeight > 0 ? (scrollTop / scrollHeight) * 100 : 0;
        document.getElementById('reading-progress').style.width = progress + '%';
    }
    window.addEventListener('scroll', updateReadingProgress);
});

/* -------------------------------------------------------
   EFECT 2: BUTON "ÎNAPOI SUS"
------------------------------------------------------- */
ifExists('#back-to-top', function() {
    window.addEventListener('scroll', function() {
        var btn = document.getElementById('back-to-top');
        if (window.pageYOffset > 300) {
            btn.style.opacity = '1';
            btn.style.transform = 'translateY(0)';
        } else {
            btn.style.opacity = '0';
            btn.style.transform = 'translateY(16px)';
        }
    });
});

function scrollToTop() {
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

/* -------------------------------------------------------
   EFECT 3: SCROLL REVEAL
------------------------------------------------------- */
(function() {
    var revealElements = document.querySelectorAll('.reveal');
    if (!revealElements.length) return;

    var observer = new IntersectionObserver(function(entries) {
        entries.forEach(function(entry) {
            if (entry.isIntersecting) {
                entry.target.classList.add('revealed');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1 });

    revealElements.forEach(function(el) { observer.observe(el); });
})();

/* -------------------------------------------------------
   EFECT 4: CARTE INTERACTIVĂ — hero
------------------------------------------------------- */
var books = [
    { icon: '📖', title: 'Opera Omnia', sub: 'Biblioteca universală' },
    { icon: '📚', title: 'Moromeții', sub: 'Marin Preda' },
    { icon: '📘', title: 'Enigma Otiliei', sub: 'George Călinescu' },
    { icon: '📗', title: 'Ion', sub: 'Liviu Rebreanu' },
    { icon: '📙', title: 'Luceafărul', sub: 'Mihai Eminescu' },
    { icon: '📕', title: 'O scrisoare pierdută', sub: 'I. L. Caragiale' }
];
var currentBook = 0;

function flipBook() {
    var bookEl = document.getElementById('hero-book');
    if (!bookEl) return;
    currentBook = (currentBook + 1) % books.length;
    var book = books[currentBook];

    bookEl.style.transform = 'rotateY(90deg) scale(0.9)';
    bookEl.style.transition = 'transform 0.2s ease';

    setTimeout(function() {
        document.getElementById('book-icon').textContent = book.icon;
        document.getElementById('book-overlay-title').textContent = book.title;
        document.getElementById('book-overlay-sub').textContent = book.sub;
        bookEl.style.transform = 'rotateY(0deg) scale(1)';
    }, 200);
}

/* -------------------------------------------------------
   EFECT 5: ROTIRE CITAT
------------------------------------------------------- */
(function() {
    if (!document.getElementById('quote-text')) return;

    var quotes = [
        { text: '„O carte este un vis pe care îl ții în mâini."', author: 'Aforism literar' },
        { text: '„Nu există prieten mai loial decât o carte."', author: 'Ernest Hemingway' },
        { text: '„Cine citește trăiește de o mie de ori."', author: 'Umberto Eco' },
        { text: '„O cameră fără cărți este ca un corp fără suflet."', author: 'Marcus Tullius Cicero' },
        { text: '„Cărțile sunt cea mai liniștită și mai constantă dintre prietenii."', author: 'Charles W. Eliot' }
    ];
    var currentQuote = 0;

    function rotateQuote() {
        currentQuote = (currentQuote + 1) % quotes.length;
        var q = quotes[currentQuote];
        var textEl = document.getElementById('quote-text');
        var authEl = document.getElementById('quote-author');

        textEl.style.transition = 'opacity 0.5s';
        textEl.style.opacity = '0';
        authEl.style.opacity = '0';

        setTimeout(function() {
            textEl.textContent = q.text;
            authEl.textContent = q.author;
            textEl.style.opacity = '1';
            authEl.style.opacity = '1';
        }, 500);
    }

    setInterval(rotateQuote, 8000);
})();

/* -------------------------------------------------------
   EFECT 6: HOVER PE CĂRȚILE DIN LISTĂ
------------------------------------------------------- */
document.querySelectorAll('.book-item').forEach(function(item) {
    var num = item.querySelector('.book-num');
    if (!num) return;
    item.addEventListener('mouseenter', function() {
        num.style.opacity = '1';
        num.style.transform = 'scale(1.2)';
        num.style.transition = 'all 0.3s ease';
    });
    item.addEventListener('mouseleave', function() {
        num.style.opacity = '0.5';
        num.style.transform = 'scale(1)';
    });
});

/* -------------------------------------------------------
   EFECT 7: SALUT DINAMIC bazat pe ora zilei
------------------------------------------------------- */
(function() {
    var tagline = document.querySelector('.site-tagline');
    if (!tagline) return;

    var hour = new Date().getHours();
    var greeting;
    if (hour >= 5 && hour < 12)       greeting = 'Bună dimineața, cititorule! ·';
    else if (hour >= 12 && hour < 18)  greeting = 'Bună ziua, cititorule! ·';
    else if (hour >= 18 && hour < 22)  greeting = 'Bună seara, cititorule! ·';
    else                               greeting = 'Noapte bună, cititorule! ·';

    tagline.textContent = greeting + ' Cunoaștere · Imaginație · Cultură';
})();

/* ========================================================
   CARTI.PHP — AJAX REAL
   ======================================================== */

/* -------------------------------------------------------
   CONTOR ANIMAT pentru statistici
------------------------------------------------------- */
(function() {
    var infoBlock = document.querySelector('.info-block');
    if (!infoBlock) return;

    var countersStarted = false;

    function animateCounter(el, target, suffix) {
        if (!el) return;
        var duration = 1500;
        var startTime = null;

        function step(timestamp) {
            if (!startTime) startTime = timestamp;
            var progress = Math.min((timestamp - startTime) / duration, 1);
            var eased = 1 - Math.pow(1 - progress, 3);
            el.textContent = Math.floor(eased * target) + (suffix || '');
            if (progress < 1) requestAnimationFrame(step);
            else el.textContent = target + (suffix || '');
        }
        requestAnimationFrame(step);
    }

    var counterObserver = new IntersectionObserver(function(entries) {
        if (entries[0].isIntersecting && !countersStarted) {
            countersStarted = true;
            animateCounter(document.getElementById('cnt1'), parseInt(document.getElementById('cnt1').textContent) || 0, '');
            animateCounter(document.getElementById('cnt2'), parseInt(document.getElementById('cnt2').textContent) || 0, '');
            animateCounter(document.getElementById('cnt3'), parseInt(document.getElementById('cnt3').textContent) || 0, '');
        }
    }, { threshold: 0.3 });

    counterObserver.observe(infoBlock);
})();

/* -------------------------------------------------------
   AJAX — CĂUTARE + FILTRARE cărți în timp real
------------------------------------------------------- */
var ajaxTimer = null;
var activeGenre = 'Toate';

function filterGenre(genre) {
    activeGenre = genre;

    // Actualizăm butoanele active
    document.querySelectorAll('.genre-tag').forEach(function(btn) {
        btn.classList.toggle('active', btn.getAttribute('data-genre') === genre);
    });

    loadCartiAjax();
}

function filterBooks() {
    // Debounce: așteptăm 300ms după ultima tastare
    clearTimeout(ajaxTimer);
    ajaxTimer = setTimeout(loadCartiAjax, 300);
}

function loadCartiAjax() {
    var searchInput = document.getElementById('search-input');
    var query = searchInput ? searchInput.value.trim() : '';
    var grid  = document.getElementById('books-grid');
    if (!grid) return;

    // Indicator de încărcare
    grid.style.opacity = '0.4';

    var params = new URLSearchParams();
    if (activeGenre && activeGenre !== 'Toate') params.set('gen', activeGenre);
    if (query) params.set('cauta', query);

    fetch('ajax_carti.php?' + params.toString())
        .then(function(res) {
            if (!res.ok) throw new Error('Eroare server: ' + res.status);
            return res.json();
        })
        .then(function(data) {
            renderCarti(data.carti);
            grid.style.opacity = '1';
        })
        .catch(function(err) {
            console.error('AJAX carti error:', err);
            grid.style.opacity = '1';
        });
}

function renderCarti(carti) {
    var grid = document.getElementById('books-grid');
    var noResults = document.getElementById('no-results');
    if (!grid) return;

    if (!carti || carti.length === 0) {
        grid.innerHTML = '';
        if (noResults) noResults.style.display = 'block';
        return;
    }

    if (noResults) noResults.style.display = 'none';

    grid.innerHTML = carti.map(function(carte, i) {
        return '<div class="book-card" style="opacity:0;transform:translateY(16px);transition:opacity 0.35s ease ' + (i * 60) + 'ms,transform 0.35s ease ' + (i * 60) + 'ms">' +
            '<div class="book-cover ' + escHtml(carte.cover_cls) + '">' +
                '📖' +
                '<div class="book-cover-tooltip">Apasă pentru detalii</div>' +
            '</div>' +
            '<div class="book-body">' +
                '<h3>' + escHtml(carte.titlu) + '</h3>' +
                '<div class="book-author">' + escHtml(carte.autor_nume) + '</div>' +
                '<p class="book-desc">' + escHtml(carte.descriere) + '</p>' +
                '<span class="book-genre-tag">' + escHtml(carte.gen) + '</span>' +
            '</div>' +
        '</div>';
    }).join('');

    // Animare intrare staggered
    requestAnimationFrame(function() {
        grid.querySelectorAll('.book-card').forEach(function(card) {
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        });
    });
}

function escHtml(str) {
    if (!str) return '';
    return str.replace(/&/g, '&amp;')
              .replace(/</g, '&lt;')
              .replace(/>/g, '&gt;')
              .replace(/"/g, '&quot;');
}

// Inițializare butoane gen (la încărcarea paginii)
(function() {
    document.querySelectorAll('.genre-tag').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            var genre = btn.getAttribute('data-genre') || 'Toate';
            filterGenre(genre);
        });
    });
})();

/* ========================================================
   AUTORI.PHP
   ======================================================== */

/* -------------------------------------------------------
   SCROLL REVEAL — carduri apar în cascadă
------------------------------------------------------- */
(function() {
    var cards = document.querySelectorAll('.author-card');
    if (!cards.length) return;

    var observer = new IntersectionObserver(function(entries) {
        entries.forEach(function(entry) {
            if (entry.isIntersecting) {
                var idx = Array.from(cards).indexOf(entry.target);
                setTimeout(function() {
                    entry.target.classList.add('revealed');
                }, idx * 120);
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1 });

    cards.forEach(function(card) { observer.observe(card); });
})();

/* -------------------------------------------------------
   TOGGLE DETALII AUTOR — accordion
------------------------------------------------------- */
function toggleAuthor(card) {
    var isExpanded = card.classList.contains('expanded');
    var hint = card.querySelector('.toggle-hint');

    document.querySelectorAll('.author-card.expanded').forEach(function(c) {
        if (c !== card) {
            c.classList.remove('expanded');
            var h = c.querySelector('.toggle-hint');
            if (h) h.textContent = '↓ Click pentru mai multe detalii';
        }
    });

    if (isExpanded) {
        card.classList.remove('expanded');
        if (hint) hint.textContent = '↓ Click pentru mai multe detalii';
    } else {
        card.classList.add('expanded');
        if (hint) hint.textContent = '↑ Click pentru a restrânge';
    }
}

/* -------------------------------------------------------
   PARTICULE la hover pe taguri de opere
------------------------------------------------------- */
function spawnSparkles(el) {
    var rect = el.getBoundingClientRect();
    var scrollY = window.pageYOffset;

    for (var i = 0; i < 5; i++) {
        var spark = document.createElement('div');
        spark.textContent = '✦';
        spark.style.cssText = [
            'position:absolute', 'pointer-events:none',
            'font-size:' + (8 + Math.random() * 8) + 'px',
            'color:#c8973a',
            'left:' + (rect.left + Math.random() * rect.width) + 'px',
            'top:' + (rect.top + scrollY - 10) + 'px',
            'z-index:9999', 'opacity:1',
            'transition:all 0.7s ease', 'transform:translateY(0)'
        ].join(';');
        document.body.appendChild(spark);

        setTimeout(function(s) {
            s.style.opacity = '0';
            s.style.transform = 'translateY(-30px) scale(0.5)';
            setTimeout(function() { s.remove(); }, 700);
        }, 50, spark);
    }
}

document.querySelectorAll('.author-work-tag').forEach(function(tag) {
    tag.addEventListener('mouseenter', function(e) { spawnSparkles(e.currentTarget); });
});

/* -------------------------------------------------------
   TASTĂ 1-4 deschide cardul autorului
------------------------------------------------------- */
(function() {
    if (!document.querySelector('.author-card')) return;

    document.addEventListener('keydown', function(e) {
        var keys = { '1': 0, '2': 1, '3': 2, '4': 3 };
        if (keys[e.key] !== undefined) {
            var cards = document.querySelectorAll('.author-card');
            var card = cards[keys[e.key]];
            if (card) {
                toggleAuthor(card);
                card.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        }
    });
})();

/* ========================================================
   CONTACT.PHP — AJAX REAL
   ======================================================== */

/* -------------------------------------------------------
   UTILITĂȚI DE VALIDARE
------------------------------------------------------- */
function isValidEmail(email) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(email.trim());
}

function isValidPhone(phone) {
    var digits = phone.replace(/\s|-/g, '');
    return digits === '' || /^\d{9}$/.test(digits);
}

function setFieldState(inputId, errorId, isValid, isEmpty) {
    var input = document.getElementById(inputId);
    var error = document.getElementById(errorId);
    if (!input || !error) return;

    input.classList.remove('error', 'valid');
    error.textContent = '';
    error.classList.remove('visible');

    if (isEmpty || !isValid) {
        input.classList.add('error');
        error.classList.add('visible');
    } else {
        input.classList.add('valid');
    }
}

function setServerError(inputId, errorId, message) {
    var input = document.getElementById(inputId);
    var error = document.getElementById(errorId);
    if (!input || !error) return;
    input.classList.add('error');
    input.classList.remove('valid');
    error.textContent = message;
    error.classList.add('visible');
}

/* -------------------------------------------------------
   VALIDARE LA BLUR
------------------------------------------------------- */
(function() {
    var nameEl = document.getElementById('name');
    if (!nameEl) return;

    nameEl.addEventListener('blur', function() {
        var val = this.value.trim();
        setFieldState('name', 'name-error', val.length >= 3, val === '');
    });

    document.getElementById('email').addEventListener('blur', function() {
        var val = this.value.trim();
        setFieldState('email', 'email-error', isValidEmail(val), val === '');
    });

    document.getElementById('phone').addEventListener('blur', function() {
        var val = this.value.trim();
        if (val === '') {
            this.classList.remove('error', 'valid');
            document.getElementById('phone-error').classList.remove('visible');
        } else {
            setFieldState('phone', 'phone-error', isValidPhone(val), false);
        }
    });

    document.getElementById('subject').addEventListener('change', function() {
        setFieldState('subject', 'subject-error', this.value !== '', this.value === '');
    });

    document.getElementById('message').addEventListener('input', function() {
        var len = this.value.length;
        var counter = document.getElementById('char-counter');
        if (counter) {
            counter.textContent = len + ' / 500 caractere';
            counter.classList.toggle('warning', len > 450);
        }
        if (len > 0) setFieldState('message', 'message-error', len >= 20, false);
    });
})();

/* -------------------------------------------------------
   AJAX — TRIMITERE FORMULAR CONTACT
------------------------------------------------------- */
function validateAndSubmit() {
    var name    = document.getElementById('name').value.trim();
    var email   = document.getElementById('email').value.trim();
    var phone   = document.getElementById('phone').value.trim();
    var subject = document.getElementById('subject').value;
    var message = document.getElementById('message').value.trim();
    var isOk = true;

    // Validare client-side
    if (name === '')          { setFieldState('name', 'name-error', false, true);    isOk = false; }
    else if (name.length < 3) { setFieldState('name', 'name-error', false, false);   isOk = false; }
    else                      { setFieldState('name', 'name-error', true, false); }

    if (email === '')              { setFieldState('email', 'email-error', false, true);  isOk = false; }
    else if (!isValidEmail(email)) { setFieldState('email', 'email-error', false, false); isOk = false; }
    else                           { setFieldState('email', 'email-error', true, false); }

    if (phone !== '' && !isValidPhone(phone)) {
        setFieldState('phone', 'phone-error', false, false); isOk = false;
    }

    if (subject === '') { setFieldState('subject', 'subject-error', false, true);  isOk = false; }
    else                { setFieldState('subject', 'subject-error', true, false); }

    if (message === '')          { setFieldState('message', 'message-error', false, true);  isOk = false; }
    else if (message.length < 20){ setFieldState('message', 'message-error', false, false); isOk = false; }
    else                         { setFieldState('message', 'message-error', true, false); }

    if (!isOk) return;

    // Trimitere AJAX spre ajax_contact.php
    var btn = document.getElementById('submit-btn');
    btn.disabled = true;
    btn.textContent = 'Se trimite...';

    var formData = new FormData();
    formData.append('name',    name);
    formData.append('email',   email);
    formData.append('phone',   phone);
    formData.append('subject', subject);
    formData.append('message', message);

    fetch('ajax_contact.php', {
        method: 'POST',
        body: formData
    })
    .then(function(res) {
        if (!res.ok) throw new Error('Eroare server: ' + res.status);
        return res.json();
    })
    .then(function(data) {
        if (data.status === 'ok') {
            showSuccess(name, email, phone, subject, message);
        } else if (data.errors) {
            // Erori de la server — le afișăm pe câmpuri
            Object.keys(data.errors).forEach(function(field) {
                setServerError(field, field + '-error', data.errors[field]);
            });
            btn.disabled = false;
            btn.textContent = 'Trimite mesajul →';
        } else {
            alert('Eroare: ' + (data.message || 'Mesajul nu a putut fi trimis.'));
            btn.disabled = false;
            btn.textContent = 'Trimite mesajul →';
        }
    })
    .catch(function(err) {
        console.error('AJAX contact error:', err);
        alert('Eroare de rețea. Verificați conexiunea și încercați din nou.');
        btn.disabled = false;
        btn.textContent = 'Trimite mesajul →';
    });
}

/* -------------------------------------------------------
   AFIȘARE CONFIRMARE
------------------------------------------------------- */
var subjectLabels = {
    'recomandare': 'Recomandare de carte',
    'informatie':  'Solicitare informații',
    'colaborare':  'Propunere de colaborare',
    'altele':      'Altele'
};

function escapeHtml(text) {
    var div = document.createElement('div');
    div.appendChild(document.createTextNode(text));
    return div.innerHTML;
}

function showSuccess(name, email, phone, subject, message) {
    var now = new Date();
    var dateStr = now.toLocaleDateString('ro-RO', { day: '2-digit', month: 'long', year: 'numeric' });
    var timeStr = now.toLocaleTimeString('ro-RO', { hour: '2-digit', minute: '2-digit' });

    var summary = '<strong>Nume:</strong> ' + escapeHtml(name) + '<br>' +
                  '<strong>Email:</strong> ' + escapeHtml(email) + '<br>';
    if (phone) summary += '<strong>Telefon:</strong> ' + escapeHtml(phone) + '<br>';
    summary += '<strong>Subiect:</strong> ' + (subjectLabels[subject] || subject) + '<br>' +
               '<strong>Mesaj:</strong> ' + escapeHtml(message.substring(0, 120)) +
               (message.length > 120 ? '…' : '') + '<br>' +
               '<strong>Trimis la:</strong> ' + dateStr + ', ora ' + timeStr;

    var summaryEl = document.getElementById('summary-content');
    if (summaryEl) summaryEl.innerHTML = summary;

    var formEl = document.getElementById('contact-form');
    if (formEl) formEl.style.display = 'none';

    var successEl = document.getElementById('success-message');
    if (successEl) {
        successEl.classList.add('visible');
        successEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
}

/* -------------------------------------------------------
   RESET FORMULAR
------------------------------------------------------- */
function resetForm() {
    var formEl = document.getElementById('contact-form');
    var successEl = document.getElementById('success-message');
    if (formEl) formEl.style.display = 'block';
    if (successEl) successEl.classList.remove('visible');

    document.querySelectorAll('#contact-form input, #contact-form textarea, #contact-form select')
        .forEach(function(el) {
            el.value = '';
            el.classList.remove('error', 'valid');
        });
    document.querySelectorAll('.field-error').forEach(function(el) {
        el.textContent = '';
        el.classList.remove('visible');
    });
    var counter = document.getElementById('char-counter');
    if (counter) counter.textContent = '0 / 500 caractere';

    var btn = document.getElementById('submit-btn');
    if (btn) { btn.disabled = false; btn.textContent = 'Trimite mesajul →'; }
}

/* -------------------------------------------------------
   ANIMARE INTRARE blocuri contact
------------------------------------------------------- */
(function() {
    var elements = document.querySelectorAll('.contact-info-block, .contact-form-block');
    if (!elements.length) return;

    elements.forEach(function(el, i) {
        el.style.opacity = '0';
        el.style.transform = 'translateY(24px)';
        setTimeout(function() {
            el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            el.style.opacity = '1';
            el.style.transform = 'translateY(0)';
        }, 200 + i * 150);
    });
})();
