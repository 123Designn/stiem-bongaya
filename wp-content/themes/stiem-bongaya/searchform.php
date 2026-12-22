<?php
/**
 * Template form pencarian.
 *
 * @package StiemBongaya
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$stiem_search_id = wp_unique_id( 'stiem-search-field-' );
?>
<form role="search" method="get" class="search-form stiem-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label for="<?php echo esc_attr( $stiem_search_id ); ?>" class="visually-hidden">
		<?php esc_html_e( 'Cari di situs ini', 'stiem-bongaya' ); ?>
	</label>
	<div class="input-group">
		<input
			type="search"
			id="<?php echo esc_attr( $stiem_search_id ); ?>"
			class="form-control"
			placeholder="<?php esc_attr_e( 'Cari berita, pengumuman, atau informasi...', 'stiem-bongaya' ); ?>"
			value="<?php echo esc_attr( get_search_query() ); ?>"
			name="s"
		>
		<button type="submit" class="btn btn-primary">
			<?php esc_html_e( 'Cari', 'stiem-bongaya' ); ?>
		</button>
	</div>
</form>
