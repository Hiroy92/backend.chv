<?php

/**
 * Custom Post Type: Sponsor (Patrocinador)
 */

// Prevenir acceso directo
if (!defined('ABSPATH')) {
    exit;
}

class SponsorPostType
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
            'name'                  => 'Patrocinadores',
            'singular_name'         => 'Patrocinador',
            'menu_name'             => 'Patrocinadores',
            'name_admin_bar'        => 'Patrocinador',
            'add_new'               => 'Agregar Nuevo',
            'add_new_item'          => 'Agregar Nuevo Patrocinador',
            'new_item'              => 'Nuevo Patrocinador',
            'edit_item'             => 'Editar Patrocinador',
            'view_item'             => 'Ver Patrocinador',
            'all_items'             => 'Todos los Patrocinadores',
            'search_items'          => 'Buscar Patrocinadores',
            'not_found'             => 'No se encontraron patrocinadores.',
            'not_found_in_trash'    => 'No se encontraron patrocinadores en la papelera.',
            'featured_image'        => 'Imagen destacada',
            'set_featured_image'    => 'Establecer imagen destacada',
            'remove_featured_image' => 'Eliminar imagen destacada',
            'use_featured_image'    => 'Usar como imagen destacada',
        );

        $args = array(
            'labels'              => $labels,
            'public'              => false,  // No visible en front-end
            'show_ui'             => true,   // Visible en admin
            'show_in_menu'        => true,
            'capability_type'     => 'post',
            'hierarchical'        => true,
            'supports'            => array('title'), // Solo título
            'menu_position'       => 8,
            'menu_icon'           => 'dashicons-money-alt', // Icono del menú
            'show_in_rest'        => false,   // Para Gutenberg / REST API
            'exclude_from_search' => true,
        );

        register_post_type('site-sponsor', $args);
    }


    /**
     * Cargar Media Uploader de WordPress
     */
}

// Inicializar la clase
new SponsorPostType();
