<?php 

/**
 * Plugin Name: WooCommerce admin change add to cart button text
 * Description: Change add to cart button text in admin area
 * Version: 1.0
 * Author: Muslim khan
 * License: GPL2
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */

if ( ! defined( 'ABSPATH' )) {
     exit; // Exit if accessed directly
}

class WooCommerce_admin_change_add_to_cart_button_text {

     private $option_name = 'wc_admin_add_to_cart_button_text';

     public function __construct() {

          //admin menu hook
          add_action( 'admin_menu', array( $this, 'Add_admin_menu' ) );
          add_action( 'admin_init', array( $this, 'Add_admin_init' ) );

          //woocommerce_product_add_to_cart_text
          add_filter( 'woocommerce_product_add_to_cart_text', array( $this, 'change_add_to_cart_text' ) );
          add_filter( 'woocommerce_product_single_add_to_cart_text', array( $this, 'change_add_to_cart_text' ) );
     }


     //Change_add_to_cart_button_text
     public function Change_add_to_cart_button_text() {

     }


     //Add_admin_init
     public function Add_admin_init() {
          register_setting('wc_add_to_cart_settings_group', $this->option_name );
     }

     //Add_admin_menu
     public function Add_admin_menu() {
          add_submenu_page(
               'woocommerce',
               'Change Add to Cart Text',
               'Change Add to Cart Text',
               'manage_options',
               'wc-change-add-to-cart-text',
               array( $this, 'Settings_page' )
          );
     } 


     //Settings_page
     public function Settings_page() {
          ?>

               <div class="wrap">
                    <h1> <?php _e('Change Add to Cart Button Text', 'woocommerce') ?> </h1>
                    <form action="options.php" method="post">

                    <?php settings_fields('wc_add_to_cart_settings_group'); ?>
                    <?php do_settings_sections('wc_add_to_cart_settings_group') ?>

                    <table class="form-table>
                         <tr valign="top">
                              <th scope="row"> <?php _e('Button Text', 'woocommerce') ?> </th>

                              <td>
                                   <input type="text" name="<?php echo esc_attr($this->option_name);  ?>" value="<?php echo esc_attr(get_option($this->option_name, 'Add to Cart')); ?>" style="width: 300px;" />
                              </td>
                         </tr>
                    </table>

                    <?php submit_button(); ?>
                    </form>
               </div>

          <?php 
     }


     //Change_add_to_cart_button_text
     public function change_add_to_cart_text() {
          $text = get_option($this->option_name, 'Add to Cart');
          return $text;
     }
}

new WooCommerce_admin_change_add_to_cart_button_text();




?>