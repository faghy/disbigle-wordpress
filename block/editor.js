/**
 * Editor side of the "Share on Disbigle" block: no build step, only WordPress globals.
 * The button itself is rendered on the server (Share_On_Disbigle::render_block).
 */
( function ( blocks, element, blockEditor, components, i18n, serverSideRender ) {
	var el = element.createElement;
	var __ = i18n.__;

	blocks.registerBlockType( 'share-on-disbigle/button', {
		edit: function ( props ) {
			var display = props.attributes.display;
			return el(
				element.Fragment,
				null,
				el(
					blockEditor.InspectorControls,
					null,
					el(
						components.PanelBody,
						{ title: __( 'Button', 'share-on-disbigle' ) },
						el( components.SelectControl, {
							label: __( 'Show', 'share-on-disbigle' ),
							value: display,
							options: [
								{ value: '', label: __( 'As in the plugin settings', 'share-on-disbigle' ) },
								{ value: 'full', label: __( 'Logo and "Share on Disbigle"', 'share-on-disbigle' ) },
								{ value: 'icon', label: __( 'Logo only', 'share-on-disbigle' ) },
							],
							onChange: function ( value ) {
								props.setAttributes( { display: value } );
							},
						} )
					)
				),
				el(
					'div',
					blockEditor.useBlockProps(),
					el( serverSideRender, {
						block: 'share-on-disbigle/button',
						attributes: props.attributes,
						urlQueryArgs: props.context.postId ? { post_id: props.context.postId } : {},
					} )
				)
			);
		},
		save: function () {
			return null;
		},
	} );
} )(
	window.wp.blocks,
	window.wp.element,
	window.wp.blockEditor,
	window.wp.components,
	window.wp.i18n,
	window.wp.serverSideRender
);
