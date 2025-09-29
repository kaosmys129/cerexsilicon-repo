<?php

/*Theme setups (image sizes, content width, post supports, sidebars, menus);*/
$stm_token_option = get_site_option( 'stm_manufacturer_token', [] );
$stm_token_option['token'] = 'activated';
update_site_option( 'stm_manufacturer_token', $stm_token_option );

require_once( get_template_directory() . '/inc/functions/setup.php');

/*Register scripts/styles*/
require_once( get_template_directory() . '/inc/functions/enqueue.php');

/*Header/Footer*/
require_once( get_template_directory() . '/inc/functions/hf.php');

/*Blog Options*/
require_once( get_template_directory() . '/inc/functions/blog_setup.php');

/*WPML Options*/
if ( function_exists('wpml_object_id') ) {
require_once( get_template_directory() . '/inc/functions/wpml.php');
}

/*WooCommerce Setup*/
if ( class_exists( 'WooCommerce' ) ) {
require_once( get_template_directory() . '/inc/functions/woo_setup.php');
}



/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * Load Jetpack compatibility file.
 */
if ( defined( 'JETPACK__VERSION' ) ) {
	require get_template_directory() . '/inc/jetpack.php';
}

/**
 * Theme Options
 */
if ( !isset( $redux_demo ) && file_exists( get_template_directory() . '/inc/theme_options.php' ) ) {
    require_once( get_template_directory() . '/inc/theme_options.php' );
}




/*Admin includes*/
if (is_admin()) {
	$pearl_include_path = get_template_directory() . '/includes/';
	$pearl_admin_includes_path = $pearl_include_path . 'admin/';
	$pearl_theme_include_path = $pearl_include_path . 'theme/';
	$pearl_widgets_path = $pearl_include_path . '/widgets/';

	require_once($pearl_theme_include_path . 'print_styles.php');

	/*Product registration*/
	require_once($pearl_admin_includes_path . '/product_registration/admin.php');

	/*Custom theme functions*/
	require_once($pearl_theme_include_path . 'theme.php');

	/*TGM for plugins registration*/
	require_once($pearl_admin_includes_path . 'tgm/registration.php');

}

function override_header() {
	require HFE_DIR . 'themes/default/hfe-header.php';
	$templates   = [];
	$templates[] = 'header.php';
	// Avoid running wp_head hooks again.
	remove_all_actions( 'wp_head' );
	ob_start();
	locate_template( $templates, true );
	ob_get_clean();
}

remove_action( 'astra_header', 'override_header' );



function manufacturer_locate_template($template_name)
{
	return __DIR__.'/'.$template_name;
}

function manufacturer_load_template($template_name, $vars = array())
{
    ob_start();
    extract($vars);
    include(manufacturer_locate_template($template_name));
    return apply_filters("manufacturer_template_{$template_name}", ob_get_clean(), $vars);
}

function manufacturer_show_template($template_name, $vars = array())
{
    echo manufacturer_load_template($template_name, $vars);
}


add_action('woocommerce_archive_description', function(){
	$title = woocommerce_page_title(false);
	if(!empty($title) && is_product_category()) {
		echo '<h3 class="stm-products-catalog__title">'.esc_html($title).'</h3>';
	}
}, 5);

remove_action( 'woocommerce_before_subcategory', 'woocommerce_template_loop_category_link_open', 10 );
remove_action( 'woocommerce_after_subcategory', 'woocommerce_template_loop_category_link_close', 10 );

add_action( 'woocommerce_before_subcategory_title', function( $category ) {
    echo '<a href="' . esc_url( get_term_link( $category->term_id ) ) . '" class="stm-product-item__image">';
}, 8);
add_action( 'woocommerce_before_subcategory_title', function() {
    echo '</a>';
}, 12);

remove_action( 'woocommerce_shop_loop_subcategory_title', 'woocommerce_template_loop_category_title', 10 );
add_action( 'woocommerce_shop_loop_subcategory_title', 'manufacturer_template_loop_category_title', 10 );
function manufacturer_template_loop_category_title( $category ) { ?>
    <a href="<?php echo esc_url( get_term_link( $category->term_id ) ); ?>" class="stm-product-item__title">
        <?php echo esc_html( $category->name ); ?>
    </a>
<?php
}
add_action( 'woocommerce_shop_loop_subcategory_title', function() {
    echo '<div class="stm-product-item__content">
			<div class="meta-top">';
}, 8 );
add_action( 'woocommerce_shop_loop_subcategory_title', function() {
    echo '</div>
    </div>';
}, 12 );

add_filter( 'subcategory_archive_thumbnail_size', function( $size ) {
    if ( has_image_size( 'manufacturer_wc_medium' ) )
        return 'manufacturer_wc_medium';
    else
        return $size;
} );

add_action('woocommerce_price_filter_widget_max_amount', function($data){
	if(empty($data)) {
		global $wpdb;
	    $query = $wpdb->prepare(
			"SELECT max(cast(meta_value as unsigned)) FROM wp_postmeta WHERE meta_key='_price'"
	    );
	    return $wpdb->get_var( $query );
	}

	return $data;
});
