<?php
/**
 * Template Name: Home
 *
 * Homepage (dal file index.html del design). Una sezione per file in template-parts/home/.
 *
 * Niente front-page.php: nella gerarchia di WordPress vincerebbe su qualunque
 * template scelto per la pagina iniziale.
 *
 * @package PostSrl
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main>
	<?php
	get_template_part( 'template-parts/home/hero' );
	get_template_part( 'template-parts/home/chi-siamo' );
	get_template_part( 'template-parts/home/cosa-facciamo' );
	get_template_part( 'template-parts/home/ai-metrik' );
	get_template_part( 'template-parts/home/metodo' );
	get_template_part( 'template-parts/home/principi' );
	get_template_part( 'template-parts/home/contatti' );
	?>
</main>

<?php
get_footer();
