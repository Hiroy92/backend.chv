<?php

/**
 * Custom Post Type: Media Partner (Medios Asociados)
 */

// Prevenir acceso directo
if (!defined('ABSPATH')) {
    exit;
}

class MediaPartnerPostType
{

    public function __construct()
    {
        add_action('init', array($this, 'register_post_type'));
        add_action('init', array($this, 'register_taxonomy'));
    }

    /**
     * Registrar el Custom Post Type
     */
    public function register_post_type()
    {

        $labels = array(
            'name'                  => 'Media Partners',
            'singular_name'         => 'Media Partner',
            'menu_name'             => 'Media Partners',
            'name_admin_bar'        => 'Media Partner',
            'add_new'               => 'Agregar Nuevo',
            'add_new_item'          => 'Agregar Nuevo Media Partner',
            'new_item'              => 'Nuevo Media Partner',
            'edit_item'             => 'Editar Media Partner',
            'view_item'             => 'Ver Media Partner',
            'all_items'            => 'Todos los Media Partners',
            'search_items'          => 'Buscar Media Partners',
            'not_found'             => 'No se encontraron media partners.',
            'not_found_in_trash'    => 'No se encontraron media partners en la papelera.',
            'featured_image'        => 'Imagen destacada',
            'set_featured_image'    => 'Establecer imagen destacada',
            'remove_featured_image' => 'Eliminar imagen destacada',
            'use_featured_image'    => 'Usar como imagen destacada',
        );

        $args = array(
            'labels'             => $labels,
            'public'             => true,
            'publicly_queryable' => true,
            'show_ui'            => true,
            'show_in_menu'       => true,
            'show_in_nav_menus'  => true,
            'show_in_admin_bar'  => true,
            'query_var'          => true,
            'rewrite'            => array(
                'slug' => 'media-partner',
                'with_front' => false
            ),
            'capability_type'    => 'post',
            'has_archive'        => true,
            'hierarchical'       => false,
            'menu_position'      => 6, // Después de "Posts"
            'menu_icon'          => 'dashicons-businessman',
            'supports'           => array(
                'title',
                'editor',
                'author',
                'thumbnail',
                'excerpt',
                'comments',
                'revisions',
                'custom-fields'
            ),
            'show_in_rest'       => true, // Para Gutenberg
        );

        register_post_type('media_partner', $args);
    }

    /**
     * Registrar taxonomía personalizada para el Custom Post Type (opcional)
     */
    public function register_taxonomy()
    {

        $labels = array(
            'name'              => 'Tipos de Media Partner',
            'singular_name'     => 'Tipo de Media Partner',
            'search_items'      => 'Buscar Tipos',
            'all_items'         => 'Todos los Tipos',
            'parent_item'       => 'Tipo Padre',
            'parent_item_colon' => 'Tipo Padre:',
            'edit_item'         => 'Editar Tipo',
            'update_item'       => 'Actualizar Tipo',
            'add_new_item'      => 'Agregar Nuevo Tipo',
            'new_item_name'     => 'Nombre del Nuevo Tipo',
            'menu_name'         => 'Tipos de Media Partner',
        );

        $args = array(
            'labels'            => $labels,
            'hierarchical'      => true,
            'public'            => true,
            'show_ui'           => true,
            'show_admin_column' => true,
            'query_var'         => true,
            'rewrite'           => array('slug' => 'tipo-media-partner'),
            'show_in_rest'      => true, // Para Gutenberg
        );

        register_taxonomy('tipo_media_partner', array('media_partner'), $args);
    }
}

// Inicializar la clase
new MediaPartnerPostType();
