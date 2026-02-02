<?php

include __DIR__."/../wp-load.php";

set_current_user(1);

function ejecutar_actualizacion_dinamica_titulos() {
    // 1. Seguridad: Solo admin
    if ( ! current_user_can( 'manage_options' ) ) return;

    // Aumentamos el tiempo de ejecución por si hay muchas entradas
    set_time_limit(0); 

    // 2. Obtener TODAS las entradas publicadas (sin filtrar por categoría)
    $args = array(
        'numberposts' => -1,        // -1 trae todas (cuidado si tienes miles)
        'post_status' => 'publish',
        'post_type'   => 'post',
    );

    $entradas = get_posts( $args );

    foreach ( $entradas as $entrada ) {
        
        // 3. Obtener las categorías de ESTA entrada específica
        $categorias = get_the_category( $entrada->ID );

        // Si la entrada tiene al menos una categoría
        if ( ! empty( $categorias ) ) {
            
            // Tomamos la PRIMERA categoría encontrada (índice 0)
            // Usamos 'name' para que salga bonito (ej: "Nacional") y no el slug ("nacional")
            $nombre_categoria = $categorias[0]->name; 
            
            $prefijo = $nombre_categoria . ' - ';
            $titulo_actual = $entrada->post_title;

            // 4. Verificamos si el título YA empieza con ese nombre de categoría
            // Usamos strpos para ver si el prefijo está al inicio (posición 0)
            if ( strpos( $titulo_actual, $prefijo ) !== 0 ) {
                
                $nuevo_titulo = $prefijo . $titulo_actual;

                // Actualizamos la entrada
                wp_update_post( array(
                    'ID'         => $entrada->ID,
                    'post_title' => $nuevo_titulo
                ));
            }
        }
    }
}

ejecutar_actualizacion_dinamica_titulos();

// Descomenta la siguiente línea, recarga tu web una vez, y luego vuelve a comentarla/borrarla.
// add_action( 'init', 'ejecutar_actualizacion_dinamica_titulos' );