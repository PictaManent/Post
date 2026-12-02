<?php
/**
 * Home: sezione "Contatti + Form".
 *
 * @package PostSrl
 */

defined( 'ABSPATH' ) || exit;
?>
<section id="contatti" class="t-dark gridbg">
  <div class="wrap section stack-lg">
    <div class="eyebrow"><span class="pip"></span>Contatti</div>
    <h2 class="cta-title">Hai un progetto complesso?<br>Parliamone<span class="dot">.</span></h2>

    <div class="contact-row">
      <div class="contact-intro">
        <p class="lead" style="max-width:440px">Raccontaci obiettivi e vincoli: ti rispondiamo con una prima lettura tecnica e una proposta di percorso.</p>
      </div>

      <div class="form-card t-dark">
        <form class="form" id="contact-form" novalidate aria-label="Richiesta di contatto">
          <div class="field">
            <label for="f-nome">Nome e cognome *</label>
            <input class="input" id="f-nome" name="nome" type="text" required autocomplete="name" placeholder="Mario Rossi">
          </div>
          <div class="field">
            <label for="f-azienda">Azienda</label>
            <input class="input" id="f-azienda" name="azienda" type="text" autocomplete="organization" placeholder="Nome azienda">
          </div>
          <div class="field">
            <label for="f-email">Email *</label>
            <input class="input" id="f-email" name="email" type="email" required autocomplete="email" placeholder="nome@azienda.it">
          </div>
          <div class="field">
            <label for="f-tel">Telefono</label>
            <input class="input" id="f-tel" name="telefono" type="tel" autocomplete="tel" placeholder="+39">
          </div>

          <fieldset class="full">
            <legend class="legend">Di cosa hai bisogno?</legend>
            <div class="chips">
              <label class="chip"><input type="checkbox" name="servizi" value="Prodotto digitale"><span>Prodotto digitale</span></label>
              <label class="chip"><input type="checkbox" name="servizi" value="Sito web"><span>Sito web</span></label>
              <label class="chip"><input type="checkbox" name="servizi" value="App"><span>App</span></label>
              <label class="chip"><input type="checkbox" name="servizi" value="Experience digitale"><span>Experience digitale</span></label>
              <label class="chip"><input type="checkbox" name="servizi" value="UX/UI design"><span>UX/UI design</span></label>
              <label class="chip"><input type="checkbox" name="servizi" value="Strategia e consulenza"><span>Strategia e consulenza</span></label>
              <label class="chip"><input type="checkbox" name="servizi" value="AI Metrik"><span>AI Metrik</span></label>
              <label class="chip"><input type="checkbox" name="servizi" value="Altro"><span>Altro</span></label>
            </div>
          </fieldset>

          <div class="field full">
            <label for="f-msg">Raccontaci il progetto *</label>
            <textarea class="input" id="f-msg" name="messaggio" required rows="5" placeholder="Obiettivi, sistemi esistenti, tempistiche…"></textarea>
          </div>

          <!-- campo anti-spam nascosto: lasciare vuoto -->
          <input type="text" name="_honey" tabindex="-1" autocomplete="off" style="position:absolute;left:-9999px" aria-hidden="true">

          <div class="form-foot full">
            <label class="consent">
              <input type="checkbox" name="privacy" required>
              <span>Ho letto l’<a href="<?php echo esc_url( postsrl_legal_url( 'privacy-policy' ) ); ?>" target="_blank" rel="noopener">informativa privacy</a> e acconsento al trattamento dei dati. *</span>
            </label>
            <button class="btn" type="submit">Invia richiesta
              <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg>
            </button>
          </div>
          <p class="form-error full" id="form-error" role="alert" hidden></p>
        </form>

        <div class="success" id="form-success" role="status" hidden>
          <span class="success-ico"><svg aria-hidden="true" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5L19 7"/></svg></span>
          <h3>Grazie, richiesta inviata<span class="dot">.</span></h3>
          <p class="lead">Un membro del team POST ti ricontatterà a breve per approfondire il tuo progetto.</p>
          <button class="btn btn-ghost btn-sm" type="button" id="form-reset">Invia un’altra richiesta</button>
        </div>
      </div>
    </div>
  </div>
</section>
