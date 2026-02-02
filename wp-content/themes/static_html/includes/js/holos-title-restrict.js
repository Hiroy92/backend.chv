const { useEffect } = wp.element;
const { registerPlugin } = wp.plugins;
const { useSelect, dispatch } = wp.data;

registerPlugin('holos-title-restrict', {
    render: () => {

        const TITLE_RESTRICT = 'title-restrict';

        const rawTitle = useSelect(select =>
            select('core/editor').getEditedPostAttribute('title')
        );

        const title = rawTitle || ""; // 👈 Evita undefined

        useEffect(() => {
            const notices = wp.data.select('core/notices').getNotices();
            const exists = notices.some(n => n.id === TITLE_RESTRICT);

            if (title.length <= 100) {

                dispatch('core/editor').unlockPostSaving(TITLE_RESTRICT);

                if (exists) {
                    dispatch('core/notices').removeNotice(TITLE_RESTRICT);
                }

            } else {

                dispatch('core/editor').lockPostSaving(TITLE_RESTRICT);

                if (!exists) {
                    dispatch('core/notices').createNotice(
                        'error',
                        'El título debe contener máximo 100 caracteres',
                        {
                            id: TITLE_RESTRICT,
                            isDismissible: true,
                        }
                    );
                }
            }

        }, [title]);

        return null;
    }
});
