(function (blocks, element, components, blockEditor, i18n) {
	'use strict';
	const el = element.createElement;
	blocks.registerBlockType('propress/current-year', {
		edit: function (props) {
			const attrs = props.attributes;
			return [
				el(blockEditor.InspectorControls, { key: 'settings' }, el(components.PanelBody, { title: i18n.__('Text', 'propress-blocks') },
					el(components.TextControl, { label: i18n.__('Prefix', 'propress-blocks'), value: attrs.prefix, onChange: function (value) { props.setAttributes({ prefix: value }); } }),
					el(components.TextControl, { label: i18n.__('Suffix', 'propress-blocks'), value: attrs.suffix, onChange: function (value) { props.setAttributes({ suffix: value }); } })
				)),
				el('span', blockEditor.useBlockProps({ key: 'preview', className: 'propress-current-year' }), attrs.prefix + new Date().getFullYear() + attrs.suffix)
			];
		},
		save: function () { return null; }
	});
})(window.wp.blocks, window.wp.element, window.wp.components, window.wp.blockEditor, window.wp.i18n);
