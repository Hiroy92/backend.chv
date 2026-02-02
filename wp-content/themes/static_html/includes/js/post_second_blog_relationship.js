(function ($) {
    if (typeof acf === 'undefined') return;

    var currentPage = 1; // Página actual
    var isLoading = false; // Bandera para evitar múltiples solicitudes simultáneas
    var hasMore = true; // Bandera para saber si hay más resultados

    var buscar = (search = '', page = 1) => {
        if (isLoading || !hasMore) return; // Evita múltiples solicitudes

        isLoading = true; // Activa la bandera de carga

        var values_list = grupo2.find('.values-list input');
        var values = [];

        $.each(values_list, function(index, input) {
            values.push(Number(input.value));
        });

        if(values){
            choices_selected = values.toString();
        }else{
            choices_selected = [];
        }

        // Realiza la solicitud AJAX a tu endpoint
        $.ajax({
            url: ajaxurl,
            type: 'GET',
            data: {
                action: 'acf_load_entries_second_blog',
                page: page,
                search: search,
                choices_selected: choices_selected,
            },
            success: function(response) {
                if (page === 1) {
                    // Si es la primera página, limpia la lista
                    choices_list.empty();
                }

                $.each(response.results, function(index, value) {
                    var class_values = '';

                    if (values.includes(value.id)) {
                        class_values = 'disabled';
                        var values_listed = grupo2.find('.values-list');
                        var span = values_listed.find(`[data-id="${value.id}"]`);

                        // Encuentra el texto fuera de la etiqueta <a>
                        span.contents().filter(function() {
                            return this.nodeType === Node.TEXT_NODE;
                        }).first().replaceWith(value.text);
                    }

                    var option = $('<li class="acf-rel-item acf-rel-item-add" tabindex="0"></li>')
                        .text(value.text)
                        .attr('data-id', value.id)
                        .addClass(class_values);

                    choices_list.append(option);
                });

                // Actualiza la bandera "hasMore" basado en la respuesta del servidor
                hasMore = response.pagination.more;
                currentPage = page; // Actualiza la página actual
                isLoading = false; // Desactiva la bandera de carga
            },
            error: function() {
                isLoading = false; // Desactiva la bandera de carga en caso de error
            }
        });
    };

    // Busca el campo anidado dentro de los grupos
    var grupo1 = $('[data-key="field_66e2ff75577af_1731894809_887100"]');
    var grupo2 = grupo1.find('[data-name="entradas_noticiero"]');
    var choices_list = grupo2.find('.choices-list');

    // Evento de búsqueda al escribir en el campo de filtro
    grupo2.find('[data-filter="s"]').on('input', function() {
        var search = $(this).val();
        currentPage = 1; // Reinicia la página al realizar una nueva búsqueda
        hasMore = true; // Reinicia la bandera "hasMore"
        buscar(search, currentPage);
    });

    // Evento de cambio en el switch
    grupo1.find('.acf-switch-input').change('input', function() {
        currentPage = 1; // Reinicia la página al cambiar el switch
        hasMore = true; // Reinicia la bandera "hasMore"
        buscar();
    });

    // Evento de scroll para cargar más resultados
    grupo2.find('.choices-list').on('scroll', function() {
        var $list = $(this);
        var scrollTop = $list.scrollTop();
        var scrollHeight = $list.prop('scrollHeight');
        var clientHeight = $list.prop('clientHeight');

        // Detecta si el usuario ha llegado al final del scroll
        if (scrollTop + clientHeight >= scrollHeight - 10 && hasMore) {
            buscar(grupo2.find('[data-filter="s"]').val(), currentPage + 1);
        }
    });

    // Carga inicial de resultados
    buscar();

})(jQuery);