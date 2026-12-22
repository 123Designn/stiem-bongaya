<?php
/**
 * Template part: tombol CTA.
 *
 * Argumen yang didukung:
 * - url (string, wajib)
 * - label (string, wajib)
 * - variant (primary|outline, default primary)
 * - external (bool, default false)
 * - class (string)
 * - aria_label (string)
 *
 * Jika URL atau label kosong, tombol tidak ditampilkan agar tidak ada tautan mati.
 *
 * @package StiemBongaya
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$defaults = array(
	'url'        => '',
	'label'      => '',
	'variant'    => 'primary',
	'external'   => false,
	'class'      => '',
	'aria_label' => '',
);

$cta_args = wp_parse_args( isset( $args ) && is_array( $args ) ? $args : array(), $defaults );

if ( empty( $cta_args['url'] ) || empty( $cta_args['label'] ) ) {
	return;
}

$cta_classes = array( 'btn', 'stiem-btn' );

if ( 'outline' === $cta_args['variant'] ) {
	$cta_classes[] = 'stiem-btn--outline';
} else {
	$cta_classes[] = 'btn-primary';
}

if ( ! empty( $cta_args['class'] ) ) {
	$extra_classes = array_filter( array_map( 'sanitize_html_class', preg_split( '/\s+/', trim( (string) $cta_args['class'] ) ) ) );
	$cta_classes   = array_merge( $cta_classes, $extra_classes );
}
?>
<a
	class="<?php echo esc_attr( implode( ' ', array_unique( $cta_classes ) ) ); ?>"
	href="<?php echo esc_url( $cta_args['url'] ); ?>"
	<?php if ( ! empty( $cta_args['aria_label'] ) ) : ?>
		aria-label="<?php echo esc_attr( $cta_args['aria_label'] ); ?>"
	<?php endif; ?>
	<?php if ( ! empty( $cta_args['external'] ) ) : ?>
		target="_blank" rel="noopener noreferrer"
	<?php endif; ?>
>
	<?php echo esc_html( $cta_args['label'] ); ?>
	<?php if ( ! empty( $cta_args['external'] ) ) : ?>
		<span class="visually-hidden"><?php esc_html_e( '(membuka tab baru)', 'stiem-bongaya' ); ?></span>
	<?php endif; ?>
</a>
