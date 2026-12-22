<?php
/**
 * Homepage: hero image slider.
 *
 * Sumber data: CPT `slider` (dikelola plugin stiem-core).
 * Jika CPT/data belum tersedia, tampil hero fallback berbasis identitas situs
 * tanpa data institusi atau gambar fiktif.
 *
 * Meta slider yang dipakai theme:
 * - `_stiem_slider_mobile_image` (ID attachment gambar mobile, opsional)
 * - `_stiem_slider_button_text` (teks tombol, opsional)
 * - `_stiem_slider_button_url` (URL tombol, opsional)
 *
 * @package StiemBongaya
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$slider_query = null;

if ( post_type_exists( 'slider' ) ) {
	$slider_query = new WP_Query(
		apply_filters(
			'stiem_bongaya_hero_query_args',
			array(
				'post_type'           => 'slider',
				'post_status'         => 'publish',
				'posts_per_page'      => 4,
				'ignore_sticky_posts' => true,
				'no_found_rows'       => true,
				'orderby'             => array(
					'menu_order' => 'ASC',
					'date'       => 'DESC',
				),
			)
		)
	);
}

if ( ! $slider_query || ! $slider_query->have_posts() ) {
	?>
	<section class="stiem-hero stiem-hero--fallback" aria-labelledby="stiem-hero-title">
		<div class="container">
			<div class="stiem-hero__content">
				<p class="stiem-hero__eyebrow"><?php esc_html_e( 'Portal Informasi Resmi', 'stiem-bongaya' ); ?></p>
				<h1 id="stiem-hero-title" class="stiem-hero__title"><?php bloginfo( 'name' ); ?></h1>
				<?php if ( get_bloginfo( 'description' ) ) : ?>
					<p class="stiem-hero__description"><?php bloginfo( 'description' ); ?></p>
				<?php endif; ?>
			</div>
		</div>
	</section>
	<?php
	return;
}

$slide_count = (int) $slider_query->post_count;

$slider_interval = absint( get_option( 'stiem_homepage_slider_interval', 6 ) );
$slider_interval = max( 5, min( 7, $slider_interval ) );
$slider_interval_ms = $slider_interval * 1000;

$slider_autoplay = (int) get_option( 'stiem_homepage_slider_autoplay', 1 ) ? 1 : 0;
?>
<section class="stiem-hero stiem-hero--slider" aria-label="<?php esc_attr_e( 'Sorotan utama', 'stiem-bongaya' ); ?>">
	<h1 class="visually-hidden"><?php bloginfo( 'name' ); ?></h1>

	<div
		id="stiem-hero-carousel"
		class="carousel slide"
		data-bs-pause="hover"
		data-stiem-autoplay="<?php echo esc_attr( (string) $slider_autoplay ); ?>"
		data-stiem-interval="<?php echo esc_attr( (string) $slider_interval_ms ); ?>"
		<?php if ( $slider_autoplay ) : ?>
			data-bs-ride="carousel"
			data-bs-interval="<?php echo esc_attr( (string) $slider_interval_ms ); ?>"
		<?php endif; ?>
	>
		<?php if ( $slide_count > 1 ) : ?>
			<div class="carousel-indicators">
				<?php for ( $i = 0; $i < $slide_count; $i++ ) : ?>
					<button
						type="button"
						data-bs-target="#stiem-hero-carousel"
						data-bs-slide-to="<?php echo esc_attr( (string) $i ); ?>"
						aria-label="<?php echo esc_attr( sprintf( /* translators: %d: nomor slide. */ __( 'Slide %d', 'stiem-bongaya' ), $i + 1 ) ); ?>"
						<?php echo 0 === $i ? 'class="active" aria-current="true"' : ''; ?>
					></button>
				<?php endfor; ?>
			</div>
		<?php endif; ?>

		<div class="carousel-inner">
			<?php
			$slide_index = 0;
			while ( $slider_query->have_posts() ) :
				$slider_query->the_post();

				$button_text     = (string) get_post_meta( get_the_ID(), '_stiem_slider_button_text', true );
				$button_url      = (string) get_post_meta( get_the_ID(), '_stiem_slider_button_url', true );
				$mobile_image_id = absint( get_post_meta( get_the_ID(), '_stiem_slider_mobile_image', true ) );
				$mobile_src      = $mobile_image_id ? wp_get_attachment_image_url( $mobile_image_id, 'large' ) : '';
				$alt_text        = trim( (string) get_post_meta( get_the_ID(), '_stiem_slider_alt_text', true ) );
				$image_alt       = '' !== $alt_text ? $alt_text : get_the_title();
				?>
				<div class="carousel-item<?php echo 0 === $slide_index ? ' active' : ''; ?>">
					<div class="stiem-hero__slide">
						<div class="stiem-hero__media">
							<?php if ( has_post_thumbnail() ) : ?>
								<picture>
									<?php if ( $mobile_src ) : ?>
										<source media="(max-width: 767px)" srcset="<?php echo esc_url( $mobile_src ); ?>">
									<?php endif; ?>
									<?php
									the_post_thumbnail(
										'full',
										array(
											'class'   => 'stiem-hero__image',
											'alt'     => $image_alt,
											'loading' => 0 === $slide_index ? 'eager' : 'lazy',
										)
									);
									?>
								</picture>
							<?php endif; ?>
						</div>
						<div class="stiem-hero__overlay" aria-hidden="true"></div>

						<div class="container stiem-hero__content-wrap">
							<div class="stiem-hero__content">
								<p class="stiem-hero__eyebrow"><?php echo esc_html( apply_filters( 'stiem_bongaya_hero_eyebrow', __( 'Sorotan Utama', 'stiem-bongaya' ) ) ); ?></p>
								<h2 class="stiem-hero__title"><?php the_title(); ?></h2>
								<?php if ( has_excerpt() ) : ?>
									<p class="stiem-hero__description"><?php echo esc_html( get_the_excerpt() ); ?></p>
								<?php endif; ?>
								<?php
								if ( '' !== $button_text && '' !== $button_url ) {
									get_template_part(
										'template-parts/components/cta-button',
										null,
										array(
											'url'   => $button_url,
											'label' => $button_text,
										)
									);
								}
								?>
							</div>
						</div>
					</div>
				</div>
				<?php
				$slide_index++;
			endwhile;
			wp_reset_postdata();
			?>
		</div>

		<?php if ( $slide_count > 1 ) : ?>
			<button class="carousel-control-prev" type="button" data-bs-target="#stiem-hero-carousel" data-bs-slide="prev">
				<span class="carousel-control-prev-icon" aria-hidden="true"></span>
				<span class="visually-hidden"><?php esc_html_e( 'Slide sebelumnya', 'stiem-bongaya' ); ?></span>
			</button>
			<button class="carousel-control-next" type="button" data-bs-target="#stiem-hero-carousel" data-bs-slide="next">
				<span class="carousel-control-next-icon" aria-hidden="true"></span>
				<span class="visually-hidden"><?php esc_html_e( 'Slide berikutnya', 'stiem-bongaya' ); ?></span>
			</button>
		<?php endif; ?>

		<?php if ( $slide_count > 1 && $slider_autoplay ) : ?>
			<button
				type="button"
				class="stiem-hero__toggle"
				data-stiem-hero-toggle
				aria-pressed="false"
				aria-label="<?php esc_attr_e( 'Jeda slide otomatis', 'stiem-bongaya' ); ?>"
				data-stiem-label-pause="<?php esc_attr_e( 'Jeda slide otomatis', 'stiem-bongaya' ); ?>"
				data-stiem-label-play="<?php esc_attr_e( 'Lanjutkan slide otomatis', 'stiem-bongaya' ); ?>"
				data-stiem-text-pause="<?php esc_attr_e( 'Jeda', 'stiem-bongaya' ); ?>"
				data-stiem-text-play="<?php esc_attr_e( 'Lanjutkan', 'stiem-bongaya' ); ?>"
			>
				<span class="stiem-hero__toggle-icon" aria-hidden="true">&#10074;&#10074;</span>
				<span class="stiem-hero__toggle-text"><?php esc_html_e( 'Jeda', 'stiem-bongaya' ); ?></span>
			</button>
		<?php endif; ?>
	</div>
</section>
