/* The three blocks in the editor. Plain JavaScript, no build step. */
( function ( wp ) {
	var el = wp.element.createElement;
	var __ = wp.i18n.__;
	var SelectControl = wp.components.SelectControl;
	var widgets = window.lunonisWidgets || {};
	var sizes = [
		{ value: 'small', label: __( 'Small', 'lunonis-widgets' ) },
		{ value: 'wide', label: __( 'Wide', 'lunonis-widgets' ) }
	];
	var themes = [
		{ value: 'light', label: __( 'Light', 'lunonis-widgets' ) },
		{ value: 'dark', label: __( 'Dark', 'lunonis-widgets' ) }
	];

	Object.keys( widgets ).forEach( function ( name ) {
		var widget = widgets[ name ];
		var languages = [ { value: 'auto', label: __( 'Same as the site', 'lunonis-widgets' ) } ].concat( widget.languages );

		wp.blocks.registerBlockType( name, {
			edit: function ( props ) {
				var select = function ( key, label, options ) {
					return el( SelectControl, {
						label: label,
						value: props.attributes[ key ],
						options: options,
						__next40pxDefaultSize: true,
						__nextHasNoMarginBottom: true,
						onChange: function ( value ) {
							var next = {};
							next[ key ] = value;
							props.setAttributes( next );
						}
					} );
				};
				return el(
					'div',
					wp.blockEditor.useBlockProps(),
					el(
						wp.blockEditor.InspectorControls,
						null,
						el(
							wp.components.PanelBody,
							{ title: widget.title },
							select( 'lang', __( 'Language', 'lunonis-widgets' ), languages ),
							select( 'size', __( 'Size', 'lunonis-widgets' ), sizes ),
							select( 'theme', __( 'Theme', 'lunonis-widgets' ), themes )
						)
					),
					el( wp.components.Placeholder, {
						label: widget.title,
						instructions: __( 'The widget is shown on the published page. Choose its language, size and theme in the block settings.', 'lunonis-widgets' )
					} )
				);
			},
			save: function () {
				return null; // Rendered by PHP.
			}
		} );
	} );
} )( window.wp );
