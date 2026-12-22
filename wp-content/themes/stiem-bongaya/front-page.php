<?php
/**
 * Beranda: urutan section sesuai README bagian 5.2.
 *
 * Section yang bergantung pada data plugin `stiem-core` akan tampil
 * secara kondisional saat datanya tersedia.
 *
 * @package StiemBongaya
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main id="primary" class="site-main site-main--home" tabindex="-1">
	<?php
	get_template_part( 'template-parts/homepage/hero-slider' );
	get_template_part( 'template-parts/homepage/quick-access' );
	get_template_part( 'template-parts/homepage/welcome' );
	get_template_part( 'template-parts/homepage/latest-news' );
	get_template_part( 'template-parts/homepage/programs' );
	get_template_part( 'template-parts/homepage/campus-life' );
	get_template_part( 'template-parts/homepage/publications' );
	get_template_part( 'template-parts/homepage/agenda' );
	get_template_part( 'template-parts/homepage/partners' );
	get_template_part( 'template-parts/homepage/cta-pmb' );
	?>
</main>
<?php
get_footer();
