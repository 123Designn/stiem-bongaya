<?php
/**
 * Homepage: sambutan pimpinan / pengantar institusi.
 *
 * Sumber data: option `stiem_homepage_welcome_page_id` (ID halaman) dan
 * `stiem_homepage_welcome_eyebrow` opsional. Section tidak tampil jika
 * halaman belum dipilih atau belum dipublikasikan.
 *
 * @package StiemBongaya
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$welcome_page_id = absint( get_option( 'stiem_homepage_welcome_page_id', 0 ) );

if ( ! $welcome_page_id || 'publish' !== get_post_status( $welcome_page_id ) ) {
	return;
}

$welcome_title = get_the_title( $welcome_page_id );
$welcome_image = get_the_post_thumbnail( $welcome_page_id, 'large', array( 'class' => 'img-fluid' ) );
$welcome_text  = get_the_excerpt( $welcome_page_id );

if ( empty( $welcome_text ) ) {
	$welcome_content = get_post_field( 'post_content', $welcome_page_id );
	$welcome_text    = wp_trim_words( wp_strip_all_tags( strip_shortcodes( $welcome_content ) ), 45, '&hellip;' );
}

$welcome_eyebrow = (string) get_option( 'stiem_homepage_welcome_eyebrow', esc_html__( 'Sambutan', 'stiem-bongaya' ) );
?>
<section class="stiem-home-section stiem-home-section--welcome" aria-labelledby="stiem-welcome-title">
	<div class="container">
		<div class="row g-4 g-xl-5 align-items-center">
			<?php if ( $welcome_image ) : ?>
				<div class="col-12 col-lg-5">
					<div class="stiem-welcome__media"><?php echo wp_kses_post( $welcome_image ); ?></div>
				</div>
			<?php endif; ?>

			<div class="<?php echo $welcome_image ? 'col-12 col-lg-7' : 'col-12'; ?>">
				<?php
				get_template_part(
					'template-parts/components/section-header',
					null,
					array(
						'eyebrow' => $welcome_eyebrow,
						'title'   => $welcome_title,
						'id'      => 'stiem-welcome-title',
					)
				);
				?>

				<div class="stiem-welcome__content">
					<p class="mb-0"><?php echo wp_kses_post( $welcome_text ); ?></p>
				</div>

				<div class="stiem-welcome__actions">
					<?php
					get_template_part(
						'template-parts/components/cta-button',
						null,
						array(
							'url'     => get_permalink( $welcome_page_id ),
							'label'   => esc_html__( 'Selengkapnya', 'stiem-bongaya' ),
							'variant' => 'outline',
						)
					);
					?>
				</div>
			</div>
		</div>
	</div>
</section>
