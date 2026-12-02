<?php
/**
 * Footer delle pagine legali (template "Testo legale").
 *
 * @package PostSrl
 */

defined( 'ABSPATH' ) || exit;
?>
<footer class="footer">
  <div class="wrap">
    <div class="legal">
      <strong>Post S.r.l.</strong>
      <span>Sede legale: Via V. Vela 18, 10128 Torino (TO)</span>
      <span>P.IVA, C.F. e n. iscrizione Registro Imprese di Torino 12494950012 · REA TO-1294454</span>
      <span>Capitale sociale € 10.000,00</span>
    </div>
    <div><?php postsrl_legal_links(); ?></div>
  </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
