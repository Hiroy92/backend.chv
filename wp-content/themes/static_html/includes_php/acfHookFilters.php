<?php 

/**

 * Filtros para los campos acf

 */

class acfHookFilters

{

	public function relationship_query( $args, $field, $post_id ) {

		

		$args['orderby']     = 'date';

		$args['order']       = 'DESC';

		$args['post_status'] = 'publish';

	    

	}



	public function post_object_query( $args, $field, $post_id ) {

		

		$args['orderby']     = 'date';

		$args['order']       = 'DESC';

		$args['post_status'] = 'publish';

	  	return $args;

	    

	}

	public function posts_query($args, $field, $post_id) {

		// Si no hay búsqueda, devolvemos tal cual
		$search_term = '';
		if (!empty($_GET['s'])) {
			$search_term = sanitize_text_field($_GET['s']);
		} elseif (!empty($args['s'])) {
			$search_term = sanitize_text_field($args['s']);
		}

		if ($search_term != '') {
			// marcamos la query para identificarla en posts_search
			$args['acf_title_search_only'] = 1;
		
			// guardamos el término en el args para que lo use el filtro
			$args['s'] = $search_term;
		
			// Añadimos el filtro posts_search con prioridad alta para sobrescribir
			add_filter('posts_search', function($search_sql, $wp_query) {
				global $wpdb;
		
				// Si no es nuestra query, no tocar nada
				if ( ! $wp_query->get('acf_title_search_only') ) {
					return $search_sql;
				}
		
				// obtener término (puede venir por GET o por el propio WP_Query->get('s'))
				$term = $wp_query->get('s');
				if (empty($term)) {
					return '';
				}
		
				$like = '%' . $wpdb->esc_like($term) . '%';
		
				// Devolvemos una cláusula bien formada: AND (wp_posts.post_title LIKE ...)
				return $wpdb->prepare(" AND ({$wpdb->posts}.post_title LIKE %s) ", $like);
		
			}, 999, 2); // prioridad 999 para asegurarnos de sobreescribir otros filtros
		}


		// Opcionales: orden y status
		$args['orderby']     = 'date';
		$args['order']       = 'DESC';
		$args['post_status'] = 'publish';

		return $args;
	}

	public function taxonomy_filter_query( $args, $field, $post_id ){



        //SI EL CAMPO DE TAXONOMIA ES EL QUE SE USARA PARA ORDENAR LOS PROGRAMAS

        if(is_array($field) && $field['name']==='_programs_portada_config__program'){

            

			$args['parent']     = 2;//id del programa

			$args['meta_query'] = [

				[

					'key'     => '_programas_es_programa',

					'compare' => '=',

					'value'   => 1

				]

			];

        }



        return $args;

    }

}