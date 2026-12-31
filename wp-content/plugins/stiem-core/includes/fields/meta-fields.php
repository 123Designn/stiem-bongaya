<?php
/**
 * Registrasi metadata, meta box admin, dan penyimpanan field STIEM Core.
 *
 * @package StiemCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once STIEM_CORE_DIR . 'includes/fields/field-definitions.php';

if ( ! function_exists( 'stiem_core_meta_auth_callback' ) ) {
	/**
	 * Callback otorisasi perubahan metadata.
	 *
	 * @param bool   $allowed  Apakah diizinkan (default).
	 * @param string $meta_key Nama meta key.
	 * @param int    $post_id  ID post.
	 * @return bool
	 */
	function stiem_core_meta_auth_callback( $allowed, $meta_key, $post_id ): bool {
		return current_user_can( 'edit_post', (int) $post_id );
	}
}

if ( ! function_exists( 'stiem_core_sanitize_date_value' ) ) {
	/**
	 * Memvalidasi string tanggal berformat Y-m-d.
	 *
	 * @param mixed $value Nilai tanggal.
	 * @return string Tanggal valid atau string kosong.
	 */
	function stiem_core_sanitize_date_value( $value ): string {
		$value = trim( (string) $value );

		if ( '' === $value ) {
			return '';
		}

		$date = DateTime::createFromFormat( 'Y-m-d', $value );
		if ( ! $date ) {
			return '';
		}

		return $date->format( 'Y-m-d' ) === $value ? $value : '';
	}
}

if ( ! function_exists( 'stiem_core_sanitize_meta_value' ) ) {
	/**
	 * Menyaring nilai field sesuai tipe field.
	 *
	 * @param mixed $value Nilai mentah.
	 * @param array $field Definisi field.
	 * @return string|int Nilai bersih.
	 */
	function stiem_core_sanitize_meta_value( $value, array $field ) {
		if ( is_array( $value ) || is_object( $value ) ) {
			$value = '';
		}

		$type = isset( $field['type'] ) ? (string) $field['type'] : 'text';

		switch ( $type ) {
			case 'textarea':
				return sanitize_textarea_field( (string) $value );

			case 'url':
				return esc_url_raw( trim( (string) $value ) );

			case 'email':
				return sanitize_email( trim( (string) $value ) );

			case 'date':
				return stiem_core_sanitize_date_value( $value );

			case 'select':
				$value   = sanitize_text_field( (string) $value );
				$options = isset( $field['options'] ) && is_array( $field['options'] ) ? $field['options'] : array();

				return array_key_exists( $value, $options ) ? $value : '';

			case 'image':
				return absint( $value );

			case 'number':
				return absint( $value );

			case 'year':
				$value = sanitize_text_field( trim( (string) $value ) );

				return preg_match( '/^\d{4}$/', $value ) ? $value : '';

			case 'text':
			default:
				return sanitize_text_field( (string) $value );
		}
	}
}

if ( ! function_exists( 'stiem_core_register_meta_fields' ) ) {
	/**
	 * Mendaftarkan seluruh post meta melalui WordPress API.
	 *
	 * @return void
	 */
	function stiem_core_register_meta_fields(): void {
		$definitions = stiem_core_get_meta_field_definitions();

		foreach ( $definitions as $post_type => $group ) {
			if ( ! post_type_exists( $post_type ) || empty( $group['fields'] ) || ! is_array( $group['fields'] ) ) {
				continue;
			}

			foreach ( $group['fields'] as $meta_key => $field ) {
				$is_integer = isset( $field['type'] ) && in_array( $field['type'], array( 'image', 'number' ), true );

				register_post_meta(
					$post_type,
					$meta_key,
					array(
						'type'              => $is_integer ? 'integer' : 'string',
						'single'            => true,
						'default'           => $is_integer ? 0 : '',
						'show_in_rest'      => true,
						'auth_callback'     => 'stiem_core_meta_auth_callback',
						'sanitize_callback' => static function ( $value ) use ( $field ) {
							return stiem_core_sanitize_meta_value( $value, $field );
						},
					)
				);
			}
		}
	}
}
add_action( 'init', 'stiem_core_register_meta_fields', 10 );

if ( ! function_exists( 'stiem_core_add_meta_boxes' ) ) {
	/**
	 * Menambahkan meta box data tambahan ke layar edit CPT.
	 *
	 * @return void
	 */
	function stiem_core_add_meta_boxes(): void {
		$definitions = stiem_core_get_meta_field_definitions();

		foreach ( $definitions as $post_type => $group ) {
			if ( ! post_type_exists( $post_type ) ) {
				continue;
			}

			add_meta_box(
				'stiem-core-fields',
				isset( $group['box_title'] ) ? $group['box_title'] : __( 'Data Tambahan', 'stiem-core' ),
				'stiem_core_render_meta_box',
				$post_type,
				'normal',
				'high'
			);
		}
	}
}
add_action( 'add_meta_boxes', 'stiem_core_add_meta_boxes' );

if ( ! function_exists( 'stiem_core_render_meta_box' ) ) {
	/**
	 * Merender isi meta box.
	 *
	 * @param WP_Post $post Objek post.
	 * @param array   $box  Argumen meta box.
	 * @return void
	 */
	function stiem_core_render_meta_box( $post, $box = array() ): void {
		if ( ! $post instanceof WP_Post ) {
			return;
		}

		$definitions = stiem_core_get_meta_field_definitions();
		$post_type   = $post->post_type;

		if ( ! isset( $definitions[ $post_type ] ) || empty( $definitions[ $post_type ]['fields'] ) ) {
			return;
		}

		$group = $definitions[ $post_type ];
		$fields = $group['fields'];

		wp_nonce_field( 'stiem_core_save_meta_' . $post_type, 'stiem_core_meta_nonce' );
		?>
		<div class="stiem-core-fields">
			<?php if ( ! empty( $group['box_description'] ) ) : ?>
				<p class="description"><?php echo esc_html( $group['box_description'] ); ?></p>
			<?php endif; ?>

			<table class="form-table stiem-core-fields__table" role="presentation">
				<tbody>
					<?php foreach ( $fields as $meta_key => $field ) : ?>
						<?php
						$type        = isset( $field['type'] ) ? (string) $field['type'] : 'text';
						$value       = get_post_meta( $post->ID, $meta_key, true );
						$input_id    = 'stiem-field-' . $meta_key;
						$input_name  = 'stiem_core_meta[' . $meta_key . ']';
						$description = isset( $field['description'] ) ? (string) $field['description'] : '';
						$label       = isset( $field['label'] ) ? (string) $field['label'] : $meta_key;
						?>
						<tr class="stiem-core-field stiem-core-field--<?php echo esc_attr( $type ); ?>">
							<th scope="row">
								<label for="<?php echo esc_attr( $input_id ); ?>"><?php echo esc_html( $label ); ?></label>
							</th>
							<td>
								<?php if ( 'textarea' === $type ) : ?>
									<textarea
										id="<?php echo esc_attr( $input_id ); ?>"
										name="<?php echo esc_attr( $input_name ); ?>"
										class="large-text"
										rows="4"
									><?php echo esc_textarea( (string) $value ); ?></textarea>

								<?php elseif ( 'select' === $type ) : ?>
									<?php $options = isset( $field['options'] ) && is_array( $field['options'] ) ? $field['options'] : array(); ?>
									<select id="<?php echo esc_attr( $input_id ); ?>" name="<?php echo esc_attr( $input_name ); ?>">
										<?php foreach ( $options as $option_value => $option_label ) : ?>
											<option value="<?php echo esc_attr( (string) $option_value ); ?>" <?php selected( (string) $value, (string) $option_value ); ?>>
												<?php echo esc_html( (string) $option_label ); ?>
											</option>
										<?php endforeach; ?>
									</select>

								<?php elseif ( 'image' === $type ) : ?>
									<?php $image_id = absint( $value ); ?>
									<input
										id="<?php echo esc_attr( $input_id ); ?>"
										type="hidden"
										name="<?php echo esc_attr( $input_name ); ?>"
										value="<?php echo esc_attr( (string) $image_id ); ?>"
										data-stiem-media-target="<?php echo esc_attr( $meta_key ); ?>"
									>
									<button
										type="button"
										class="button stiem-core-media-select"
										data-stiem-media-target="<?php echo esc_attr( $meta_key ); ?>"
										data-stiem-media-title="<?php echo esc_attr( sprintf( /* translators: %s: nama field. */ __( 'Pilih %s', 'stiem-core' ), $label ) ); ?>"
									>
										<?php esc_html_e( 'Pilih Gambar', 'stiem-core' ); ?>
									</button>
									<button
										type="button"
										class="button stiem-core-media-remove"
										data-stiem-media-remove="<?php echo esc_attr( $meta_key ); ?>"
										<?php echo 0 === $image_id ? 'hidden' : ''; ?>
									>
										<?php esc_html_e( 'Hapus', 'stiem-core' ); ?>
									</button>
									<div class="stiem-core-media-preview" data-stiem-media-preview="<?php echo esc_attr( $meta_key ); ?>">
										<?php
										if ( $image_id > 0 ) {
											echo wp_kses_post(
												wp_get_attachment_image(
													$image_id,
													'medium',
													false,
													array(
														'style' => 'display:block;max-width:240px;height:auto;margin-top:8px;border-radius:4px;',
													)
												)
											);
										}
										?>
									</div>

								<?php else : ?>
									<?php
									$input_type = 'text';
									$extra_attr = '';

									if ( in_array( $type, array( 'url', 'email', 'date', 'number' ), true ) ) {
										$input_type = $type;
									} elseif ( 'year' === $type ) {
										$extra_attr = ' inputmode="numeric" pattern="[0-9]{4}" maxlength="4"';
									}
									?>
									<input
										id="<?php echo esc_attr( $input_id ); ?>"
										type="<?php echo esc_attr( $input_type ); ?>"
										name="<?php echo esc_attr( $input_name ); ?>"
										value="<?php echo esc_attr( (string) $value ); ?>"
										class="regular-text"<?php echo $extra_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- atribut statis. ?>
									>
								<?php endif; ?>

								<?php if ( '' !== $description ) : ?>
									<p class="description"><?php echo esc_html( $description ); ?></p>
								<?php endif; ?>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
		<?php
	}
}

if ( ! function_exists( 'stiem_core_save_meta_fields' ) ) {
	/**
	 * Menyimpan field metadata saat post disimpan.
	 *
	 * @param int     $post_id ID post.
	 * @param WP_Post $post    Objek post.
	 * @return void
	 */
	function stiem_core_save_meta_fields( int $post_id, $post = null ): void {
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}

		if ( wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) ) {
			return;
		}

		if ( ! $post instanceof WP_Post ) {
			$post = get_post( $post_id );
		}

		if ( ! $post instanceof WP_Post ) {
			return;
		}

		$definitions = stiem_core_get_meta_field_definitions();
		$post_type   = $post->post_type;

		if ( ! isset( $definitions[ $post_type ] ) || empty( $definitions[ $post_type ]['fields'] ) ) {
			return;
		}

		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce diverifikasi di bawah.
		if ( empty( $_POST['stiem_core_meta_nonce'] ) ) {
			return;
		}

		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce diverifikasi di bawah.
		$nonce = sanitize_text_field( wp_unslash( $_POST['stiem_core_meta_nonce'] ) );

		if ( ! wp_verify_nonce( $nonce, 'stiem_core_save_meta_' . $post_type ) ) {
			return;
		}

		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce diverifikasi di atas.
		$raw_values = isset( $_POST['stiem_core_meta'] ) && is_array( $_POST['stiem_core_meta'] )
			? wp_unslash( $_POST['stiem_core_meta'] )
			: array();

		foreach ( $definitions[ $post_type ]['fields'] as $meta_key => $field ) {
			$raw_value = isset( $raw_values[ $meta_key ] ) ? $raw_values[ $meta_key ] : '';

			if ( is_array( $raw_value ) || is_object( $raw_value ) ) {
				$raw_value = '';
			}

			$value = stiem_core_sanitize_meta_value( $raw_value, $field );

			if ( '' === $value || 0 === $value || null === $value ) {
				delete_post_meta( $post_id, $meta_key );
			} else {
				update_post_meta( $post_id, $meta_key, $value );
			}
		}

		if ( 'akreditasi' === $post_type && taxonomy_exists( 'kelompok_akreditasi' ) ) {
			$group_name = isset( $raw_values['_stiem_akreditasi_program_studi'] ) ? sanitize_text_field( (string) $raw_values['_stiem_akreditasi_program_studi'] ) : '';
			$group_term = '' !== $group_name ? get_term_by( 'name', $group_name, 'kelompok_akreditasi' ) : false;

			if ( $group_term instanceof WP_Term ) {
				wp_set_object_terms( $post_id, array( (int) $group_term->term_id ), 'kelompok_akreditasi', false );
			} else {
				wp_set_object_terms( $post_id, array(), 'kelompok_akreditasi', false );
			}
		}
	}
}
add_action( 'save_post', 'stiem_core_save_meta_fields', 10, 2 );

if ( ! function_exists( 'stiem_core_enqueue_admin_fields' ) ) {
	/**
	 * Memuat media uploader dan script admin pada layar edit CPT.
	 *
	 * @param string $hook_suffix Hook layar admin saat ini.
	 * @return void
	 */
	function stiem_core_enqueue_admin_fields( string $hook_suffix ): void {
		if ( ! in_array( $hook_suffix, array( 'post.php', 'post-new.php' ), true ) ) {
			return;
		}

		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;

		if ( ! $screen || ! in_array( $screen->post_type, array_keys( stiem_core_get_meta_field_definitions() ), true ) ) {
			return;
		}

		wp_enqueue_media();
		wp_enqueue_script(
			'stiem-core-admin-fields',
			STIEM_CORE_URI . 'assets/js/admin-fields.js',
			array( 'jquery', 'media-editor' ),
			STIEM_CORE_VERSION,
			true
		);
	}
}
add_action( 'admin_enqueue_scripts', 'stiem_core_enqueue_admin_fields' );
