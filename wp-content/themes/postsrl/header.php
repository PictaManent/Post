<?php
/**
 * Header del tema.
 *
 * @package PostSrl
 */

defined( 'ABSPATH' ) || exit;
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="POST è una factory tecnologica dedicata allo sviluppo di progetti digitali complessi: architetture software solide, scalabili e orientate all’innovazione.">
<meta name="theme-color" content="#07090F">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- ================= HEADER ================= -->
<header class="header t-dark">
  <nav class="wrap nav" aria-label="Principale">
    <a class="logo" href="#top" aria-label="POST — torna all’inizio">
      <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/logo-post.png' ); ?>" alt="POST." width="136" height="26">
    </a>
    <button class="burger" type="button" aria-label="Apri il menu" aria-expanded="false" aria-controls="nav-links">
      <svg class="bars" aria-hidden="true" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
      <svg class="x" aria-hidden="true" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M6 6l12 12M18 6L6 18"/></svg>
    </button>
    <div class="nav-links" id="nav-links">
      <a class="nav-link" href="#chi-siamo">Chi siamo</a>
      <a class="nav-link" href="#cosa-facciamo">Cosa facciamo</a>
      <a class="nav-link" href="#ai-metrik">AI Metrik</a>
      <a class="nav-link" href="#metodo">Metodo</a>
      <a class="btn btn-sm" href="#contatti">Parliamo del tuo progetto</a>
    </div>
  </nav>
</header>

