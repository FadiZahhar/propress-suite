(function (blocks, element, components, blockEditor, i18n) {
	'use strict';
	const el = element.createElement;
	blocks.registerBlockType('propress/reading-time', {
		edit: function (props) {
			const attrs = props.attributes;
			return [
				el(blockEditor.InspectorControls, { key: 'settings' }, el(components.PanelBody, { title: i18n.__('Reading time settings', 'propress-blocks') },
					el(components.RangeControl, { label: i18n.__('Words per minute', 'propress-blocks'), value: attrs.wordsPerMinute, min: 100, max: 500, step: 10, onChange: function (value) { props.setAttributes({ wordsPerMinute: value }); } }),
					el(components.TextControl, { label: i18n.__('Prefix', 'propress-blocks'), value: attrs.prefix, onChange: function (value) { props.setAttributes({ prefix: value }); } }),
					el(components.TextControl, { label: i18n.__('Suffix', 'propress-blocks'), value: attrs.suffix, onChange: function (value) { props.setAttributes({ suffix: value }); } })
				)),
				el('span', blockEditor.useBlockProps({ key: 'preview', className: 'propress-reading-time' }), attrs.prefix + '5' + attrs.suffix)
			];
		},
		save: function () { return null; }
	});
})(window.wp.blocks, window.wp.element, window.wp.components, window.wp.blockEditor, window.wp.i18n);
