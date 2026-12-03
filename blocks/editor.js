( function ( wp ) {
	var el = wp.element.createElement;
	var __ = wp.i18n.__;
	var InspectorControls = wp.blockEditor.InspectorControls;
	var PanelBody = wp.components.PanelBody;
	var ToggleControl = wp.components.ToggleControl;
	var ServerSideRender = wp.serverSideRender;

	function makeEdit( name, panelTitle, toggles ) {
		return function ( props ) {
			var controls = toggles.map( function ( toggle ) {
				return el( ToggleControl, {
					key: toggle.attr,
					label: toggle.label,
					checked: !! props.attributes[ toggle.attr ],
					onChange: function ( value ) {
						var change = {};
						change[ toggle.attr ] = value;
						props.setAttributes( change );
					}
				} );
			} );
			var blockProps = wp.blockEditor.useBlockProps();
			var preview = ServerSideRender ?
				el( ServerSideRender, { block: name, attributes: props.attributes } ) :
				el( 'p', {}, __( 'Preview unavailable in this editor.', 'correct-cookie-consent' ) );
			return el(
				'div',
				blockProps,
				el( InspectorControls, {}, el( PanelBody, { title: panelTitle, initialOpen: true }, controls ) ),
				preview
			);
		};
	}

	wp.blocks.registerBlockType( 'correct-cookie-consent/full-page', {
		edit: makeEdit( 'correct-cookie-consent/full-page', __( 'Sections', 'correct-cookie-consent' ), [
			{ attr: 'showWhat', label: __( 'What are cookies', 'correct-cookie-consent' ) },
			{ attr: 'showHow', label: __( 'How we use cookies', 'correct-cookie-consent' ) },
			{ attr: 'showManage', label: __( 'Managing cookies', 'correct-cookie-consent' ) },
			{ attr: 'showLegal', label: __( 'Legal basis', 'correct-cookie-consent' ) },
			{ attr: 'showRights', label: __( 'Your rights', 'correct-cookie-consent' ) },
			{ attr: 'showConsent', label: __( 'Your consent', 'correct-cookie-consent' ) }
		] ),
		save: function () {
			return null;
		}
	} );

	wp.blocks.registerBlockType( 'correct-cookie-consent/cookies-table', {
		edit: makeEdit( 'correct-cookie-consent/cookies-table', __( 'Settings', 'correct-cookie-consent' ), [
			{ attr: 'showSettingsLink', label: __( 'Show link to change settings', 'correct-cookie-consent' ) }
		] ),
		save: function () {
			return null;
		}
	} );
}( window.wp ) );
