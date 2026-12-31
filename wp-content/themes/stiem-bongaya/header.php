<?php
/**
 * Header theme: pembuka dokumen, bar utilitas, navigasi utama, dan pencarian.
 *
 * Struktur mengadaptasi pola UX portal institusi modern:
 * - Bar utilitas tipis di atas untuk identitas singkat & tautan layanan.
 * - Bar utama untuk logo/identitas situs, pencarian, dan CTA PMB.
 * - Bar navigasi utama terpisah di bawahnya.
 *
 * Seluruh warna, identitas, dan teks tetap milik STIEM Bongaya; pola visual
 * tidak disalin dari situs kampus lain.
 *
 * @package StiemBongaya
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$stiem_pmb_url = esc_url(
	trim( (string) apply_filters( 'stiem_bongaya_pmb_url', (string) get_option( 'stiem_pmb_url', '' ) ) ),
	array( 'http', 'https' )
);

$stiem_cta_label = trim( (string) get_option( 'stiem_homepage_cta_primary_label', '' ) );
$stiem_cta_label = '' !== $stiem_cta_label ? $stiem_cta_label : __( 'Daftar Sekarang', 'stiem-bongaya' );

$stiem_utility_tagline = trim( (string) get_bloginfo( 'description' ) );
if ( '' === $stiem_utility_tagline ) {
	$stiem_utility_tagline = __( 'Portal Informasi Resmi STIEM Bongaya', 'stiem-bongaya' );
}
$stiem_utility_tagline = apply_filters( 'stiem_bongaya_utility_tagline', $stiem_utility_tagline );
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="visually-hidden-focusable stiem-skip-link" href="#primary"><?php esc_html_e( 'Lewati ke konten utama', 'stiem-bongaya' ); ?></a>

<header class="site-header">
	<div class="site-utility">
		<div class="container">
			<div class="site-utility__inner">
				<p class="site-utility__tagline">
					<?php echo esc_html( $stiem_utility_tagline ); ?>
				</p>

				<div class="site-utility__actions">
					<?php
					if ( has_nav_menu( 'utility' ) ) {
						wp_nav_menu(
							array(
								'theme_location' => 'utility',
								'container'      => false,
								'menu_class'     => 'site-utility__menu',
								'fallback_cb'    => false,
								'depth'          => 1,
							)
						);
					} elseif ( '' !== $stiem_pmb_url ) {
						?>
						<a class="site-utility__link" href="<?php echo esc_url( $stiem_pmb_url ); ?>" target="_blank" rel="noopener noreferrer">
							<?php esc_html_e( 'Informasi PMB', 'stiem-bongaya' ); ?>
							<span aria-hidden="true">&nearr;</span>
							<span class="screen-reader-text"><?php esc_html_e( '(membuka tab baru)', 'stiem-bongaya' ); ?></span>
						</a>
						<?php
					}
					?>
				</div>
			</div>
		</div>
	</div>

	<div class="site-header__main">
		<div class="container">
			<div class="site-header__main-inner">
				<a class="stiem-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
					<?php
					if ( has_custom_logo() ) {
						$stiem_logo_id = (int) get_theme_mod( 'custom_logo' );
						echo wp_get_attachment_image(
							$stiem_logo_id,
							'full',
							false,
							array(
								'class'   => 'stiem-brand__logo',
								'alt'     => '',
								'loading' => 'eager',
								'sizes'   => '(max-width: 359px) 34px, (max-width: 399px) 38px, (max-width: 575px) 44px, (max-width: 991px) 52px, 60px',
							)
						);
					}
					?>
					<span class="stiem-brand__text">
						<span class="stiem-brand__name"><?php bloginfo( 'name' ); ?></span>
						<span class="stiem-brand__sub"><?php esc_html_e( 'Portal Informasi', 'stiem-bongaya' ); ?></span>
					</span>
				</a>

				<div class="stiem-nav-actions">
					<button
						class="stiem-search-toggle"
						type="button"
						data-bs-toggle="collapse"
						data-bs-target="#stiem-header-search"
						aria-controls="stiem-header-search"
						aria-expanded="false"
						aria-label="<?php esc_attr_e( 'Buka pencarian', 'stiem-bongaya' ); ?>"
					>
						<svg class="stiem-search-toggle__icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
							<circle cx="11" cy="11" r="7"></circle>
							<path d="m20 20-3.5-3.5"></path>
						</svg>
						<span class="stiem-search-toggle__label"><?php esc_html_e( 'Cari', 'stiem-bongaya' ); ?></span>
					</button>

					<?php if ( '' !== $stiem_pmb_url ) : ?>
						<a
							class="stiem-header-cta"
							href="<?php echo esc_url( $stiem_pmb_url ); ?>"
							target="_blank"
							rel="noopener noreferrer"
							aria-label="<?php echo esc_attr( $stiem_cta_label ); ?>"
						>
							<span class="stiem-header-cta__long" aria-hidden="true"><?php echo esc_html( $stiem_cta_label ); ?></span>
							<span class="stiem-header-cta__short" aria-hidden="true"><?php esc_html_e( 'PMB', 'stiem-bongaya' ); ?></span>
						</a>
					<?php endif; ?>

					<button
						class="navbar-toggler"
						type="button"
						data-bs-toggle="collapse"
						data-bs-target="#stiem-primary-nav"
						aria-controls="stiem-primary-nav"
						aria-expanded="false"
						aria-label="<?php esc_attr_e( 'Buka atau tutup menu navigasi', 'stiem-bongaya' ); ?>"
					>
						<span class="navbar-toggler-icon"></span>
					</button>
				</div>
			</div>
		</div>
	</div>

	<nav class="site-nav navbar navbar-expand-lg" aria-label="<?php esc_attr_e( 'Navigasi utama', 'stiem-bongaya' ); ?>">
		<div class="container">
			<div class="collapse navbar-collapse" id="stiem-primary-nav">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'navbar-nav align-items-lg-center',
						'fallback_cb'    => 'stiem_bongaya_primary_menu_fallback',
						'depth'          => 2,
					)
				);
				?>
			</div>
		</div>
	</nav>

	<div class="collapse stiem-header-search" id="stiem-header-search">
		<div class="container py-3">
			<?php get_search_form(); ?>
		</div>
	</div>
</header>
