( function ( wp ) {
	'use strict';

	if ( ! wp || ! wp.blocks || ! wp.element ) {
		return;
	}

	var el = wp.element.createElement;
	var Fragment = wp.element.Fragment;
	var __ = wp.i18n.__;
	var registerBlockType = wp.blocks.registerBlockType;
	var InspectorControls = wp.blockEditor.InspectorControls;
	var useBlockProps = wp.blockEditor.useBlockProps;
	var PanelBody = wp.components.PanelBody;
	var TextControl = wp.components.TextControl;
	var RangeControl = wp.components.RangeControl;
	var ToggleControl = wp.components.ToggleControl;
	var ServerSideRender = wp.serverSideRender;

	function renderPreview( name, attributes ) {
		if ( ! ServerSideRender ) {
			return el(
				'p',
				{ className: 'stiem-block__empty' },
				__( 'Pratinjau blok tidak tersedia di editor ini.', 'stiem-core' )
			);
		}

		return el( ServerSideRender, {
			block: name,
			attributes: attributes,
		} );
	}

	function withPreview( name, props, inspector ) {
		var blockProps = useBlockProps ? useBlockProps() : {};
		var children = [];

		if ( inspector ) {
			children.push(
				el( InspectorControls, { key: 'inspector' }, inspector )
			);
		}

		children.push(
			el(
				'div',
				Object.assign( {}, blockProps, { key: 'preview' } ),
				renderPreview( name, props.attributes )
			)
		);

		return el( Fragment, null, children );
	}

	registerBlockType( 'stiem/quick-links', {
		edit: function ( props ) {
			var attributes = props.attributes;

			return withPreview(
				'stiem/quick-links',
				props,
				el(
					PanelBody,
					{ title: __( 'Pengaturan Tautan Layanan', 'stiem-core' ), initialOpen: true },
					el( TextControl, {
						label: __( 'Label kecil (eyebrow)', 'stiem-core' ),
						value: attributes.eyebrow || '',
						onChange: function ( value ) {
							props.setAttributes( { eyebrow: value } );
						},
					} ),
					el( TextControl, {
						label: __( 'Judul', 'stiem-core' ),
						value: attributes.title || '',
						onChange: function ( value ) {
							props.setAttributes( { title: value } );
						},
					} ),
					el(
						'p',
						{ className: 'description' },
						__( 'Daftar tautan diambil dari menu Portal STIEM → Akses Cepat / Tautan Layanan.', 'stiem-core' )
					)
				)
			);
		},
		save: function () {
			return null;
		},
	} );

	registerBlockType( 'stiem/news-list', {
		edit: function ( props ) {
			var attributes = props.attributes;

			return withPreview(
				'stiem/news-list',
				props,
				el(
					PanelBody,
					{ title: __( 'Pengaturan Daftar Berita', 'stiem-core' ), initialOpen: true },
					el( TextControl, {
						label: __( 'Label kecil (eyebrow)', 'stiem-core' ),
						value: attributes.eyebrow || '',
						onChange: function ( value ) {
							props.setAttributes( { eyebrow: value } );
						},
					} ),
					el( TextControl, {
						label: __( 'Judul', 'stiem-core' ),
						value: attributes.title || '',
						onChange: function ( value ) {
							props.setAttributes( { title: value } );
						},
					} ),
					el( RangeControl, {
						label: __( 'Jumlah berita', 'stiem-core' ),
						value: attributes.count || 3,
						min: 1,
						max: 6,
						onChange: function ( value ) {
							props.setAttributes( { count: value } );
						},
					} ),
					el( TextControl, {
						label: __( 'Slug kategori (opsional)', 'stiem-core' ),
						help: __( 'Contoh: berita atau pengumuman. Kosongkan untuk semua kategori.', 'stiem-core' ),
						value: attributes.category || '',
						onChange: function ( value ) {
							props.setAttributes( { category: value } );
						},
					} ),
					el( ToggleControl, {
						label: __( 'Tampilkan ringkasan', 'stiem-core' ),
						checked: attributes.showExcerpt !== false,
						onChange: function ( value ) {
							props.setAttributes( { showExcerpt: value } );
						},
					} )
				)
			);
		},
		save: function () {
			return null;
		},
	} );

	registerBlockType( 'stiem/cta-pmb', {
		edit: function ( props ) {
			return withPreview(
				'stiem/cta-pmb',
				props,
				el(
					PanelBody,
					{ title: __( 'CTA PMB', 'stiem-core' ), initialOpen: true },
					el(
						'p',
						{ className: 'description' },
						__( 'URL PMB, judul, deskripsi, dan label tombol diatur di menu Portal STIEM → CTA PMB.', 'stiem-core' )
					)
				)
			);
		},
		save: function () {
			return null;
		},
	} );
} )( window.wp );
