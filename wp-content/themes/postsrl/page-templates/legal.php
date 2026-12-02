<?php
/**
 * Template Name: Testo legale
 *
 * Privacy policy e cookie policy (dal design: privacy.html, cookie-policy.html).
 * Il testo è il contenuto della pagina (un blocco HTML nell'editor); se è vuoto si usa
 * quello del design in template-parts/legal/<slug>.html. Il sottotitolo è il riassunto
 * della pagina, con il valore del design come riserva (postsrl_legal_subtitle()).
 *
 * @package PostSrl
 */

defined( 'ABSPATH' ) || exit;

get_header( 'legal' );

while ( have_posts() ) :
	the_post();
	?>
<main>
  <section class="hero">
    <div class="wrap">
      <div class="eyebrow"><span></span><?php esc_html_e( 'Informativa', 'postsrl' ); ?></div>
      <h1><?php the_title(); ?><b>.</b></h1>
      <?php $postsrl_subtitle = postsrl_legal_subtitle(); ?>
      <?php if ( $postsrl_subtitle ) : ?>
      <p><?php echo esc_html( $postsrl_subtitle ); ?></p>
      <?php endif; ?>
    </div>
  </section>

  <section class="doc">
    <div class="wrap">
      <article class="prose">
        <?php postsrl_legal_content(); ?>
      </article>
    </div>
  </section>
</main>
	<?php
endwhile;

get_footer( 'legal' );
