<?php


class AuthorPostType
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
            'name'                  => 'Autores',
            'singular_name'         => 'Autor',
            'menu_name'             => 'Autores',
            'name_admin_bar'        => 'Autor',
            'add_new'               => 'Agregar Nuevo',
            'add_new_item'          => 'Agregar Nuevo Autor',
            'new_item'              => 'Nuevo Autor',
            'edit_item'             => 'Editar Autor',
            'view_item'             => 'Ver Autor',
            'all_items'             => 'Todos los Autores',
            'search_items'          => 'Buscar Autores',
            'not_found'             => 'No se encontraron autores.',
            'not_found_in_trash'    => 'No se encontraron autores en la papelera.',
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
            'menu_position'      => 7,
            'menu_icon'          => 'dashicons-businessman', // Icono del menú
            'show_in_rest'       => false,   // Para Gutenberg / REST API
            'exclude_from_search' => true,
        );

        register_post_type('site-author', $args);
    }


    /**
     * Cargar Media Uploader de WordPress
     */
}

// Inicializar la clase
new AuthorPostType();
