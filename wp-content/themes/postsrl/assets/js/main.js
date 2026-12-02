/* =========================================================
   CONFIGURAZIONE FORM
   Le richieste vengono inviate via email a FORM_EMAIL tramite
   il servizio FormSubmit (formsubmit.co), senza bisogno di server.
   Al PRIMO invio FormSubmit manda a FORM_EMAIL un'email di
   attivazione: bisogna cliccare il link di conferma, poi tutte
   le richieste successive arrivano in casella.
   ========================================================= */
const FORM_EMAIL = 'marketing@redabissi.com';
const FORM_ENDPOINT = 'https://formsubmit.co/ajax/' + FORM_EMAIL;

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
    var servizi = data.getAll('servizi');
    data.delete('servizi');
    data.set('servizi', servizi.length ? servizi.join(', ') : '-');
    data.set('privacy', 'Accettata');
    data.set('_subject', 'Nuova richiesta dal sito POST — ' + data.get('nome'));
    data.set('_replyto', data.get('email'));
    data.set('_template', 'table');
    data.set('_captcha', 'false');
    fetch(FORM_ENDPOINT, { method: 'POST', body: data, headers: { 'Accept': 'application/json' } })
      .then(function(r){ return r.json().catch(function(){ return {}; }).then(function(j){ if (!r.ok || String(j.success) === 'false') throw new Error(j.message || r.status); showSuccess(); }); })
      .catch(function(){ errorBox.innerHTML = 'Si è verificato un errore nell’invio. Riprova tra poco oppure scrivi a <a href="mailto:' + FORM_EMAIL + '" style="text-decoration:underline">' + FORM_EMAIL + '</a>.'; errorBox.hidden = false; })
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
