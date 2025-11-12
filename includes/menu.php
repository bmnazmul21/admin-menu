<?php 
class ns_menu{

    public function __construct(){
        add_action( 'admin_menu', array( $this, 'admin_menu_register' ) );
        // add_shortcode( 'show_user_data', array( $this, 'shortcode_show_data' ) );

        $this->save_form_data();
    }

    public function admin_menu_register(){
        add_menu_page(
            'custom menu',
            'custom menu',
            'manage_options',
            'custom_menu',
            array( $this, 'custom_menu_callback')
        );
    }

    public function custom_menu_callback(){ 
        
        require_once NS_PLUGIN_PATH . 'includes\templates\form.php';
    }

    public function save_form_data(){
        if ( isset($_POST['submit_user']) ) {
            $data = get_option('user_data', []);
            $data[] = [
                'name'  => sanitize_text_field($_POST['name']),
                'email' => sanitize_email($_POST['email'])
            ];
            update_option('user_data', $data);
            echo '<div class="updated"><p>Data saved!</p></div>';
        }        
    }

    public function shortcode_show_data(){ 
            $datas = get_option('user_data', []);
            if ( !$datas ) return 'No data found.';
                $out = '<table border="1" cellpadding="5"><tr><th>Name</th><th>Email</th></tr>';
                foreach ($datas as $data) {
                $out .= "<tr><td>{$data['name']}</td><td>{$data['email']}</td></tr>";
            }
            return $out . '</table>';
        }

}