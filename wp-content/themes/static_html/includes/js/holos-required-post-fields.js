(function () {
	const { registerPlugin } = wp.plugins;
	const { useSelect, dispatch } = wp.data;
	const { useEffect, createElement } = wp.element;

	function RequiredAttributesPlugin() {

		const categories = useSelect(select =>
			select('core/editor').getEditedPostAttribute('categories')
		);

		const title = useSelect(select =>
			select('core/editor').getEditedPostAttribute('title')
		);

		const featuredMedia = useSelect(select =>
			select('core/editor').getEditedPostAttribute('featured_media')
		);

		const tags = useSelect(select =>
			select('core/editor').getEditedPostAttribute('tags')
		);

		const requiredAttributes = [
			{
				state: categories,
				check: value => value && value.length,
				error: 'categoría',
			},
			{
				state: title,
				check: value => value,
				error: 'título',
			},
			{
				state: featuredMedia,
				check: value => value,
				error: 'imagen destacada',
			},
			{
				state: tags,
				check: value => value && value.length,
				error: 'tag',
			},
		];

		useEffect(() => {
			const errors = [];

			requiredAttributes.forEach(attr => {
				if (!attr.check(attr.state)) {
					errors.push(attr.error);
				}
			});

			if (errors.length) {
				dispatch('core/editor').lockPostSaving('required-attributes');
				dispatch('core/notices').createNotice(
					'error',
					'Falta especificar uno o más atributos: ' + errors.join(', '),
					{ id: 'required-attributes', isDismissible: false }
				);
			} else {
				dispatch('core/editor').unlockPostSaving('required-attributes');
				dispatch('core/notices').removeNotice('required-attributes');
			}
		}, [categories, title, featuredMedia, tags]);

		return null; // <></>
	}

	registerPlugin('holos-required-post-fields', {
		render: RequiredAttributesPlugin,
	});
})();
