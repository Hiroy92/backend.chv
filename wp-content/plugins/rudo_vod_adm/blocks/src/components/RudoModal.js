// Interceptor de botones RUDO para Gutenberg
class RudoButtonInterceptor {
    constructor() {
        this.init();
    }

    init() {
        // Solo ejecutar en Gutenberg
        if (!this.isGutenberg()) {
            return;
        }

        // console.log(' RUDO Button Interceptor activado para Gutenberg');
        this.setupInterceptors();
    }

    isGutenberg() {
        return document.body.classList.contains('block-editor-page') ||
            window.wp && window.wp.blocks;
    }

    setupInterceptors() {
        // Usar delegación de eventos para capturar botones dinámicos
        document.addEventListener('click', (e) => {
            const button = e.target.closest('button[class*="rudo-button"]');
            if (!button) return;

            // Solo interceptar si estamos dentro del modal de RUDO
            const rudoModal = button.closest('#myModalRudoListVod, #TB_window');
            if (!rudoModal) return;

            e.preventDefault();
            e.stopPropagation();

            this.handleButtonClick(button, e);
        }, true); // useCapture = true para interceptar antes que otros handlers
    }

    handleButtonClick(button, originalEvent) {
        const buttonData = this.extractButtonData(button);

        //  console.log('🔘 Botón RUDO interceptado:', {
        //     type: buttonData.type,
        //     key: buttonData.key,
        //     data: buttonData
        // });

        switch (buttonData.type) {
            case 'associate':
                this.handleAssociateButton(buttonData, originalEvent);
                break;
            case 'embed':
                this.handleEmbedButton(buttonData, originalEvent);
                break;
            case 'associate_embed':
                this.handleAssociateEmbedButton(buttonData, originalEvent);
                break;
            default:
                console.warn('⚠️ Tipo de botón no reconocido:', buttonData.type);
        }
    }

    extractButtonData(button) {
        const classList = Array.from(button.classList);
        let type = 'unknown';

        if (classList.includes('rudo-button-associate-vod')) {
            type = 'associate';
        } else if (classList.includes('rudo-button-embed-vod')) {
            type = 'embed';
        } else if (classList.includes('rudo-button-associate-embed-vod')) {
            type = 'associate_embed';
        }

        return {
            type: type,
            key: button.dataset.key || '',
            duration: button.dataset.duration || '',
            podcast: button.dataset.podcast || '0',
            tipo: button.dataset.tipo || 'video',
            download: button.dataset.download || '',
            isSquare: button.dataset.isSquare || '0',
            btn: button.dataset.btn || '',
            element: button
        };
    }

    handleAssociateButton(data, event) {
        // console.log('🔴 Botón ASOCIAR interceptado:', data);

        // Aquí puedes agregar tu lógica personalizada para Gutenberg
        // Por ejemplo, insertar un bloque de video directamente
        this.insertVideoBlock(data);

        // Cerrar el modal
        this.closeModal();
    }

    handleEmbedButton(data, event) {
        // console.log('🔵 Botón EMBED interceptado:', data);

        // Aquí puedes agregar tu lógica para insertar el iframe
        this.insertEmbedCode(data);

        // Cerrar el modal
        this.closeModal();
    }

    handleAssociateEmbedButton(data, event) {
        // console.log('🟣 Botón ASOCIAR + EMBED interceptado:', data);

        // Solo insertar una vez (tanto asociar como embed hacen lo mismo)
        this.insertVideoBlock(data);

        // Cerrar el modal
        this.closeModal();
    }

    insertVideoBlock(data) {
        // Insertar bloque HTML con iframe de RUDO en modo previsualización
        // console.log('Insertando bloque de video:', data.key);

        if (window.wp && window.wp.data) {
            const { dispatch } = window.wp.data;
            const { createBlock } = window.wp.blocks;

            try {
                // Generar el HTML completo con previsualización
                const videoHTML = this.generateVideoHTML(data);

                // Crear bloque HTML en modo previsualización
                const htmlBlock = createBlock('core/html', {
                    content: videoHTML
                });

                dispatch('core/block-editor').insertBlocks([htmlBlock]);
                // console.log('Bloque de video insertado correctamente');
            } catch (error) {
                console.error('Error al insertar bloque:', error);
                // Fallback: insertar como párrafo
                this.insertVideoAsParagraph(data);
            }
        }
    }

    insertEmbedCode(data) {
        // console.log(' Insertando código embed:', data.key);
        // Esta función ahora será igual a insertVideoBlock para evitar duplicados
        this.insertVideoBlock(data);
    }

    generateVideoHTML(data) {
        // Generar HTML simple como en modo clásico
        const baseUrl = data.podcast === '0' ? '//rudo.video/vod' : '//rudo.video/podcast';
        const videoUrl = `${baseUrl}/${data.key}`;

        return `<p><iframe id="vrudo" class="vrudo" src="${videoUrl}" width="700" height="394" frameborder="0" scrolling="no" allowfullscreen="allowfullscreen"></iframe></p>`;
    }

    insertVideoAsParagraph(data) {
        // Función fallback para insertar como párrafo si falla el bloque HTML
        if (window.wp && window.wp.data) {
            const { dispatch } = window.wp.data;
            const { createBlock } = window.wp.blocks;

            try {
                const videoHTML = this.generateVideoHTML(data);
                const paragraphBlock = createBlock('core/paragraph', {
                    content: videoHTML
                });

                dispatch('core/block-editor').insertBlocks([paragraphBlock]);
                // console.log('Video insertado como párrafo');
            } catch (error) {
                console.error('Error al insertar como párrafo:', error);
            }
        }
    }

    generateEmbedCode(data) {
        // Mantener para compatibilidad
        return this.generateVideoHTML(data);
    }

    getVideoTitle(buttonElement) {
        // Extraer el título del video del DOM
        const container = buttonElement.closest('.rudo-item');
        if (container) {
            const titleElement = container.querySelector('.title');
            if (titleElement) {
                return titleElement.textContent.trim().replace(/^.*?\s/, ''); // Remover el icono
            }
        }
        return 'Video de RUDO';
    }

    closeModal() {
        // Cerrar el modal de ThickBox
        if (window.tb_remove) {
            window.tb_remove();
        }

        // O cerrar manualmente
        const modal = document.getElementById('TB_window');
        if (modal) {
            modal.style.display = 'none';
        }

        const overlay = document.getElementById('TB_overlay');
        if (overlay) {
            overlay.style.display = 'none';
        }
    }
}

// Variable global para evitar múltiples inicializaciones
window.rudoInterceptorInitialized = window.rudoInterceptorInitialized || false;

// Inicializar solo una vez
function initRudoInterceptor() {
    if (window.rudoInterceptorInitialized) {
        // console.log('🚫 RUDO Interceptor ya inicializado');
        return;
    }

    window.rudoInterceptorInitialized = true;
    new RudoButtonInterceptor();
}

// Inicializar cuando esté listo
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initRudoInterceptor);
} else {
    initRudoInterceptor();
}

// Hacer la clase disponible globalmente si es necesario
window.RudoButtonInterceptor = RudoButtonInterceptor;