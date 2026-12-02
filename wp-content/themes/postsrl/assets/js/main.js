/* =========================================================
   CONFIGURAZIONE FORM
   Le richieste vanno all'endpoint WordPress del tema
   (inc/contact-form.php), che le salva in bacheca ("Richieste")
   e le invia via email. Indirizzi passati da functions.php.
   ========================================================= */
const FORM_EMAIL = (window.postsrlForm && window.postsrlForm.email) || '';
const FORM_ENDPOINT = (window.postsrlForm && window.postsrlForm.endpoint) || '';

(function(){
  // Menu mobile
  var burger = document.querySelector('.burger');
  var links = document.getElementById('nav-links');
  function closeMenu(){ links.classList.remove('open'); burger.setAttribute('aria-expanded','false'); burger.setAttribute('aria-label','Apri il menu'); }
  burger.addEventListener('click', function(){
    var open = links.classList.toggle('open');
    burger.setAttribute('aria-expanded', open ? 'true' : 'false');
    burger.setAttribute('aria-label', open ? 'Chiudi il menu' : 'Apri il menu');
  });
  links.querySelectorAll('a').forEach(function(a){ a.addEventListener('click', closeMenu); });
  document.addEventListener('keydown', function(e){ if (e.key === 'Escape') closeMenu(); });
  window.addEventListener('resize', function(){ if (window.innerWidth > 900) closeMenu(); });

  // Anno corrente
  document.getElementById('year').textContent = new Date().getFullYear();

  // Form
  var form = document.getElementById('contact-form');
  var success = document.getElementById('form-success');
  var errorBox = document.getElementById('form-error');
  var submitBtn = form.querySelector('button[type="submit"]');

  form.addEventListener('submit', function(e){
    e.preventDefault();
    errorBox.hidden = true;
    if (!form.checkValidity()) { form.reportValidity(); return; }
    if (form._honey.value) return; // spam

    var showSuccess = function(){ form.reset(); form.hidden = true; success.hidden = false; success.querySelector('h3').focus && success.scrollIntoView({behavior:'smooth', block:'center'}); };

    if (!FORM_ENDPOINT) { console.warn('FORM_ENDPOINT non configurato: invio simulato.'); showSuccess(); return; }

    submitBtn.disabled = true;
    var label = submitBtn.firstChild.textContent;
    submitBtn.firstChild.textContent = 'Invio in corso… ';
    var data = new FormData(form);
    var payload = {
      nome: data.get('nome'),
      azienda: data.get('azienda'),
      email: data.get('email'),
      telefono: data.get('telefono'),
      messaggio: data.get('messaggio'),
      servizi: data.getAll('servizi'),
      privacy: form.privacy.checked,
      _honey: data.get('_honey')
    };
    fetch(FORM_ENDPOINT, { method: 'POST', body: JSON.stringify(payload), headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' } })
      .then(function(r){ return r.json().catch(function(){ return {}; }).then(function(j){ if (!r.ok || String(j.success) === 'false') { var err = new Error(j.message || r.status); err.userMessage = j.message; throw err; } showSuccess(); }); })
      .catch(function(err){
        var msg = (err && err.userMessage) ? err.userMessage + ' ' : 'Si è verificato un errore nell’invio. ';
        errorBox.innerHTML = '';
        errorBox.appendChild(document.createTextNode(msg + 'Riprova tra poco oppure scrivi a '));
        var a = document.createElement('a'); a.href = 'mailto:' + FORM_EMAIL; a.style.textDecoration = 'underline'; a.textContent = FORM_EMAIL;
        errorBox.appendChild(a); errorBox.appendChild(document.createTextNode('.'));
        errorBox.hidden = false;
      })
      .finally(function(){ submitBtn.disabled = false; submitBtn.firstChild.textContent = label; });
  });

  document.getElementById('form-reset').addEventListener('click', function(){ success.hidden = true; form.hidden = false; });
  // "Richiedi una demo" di AI Metrik: porta al form e seleziona AI Metrik
  document.querySelectorAll('[data-preselect]').forEach(function(btn){
    btn.addEventListener('click', function(){
      var box = form.querySelector('input[name="servizi"][value="' + btn.getAttribute('data-preselect') + '"]');
      if (box) box.checked = true;
    });
  });
})();
