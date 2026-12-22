<?php
/**
 * Template part: kartu berita/artikel.
 *
 * Argumen yang didukung:
 * - variant (default|featured|compact, default default)
 * - heading_level (h2|h3|h4, default h2)
 * - show_excerpt (bool, default true)
 * - class (string)
 *
 * Catatan: komponen ini tidak merender kolom grid; pembungkus kolom
 * ditentukan oleh template pemanggil agar fleksibel di berbagai section.
 *
 * @package StiemBongaya
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$defaults = array(
	'variant'       => 'default',
	'heading_level' => 'h2',
	'show_excerpt'  => true,
	'show_category' => true,
	'show_date'     => true,
	'class'         => '',
);

$card_args       = wp_parse_args( isset( $args ) && is_array( $args ) ? $args : array(), $defaults );
$variant         = in_array( $card_args['variant'], array( 'default', 'featured', 'compact' ), true ) ? $card_args['variant'] : 'default';
$heading_level   = in_array( $card_args['heading_level'], array( 'h2', 'h3', 'h4' ), true ) ? $card_args['heading_level'] : 'h2';
$categories      = get_the_category();
$has_thumbnail   = has_post_thumbnail();
$show_category      = ! empty( $card_args['show_category'] ) && ! empty( $categories );
$show_date          = ! empty( $card_args['show_date'] );
$show_standard_date = $show_date && 'agenda' !== get_post_type();
$meta_summary       = stiem_bongaya_get_card_meta_summary( (int) get_the_ID() );
$show_meta          = $show_category || $show_standard_date || ! empty( $meta_summary );

$card_classes = array( 'entry-card', 'entry-card--' . $variant );

if ( ! $has_thumbnail ) {
	$card_classes[] = 'entry-card--no-media';
}

if ( ! empty( $card_args['class'] ) ) {
	$card_classes[] = sanitize_html_class( $card_args['class'] );
}
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( $card_classes ); ?>>
	<?php if ( $has_thumbnail ) : ?>
		<a class="entry-card__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
			<?php the_post_thumbnail( 'large', array( 'loading' => 'lazy' ) ); ?>
		</a>
	<?php endif; ?>

	<div class="entry-card__body">
		<?php if ( $show_meta ) : ?>
			<div class="entry-meta">
				<?php if ( $show_category ) : ?>
					<span class="entry-category">
						<a href="<?php echo esc_url( get_category_link( $categories[0]->term_id ) ); ?>" rel="category tag">
							<?php echo esc_html( $categories[0]->name ); ?>
						</a>
					</span>
				<?php endif; ?>
				<?php if ( $show_standard_date ) : ?>
					<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
				<?php endif; ?>
				<?php foreach ( $meta_summary as $meta_item ) : ?>
					<span class="entry-meta__item"><?php echo esc_html( $meta_item ); ?></span>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<<?php echo $heading_level; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- sudah di-whitelist. ?> class="entry-card__title">
			<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</<?php echo $heading_level; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- sudah di-whitelist. ?>>

		<?php if ( ! empty( $card_args['show_excerpt'] ) ) : ?>
			<div class="entry-card__excerpt">
				<?php the_excerpt(); ?>
			</div>
		<?php endif; ?>

		<div class="entry-card__footer">
			<a class="entry-card__more" href="<?php the_permalink(); ?>">
				<?php esc_html_e( 'Baca selengkapnya', 'stiem-bongaya' ); ?>
				<span class="visually-hidden"><?php echo esc_html( get_the_title() ); ?></span>
				<span class="entry-card__arrow" aria-hidden="true">&rarr;</span>
			</a>
		</div>
	</div>
</article>
