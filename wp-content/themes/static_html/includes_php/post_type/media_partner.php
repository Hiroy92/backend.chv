<?php


class MediaPartnerPostType
{

    public function __construct()
    {
        add_action('init', array($this, 'register_post_type'));
    }

    /**
     * Registrar el Custom Post Type
     */
    public function register_post_type()
    {

        $labels = array(
            'name'                  => 'Medios Asociados',
            'singular_name'         => 'Medio Asociado',
            'menu_name'             => 'Medios Asociados',
            'name_admin_bar'        => 'Medio Asociado',
            'add_new'               => 'Agregar Nuevo',
            'add_new_item'          => 'Agregar Nuevo Medio Asociado',
            'new_item'              => 'Nuevo Medio Asociado',
            'edit_item'             => 'Editar Medio Asociado',
            'view_item'             => 'Ver Medio Asociado',
            'all_items'             => 'Todos los Medios Asociados',
            'search_items'          => 'Buscar Medios Asociados',
            'not_found'             => 'No se encontraron medios asociados.',
            'not_found_in_trash'    => 'No se encontraron medios asociados en la papelera.',
            'featured_image'        => 'Imagen destacada',
            'set_featured_image'    => 'Establecer imagen destacada',
            'remove_featured_image' => 'Eliminar imagen destacada',
            'use_featured_image'    => 'Usar como imagen destacada',
        );
        $args = array(
            'labels'             => $labels,
            'public'             => false,  // No visible en front-end
            'show_ui'            => true,   // Visible en admin
            'show_in_menu'       => true,
            'capability_type'    => 'post',
            'hierarchical'       => true,
            'supports'           => array('title'), // Solo título
            'menu_position'      => 6,
            'menu_icon'          => 'dashicons-businessman', // Icono del menú
            'show_in_rest'       => false,   // Para Gutenberg / REST API
            'exclude_from_search' => true,
        );

        register_post_type('media_partner', $args);
    }


    /**
     * Cargar Media Uploader de WordPress
     */
}

// Inicializar la clase
new MediaPartnerPostType();
