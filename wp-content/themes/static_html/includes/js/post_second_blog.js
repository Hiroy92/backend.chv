(function ($) {
    if (typeof acf === 'undefined') return;

    // Filtro para modificar los datos enviados en la solicitud AJAX
    acf.addFilter('select2_ajax_data', function (data, args, $input, field) {
        // Solo afecta el campo específico
        if (field.data.name === 'entrada_destacada_segundo_blog') {
            data.action = 'acf_load_entries_second_blog'; // El endpoint
            data.page = args.page || 1; // Página actual (para paginación)
        }
        return data;
    });

    // Acción para inicializar Select2 en el campo
    acf.addAction('ready', function () {
        // Busca el campo anidado dentro de los grupos
        var grupo1 = $('[data-name="_home_ultimo_momento"]');
        var grupo2 = grupo1.find('[data-name="datos"]');
        var select = grupo2.find('[data-name="entrada_destacada_segundo_blog"] select');

        var hiddenInput = select.closest('.acf-field').find('input[type="hidden"]');

        $.ajax({
            url: acf.get('ajaxurl'),
            dataType: 'json',
            data: {
                action: 'acf_load_selected_entry'
            },
            success: function (response) {
                if (response.success && response.data) {
                    // Crear una opción temporal con el título de la entrada
                    var option = new Option(response.data.text, response.data.id, true, true);
                    
                    select.append(option).trigger('change'); // Agregar la opción y actualizar Select2
                    // Actualizar el campo oculto con el valor seleccionado
                    hiddenInput.val(response.data.id).trigger('change');
                }
            },
            error: function (xhr, status, error) {
                console.error('Error al cargar la entrada seleccionada:', error);
            }
        });

        // Inicializa Select2 en el campo
        if (select.length) {
            select.select2({
                ajax: {
                    url: acf.get('ajaxurl'), // URL de admin-ajax.php
                    dataType: 'json',
                    delay: 250, // Retraso antes de enviar la solicitud
                    data: function (params) {
                        return {
                            s: params.term, // Término de búsqueda
                            page: params.page || 1 // Página actual
                        };
                    },
                    processResults: function (data, params) {
                        params.page = params.page || 1;

                        return {
                            results: data.results, // Resultados de la búsqueda
                            pagination: {
                                more: data.pagination.more // Indica si hay más resultados
                            }
                        };
                    },
                    cache: true // Cachear resultados
                },
                minimumInputLength: 1, // Mínimo de caracteres para iniciar la búsqueda
            });
        }
    });
})(jQuery);