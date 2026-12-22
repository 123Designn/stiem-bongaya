<?php
/**
 * Custom Gutenberg blocks STIEM Core.
 *
 * Blok bersifat dinamis (server-side render) agar datanya selalu mengikuti
 * pengaturan Portal STIEM dan konten WordPress. Aset blok memakai vanilla JS
 * tanpa build step, sehingga plugin tetap portabel.
 *
 * Blok:
 * - `stiem/quick-links` : tautan layanan dari pengaturan Portal STIEM.
 * - `stiem/news-list`   : daftar berita terbaru.
 * - `stiem/cta-pmb`     : ajakan PMB dari pengaturan Portal STIEM.
 *
 * @package StiemCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'stiem_core_register_block_assets' ) ) {
	/**
	 * Mendaftarkan script dan style blok.
	 *
	 * @return void
	 */
	function stiem_core_register_block_assets(): void {
		wp_register_style(
			'stiem-core-blocks',
			STIEM_CORE_URI . 'assets/css/blocks.css',
			array(),
			STIEM_CORE_VERSION
		);

		wp_register_style(
			'stiem-core-blocks-editor',
			STIEM_CORE_URI . 'assets/css/blocks-editor.css',
			array( 'stiem-core-blocks' ),
			STIEM_CORE_VERSION
		);

		wp_register_script(
			'stiem-core-blocks-editor',
			STIEM_CORE_URI . 'assets/js/blocks-editor.js',
			array(
				'wp-blocks',
				'wp-element',
				'wp-components',
				'wp-block-editor',
				'wp-i18n',
				'wp-server-side-render',
			),
			STIEM_CORE_VERSION,
			true
		);

		if ( function_exists( 'wp_set_script_translations' ) ) {
			wp_set_script_translations( 'stiem-core-blocks-editor', 'stiem-core', STIEM_CORE_DIR . 'languages' );
		}
	}
}
add_action( 'init', 'stiem_core_register_block_assets', 5 );

if ( ! function_exists( 'stiem_core_register_blocks' ) ) {
	/**
	 * Mendaftarkan seluruh blok dinamis plugin.
	 *
	 * @return void
	 */
	function stiem_core_register_blocks(): void {
		$shared_args = array(
			'editor_script_handles' => array( 'stiem-core-blocks-editor' ),
			'editor_style_handles'  => array( 'stiem-core-blocks-editor', 'stiem-core-blocks' ),
		);

		register_block_type(
			STIEM_CORE_DIR . 'blocks/quick-links',
			array_merge(
				$shared_args,
				array(
					'render_callback' => 'stiem_core_render_quick_links_block',
				)
			)
		);

		register_block_type(
			STIEM_CORE_DIR . 'blocks/news-list',
			array_merge(
				$shared_args,
				array(
					'render_callback' => 'stiem_core_render_news_list_block',
				)
			)
		);

		register_block_type(
			STIEM_CORE_DIR . 'blocks/cta-pmb',
			array_merge(
				$shared_args,
				array(
					'render_callback' => 'stiem_core_render_cta_pmb_block',
				)
			)
		);
	}
}
add_action( 'init', 'stiem_core_register_blocks', 10 );

if ( ! function_exists( 'stiem_core_enqueue_block_styles' ) ) {
	/**
	 * Memuat style frontend blok.
	 *
	 * @return void
	 */
	function stiem_core_enqueue_block_styles(): void {
		wp_enqueue_style( 'stiem-core-blocks' );
	}
}
add_action( 'wp_enqueue_scripts', 'stiem_core_enqueue_block_styles' );

if ( ! function_exists( 'stiem_core_is_block_editor_preview' ) ) {
	/**
	 * Apakah request saat ini berasal dari preview ServerSideRender editor.
	 *
	 * @return bool
	 */
	function stiem_core_is_block_editor_preview(): bool {
		return defined( 'REST_REQUEST' ) && REST_REQUEST && is_user_logged_in() && current_user_can( 'edit_posts' );
	}
}

if ( ! function_exists( 'stiem_core_block_empty_message' ) ) {
	/**
	 * Pesan kosong untuk preview editor.
	 *
	 * @param string $message Pesan.
	 * @return string
	 */
	function stiem_core_block_empty_message( string $message ): string {
		return '<div class="stiem-block__empty" role="note">' . esc_html( $message ) . '</div>';
	}
}

if ( ! function_exists( 'stiem_core_render_quick_links_block' ) ) {
	/**
	 * Render blok Tautan Layanan STIEM.
	 *
	 * @param array<string, mixed> $attributes Atribut blok.
	 * @return string
	 */
	function stiem_core_render_quick_links_block( array $attributes = array() ): string {
		$links = get_option( 'stiem_homepage_quick_links', array() );
		$links = is_array( $links ) ? $links : array();

		$wrapper_attributes = get_block_wrapper_attributes(
			array(
				'class' => 'stiem-block stiem-block--quick-links',
			)
		);

		if ( empty( $links ) ) {
			if ( stiem_core_is_block_editor_preview() ) {
				return sprintf(
					'<div %s>%s</div>',
					$wrapper_attributes, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- dari get_block_wrapper_attributes().
					stiem_core_block_empty_message( __( 'Belum ada tautan layanan. Isi di menu Portal STIEM → Akses Cepat / Tautan Layanan.', 'stiem-core' ) )
				);
			}
			return '';
		}

		$eyebrow = isset( $attributes['eyebrow'] ) ? sanitize_text_field( (string) $attributes['eyebrow'] ) : __( 'Akses Cepat', 'stiem-core' );
		$title   = isset( $attributes['title'] ) ? sanitize_text_field( (string) $attributes['title'] ) : __( 'Layanan & Tautan Cepat', 'stiem-core' );
		$title_id = wp_unique_id( 'stiem-quick-links-title-' );

		ob_start();
		?>
		<div <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			<?php if ( '' !== $title || '' !== $eyebrow ) : ?>
				<div class="stiem-block__header">
					<?php if ( '' !== $eyebrow ) : ?>
						<p class="stiem-block__eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
					<?php endif; ?>
					<?php if ( '' !== $title ) : ?>
						<h2 id="<?php echo esc_attr( $title_id ); ?>" class="stiem-block__title"><?php echo esc_html( $title ); ?></h2>
					<?php endif; ?>
				</div>
			<?php endif; ?>

			<div class="stiem-quick-links" aria-labelledby="<?php echo esc_attr( $title_id ); ?>">
				<?php
				foreach ( $links as $link ) :
					if ( ! is_array( $link ) ) {
						continue;
					}

					$label       = isset( $link['label'] ) ? trim( (string) $link['label'] ) : '';
					$description = isset( $link['description'] ) ? trim( (string) $link['description'] ) : '';
					$url         = isset( $link['url'] ) ? trim( (string) $link['url'] ) : '';
					$external    = ! empty( $link['external'] );

					if ( '' === $label || '' === $url ) {
						continue;
					}
					?>
					<a
						class="stiem-quick-link"
						href="<?php echo esc_url( $url ); ?>"
						<?php if ( $external ) : ?>target="_blank" rel="noopener noreferrer"<?php endif; ?>
					>
						<span class="stiem-quick-link__label"><?php echo esc_html( $label ); ?></span>
						<?php if ( '' !== $description ) : ?>
							<span class="stiem-quick-link__description"><?php echo esc_html( $description ); ?></span>
						<?php endif; ?>
						<span class="stiem-quick-link__arrow" aria-hidden="true">&rarr;</span>
						<?php if ( $external ) : ?>
							<span class="screen-reader-text"><?php esc_html_e( '(membuka tab baru)', 'stiem-core' ); ?></span>
						<?php endif; ?>
					</a>
				<?php endforeach; ?>
			</div>
		</div>
		<?php
		return (string) ob_get_clean();
	}
}

if ( ! function_exists( 'stiem_core_render_news_list_block' ) ) {
	/**
	 * Render blok Daftar Berita STIEM.
	 *
	 * @param array<string, mixed> $attributes Atribut blok.
	 * @return string
	 */
	function stiem_core_render_news_list_block( array $attributes = array() ): string {
		$count        = isset( $attributes['count'] ) ? absint( $attributes['count'] ) : 3;
		$count        = max( 1, min( 6, $count ) );
		$category     = isset( $attributes['category'] ) ? sanitize_title( (string) $attributes['category'] ) : '';
		$show_excerpt = isset( $attributes['showExcerpt'] ) ? (bool) $attributes['showExcerpt'] : true;
		$eyebrow      = isset( $attributes['eyebrow'] ) ? sanitize_text_field( (string) $attributes['eyebrow'] ) : __( 'Informasi Terbaru', 'stiem-core' );
		$title        = isset( $attributes['title'] ) ? sanitize_text_field( (string) $attributes['title'] ) : __( 'Berita & Informasi Kampus', 'stiem-core' );

		$query_args = array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'posts_per_page'      => $count,
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		);

		if ( '' !== $category ) {
			$query_args['category_name'] = $category;
		}

		$query = new WP_Query(
			apply_filters( 'stiem_core_news_list_block_query_args', $query_args, $attributes )
		);

		$wrapper_attributes = get_block_wrapper_attributes(
			array(
				'class' => 'stiem-block stiem-block--news-list',
			)
		);

		if ( ! $query->have_posts() ) {
			$message = '' !== $category
				? __( 'Tidak ada berita untuk kategori tersebut.', 'stiem-core' )
				: __( 'Belum ada berita yang diterbitkan.', 'stiem-core' );

			if ( stiem_core_is_block_editor_preview() ) {
				return sprintf(
					'<div %s>%s</div>',
					$wrapper_attributes, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					stiem_core_block_empty_message( $message )
				);
			}
			return '';
		}

		$title_id = wp_unique_id( 'stiem-news-list-title-' );

		ob_start();
		?>
		<div <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			<?php if ( '' !== $title || '' !== $eyebrow ) : ?>
				<div class="stiem-block__header">
					<?php if ( '' !== $eyebrow ) : ?>
						<p class="stiem-block__eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
					<?php endif; ?>
					<?php if ( '' !== $title ) : ?>
						<h2 id="<?php echo esc_attr( $title_id ); ?>" class="stiem-block__title"><?php echo esc_html( $title ); ?></h2>
					<?php endif; ?>
				</div>
			<?php endif; ?>

			<div class="stiem-news-grid" aria-labelledby="<?php echo esc_attr( $title_id ); ?>">
				<?php
				while ( $query->have_posts() ) :
					$query->the_post();

					$categories = get_the_category();
					$has_thumb  = has_post_thumbnail();
					?>
					<article <?php post_class( 'entry-card entry-card--default stiem-news-card' ); ?>>
						<?php if ( $has_thumb ) : ?>
							<a class="entry-card__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
								<?php the_post_thumbnail( 'large', array( 'loading' => 'lazy' ) ); ?>
							</a>
						<?php endif; ?>

						<div class="entry-card__body">
							<div class="entry-meta">
								<?php if ( ! empty( $categories ) ) : ?>
									<span class="entry-category">
										<a href="<?php echo esc_url( get_category_link( $categories[0]->term_id ) ); ?>" rel="category tag">
											<?php echo esc_html( $categories[0]->name ); ?>
										</a>
									</span>
								<?php endif; ?>
								<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
							</div>

							<h3 class="entry-card__title">
								<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
							</h3>

							<?php if ( $show_excerpt ) : ?>
								<div class="entry-card__excerpt">
									<?php the_excerpt(); ?>
								</div>
							<?php endif; ?>

							<div class="entry-card__footer">
								<a class="entry-card__more" href="<?php the_permalink(); ?>">
									<?php esc_html_e( 'Baca selengkapnya', 'stiem-core' ); ?>
									<span class="visually-hidden"><?php echo esc_html( get_the_title() ); ?></span>
									<span class="entry-card__arrow" aria-hidden="true">&rarr;</span>
								</a>
							</div>
						</div>
					</article>
					<?php
				endwhile;
				wp_reset_postdata();
				?>
			</div>
		</div>
		<?php
		return (string) ob_get_clean();
	}
}

if ( ! function_exists( 'stiem_core_render_cta_pmb_block' ) ) {
	/**
	 * Render blok CTA PMB STIEM.
	 *
	 * @return string
	 */
	function stiem_core_render_cta_pmb_block(): string {
		$pmb_url = esc_url( trim( (string) get_option( 'stiem_pmb_url', '' ) ), array( 'http', 'https' ) );

		$wrapper_attributes = get_block_wrapper_attributes(
			array(
				'class' => 'stiem-block stiem-block--cta-pmb',
			)
		);

		if ( '' === $pmb_url ) {
			if ( stiem_core_is_block_editor_preview() ) {
				return sprintf(
					'<div %s>%s</div>',
					$wrapper_attributes, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					stiem_core_block_empty_message( __( 'URL PMB belum diatur. Isi di menu Portal STIEM → CTA PMB agar blok tampil di situs.', 'stiem-core' ) )
				);
			}
			return '';
		}

		$eyebrow       = trim( (string) get_option( 'stiem_homepage_cta_eyebrow', '' ) );
		$title         = trim( (string) get_option( 'stiem_homepage_cta_title', '' ) );
		$description   = trim( (string) get_option( 'stiem_homepage_cta_description', '' ) );
		$primary_label = trim( (string) get_option( 'stiem_homepage_cta_primary_label', '' ) );
		$second_label  = trim( (string) get_option( 'stiem_homepage_cta_secondary_label', '' ) );

		$eyebrow       = '' !== $eyebrow ? $eyebrow : __( 'Penerimaan Mahasiswa Baru', 'stiem-core' );
		$title         = '' !== $title ? $title : __( 'Informasi PMB STIEM Bongaya', 'stiem-core' );
		$description   = '' !== $description ? $description : __( 'Kunjungi website resmi PMB untuk informasi jadwal, persyaratan, dan pendaftaran.', 'stiem-core' );
		$primary_label = '' !== $primary_label ? $primary_label : __( 'Daftar Sekarang', 'stiem-core' );
		$second_label  = '' !== $second_label ? $second_label : __( 'Informasi PMB', 'stiem-core' );

		$title_id = wp_unique_id( 'stiem-cta-pmb-title-' );

		ob_start();
		?>
		<div <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			<div class="stiem-block__cta" aria-labelledby="<?php echo esc_attr( $title_id ); ?>">
				<div class="stiem-block__cta-content">
					<p class="stiem-block__cta-eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
					<h2 id="<?php echo esc_attr( $title_id ); ?>" class="stiem-block__cta-title"><?php echo esc_html( $title ); ?></h2>
					<p class="stiem-block__cta-description"><?php echo esc_html( $description ); ?></p>
				</div>
				<div class="stiem-block__cta-actions">
					<a class="btn stiem-btn stiem-btn--outline" href="<?php echo esc_url( $pmb_url ); ?>" target="_blank" rel="noopener noreferrer">
						<?php echo esc_html( $second_label ); ?>
						<span class="screen-reader-text"><?php esc_html_e( '(membuka tab baru)', 'stiem-core' ); ?></span>
					</a>
					<a class="btn stiem-btn stiem-btn--primary" href="<?php echo esc_url( $pmb_url ); ?>" target="_blank" rel="noopener noreferrer">
						<?php echo esc_html( $primary_label ); ?>
						<span class="screen-reader-text"><?php esc_html_e( '(membuka tab baru)', 'stiem-core' ); ?></span>
					</a>
				</div>
			</div>
		</div>
		<?php
		return (string) ob_get_clean();
	}
}
