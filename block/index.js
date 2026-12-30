/**
 * Block "Homipol flyer deals search" in the block editor. Plain JavaScript on the WordPress globals (no build step).
 * The editor shows a placeholder with the look setting; the real search box appears on the published page
 * (render.php + the Homipol script).
 */
( function ( blocks, element, blockEditor, components, i18n ) {
	var el = element.createElement;
	var __ = i18n.__;

	blocks.registerBlockType( 'homipol/search', {
		edit: function ( props ) {
			var theme = props.attributes.theme || 'auto';
			var looks = [
				{ value: 'auto', label: __( 'Match the page', 'homipol' ) },
				{ value: 'light', label: __( 'Always light', 'homipol' ) },
				{ value: 'dark', label: __( 'Always dark', 'homipol' ) },
			];
			var blockProps = blockEditor.useBlockProps( {
				className: 'homipol-block-placeholder is-look-' + theme,
			} );

			return el(
				element.Fragment,
				null,
				el(
					blockEditor.InspectorControls,
					null,
					el(
						components.PanelBody,
						{ title: __( 'Appearance', 'homipol' ) },
						el( components.SelectControl, {
							label: __( 'Look of the search box', 'homipol' ),
							value: theme,
							options: looks,
							onChange: function ( value ) {
								props.setAttributes( { theme: value } );
							},
							__nextHasNoMarginBottom: true,
							__next40pxDefaultSize: true,
						} )
					)
				),
				el(
					'div',
					blockProps,
					el(
						'span',
						{ className: 'homipol-block-placeholder__icon', 'aria-hidden': 'true' },
						el(
							'svg',
							{ viewBox: '0 0 24 24', width: 22, height: 22, focusable: 'false' },
							el( 'circle', { cx: 10.5, cy: 10.5, r: 6.5, fill: 'none', stroke: 'currentColor', strokeWidth: 2.2 } ),
							el( 'line', { x1: 15.5, y1: 15.5, x2: 20.5, y2: 20.5, stroke: 'currentColor', strokeWidth: 2.4, strokeLinecap: 'round' } )
						)
					),
					el(
						'span',
						{ className: 'homipol-block-placeholder__text' },
						el( 'strong', null, __( 'Homipol flyer deals search', 'homipol' ) ),
						el( 'span', null, __( 'The search box appears on the published page.', 'homipol' ) )
					)
				)
			);
		},
		save: function () {
			return null;
		},
	} );
} )( window.wp.blocks, window.wp.element, window.wp.blockEditor, window.wp.components, window.wp.i18n );
