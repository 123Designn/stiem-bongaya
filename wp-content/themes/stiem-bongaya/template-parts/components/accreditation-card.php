<?php
/**
 * Template part: kartu dokumen akreditasi.
 *
 * @package StiemBongaya
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$accreditation = stiem_bongaya_get_accreditation_data( (int) get_the_ID() );
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'stiem-accreditation-card' ); ?>>
	<div class="stiem-accreditation-card__main">
		<?php if ( '' !== $accreditation['jenis'] || '' !== $accreditation['status'] ) : ?>
			<div class="stiem-accreditation-card__badges">
				<?php if ( '' !== $accreditation['jenis'] ) : ?>
					<span class="stiem-accreditation-card__badge"><?php echo esc_html( $accreditation['jenis'] ); ?></span>
				<?php endif; ?>
				<?php if ( '' !== $accreditation['status'] ) : ?>
					<span class="stiem-accreditation-card__badge stiem-accreditation-card__badge--status">
						<?php
						printf(
							/* translators: %s: status/peringkat akreditasi. */
							esc_html__( 'Peringkat: %s', 'stiem-bongaya' ),
							esc_html( $accreditation['status'] )
						);
						?>
					</span>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<h3 class="stiem-accreditation-card__title">
			<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</h3>

		<?php if ( has_excerpt() ) : ?>
			<p class="stiem-accreditation-card__excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
		<?php endif; ?>

		<dl class="stiem-accreditation-card__meta">
			<div>
				<dt><?php esc_html_e( 'Nomor Akreditasi', 'stiem-bongaya' ); ?></dt>
				<dd><?php echo '' !== $accreditation['nomor'] ? esc_html( $accreditation['nomor'] ) : '&mdash;'; ?></dd>
			</div>
			<div>
				<dt><?php esc_html_e( 'Tahun', 'stiem-bongaya' ); ?></dt>
				<dd><?php echo '' !== $accreditation['tahun'] ? esc_html( $accreditation['tahun'] ) : '&mdash;'; ?></dd>
			</div>
		</dl>
	</div>

	<div class="stiem-accreditation-card__actions">
		<?php if ( '' !== $accreditation['url'] ) : ?>
			<a
				class="btn btn-primary stiem-btn stiem-accreditation-card__download"
				href="<?php echo esc_url( $accreditation['url'] ); ?>"
				target="_blank"
				rel="noopener noreferrer"
				aria-label="<?php echo esc_attr( sprintf( /* translators: %s: judul dokumen akreditasi. */ __( 'Unduh dokumen %s (membuka tab baru)', 'stiem-bongaya' ), get_the_title() ) ); ?>"
			>
				<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
					<path d="M12 3v12"></path>
					<path d="m7 10 5 5 5-5"></path>
					<path d="M5 21h14"></path>
				</svg>
				<span><?php esc_html_e( 'Unduh Dokumen', 'stiem-bongaya' ); ?></span>
			</a>
		<?php else : ?>
			<span class="stiem-accreditation-card__unavailable"><?php esc_html_e( 'Dokumen belum tersedia', 'stiem-bongaya' ); ?></span>
		<?php endif; ?>

		<a class="stiem-accreditation-card__detail" href="<?php the_permalink(); ?>">
			<?php esc_html_e( 'Lihat detail', 'stiem-bongaya' ); ?>
			<span aria-hidden="true">&rarr;</span>
		</a>
	</div>
</article>
