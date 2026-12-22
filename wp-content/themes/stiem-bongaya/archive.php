<?php
/**
 * Template arsip.
 *
 * @package StiemBongaya
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main id="primary" class="site-main" tabindex="-1">
	<div class="container">
		<?php get_template_part( 'template-parts/components/breadcrumb' ); ?>

		<?php if ( have_posts() ) : ?>
			<?php
			get_template_part(
				'template-parts/components/section-header',
				null,
				array(
					'title'         => get_the_archive_title(),
					'description'   => get_the_archive_description(),
					'heading_level' => 'h1',
				)
			);
			?>

			<div class="row g-4">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/components/content-card' );
				endwhile;
				?>
			</div>

			<?php get_template_part( 'template-parts/components/pagination' ); ?>
		<?php else : ?>
			<?php get_template_part( 'template-parts/components/content-none' ); ?>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
