<?php
/**
 * Footer theme: penutup dokumen dan wilayah footer.
 *
 * Informasi footer dibaca dari pengaturan portal (plugin stiem-core) dengan
 * fallback ke identitas situs WordPress.
 *
 * @package StiemBongaya
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$footer_description = trim( (string) get_option( 'stiem_footer_description', '' ) );
$footer_display     = '' !== $footer_description ? $footer_description : get_bloginfo( 'description' );
$footer_address     = trim( (string) get_option( 'stiem_footer_address', '' ) );
$footer_phone       = trim( (string) get_option( 'stiem_footer_phone', '' ) );
$footer_email       = trim( (string) get_option( 'stiem_footer_email', '' ) );
$footer_copyright   = trim( (string) get_option( 'stiem_footer_copyright', '' ) );
$footer_map         = esc_url( trim( (string) get_option( 'stiem_footer_map', '' ) ), array( 'https' ) );
$has_map            = '' !== $footer_map;

if ( '' !== $footer_copyright ) {
	$footer_copyright = str_replace(
		array( '{year}', '{site_name}' ),
		array( wp_date( 'Y' ), get_bloginfo( 'name' ) ),
		$footer_copyright
	);
}
?>
<footer class="site-footer">
	<div class="container">
		<div class="row gy-4 align-items-start">
			<div class="col-12 <?php echo $has_map ? 'col-lg-5' : 'col-lg-7'; ?>">
				<p class="site-title"><?php bloginfo( 'name' ); ?></p>
				<?php if ( '' !== trim( (string) get_bloginfo( 'description' ) ) ) : ?>
					<p class="site-footer__fullname"><?php bloginfo( 'description' ); ?></p>
				<?php endif; ?>
				<?php if ( '' !== $footer_display ) : ?>
					<p class="site-description"><?php echo esc_html( $footer_display ); ?></p>
				<?php endif; ?>

				<?php if ( '' !== $footer_address || '' !== $footer_phone || '' !== $footer_email ) : ?>
					<ul class="site-footer__contact list-unstyled">
						<?php if ( '' !== $footer_address ) : ?>
							<li class="site-footer__contact-item">
								<span class="visually-hidden"><?php esc_html_e( 'Alamat:', 'stiem-bongaya' ); ?></span>
								<?php echo nl2br( esc_html( $footer_address ) ); ?>
							</li>
						<?php endif; ?>

						<?php if ( '' !== $footer_phone ) : ?>
							<li class="site-footer__contact-item">
								<span class="visually-hidden"><?php esc_html_e( 'Telepon:', 'stiem-bongaya' ); ?></span>
								<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $footer_phone ) ); ?>"><?php echo esc_html( $footer_phone ); ?></a>
							</li>
						<?php endif; ?>

						<?php if ( '' !== $footer_email ) : ?>
							<li class="site-footer__contact-item">
								<span class="visually-hidden"><?php esc_html_e( 'Email:', 'stiem-bongaya' ); ?></span>
								<a href="mailto:<?php echo esc_attr( antispambot( $footer_email ) ); ?>"><?php echo esc_html( antispambot( $footer_email ) ); ?></a>
							</li>
						<?php endif; ?>
					</ul>
				<?php endif; ?>
			</div>

			<?php if ( $has_map ) : ?>
				<div class="col-12 col-lg-4">
					<div class="site-footer__map" role="group" aria-label="<?php esc_attr_e( 'Peta lokasi kampus', 'stiem-bongaya' ); ?>">
						<iframe
							src="<?php echo esc_url( $footer_map ); ?>"
							title="<?php esc_attr_e( 'Peta lokasi STIEM Bongaya', 'stiem-bongaya' ); ?>"
							loading="lazy"
							referrerpolicy="no-referrer-when-downgrade"
							allowfullscreen
						></iframe>
					</div>
				</div>
			<?php endif; ?>

			<div class="col-12 <?php echo $has_map ? 'col-lg-3' : 'col-lg-5'; ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => false,
						'menu_class'     => 'footer-menu ' . ( $has_map ? 'justify-content-lg-start' : 'justify-content-lg-end' ),
						'fallback_cb'    => false,
						'depth'          => 1,
					)
				);
				?>
			</div>
		</div>

		<div class="site-footer__bottom">
			<p class="mb-0">
				<?php if ( '' !== $footer_copyright ) : ?>
					<?php echo esc_html( $footer_copyright ); ?>
				<?php else : ?>
					&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>
				<?php endif; ?>
			</p>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
