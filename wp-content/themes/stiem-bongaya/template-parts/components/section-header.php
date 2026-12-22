<?php
/**
 * Template part: header section yang konsisten.
 *
 * Argumen yang didukung:
 * - eyebrow (string)
 * - title (string, boleh HTML terbatas)
 * - description (string, boleh HTML terbatas)
 * - action_label (string)
 * - action_url (string)
 * - heading_level (h1|h2|h3, default h2)
 * - id (string, untuk atribut id heading)
 * - class (string)
 *
 * @package StiemBongaya
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$defaults = array(
	'eyebrow'       => '',
	'title'         => '',
	'description'   => '',
	'action_label'  => '',
	'action_url'    => '',
	'heading_level' => 'h2',
	'id'            => '',
	'class'         => '',
);

$section_args = wp_parse_args( isset( $args ) && is_array( $args ) ? $args : array(), $defaults );

if ( empty( $section_args['title'] ) ) {
	return;
}

$heading_level = in_array( $section_args['heading_level'], array( 'h1', 'h2', 'h3' ), true ) ? $section_args['heading_level'] : 'h2';
$section_class = 'stiem-section-header';

if ( ! empty( $section_args['class'] ) ) {
	$section_class .= ' ' . sanitize_html_class( $section_args['class'] );
}
?>
<header class="<?php echo esc_attr( $section_class ); ?>">
	<div class="stiem-section-header__content">
		<?php if ( ! empty( $section_args['eyebrow'] ) ) : ?>
			<p class="stiem-section-header__eyebrow"><?php echo esc_html( $section_args['eyebrow'] ); ?></p>
		<?php endif; ?>

		<<?php echo $heading_level; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- sudah di-whitelist. ?> class="stiem-section-header__title"<?php echo ! empty( $section_args['id'] ) ? ' id="' . esc_attr( $section_args['id'] ) . '"' : ''; ?>>
			<?php echo wp_kses_post( $section_args['title'] ); ?>
		</<?php echo $heading_level; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- sudah di-whitelist. ?>>

		<?php if ( ! empty( $section_args['description'] ) ) : ?>
			<div class="stiem-section-header__description"><?php echo wp_kses_post( $section_args['description'] ); ?></div>
		<?php endif; ?>
	</div>

	<?php if ( ! empty( $section_args['action_label'] ) && ! empty( $section_args['action_url'] ) ) : ?>
		<a class="stiem-section-header__link" href="<?php echo esc_url( $section_args['action_url'] ); ?>">
			<?php echo esc_html( $section_args['action_label'] ); ?>
			<span aria-hidden="true">&rarr;</span>
		</a>
	<?php endif; ?>
</header>
