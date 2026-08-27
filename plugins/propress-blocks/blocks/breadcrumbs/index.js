(function (blocks, element, components, blockEditor, i18n) {
	'use strict';
	const el = element.createElement;
	const InspectorControls = blockEditor.InspectorControls;
	const useBlockProps = blockEditor.useBlockProps;
	blocks.registerBlockType('propress/breadcrumbs', {
		edit: function (props) {
			const attrs = props.attributes;
			return [
				el(InspectorControls, { key: 'settings' }, el(components.PanelBody, { title: i18n.__('Breadcrumb settings', 'propress-blocks') },
					el(components.TextControl, { label: i18n.__('Home label', 'propress-blocks'), value: attrs.homeLabel, onChange: function (value) { props.setAttributes({ homeLabel: value }); } }),
					el(components.TextControl, { label: i18n.__('Separator', 'propress-blocks'), value: attrs.separator, onChange: function (value) { props.setAttributes({ separator: value }); } }),
					el(components.ToggleControl, { label: i18n.__('Show current page', 'propress-blocks'), checked: attrs.showCurrent, onChange: function (value) { props.setAttributes({ showCurrent: value }); } })
				)),
				el('nav', useBlockProps({ key: 'preview', className: 'propress-breadcrumbs' }), el('ol', null,
					el('li', null, attrs.homeLabel),
					el('li', null, el('span', { 'aria-hidden': 'true', className: 'propress-breadcrumbs__separator' }, attrs.separator), i18n.__('Current page', 'propress-blocks'))
				))
			];
		},
		save: function () { return null; }
	});
})(window.wp.blocks, window.wp.element, window.wp.components, window.wp.blockEditor, window.wp.i18n);
