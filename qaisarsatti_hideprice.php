<?php
/**
 * Plugin Name: Qaisar Satti Hide Price
 * Plugin URI: https://store.qaisarsatti.com
 * Description: Hide Price for not logged in 
 * Version: 1.0.1
 * Text Domain: Qaisar Satti Store
 * Author: Qaisar Satti
 * Author URI: https://store.qaisarsatti.com
 */
 if (!in_array('woocommerce/woocommerce.php', apply_filters('active_plugins', get_option('active_plugins'))) ) {
	function qaisarsatti_hideprice_admin_notice() {
		$qhideprice_allowed_tags = array(
			'a' => array(
				'class' => array(),
				'href'  => array(),
				'rel'   => array(),
				'title' => array(),
			),
			'b' => array(),
			'div' => array(
				'class' => array(),
				'title' => array(),
				'style' => array(),
			),
			'p' => array(
				'class' => array(),
			),
			'strong' => array(),
		);
		// Deactivate the plugin
		deactivate_plugins(__FILE__);
		$qhideprice_woo_check = '<div id="message" class="error">
			<p><strong>Hide Price plugin is inactive.</strong> The <a href="http://wordpress.org/extend/plugins/woocommerce/">WooCommerce plugin</a> must be active for this plugin to work. Please install &amp; activate WooCommerce »</p></div>';
		echo wp_kses( __( $qhideprice_woo_check, 'qaisarsatti-hideprice' ), $qhideprice_allowed_tags);
	}
		add_action('admin_notices', 'qaisarsatti_hideprice_admin_notice');

			

}
add_filter( 'woocommerce_get_price_html', 'qaisarsatti_hideprice' );
function qaisarsatti_hideprice( $priceHtml ) {
	if ( is_user_logged_in() ) {
		return $priceHtml;
	}
	return is_product() ? ' <a href="' . esc_url( wc_get_page_permalink( 'myaccount' ) ) . '">Login To View Price</a> ' : '';
}

// Compatible with WooCommerce order storage (HPOS) and the cart and checkout blocks.
add_action( 'before_woocommerce_init', function () {
	if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'cart_checkout_blocks', __FILE__, true );
	}
} );
