( function() {
	var __ = wp.i18n.__;
	var el = wp.element.createElement;
	var registerBlockType = wp.blocks.registerBlockType;
	var blockEditor = wp.blockEditor || {};
	var InspectorControls = blockEditor.InspectorControls;
	var useBlockProps = blockEditor.useBlockProps;
	var PanelBody = wp.components.PanelBody;
	var SelectControl = wp.components.SelectControl;
	var TextControl = wp.components.TextControl;
	var ServerSideRender = wp.serverSideRender && wp.serverSideRender.default ? wp.serverSideRender.default : wp.serverSideRender;
	var localized = window.cbP6SupportButtonsBlock || {};

	registerBlockType( 'cb-p6/support-buttons', {
		title: __( 'Support Buttons', 'cb_p6' ),
		description: __( 'Displays the Patreon button and the enabled support provider buttons.', 'cb_p6' ),
		icon: 'heart',
		category: 'widgets',
		keywords: [
			__( 'Patreon', 'cb_p6' ),
			__( 'Ko-fi', 'cb_p6' ),
			__( 'Buy Me a Coffee', 'cb_p6' ),
			__( 'support', 'cb_p6' ),
			__( 'donate', 'cb_p6' )
		],
		attributes: {
			align: {
				type: 'string',
				default: 'center',
			},
			source: {
				type: 'string',
				default: 'site',
			},
			showMessage: {
				type: 'string',
				default: 'inherit',
			},
			message: {
				type: 'string',
				default: '',
			},
		},

		edit: function( props ) {
			var align = props.attributes.align || 'center';
			var source = props.attributes.source || 'site';
			var showMessage = props.attributes.showMessage || 'inherit';
			var message = props.attributes.message || '';
			var blockProps = useBlockProps ? useBlockProps( { className: 'cb_p6_support_block_editor' } ) : { className: 'cb_p6_support_block_editor' };
			var preview = null;

			if ( ServerSideRender ) {
				preview = el( ServerSideRender, {
					block: 'cb-p6/support-buttons',
					attributes: props.attributes,
				} );
			} else {
				preview = el( 'div', { className: 'cb_p6_support_block_editor_notice' },
					__( 'The Support Buttons preview requires a newer version of WordPress.', 'cb_p6' )
				);
			}

			return el( wp.element.Fragment, null,
				el( InspectorControls, { key: 'inspector' },
					el( PanelBody, {
						title: __( 'Support Button Settings', 'cb_p6' ),
						initialOpen: true,
					},
						el( SelectControl, {
							label: __( 'Alignment', 'cb_p6' ),
							value: align,
							options: [
								{ label: __( 'Left', 'cb_p6' ), value: 'left' },
								{ label: __( 'Center', 'cb_p6' ), value: 'center' },
								{ label: __( 'Right', 'cb_p6' ), value: 'right' }
							],
							onChange: function( value ) {
								props.setAttributes( { align: value } );
							},
						} ),
						el( SelectControl, {
							label: __( 'Support account', 'cb_p6' ),
							help: __( '“Post author” uses the current post author’s accounts and falls back to the site account when none is available.', 'cb_p6' ),
							value: source,
							options: [
								{ label: __( 'Site account', 'cb_p6' ), value: 'site' },
								{ label: __( 'Post author', 'cb_p6' ), value: 'post_author' }
							],
							onChange: function( value ) {
								props.setAttributes( { source: value } );
							},
						} ),
						el( SelectControl, {
							label: __( 'Message above buttons', 'cb_p6' ),
							value: showMessage,
							options: [
								{ label: __( 'Inherit post button setting', 'cb_p6' ), value: 'inherit' },
								{ label: __( 'Show', 'cb_p6' ), value: 'yes' },
								{ label: __( 'Hide', 'cb_p6' ), value: 'no' }
							],
							onChange: function( value ) {
								props.setAttributes( { showMessage: value } );
							},
						} ),
						el( TextControl, {
							label: __( 'Message text', 'cb_p6' ),
							value: message,
							placeholder: localized.defaultMessage || '',
							help: __( 'Leave empty to use the message configured in Button settings. {authorname} and {sitename} are replaced automatically.', 'cb_p6' ),
							disabled: showMessage === 'no',
							onChange: function( value ) {
								props.setAttributes( { message: value } );
							},
						} )
					)
				),
				el( 'div', blockProps, preview )
			);
		},

		save: function() {
			return null;
		},
	} );
} )();
