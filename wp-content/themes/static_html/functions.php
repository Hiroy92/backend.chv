<?php

$page_adm_custom_selectors = 834380;

//**************************************************************************************
//INCLUDE
include_once __DIR__ . "/includes_php/secure_url.php";
include_once __DIR__ . "/includes_php/ajax/dps_ajax_related_post_table.php";
include_once __DIR__ . "/includes_php/dps_buttons_editor.php";
include_once __DIR__ . "/includes_php/theme_support.php";
include_once __DIR__ . "/includes_php/metaBoxes.php";
include_once __DIR__ . "/includes_php/hookSavePostTheme.php";
include_once __DIR__ . "/includes_php/acfHookFilters.php";
// include_once __DIR__."/shortcode/dps_buttons_editor.php";

// POST TYPE
//include_once __DIR__."/includes_php/post_type/type_programas.php";
include_once __DIR__ . "/includes_php/post_type/media_partner.php";
include_once __DIR__ . "/includes_php/post_type/author.php";
include_once __DIR__ . "/includes_php/post_type/sponsor.php";
//**************************************************************************************


function holos_get_post_id_by_meta_key_and_value($key, $value) {
    global $wpdb;

    $meta = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM ".$wpdb->postmeta." WHERE meta_key=%s AND meta_value=%s LIMIT 1", $key, $value ) );

    if (is_array($meta) && !empty($meta) && isset($meta[0])) {
        $meta = $meta[0];
    }		
    if (is_object($meta)) {
        return $meta->post_id;
    }
    else {
        return false;
    }
}

add_filter('acf/settings/remove_wp_meta_box', '__return_false');

add_theme_support('post-formats', array('video'));


//**************************************************************************************
//HOOK META BOXES
add_action('add_meta_boxes', [new metaBoxesTheme, 'init'], 10, 2); // AGREGAMOS EL BOX
//**************************************************************************************

//**************************************************************************************
//HOOK SAVE POST
add_action('save_post_post', [new hookSavePostTheme, 'post'], 11, 3);
//**************************************************************************************

//**************************************************************************************
// ORDENA LOS RESULTADOS DEL BOX DE RELACION DE FORMA DESCENDENTE (MAS NUEVOS PRIMEROS)
if (class_exists('acf')) {

    // function filter_acf_relationship($args, $field, $post_id){
    //     $args['post_status'] = 'publish';
    //     $args['orderby']     = 'date';
    //     $args['order']       = 'DESC';
    //     return $args;
    // }

    // add_filter('acf/fields/relationship/query', 'filter_acf_relationship', 10, 3);

    // add_filter('acf/fields/relationship/query', [new acfHookFilters, 'relationship_query'], 10, 3);
    // add_filter('acf/fields/post_object/query', [new acfHookFilters, 'post_object_query'], 10, 3);

    add_filter('acf/fields/relationship/query', [new acfHookFilters, 'posts_query'], 10, 3);
    add_filter('acf/fields/post_object/query', [new acfHookFilters, 'posts_query'], 10, 3);

    add_filter('acf/fields/taxonomy/query', [new acfHookFilters, 'taxonomy_filter_query'], 11, 3);
}
//**************************************************************************************

//**************************************************************************************
// DESHABILITA FILTROS PARA LOS QUE TIENEN PERMISO "unfiltered_html" (EDITORES HACIA ARRIBA)
// Remove KSES if user has unfiltered_html cap
if (!function_exists('um_kses_init')) {
    function um_kses_init()
    {
        if (current_user_can('unfiltered_html'))
            kses_remove_filters();
    }

    add_action('init', 'um_kses_init', 11);
    add_action('set_current_user', 'um_kses_init', 11);
}

// Add the unfiltered_html capability back in to WordPress 3.0 multisite.
if (!function_exists('um_unfilter_multisite')) {
    function um_unfilter_multisite($caps, $cap, $user_id, $args)
    {
        if ($cap == 'unfiltered_html') {
            unset($caps);
            $caps[] = $cap;
        }
        return $caps;
    }
    add_filter('map_meta_cap', 'um_unfilter_multisite', 10, 4);
}
//**************************************************************************************

function filter_ptags_on_images_or_iframes($content)
{
    $content = preg_replace('/<p>\s*(<a .*>)?\s*(<img .* \/>)\s*(<\/a>)?\s*<\/p>/iU', '\1\2\3', $content);
    return preg_replace('/<p>\s*(<iframe .*>*.<\/iframe>)\s*<\/p>/iU', '\1', $content);
}
add_filter('the_content', 'filter_ptags_on_images_or_iframes');

//**************************************************************************************
// PAGINAS OPCIONES ACF
//**************************************************************************************

if (function_exists('acf_add_options_page')) {

    $parent = acf_add_options_page(array(
        'page_title'    => 'Opciones Extras',
        'menu_title'    => 'Opciones Extras',
        'redirect'      => true,
        'position'      => 8,
    ));

    acf_add_options_page(array(
        'page_title'    => 'Opciones Sitio',
        'menu_title'    => 'Opciones Sitio',
        'menu_slug'     => 'opciones_site',
        'capability'    => 'edit_posts',
        'parent_slug'   => $parent['menu_slug'],
        'redirect'      => false,
    ));

    acf_add_options_page(array(
        'page_title'    => 'Generador de feeds',
        'menu_title'    => 'Generador de feeds',
        'menu_slug'     => 'feeds_generator',
        'redirect'      => true,
        'position'      => 20,
    ));
}

add_filter('gettext_with_context', 'dcms_change_quotes_traduction_text', 20, 4);

function dcms_change_quotes_traduction_text($translation, $text, $context, $domain)
{
    if ($translation == '«' && $context = 'opening curly double quote') {
        $translation = '“';
    } else if ($translation == '»' && $context = 'closing curly double quote') {
        $translation = '”';
    }
    return $translation;
}

//**********************************************************************************************
// FILTRO POST POR PROGRAMA
//**********************************************************************************************
// CREA EL INPUT CON EL VALOR OCULTO DEL PROGRAMA PARA QUE SE PUEDAN APLICAR OTROS FILTRO ADEMAS DEL PROGRAMA
add_action('restrict_manage_posts', 'dps_post_form_filter');
function dps_post_form_filter()
{
    global $typenow;
    $in_post_type   = 'post'; // change to your post type
    $filter_program = '';
    $program_name = '';
    if (isset($_REQUEST['filter_program']) && is_numeric($_REQUEST['filter_program'])) {
        $filter_program = (string)strtolower($_REQUEST['filter_program']);
        $program_name   = get_the_title($filter_program);
    }
    if ($typenow == $in_post_type && !empty($filter_program)) {
?>
        <input type="hidden" name="filter_program" value="<?php echo $filter_program; ?>">
        <label class="js-content-program-name"><?php echo $program_name; ?> <span class="dashicons dashicons-no js-remove-program"></span></label>

        <script>
            jQuery(document).ready(function($) {
                $('.js-remove-program').click(function() {
                    $('input[name="filter_program"]').val('');
                    $('.js-content-program-name').empty();
                });
            });
        </script>

    <?php
    };
}

// AGREGA PARAMETROS A LA QUERY
add_filter('parse_query', 'dps_post_form_in_query');
function dps_post_form_in_query($query)
{
    global $pagenow, $post_type;
    $in_post_type = 'post'; // change to your post type
    if ($pagenow == 'edit.php' && isset($post_type) && $post_type == $in_post_type && isset($_REQUEST['filter_program']) && is_numeric($_REQUEST['filter_program'])) {
        $query->query_vars['meta_query'][] = [
            'key'     => '_post_asociar_programa',
            'value'   => $_REQUEST['filter_program'],
            'compare' => '=',
        ];
    }
}

// AGREGA ENLACE EN EL LISTADO DE PROGRAMAS
add_filter('post_row_actions', 'dps_add_link_search_program_in_post', 10, 2);
if (!function_exists('dps_add_link_search_program_in_post')) {
    function dps_add_link_search_program_in_post($actions, $id)
    {
        global $post, $current_screen, $mode, $typenow;
        $in_post_type = 'programas'; // change to your post type
        if ($typenow == $in_post_type) {
            $actions['dps_action_link_search_program_in_post'] = '<a href="' . admin_url('/edit.php?filter_program=' . $post->ID) . '" class="" title="'
                . esc_attr(__('Buscar posts relacionados al programa'))
                . '"><span class="dashicons dashicons-admin-links dashicons-size-x1"></span> ' . __('Buscar posts') . '</a>';
        }

        return $actions;
    }
}

// Agregar la taxonomía personalizada
function crear_taxonomia_personalizada()
{

    // Etiquetas para la taxonomía
    $labels = array(
        'name'              => _x('Secciones de Programas', 'taxonomy general name'),
        'singular_name'     => _x('Sección de Programa', 'taxonomy singular name'),
        'search_items'      => __('Buscar Secciones de Programas'),
        'all_items'         => __('Todas las Secciones de Programas'),
        'edit_item'         => __('Editar Sección de Programa'),
        'update_item'       => __('Actualizar Sección de Programa'),
        'add_new_item'      => __('Agregar Nueva Sección de Programa'),
        'new_item_name'     => __('Nombre de la Nueva Sección de Programa'),
        'menu_name'         => __('Secciones de Programas'),
    );

    // Configuración de la taxonomía
    $args = array(
        'labels'            => $labels,
        'hierarchical'      => true,
        'public'            => true,
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array('slug' => 'secciones-programas'),
        'capabilities'      => array(
            'manage_terms' => 'manage_categories', // Capacidad para gestionar términos
            'edit_terms'   => 'edit_posts',        // Capacidad para editar términos (cambiado a edit_posts)
            'delete_terms' => 'manage_categories', // Capacidad para eliminar términos
            'assign_terms' => 'edit_posts'         // Capacidad para asignar términos a entradas
        ),
    );

    // Registrar la taxonomía
    register_taxonomy('seccion_programa', array('post'), $args);
}
//add_action( 'init', 'crear_taxonomia_personalizada', 0 );

// // Registrar la taxonomía "programas_anexos" sin asociarla a ningún post type real
// add_action('init', function () {
//     register_taxonomy('programas_anexos', [], [
//         'label' => 'Programas Anexos',
//         'labels' => [
//             'name'              => 'Programas Anexos',
//             'singular_name'     => 'Programa Anexo',
//             'menu_name'         => 'Programas Anexos',
//             'all_items'         => 'Todos los Programas Anexos',
//             'edit_item'         => 'Editar Programa Anexo',
//             'view_item'         => 'Ver Programa Anexo',
//             'update_item'       => 'Actualizar Programa Anexo',
//             'add_new_item'      => 'Añadir nuevo Programa Anexo',
//             'new_item_name'     => 'Nuevo nombre de Programa Anexo',
//             'search_items'      => 'Buscar Programas Anexos',
//         ],
//         'public'            => true,
//         'show_ui'           => true,
//         'hierarchical'      => true,
//         'rewrite'           => false,
//         'show_in_menu'      => false,
//     ]);
// });

// // Agregar manualmente la entrada al menú de administración
// add_action('admin_menu', function () {
//     add_menu_page(
//         'Programas Anexos',                           // Título de la página
//         'Programas Anexos',                           // Título del menú
//         'edit_others_posts',                          // Capacidad
//         'edit-tags.php?taxonomy=programas_anexos',    // Enlace a la pantalla de términos
//         '',                                           // Callback vacío
//         'dashicons-tag',                              // Ícono
//         5                                             // Posición en el menú
//     );
// });

// Deshabilitar el formulario de añadir nuevas secciones
function deshabilitar_formulario_agregar_secciones()
{
    global $pagenow;

    // Verificar si estamos en la pantalla de edición de entradas y si es el momento adecuado
    if ($pagenow === 'post.php' || $pagenow === 'post-new.php') {
    ?>
        <style>
            #seccion_programa-adder {
                display: none !important;
            }
        </style>
<?php
    }
}
//add_action( 'admin_head', 'deshabilitar_formulario_agregar_secciones' );

function dps_estandarizar_atributos_iframe($content)
{

    $iframePattern = '/<iframe[^>]*><\/iframe>/i';

    // Encuentra todos los iframes
    preg_match_all($iframePattern, $content, $matches);

    $iframes = $matches[0];

    if (is_array($iframes) && count($iframes) > 0) {

        $doc = new DOMDocument();

        libxml_use_internal_errors(true);

        foreach ($iframes as $iframe) {

            @$doc->loadHTML($iframe);
            $iframeElement = $doc->getElementsByTagName('iframe')->item(0);
            $new_iframe = $doc->saveHTML($iframeElement);

            $content = str_replace($iframe, $new_iframe, $content);
        }

        $doc = null;

        unset($doc);
    }

    return $content;
}

// Añadir el filtro para aplicar la función a cada entrada
add_filter('the_content', 'dps_estandarizar_atributos_iframe');

function dps_dev_urls_to_prod_urls($content)
{

    $content = str_replace("b-elnueve.dpsgo.com", "backend.elnueve.com", $content);

    return $content;
}

// Añadir el filtro para aplicar la función a cada entrada
add_filter('the_content', 'dps_dev_urls_to_prod_urls');

function rss_noiframe($content)
{
    $content = preg_replace('/<iframe(.*)\/iframe>/is', '', $content);

    return $content;
}

add_filter('the_excerpt_rss', 'rss_noiframe');

add_post_type_support('page', 'excerpt');

function get_menu_items_by_registered_slug($menu_slug)
{

    $menu_items = array();

    if (($locations = get_nav_menu_locations()) && isset($locations[$menu_slug])) {


        $menu = get_term($locations[$menu_slug]);

        if (isset($menu->term_id)) {
            $menu_items = wp_get_nav_menu_items($menu->term_id);

            //GENERAMOS LA JERARQUIA DE MENUS Y SUBMENUS ( DOS NIVELES)

            $menu_items = array_values(buildmenuTree($menu_items));
        }
    }

    return $menu_items;
}

function buildmenuTree(array &$flatNav, $parentId = 0)
{
    $branch = [];

    foreach ($flatNav as &$navItem) {
        if ($navItem->menu_item_parent == $parentId) {
            $children = buildmenuTree($flatNav, $navItem->ID);
            if ($children) {
                $navItem->children = $children;
            }

            $branch[$navItem->menu_order] = $navItem;
            unset($navItem);
        }
    }

    return $branch;
}

function enqueue_custom_wp_link_script()
{
    wp_enqueue_script('custom-wp-link', get_template_directory_uri() . '/includes/js/custom-wp-link.js', array('jquery'), "1.0.5", true);
}
add_action('admin_enqueue_scripts', 'enqueue_custom_wp_link_script');

// add_action('shutdown', function() {
//     global $wpdb;
//     if (defined('SAVEQUERIES') && SAVEQUERIES) {
//         $log_file = ABSPATH . '/debug_logs/sql-log.txt'; // Ruta del archivo de log
//         $log_data = '';

//         foreach ($wpdb->queries as $query) {
//             $log_data .= sprintf(
//                 "[%s] %s | Time: %s ms\n",
//                 current_time('mysql'),
//                 $query[0],     // La consulta SQL
//                 $query[1]      // El tiempo de ejecución
//             );
//         }

//         // Guarda las consultas en el archivo de log
//         file_put_contents($log_file, $log_data, FILE_APPEND);
//     }
// });

// function add_open_signals_in_custom_page_content($content) {

//     global $post;

//     if (isset($post) && $post->post_name === 'faq') {
//         $html_content = file_get_contents(ABSPATH."/cron_templates/index/_files/signals_html.html");
//         $content = str_replace('[open_singnals_block]', $html_content, $content);
//     }
//     return $content;
// }
// add_filter('the_content', 'add_open_signals_in_custom_page_content');

add_action('admin_init', function () {
    if (isset($_GET['page']) && $_GET['page'] === 'opciones_site') {
        update_option('options_site_updated', true);
    }
});

// function restrict_category_name( $term_id, $tt_id, $taxonomy ) {
//     // Comprobar si la taxonomía es "category"
//     if ( 'category' === $taxonomy ) {
//         $term = get_term( $term_id, $taxonomy );

//         // Verificar si el nombre de la categoría contiene la palabra "momentos"
//         if ( stripos( $term->name, 'momentos' ) !== false ) {
//             // Mostrar un mensaje de error si se intenta crear una categoría con la palabra "momentos"
//             wp_die( 'No se puede crear una categoría con la palabra "momentos" en su nombre.' );
//         }
//     }
// }
// add_action( 'created_term', 'restrict_category_name', 10, 3 );
// add_action( 'edited_term', 'restrict_category_name', 10, 3 );

function replace_wp_to_holos($translated_text)
{

    //LA IDEA ES QUE SEAN FRASES PARA EVITAR CAMBIOS INNECESARIOS
    $arr_frases = array(
        "bienvenida a WordPress" => "bienvenida a Holos MediaPress",
        "bienvenida a WordPress" => "bienvenida a Holos MediaPress",
    );

    $translated_text = str_ireplace(array_keys($arr_frases), array_values($arr_frases), $translated_text);

    //$translated_text = preg_replace('/WordPress\s[\d\.]+/', 'Holos Media Press', $translated_text);

    return $translated_text;
}
add_filter('gettext', 'replace_wp_to_holos');
add_filter('ngettext', 'replace_wp_to_holos');

function agregar_noindex_wp_admin()
{
    if (is_admin()) {
        echo '<meta name="robots" content="noindex, nofollow">';
    }
}
add_action('admin_head', 'agregar_noindex_wp_admin');

// Cambiar favicon del admin
function custom_admin_favicon()
{
    echo '<link rel="shortcut icon" href="' . get_stylesheet_directory_uri() . '/holos-favicon.svg" />';
}
add_action('admin_head', 'custom_admin_favicon');

// Cambiar logo de la barra de admin
function custom_admin_bar_logo()
{
    echo '
    <style>
        #wpadminbar #wp-admin-bar-wp-logo > .ab-item .ab-icon:before {
            background-image: url(' . get_stylesheet_directory_uri() . '/holos-admin.svg) !important;
            background-position: center;
            background-size: contain;
            color: transparent;
        }
    </style>
    ';
}
add_action('admin_head', 'custom_admin_bar_logo');

// Cambiar logo de login
function custom_login_logo()
{
    echo '<link rel="shortcut icon" href="' . get_stylesheet_directory_uri() . '/holos-favicon.svg" />';
    echo '
    <style type="text/css">
        #login h1 a {
            background-image: url(' . get_stylesheet_directory_uri() . '/holos-login.svg);
            background-size: contain;
            width: 100%;
            height: 80px;
        }
    </style>
    ';
}
add_action('login_head', 'custom_login_logo');

// Quitar la caja de Noticias y eventos de WordPress en el Dashboard
function remove_wp_dashboard_news()
{
    remove_meta_box('dashboard_activity', 'dashboard', 'normal'); // Actividad
    remove_meta_box('dashboard_quick_press', 'dashboard', 'side'); // Borrador rápido
    remove_meta_box('dashboard_primary', 'dashboard', 'side'); // Noticias y eventos
    remove_meta_box('dashboard_right_now', 'dashboard', 'normal'); // De un vistazo
    remove_meta_box('dashboard_site_health', 'dashboard', 'normal'); // Estado de salud
}
add_action('wp_dashboard_setup', 'remove_wp_dashboard_news');

// Ocultar todo el contenedor de widgets del Dashboard
function hide_dashboard_widgets_wrap()
{
    echo '<style>
        #dashboard-widgets-wrap {
            display: none !important;
        }
    </style>';
}
add_action('admin_head', 'hide_dashboard_widgets_wrap');


add_action('add_meta_boxes', 'reposicionar_acf_campos', 10, 2);
function reposicionar_acf_campos($post_type, $post) {
    // Cambia 'post' por tu tipo de post si es diferente
    if ($post_type !== 'post') return;
    
    ?>
    <script type="text/javascript">
        document.addEventListener('DOMContentLoaded', function() {
            // Esperar a que Gutenberg cargue
            setTimeout(function() {
                var campo = document.querySelector('#acf-group_68efbda00e1cf');
                
                // Moverlo después del título
                var titleBlock = document.querySelector('.editor-visual-editor__post-title-wrapper');
                if (campo && titleBlock) {
                    titleBlock.insertAdjacentElement('afterend', campo);
                    
                    // Estilo para que se vea mejor
                    campo.style.marginTop = '20px';
                    campo.style.marginBottom = '20px';
                    // eliminar borde y sombra de .postbox
                    campo.style.border = 'none';
                    campo.style.boxShadow = 'none';
                    //ocultar handle-actions hide-if-no-js
                    var handleActions = campo.querySelector('.handle-actions.hide-if-no-js');
                    if (handleActions) {
                        handleActions.style.display = 'none';   
                    }       
                }
            }, 1000);
        });
    </script>
    <?php
}


//************************* AGREGADO POR ALEXANDER ***************************************
/*
// Convierte enlaces de x.com a twitter.com al guardar el post (para el editor clásico)
add_filter('content_save_pre', function($content) {
    $pattern = '/https?:\/\/(www\.)?x\.com\/([^\s]+)/i';
    return preg_replace_callback($pattern, function($matches) {
        return str_replace('x.com', 'twitter.com', $matches[0]);
    }, $content);
});

// Convierte enlaces de Instagram (posts, reels, tv) a su formato de embed al mostrar el contenido
add_filter('the_content', function($content) {
    // Acepta /p/, /reel/ o /tv/
    $pattern = '/https?:\/\/(?:www\.)?instagram\.com\/(?:p|reel|tv)\/([a-zA-Z0-9_-]+)\/?.*?(?=\s|$)/i';
    
    return preg_replace_callback($pattern, function($matches) {
        $post_id = $matches[1];
        $embed_url = "https://www.instagram.com/p/{$post_id}/";

        // Si el enlace original era /reel/ o /tv/, mantenemos esa ruta
        if (strpos($matches[0], '/reel/') !== false) {
            $embed_url = "https://www.instagram.com/reel/{$post_id}/";
        } elseif (strpos($matches[0], '/tv/') !== false) {
            $embed_url = "https://www.instagram.com/tv/{$post_id}/";
        }

        $embed_code = '
            <blockquote class="instagram-media" 
                data-instgrm-permalink="' . esc_url($embed_url) . '" 
                data-instgrm-version="14" 
                style="background:#FFF; border:0; border-radius:3px; 
                       box-shadow:0 0 1px 0 rgba(0,0,0,0.5), 
                       0 1px 10px 0 rgba(0,0,0,0.15);
                       margin:1px; max-width:540px; min-width:326px; 
                       padding:0; width:99.375%;
                       width:-webkit-calc(100% - 2px);
                       width:calc(100% - 2px);">
                <div style="padding:16px;">
                    <a href="' . esc_url($embed_url) . '" target="_blank">Ver esta publicación en Instagram</a>
                </div>
            </blockquote>
            <script async src="//www.instagram.com/embed.js"></script>
        ';
        return $embed_code;
    }, $content);
});
*/


add_filter('render_block', function($block_content, $block) {
    // Verifica que el bloque sea una cita
    if ($block['blockName'] === 'core/quote') {
        // Verifica que no tenga ya el ícono (evita duplicación)
        if (strpos($block_content, 'i-icon:quote') === false) {
            // Inserta el <i> justo después del <blockquote>
            $block_content = preg_replace(
                '/(<blockquote[^>]*>)/',
                '$1<i class="i-icon:quote" aria-hidden="true"></i>',
                $block_content,
                1
            );
        }
    }
    return $block_content;
}, 10, 2);

add_action('admin_head', function() {
    echo '<style>
        .css-1n451hs { 
            height: auto !important;
        }
    </style>';
});

//************************* FIN AGREGADO POR ALEXANDER ***************************************


// add_action('rest_api_init', function() {
//     global $wp_filter;
//     if (isset($wp_filter['rest_authentication_errors'])) {
//         file_put_contents(__DIR__."/out.txt",json_encode($wp_filter['rest_authentication_errors']));
//     }
// });

// add_filter('rest_category_query', function($args, $request) {

//     // Aseguramos que solo afecte a usuarios que pueden editar posts (no al frontend)
//     if (current_user_can('edit_posts')) {

//         // Solo mostrar las categorías especificadas
//         $args['include'] = [16];

//         // Aumentar per_page por si acaso
//         $args['per_page'] = 100;
//     }

//     return $args;

// }, 10, 2);

add_filter('rest_category_query', function($args, $request) {
    $referer = $_SERVER['HTTP_REFERER'] ?? '';

    // Solo si la petición viene del editor de posts (urls tipo /post.php o /post-new.php)
    if (strpos($referer, 'post.php') !== false || strpos($referer, 'post-new.php') !== false) {

        global $page_adm_custom_selectors;

        $sc_categorias_editoriales = get_field('_sc_categorias_editoriales',$page_adm_custom_selectors);

        if(is_array($sc_categorias_editoriales) && count($sc_categorias_editoriales)>0){
            $args['include'] = $sc_categorias_editoriales;
            $args['per_page'] = count($sc_categorias_editoriales);
        }

    }

    return $args;
}, 10, 2);


add_filter('acf/fields/taxonomy/query/key=field_6930997a786f8', function($args, $field, $post_id) {

    global $page_adm_custom_selectors;

    $sc_categorias_editoriales = get_field('_sc_categorias_editoriales',$page_adm_custom_selectors);

    if(is_array($sc_categorias_editoriales) && count($sc_categorias_editoriales)>0){
        $args['include'] = $sc_categorias_editoriales;
        $args['per_page'] = count($sc_categorias_editoriales);
    }

    return $args;
}, 10, 3);

add_action('admin_head', function() {
    echo '<style>
        .editor-post-taxonomies__hierarchical-terms-add {
            display: none !important;
        }
    </style>';
});


function registrar_taxonomia_coautores() {
    register_taxonomy(
        'coautores',
        ['post'],
        [
            'labels' => [
                'name' => 'Coautores',
            ],
            'public'             => false, // No se muestra públicamente
            'publicly_queryable' => false,
            'show_ui'            => false, // Sin interfaz en admin
            'show_in_menu'       => false,
            'show_in_nav_menus'  => false,
            'show_tagcloud'      => false,
            'show_admin_column'  => false,
            'hierarchical'       => false, // Tipo "tag"
            'rewrite'            => false,
            'query_var'          => false,
            'meta_box_cb'        => false, // Evita carga de UI
        ]
    );
}
add_action('init', 'registrar_taxonomia_coautores');

add_action('enqueue_block_editor_assets', function () {
    wp_enqueue_script(
        'holos-title-restrict',
        get_stylesheet_directory_uri() . '/includes/js/holos-title-restrict.js',
        [ 'wp-plugins', 'wp-edit-post', 'wp-data', 'wp-element', 'wp-notices' ],
        filemtime( get_stylesheet_directory() . '/includes/js/holos-title-restrict.js' ),
        true
    );
});

add_action('enqueue_block_editor_assets', function () {
    wp_enqueue_script(
        'holos-required-post-fields',
        get_stylesheet_directory_uri() . '/includes/js/holos-required-post-fields.js',
        [ 'wp-data', 'wp-plugins', 'wp-notices', 'wp-edit-post' ],
        filemtime( get_stylesheet_directory() . '/includes/js/holos-required-post-fields.js' ),
        true
    );
});

add_filter('acf/load_value/key=field_68eeae41c5a27', function($value, $post_id, $field){
    if (empty($value)) {

        //OBTENDREMOS EL POSTTYPE AUTOR DEL USUARIO LOGUEADO SI EXISTE

        $current_user = wp_get_current_user();

        if ( $current_user instanceof WP_User && $current_user->ID ) {
            $user_id = $current_user->ID;
            $author_post_id = holos_get_post_id_by_meta_key_and_value("_data_usuario",$value = $user_id);
            return array($author_post_id); // ID del autor por defecto
        }

    }
    return $value;
}, 10, 3);

/**
 * Forzar que todos los enlaces en Gutenberg tengan target="_blank"
 */
add_filter('render_block', function($block_content, $block) {

    // Solo actuar si el bloque tiene contenido
    if (empty($block_content)) {
        return $block_content;
    }

    // Agregar target="_blank" a enlaces que no lo tengan
    $block_content = preg_replace(
        '/<a(?![^>]*target=)/i',
        '<a target="_blank"',
        $block_content
    );

    return $block_content;

}, 10, 2);




add_filter('acf/fields/post_object/query/key=field_68eeae41c5a27', function($args, $field, $post_id){

    // Asegurar que exista un meta_query
    if (!isset($args['meta_query'])) {
        $args['meta_query'] = [];
    }

    $args['meta_query'][] = [
        'key'     => '_ocultar_en_listado',
        'value'   => '0',
        'compare' => '='
    ];

    return $args;
}, 10, 3);

add_filter('acf/fields/post_object/query/key=field_68eeb0a6936f9', function($args, $field, $post_id){

    // Asegurar que exista un meta_query
    if (!isset($args['meta_query'])) {
        $args['meta_query'] = [];
    }

    $args['meta_query'][] = [
        'key'     => '_ocultar_en_listado',
        'value'   => '0',
        'compare' => '='
    ];

    return $args;
}, 10, 3);