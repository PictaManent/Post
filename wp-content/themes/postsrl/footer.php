<?php
/**
 * Footer del tema.
 *
 * @package PostSrl
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- ================= FOOTER ================= -->
<footer class="footer t-dark">
  <div class="wrap">
    <div class="foot-top">
      <div class="foot-brand">
        <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/logo-post.png' ); ?>" alt="POST." width="157" height="30">
        <p class="body" style="font-size:14px">Factory tecnologica dedicata allo sviluppo di progetti digitali complessi.</p>
      </div>
      <div class="foot-cols">
        <nav class="foot-col" aria-label="Navigazione footer">
          <span class="h">Navigazione</span>
          <a href="#chi-siamo">Chi siamo</a>
          <a href="#cosa-facciamo">Cosa facciamo</a>
          <a href="#ai-metrik">AI Metrik</a>
          <a href="#metodo">Metodo</a>
        </nav>
        <div class="foot-col">
          <span class="h">Contatti</span>
          <a href="#contatti">Scrivici</a>
        </div>
      </div>
    </div>
    <div class="foot-bottom">
      <div class="foot-legal">
        <strong>Post S.r.l.</strong>
        <span>Sede legale: Via V. Vela 18, 10128 Torino (TO)</span>
        <span>P.IVA, C.F. e n. iscrizione Registro Imprese di Torino 12494950012 · REA TO-1294454</span>
        <span>Capitale sociale € 10.000,00</span>
      </div>
      <div>
        <div class="foot-links"><a href="privacy.html">Privacy policy</a><a href="cookie-policy.html">Cookie policy</a></div>
        <span>© <span id="year">2026</span> Post S.r.l. Tutti i diritti riservati.</span>
      </div>
    </div>
  </div>
</footer>


<?php wp_footer(); ?>
</body>
</html>
