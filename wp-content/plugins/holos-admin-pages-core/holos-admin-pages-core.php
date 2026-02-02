<?php

/*
Plugin Name: Holos Admin Pages
Description: Custom Post Type para secciones administrables, además de ajustes basicos para su uso en ACF
Version: 0.1
Author: DPS
*/

global $is_holos_admin;
$is_holos_admin = false;

add_action( 'init', function () {
    global $is_holos_admin;

    if ( ! is_user_logged_in() ) {
        return;
    }

    $user = wp_get_current_user();

    // 1. ¿Es administrador?
    if ( ! in_array( 'administrator', (array) $user->roles, true ) ) {
        return;
    }

    // 2. ¿El correo contiene @digitalproserver.com?
    if ( strpos( $user->user_email, '@digitalproserver.com' ) === false ) {
        return;
    }

    // ✅ Cumple ambas condiciones
    $is_holos_admin = true;
});

// Hook para registrar el Custom Post Type
add_action('init', 'registrar_cpt_administrativo');

function registrar_cpt_administrativo() {
    $labels = array(
        'name'               => 'Secciones Administrables',
        'singular_name'      => 'Sección Administrable',
        'menu_name'          => 'Secciones Administrables',
        'name_admin_bar'     => 'Sección Administrable',
        'add_new'            => 'Agregar Nueva',
        'add_new_item'       => 'Agregar Nueva Sección Administrable',
        'new_item'           => 'Nueva Sección Administrable',
        'edit_item'          => 'Editar Sección Administrable',
        'view_item'          => 'Ver Sección Administrable',
        'all_items'          => 'Todos las Secciones Administrables',
        'search_items'       => 'Buscar Secciones Administrables',
        'not_found'          => 'No se encontraron',
        'not_found_in_trash' => 'No se encontraron en la papelera'
    );

    $args = array(
        'labels'             => $labels,
        'public'             => false,  // No visible en front-end
        'show_ui'            => true,   // Visible en admin
        'show_in_menu'       => true,
        'capability_type'    => 'post',
        'hierarchical'       => true,
        'supports' => array(
            'title'
        ),
        'menu_position'      => 20,
        'menu_icon'          => 'dashicons-admin-post', // Icono del menú
        'show_in_rest'       => false,   // Para Gutenberg / REST API
        'exclude_from_search'=> true,
    );

    register_post_type('adm-sections', $args);
}

if( ! defined( 'ABSPATH' ) ) exit;

if ( ! class_exists( 'ACF_Location' ) ) exit; 


class My_ACF_Location_Administrable_Sections extends ACF_Location{

    public function initialize()
    {
        $this->name = 'adm-sections';
        $this->label = __("Sección Administrable", 'acf');
        $this->category = 'post';
        $this->object_type = 'post';
    }

    // CORRECCIÓN: Se agrega 'static' aquí
    public static function get_operators($rule)
    {
        return array(
            '==' => __('es igual a', 'acf'),
            '!=' => __('no es igual a', 'acf'),
            'child_of' => __('es hijo de', 'acf'),
            'non_child_of' => __('no es hijo de', 'acf')
        );
    }

    public function get_values($rule)
    {
        $choices = array();

        $posts = get_posts(array(
            'post_type' => 'adm-sections',
            'posts_per_page' => -1,
            'orderby' => 'title',
            'order' => 'ASC',
        ));

        if ($posts) {
            foreach ($posts as $post) {
                $choices[$post->ID] = $post->post_title;
            }
        }

        return $choices;
    }

    public function match($rule, $screen, $field_group)
    {

        if (!isset($screen['post_id']))
            return false;

        $post = get_post($screen['post_id']);
        if (!$post)
            return false;

        if ($post->post_type !== 'adm-sections')
            return false;

        $selected_val = (int) $rule['value'];

        switch ($rule['operator']) {

            case 'child_of':
                // Verificamos si el padre del post actual es el ID seleccionado
                return ($post->post_parent == $selected_val);
            case 'non_child_of':
                // Verificamos si el padre del post actual no es el ID seleccionado
                return ($post->post_parent != $selected_val);

            case '!=':
                return ($post->ID != $selected_val);

            case '==':
            default:
                return ($post->ID == $selected_val);
        }
    }
}

// Registrar la clase como ubicación ACF
add_action('acf/init', function() {
    if( function_exists('acf_register_location_type') ) {
        acf_register_location_type( 'My_ACF_Location_Administrable_Sections' );
    }
});


// Oculta boton (Agregar Nueva seccion Administrable)
add_action('admin_head', function () {

    global $is_holos_admin;

    if (!$is_holos_admin) {

        $screen = get_current_screen();
        if ($screen && $screen->post_type === 'adm-sections') {
            echo '<style>
                /* Oculta botón superior "Añadir nueva" */
                .page-title-action { display:none !important; }

                /* Oculta botón "Añadir nueva" en listado */
                .wrap .page-title-action { display:none !important; }
            </style>';
        }
    }

});

// Oculta acciones de borrado en adm-sections
add_action('admin_head', function () {

    global $is_holos_admin;

    if ($is_holos_admin) {
        return;
    }

    $screen = get_current_screen();
    if ($screen && $screen->post_type === 'adm-sections') {
        echo '<style>
            /* En edición */
            #delete-action,
            .submitdelete {
                display: none !important;
            }

            /* En listado */
            .wp-list-table .row-actions .trash,
            .wp-list-table .row-actions .delete {
                display: none !important;
            }

            /* ocultamos un pipe "|" que molesta */ 
            .inline.hide-if-no-js {
                font-size: 0;
            }

            .inline.hide-if-no-js button {
                font-size: 13px; /* o el tamaño real */
            }
                

            /* Acciones masivas */
            select[name="action"] option[value="trash"],
            select[name="action2"] option[value="trash"] {
                display:none;
            }


        </style>';
    }
});

add_action('pre_trash_post', function ($post_id) {

    global $is_holos_admin;

    if ($is_holos_admin) {
        return;
    }

    $post = get_post($post_id);

    if ($post && $post->post_type === 'adm-sections') {
        wp_die(
            'No tienes permisos para eliminar secciones administrables.',
            'Acción no permitida',
            ['response' => 403]
        );
    }
});



function filtrar_entradas_adm_sections_por_usuario( $query ) {

    global $is_holos_admin;

    // 1. Asegurarnos de que estamos en el panel de administración y es la consulta principal
    if ( ! is_admin() || ! $query->is_main_query() ) {
        return;
    }

    // 2. Verificar que estamos en el post type correcto
    if ( $query->get( 'post_type' ) !== 'adm-sections' ) {
        return;
    }

    if ($is_holos_admin) {
        return;
    }

    $query->set( 'post_parent', 0 );
}

add_action( 'pre_get_posts', 'filtrar_entradas_adm_sections_por_usuario' );


/**
 * Agrega un Meta Box con enlaces a los hijos solo en 'adm-sections'
 */
function add_subsections_box_to_adm_parent() {
    global $post;

    // 1. Verificación básica
    if ( ! $post ) {
        return;
    }

    // 2. Solo para el CPT correcto
    if ( $post->post_type !== 'adm-sections' ) {
        return;
    }

    // 3. Verificar si tiene hijos
    $children = get_posts(array(
        'post_type'      => 'adm-sections',
        'post_parent'    => $post->ID,
        'posts_per_page' => 1,   // solo necesitamos saber si existe al menos uno
        'post_status'    => 'publish',
        'fields'         => 'ids'
    ));

    // 4. Si NO tiene hijos, salimos
    if ( empty($children) ) {
        return;
    }

    // 5. Agregar el metabox solo si tiene hijos
    add_meta_box(
        'box_list_home_sections',
        'Secciones',
        'show_sub_sections_adm_callback',
        'adm-sections',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'add_subsections_box_to_adm_parent');


/**
 * Función Callback: Renderiza la lista de hijos con enlaces target blank.
 */
function show_sub_sections_adm_callback($post){

    // Buscar los hijos directos de este post
    $args = array(
        'post_type' => 'adm-sections',
        'post_parent' => $post->ID,    // El ID del 'adm-home' actual
        'posts_per_page' => -1,           // Traer todos
        'orderby' => 'menu_order', // Ordenar por orden de menú o título
        'order' => 'ASC',
        // 'post_status'    => array('publish', 'draft', 'pending', 'future', 'private') // Incluir borradores etc.
        'post_status' => array('publish')
    );

    $hijos = get_posts($args);

    // Si hay hijos, listarlos
    if ($hijos) {

        echo '
        <style>
        .adm-home-sections-list {
            column-count: 2;
            column-gap: 1.5rem;
        }

        @media (min-width: 1024px) {
            .adm-home-sections-list {
            column-count: 3;
            }
        }
        </style>
        ';


        echo '<ul class="adm-home-sections-list" style="margin-top: 0;">';

        foreach ($hijos as $hijo) {
            // Obtener el enlace de edición
            $edit_link = get_edit_post_link($hijo->ID);

            // Verificar estado para añadir etiqueta (opcional, visualmente útil)
            $estado = '';
            if ($hijo->post_status != 'publish') {
                $estado = ' <span style="color:#888; font-size:0.85em;">(' . $hijo->post_status . ')</span>';
            }

            echo '<li style="margin-bottom: 8px; border-bottom: 1px solid #f0f0f0; padding-bottom: 5px;">';
            echo '<a href="' . esc_url($edit_link) . '" style="text-decoration: none; font-weight: 500;">';
            echo '✏️ ' . esc_html($hijo->post_title);
            echo '</a>';
            echo $estado;
            echo '</li>';
        }

        echo '</ul>';

        if (false) {
            // Botón opcional para crear un nuevo hijo directamente
            $add_new_link = admin_url('post-new.php?post_type=adm-sections&post_parent=' . $post->ID);
            echo '<div style="margin-top:15px; border-top:1px solid #ccc; padding-top:10px;">';
            echo '<a href="' . $add_new_link . '" class="button button-secondary" target="_blank">+ Añadir nuevo hijo</a>';
            echo '</div>';
        }

    } else {
        echo '<p>No se encontraron sub-secciones hijas para este elemento.</p>';
    }
}

add_action('acf/input/admin_head', 'custom_admin_js_logic');


function custom_admin_js_logic(){
    ?>
    <style>
        /* Cuando se alcanza el máximo, el contenedor de opciones (.choices) cambia */
        .acf-relationship.max-reached .choices {
            position: relative;
            /* Necesario para posicionar el bloqueo */
        }

        /* Esta es la capa que bloquea los clics */
        .acf-relationship.max-reached .choices::after {
            content: "Limite alcanzado";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(240, 240, 240, 0.7);
            z-index: 100;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #333;
            font-weight: bold;
            font-size: 14px;
            cursor: not-allowed;
            backdrop-filter: blur(1px);
        }
    </style>

    <script type="text/javascript">
        (function ($) {

            // --- INTERCEPTOR AJAX ---
            if (typeof acf !== 'undefined') {
                acf.add_filter('relationship_ajax_data', function (data, field) {
                    var $el;
                    if (field.$el) { $el = field.$el; } else if (field instanceof jQuery) { $el = field; } else { $el = $(field); }

                    // Identificación robusta
                    var isMyField = false;
                    if ($el.attr('data-name') === '_entradas_manuales') isMyField = true;

                    if (isMyField) {
                        var $catSelect = $('.acf-taxonomy-field[data-taxonomy="category"] select');
                        var catVal = $catSelect.val();
                        if (!catVal) catVal = $('.acf-taxonomy-field[data-taxonomy="category"] input[type="hidden"]').val();
                        if (catVal) data.custom_category = catVal;
                    }
                    return data;
                });
            }

            $(document).ready(function () {

                // ---  Bloquea entradas disponibles cuando las seleccionadas alcanzan el maximo permitido
                function verificarBloqueo() {
                    // Obtener Máximo
                    var $inputMax = $('.acf-field[data-name="cantidad_maxima"] input[type="number"]');
                    var maxVal = parseInt($inputMax.val());

                    // Si no hay máximo o es inválido se desbloquea
                    if (isNaN(maxVal) || maxVal <= 0) {
                        $('.acf-field-69665113ee0e0 .acf-relationship').removeClass('max-reached');
                        return;
                    }

                    // Contar seleccionados
                    var $campoRelacion = $('.acf-field-69665113ee0e0');
                    var $contenedorRelacion = $campoRelacion.find('.acf-relationship');
                    var actuales = $contenedorRelacion.find('.values .values-list li').length;

                    // Aplica bloqueo
                    if (actuales >= maxVal) {
                        if (!$contenedorRelacion.hasClass('max-reached')) {
                            $contenedorRelacion.addClass('max-reached');
                        }
                    } else {
                        if ($contenedorRelacion.hasClass('max-reached')) {
                            $contenedorRelacion.removeClass('max-reached');
                        }
                    }
                }

                // --- OBSERVADOR, para detectar ---
                var targetNode = document.querySelector('.acf-field-69665113ee0e0 .values .values-list');

                if (targetNode) {
                    var observer = new MutationObserver(function (mutations) {
                        verificarBloqueo();
                    });
                    // Configuramos para detectar elementos añadidos/eliminados
                    observer.observe(targetNode, { childList: true });

                    // Ejecución inicial por si ya viene lleno
                    setTimeout(verificarBloqueo, 500);
                }

                // Detectar cambios en el input de cantidad máxima
                $(document).on('change keyup mouseup', '.acf-field[data-name="cantidad_maxima"] input', function () {
                    verificarBloqueo();
                });


                // --- Valida cantidad de entradas seleccionadas al momento de hacer submit ---
                $(document).on('click', '#publish', function (e) {
                    var $inputMin = $('.acf-field[data-name="cantidad_minima"] input[type="number"]');
                    var minVal = parseInt($inputMin.val());

                    if (!isNaN(minVal) && minVal > 0) {
                        var $campoRelacion = $('.acf-field-69665113ee0e0');
                        var seleccionados = $campoRelacion.find('.values .values-list li').length;

                        if (seleccionados < minVal) {
                            e.preventDefault(); e.stopImmediatePropagation();
                            alert('🛑 FALTAN ENTRADAS:\n\nRequeridas: ' + minVal + '\nSeleccionadas: ' + seleccionados);
                            $(this).removeClass('disabled button-disabled button-primary-disabled');
                            $('#major-publishing-actions .spinner').removeClass('is-active');
                            $('html, body').animate({ scrollTop: $campoRelacion.offset().top - 150 }, 500);
                            return false;
                        }
                    }
                });

                // --- DETONADOR DE RECARGA, cuando cambia la categoría se genera una busqueda por las categorias seleccionadas ---
                var selectorCat = '.acf-taxonomy-field[data-taxonomy="category"] select, .acf-taxonomy-field[data-taxonomy="category"] input';

                $(document).on('change', selectorCat, function () {
                    var relationshipField = acf.getField('field_69665113ee0e0');
                    if (!relationshipField) relationshipField = acf.getField({ name: '_entradas_manuales' });

                    if (relationshipField) {
                        var $el = relationshipField.$el;
                        var $search = $el.find('input[type="text"]').first();

                        if ($search.length > 0) {
                            var xhr = $el.find('.acf-relationship').data('xhr');
                            if (xhr) xhr.abort();
                            $search.val(' ').trigger('keyup');
                            setTimeout(function () {
                                $search.val('').trigger('keyup');
                                // Recalcular bloqueo tras filtrar
                                setTimeout(verificarBloqueo, 500);
                            }, 100);
                        }
                    }
                });

            });
        })(jQuery);
    </script>
    <?php
}


add_filter('acf/fields/relationship/query', 'filter_relationship', 50, 3);

function filter_relationship($args, $field, $post_id){
    $es_mi_campo = false;

    if ($field['key'] === 'field_69665113ee0e0') {
        $es_mi_campo = true;
    } elseif (strpos($field['name'], '_entradas_manuales') !== false) {
        $es_mi_campo = true;
    } elseif (strpos($field['_name'], '_entradas_manuales') !== false) {
        $es_mi_campo = true;
    }

    if (!$es_mi_campo) {
        return $args;
    }

    // Aplicar filtro si hay categoría seleccionada
    if (isset($_POST['custom_category']) && !empty($_POST['custom_category'])) {
        $datos_recibidos = $_POST['custom_category'];

        if (is_array($datos_recibidos)) {
            $cat_ids = array_map('intval', $datos_recibidos);
        } else {
            $cat_ids = array(intval($datos_recibidos));
        }

        $args['tax_query'] = array(
            'relation' => 'AND',
            array(
                'taxonomy' => 'category',
                'field' => 'term_id',
                'terms' => $cat_ids,
                'operator' => 'IN',
                'include_children' => true,
            ),
        );
    }

    return $args;
}

add_action('admin_init', function () {

    global $is_holos_admin;

    if (!$is_holos_admin) {
        return;
    }

    add_post_type_support('adm-sections', 'page-attributes');

    // Agregar la columna al encabezado
    add_filter('manage_adm-sections_posts_columns', 'agregar_columna_orden_adm');
    function agregar_columna_orden_adm($columns){
        $columns['menu_order'] = 'Orden';
        return $columns;
    }

    // Mostrar el valor en la fila
    add_action('manage_adm-sections_posts_custom_column', 'mostrar_valor_orden_adm', 10, 2);
    function mostrar_valor_orden_adm($column, $post_id){
        if ($column === 'menu_order') {
            $post = get_post($post_id);
            echo (int) $post->menu_order;
        }
    }

});

add_action('acf/input/admin_head', 'bloquear_grupo_config_section');

function bloquear_grupo_config_section() {
    
    global $is_holos_admin;


    if ($is_holos_admin) {
        return;
    }

    // 2. Inyectamos CSS y JS para bloquear la sección "_config_section"
    ?>
    <style>
        
        <?php if(true): ?>
            div[id^="acf-group"]:has([data-name="_config_section"]) {
                display: none !important;
            }
        <?php else : ?>

            .acf-field[data-name="_config_section"] {
                opacity: 0.6;                 /* Se ve grisáceo */
                pointer-events: none;         /* No recibe clics del mouse */
                background-color: #f9f9f9;    /* Fondo para destacar que está inactivo */
            }

            /* Ocultar botones de acción si es un repetidor o grupo */
            .acf-field[data-name="_config_section"] .acf-actions,
            .acf-field[data-name="_config_section"] .acf-button {
                display: none !important;
            }
        <?php endif; ?>
    </style>

    <script type="text/javascript">
    (function($){
        // JS: Se ejecuta al cargar ACF para poner el atributo 'disabled' real
        // Esto previene navegación con teclado (TAB) y envíos de formulario
        acf.addAction('prepare', function(){
            var $group = $('.acf-field[data-name="_config_section"]');
            
            // Busca todos los inputs, textareas y selects dentro del grupo y desactívalos
            $group.find('input, textarea, select, button').prop('disabled', true);
            
            // Caso especial: Editores WYSIWYG o Select2
            $group.find('.select2-container').css('pointer-events', 'none');
        });
    })(jQuery);
    </script>
    <?php
}