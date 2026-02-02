<?php

/**

 * Plugin Name: Date Statics Crons

 * Description: Plugin para guardar el año y mes cuando se guarda una entrada, esto se usara para ejecutar crons historicos.

 * Version: 1.1

 * Author: DIGITALPROSERVER

 */

if (!defined('ABSPATH')) {

    exit; // Exit if accessed directly

}

if ( ! class_exists( 'Date_Statics_Crons' ) ) :

    class Date_Statics_Crons {

        private $table_name;

    

        public function __construct() {

            $this->table_name = 'holos_date_statics_crons'; // Nombre completo de la tabla con prefijo de WordPress

        }

    

        // Método para crear la tabla en la base de datos

        public function create_table() {

            global $wpdb;

            if ( $wpdb->get_var("SHOW TABLES LIKE {$this->table_name}") != $this->table_name ){

                $charset_collate = $wpdb->get_charset_collate();

                $sql = "CREATE TABLE {$this->table_name} (

                        id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,

                        date INT(6) NOT NULL,

                        posttype VARCHAR(20) NOT NULL,

                        type VARCHAR(20) NOT NULL,

                        post_id INT(11) NOT NULL,

                        blog_id INT(3) NOT NULL,

                        PRIMARY KEY (id)

                ) $charset_collate;";

        

                require_once( ABSPATH . 'wp-admin/includes/upgrade.php' );

                dbDelta( $sql );

            }

        }

        public function on_save_post( $post_id, $post, $update ){

            $array_status_post = array('publish','private');

            $array_post_type   = array('post');

    

            $do_actions = true;

    

            $post_status = strtolower(get_post_status($post_id));

    

            if ( 

    

                wp_is_post_revision( $post_id ) 

    

                || wp_is_post_autosave($post_id) 

    

                || !in_array($post_status, $array_status_post )  

    

                || !in_array($post->post_type, $array_post_type ) 

    

            ){

    

                $do_actions=false;

    

            }

    

    

    

            if($do_actions):

    

                $this->insert_date($post_id);

    

            endif;

    

        }

        public function generate_all_months(){

            set_current_user(1);

            $current_date = date_i18n("Y-m");

            $current_date = new DateTime($current_date."-01");

            $args = array(

                'post_type'      => 'post',

                'post_status'    => 'publish',

                'posts_per_page' => 1,

                'orderby'        => 'date',

                'order'          => 'ASC',

            );

            // Crear una instancia de WP_Query

            $query = new WP_Query($args);

            $post_query = $query;

            wp_reset_postdata();

            if( $post_query!=false && isset($post_query->posts)){

    

                $start_date = get_the_date("Y-m",$post_query->post);

                $start_date = new DateTime($start_date."-01");

            

                $args["fields"] = "ids";

            

                while ($start_date <= $current_date) {

            

                    $year  = $start_date->format("Y");

                    $month = $start_date->format("m");

            

                    //OBTENEMOS SOLO UNA NOTA ( SI EXISTE ) EN CADA MES Y LA ACTUALIZAMOS

                    $args["year"]     = (int)$year ;

                    $args["monthnum"] = (int)$month;

            

                    $query = new WP_Query($args);

                    $post_query = $query;

            

                    wp_reset_postdata();

            

                    if( $post_query!=false && isset($post_query->posts) && count($post_query->posts)>0){

                        $post_id = $query->posts[0];

                        

                        $this->insert_date($post_id);

                    }

            

                    $start_date->modify('+1 month');

                }

            

            }

        }

        private function insert_date($post_id){

            global $wpdb;

            $this_blog_id = get_current_blog_id();

            $post = get_post($post_id);

    

            $fecha = get_the_date('Y-m', $post_id);

    

            // Convertir la fecha en el formato deseado

            $fecha_formateada = str_replace('-', '', $fecha);

    

            //TIPOS DE CRONS

            $arr_cron_types = array(

                "sitemap",

                // "feed",

                // "category"

            );

            $sql = "INSERT INTO {$this->table_name} (date,posttype,type,post_id,blog_id) VALUES ";

            $insert_values = array();

            // Construir los valores para la inserción

            foreach ($arr_cron_types as $cron_type) {

                $insert_values[] = $wpdb->prepare("(%d, %s, %s, %d, %d)", $fecha_formateada,$post->post_type,$cron_type,$post_id,$this_blog_id);

            }

            $sql .= implode(", ", $insert_values);

            $wpdb->query($sql);

        }

        public function get_dates($args=[]){

            $this_blog_id = isset($args["blog_id"]) ? $args["blog_id"] : null;

            $type         = isset($args["type"])    ? $args["type"]    : null;

            $limit        = 2;

            if($this_blog_id==null || $type==null){

                return [];

            }

            global $wpdb;

            $query = $wpdb->prepare(

                "SELECT DISTINCT date 

                FROM {$this->table_name} 

                WHERE type = %s 

                AND blog_id = %d 

                ORDER BY date DESC 

                LIMIT %d",

                $type, $this_blog_id, $limit

            );

            $dates = $wpdb->get_results($query,ARRAY_A);

            if (empty($dates)) {

                return [];

            }

            $dates = array_map('intval', array_column($dates, 'date'));

            return $dates;

        }

        public function get_rows_ids($args){

            $this_blog_id = isset($args["blog_id"]) ? $args["blog_id"] : null;

            $type         = isset($args["type"])    ? $args["type"]    : null;

            $date         = isset($args["date"])    ? $args["date"]    : null;

            global $wpdb;

            $query = $wpdb->prepare(

                "SELECT id

                FROM {$this->table_name}

                WHERE type = %s

                AND blog_id = %d

                AND date = %s",

                $type, $this_blog_id, $date

            );

            

            $ids = $wpdb->get_results($query, ARRAY_A);

            if (empty($ids)) {

                return [];

            }

            $ids = array_map('intval', array_column($ids, 'id'));

            return $ids;

        }

        public function delete_rows_by_ids($ids=[]){

            if(!is_array($ids)){

                return;

            }

            if(count($ids)==0){

                return;

            }

            global $wpdb;

            $ids_to_delete_str = implode(',', array_map('intval', $ids));

            // Ejecuta la consulta de eliminación

            $wpdb->query(

                "DELETE FROM {$this->table_name} WHERE id IN ($ids_to_delete_str)"

            );

        }

    

        // Método para enganchar la creación de la tabla a la activación del plugin

        public function plugin_activation() {

            $this->create_table();

        }

    

        // Método para desenganchar la creación de la tabla a la desactivación del plugin (opcional)

        public function plugin_deactivation() {

            // Aquí puedes añadir acciones de desactivación si es necesario

        }

    }

    

    // Instanciar la clase y enganchar métodos a los hooks

    $date_statics_crons = new Date_Statics_Crons();

    //HOOK DE ACTIVACION

    register_activation_hook( __FILE__, array( $date_statics_crons, 'plugin_activation' ) );

    add_action( 'save_post', array( $date_statics_crons, 'on_save_post' ),90,3 );  

endif;