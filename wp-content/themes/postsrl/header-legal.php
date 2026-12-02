<?php
/**
 * Header delle pagine legali (template "Testo legale"): logo e "Torna al sito".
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
<meta name="theme-color" content="#07090F">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="header">
  <nav class="wrap nav" aria-label="Principale">
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php esc_attr_e( 'POST — torna al sito', 'postsrl' ); ?>"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/logo-post.png' ); ?>" alt="POST." width="136" height="26"></a>
    <a class="back" href="<?php echo esc_url( home_url( '/' ) ); ?>">← <?php esc_html_e( 'Torna al sito', 'postsrl' ); ?></a>
  </nav>
</header>
