( function () {
	'use strict';

	/**
	 * Media picker sederhana untuk field gambar meta box STIEM Core.
	 */
	document.addEventListener( 'click', function ( event ) {
		const selectButton = event.target.closest( '.stiem-core-media-select' );

		if ( selectButton ) {
			event.preventDefault();

			if ( ! window.wp || ! window.wp.media ) {
				return;
			}

			const targetKey = selectButton.getAttribute( 'data-stiem-media-target' );
			const input = targetKey ? document.getElementById( 'stiem-field-' + targetKey ) : null;
			const preview = targetKey ? document.querySelector( '[data-stiem-media-preview="' + targetKey + '"]' ) : null;
			const removeButton = targetKey ? document.querySelector( '[data-stiem-media-remove="' + targetKey + '"]' ) : null;

			const frame = window.wp.media( {
				title: selectButton.getAttribute( 'data-stiem-media-title' ) || 'Pilih gambar',
				library: { type: 'image' },
				button: { text: 'Gunakan gambar ini' },
				multiple: false,
			} );

			frame.on( 'select', function () {
				const attachment = frame.state().get( 'selection' ).first().toJSON();

				if ( ! attachment || ! attachment.id ) {
					return;
				}

				if ( input ) {
					input.value = String( attachment.id );
				}

				if ( preview ) {
					const image = document.createElement( 'img' );
					image.src = attachment.url;
					image.alt = '';
					image.style.display = 'block';
					image.style.maxWidth = '240px';
					image.style.height = 'auto';
					image.style.marginTop = '8px';
					image.style.borderRadius = '4px';
					preview.innerHTML = '';
					preview.appendChild( image );
				}

				if ( removeButton ) {
					removeButton.hidden = false;
				}
			} );

			frame.open();
			return;
		}

		const removeMediaButton = event.target.closest( '.stiem-core-media-remove' );

		if ( removeMediaButton ) {
			event.preventDefault();

			const targetKey = removeMediaButton.getAttribute( 'data-stiem-media-remove' );
			const input = targetKey ? document.getElementById( 'stiem-field-' + targetKey ) : null;
			const preview = targetKey ? document.querySelector( '[data-stiem-media-preview="' + targetKey + '"]' ) : null;

			if ( input ) {
				input.value = '0';
			}

			if ( preview ) {
				preview.innerHTML = '';
			}

			removeMediaButton.hidden = true;
		}
	} );
} )();
