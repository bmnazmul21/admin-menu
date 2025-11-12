<?php 
/*
* Plugin Name: Admin menu
*/

class ns_admin_menu{

    private static $instance;

    public function __construct(){

        $this->define_constants();
        $this->class_loaded();
    }

    public static function get_instance(){
        if( self::$instance ){
            return self::$instance;
        }
        self::$instance = new self();
            return self::$instance;
    }

    private function define_constants(){
        define( 'NS_PLUGIN_PATH', plugin_dir_path(__FILE__) );
    }

    private function class_loaded(){
        include_once NS_PLUGIN_PATH . 'includes/menu.php';

        new ns_menu();
    }


}
ns_admin_menu::get_instance();