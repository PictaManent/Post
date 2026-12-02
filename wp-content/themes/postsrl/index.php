<?php
/**
 * Template di riserva per tutte le pagine.
 *
 * @package PostSrl
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main class="t-dark">
	<div class="wrap section">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'stack-md' ); ?>>
				<h1 class="h2"><?php the_title(); ?></h1>
				<div class="body"><?php the_content(); ?></div>
			</article>
			<?php
		endwhile;
		?>
	</div>
</main>

<?php
get_footer();
