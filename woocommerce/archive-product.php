<?php
/**
 * The Template for displaying product archives, including the main shop page which is a post type archive
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/archive-product.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 8.6.0
 */

defined( 'ABSPATH' ) || exit;

get_header( 'shop' );

/**
 * Hook: woocommerce_before_main_content.
 *
 * @hooked woocommerce_output_content_wrapper - 10 (outputs opening divs for the content)
 * @hooked woocommerce_breadcrumb - 20
 * @hooked WC_Structured_Data::generate_website_data() - 30
 */
do_action( 'woocommerce_before_main_content' );

/**
 * Hook: woocommerce_shop_loop_header.
 *
 * @since 8.6.0
 *
 * @hooked woocommerce_product_taxonomy_archive_header - 10
 */
do_action( 'woocommerce_shop_loop_header' );

if ( woocommerce_product_loop() ) {

	/**
	 * Hook: woocommerce_before_shop_loop.
	 *
	 * @hooked woocommerce_output_all_notices - 10
	 * @hooked woocommerce_result_count - 20
	 * @hooked woocommerce_catalog_ordering - 30
	 */

	global $theme_options;
	$type_num  = ( isset( $theme_options['shopsettings-category_type'] ) ) ? intval( $theme_options['shopsettings-category_type'] ) : 2;
	$view_type = ( 1 === $type_num ) ? 'grid' : 'list';
	?>

	<div class="stm-products-catalog__filter">

		<div class="stm-filter-chosen-units">

			<?php
			$base_link = site_url();

			$filter_params = array(
				'min_price'  => __( 'Min.Price:', 'manufacturer' ),
				'max_price'  => __( 'Max.Price:', 'manufacturer' ),
				'stm_brands' => __( 'Brand', 'manufacturer' ),
			);
			$filter_chosen = array();
			$filter_brands = array();

			foreach ( $filter_params as $key => $label ) {
				if ( isset( $_GET[ $key ] ) && ! empty( $_GET[ $key ] ) ) {
					if ( 'stm_brands' === $key ) {
						$filter_brands = ( is_array( $_GET[ $key ] ) ) ? $_GET[ $key ] : explode( ',', $_GET[ $key ] );
						$filter_chosen = array_merge( $filter_chosen, $filter_brands );
					} else {
						$filter_chosen[] = $key;
					}
				}
			}

			if ( ! empty( $filter_chosen ) ) :
				?>
				<ul class="stm-filter-chosen-units-list">
					<?php
					foreach ( $filter_chosen as $slug ) :
						$label  = ( isset( $filter_params[ $slug ] ) ) ? $filter_params[ $slug ] : '';
						$label .= ( isset( $_GET[ $slug ] ) && ! empty( $_GET[ $slug ] ) ) ? ' ' . $_GET[ $slug ] : '';

						if ( in_array( $slug, $filter_brands, true ) ) {
							$term           = get_term_by( 'slug', $slug, 'stm_brands' );
							$label          = esc_html( $term->name );
							$link           = remove_query_arg( 'stm_brands', $base_link );
							$current_brands = $filter_brands;

							if ( ( false !== array_search( $slug, $current_brands ) ) ) {
								$key = array_search( $slug, $current_brands, true );
								unset( $current_brands[ $key ] );
								if ( ! empty( $current_brands ) ) {
									$link = add_query_arg( 'stm_brands', implode( ',', $current_brands ) );
								}
							}
						} else {
							$link = remove_query_arg( $slug, $base_link );
						}
						if ( empty( $label ) ) {
							continue;
						}

						?>
						<li>
							<a href="<?php echo esc_url( $link ); ?>">
								<span><?php echo esc_html( $label ); ?></span>
								<i data-slug="<?php echo esc_attr( $slug ); ?>" class="ti-close"></i>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>

		<div class="stm-view-by">
			<a href="#"
					class="view-grid view-type <?php echo ( 'grid' === $view_type ) ? 'active' : ''; ?>"
					data-view="grid">
				<i class="fa fa-th"></i>
			</a>
			<a href="#"
					class="view-list view-type <?php echo ( 'list' === $view_type ) ? 'active' : ''; ?>"
					data-view="list">
				<i class="fa fa-list-ul"></i>
			</a>
		</div>

		<div class="stm-sort-by-options">
			<?php woocommerce_catalog_ordering(); ?>
		</div>

	</div>

	<?php

	woocommerce_product_loop_start();

	if ( wc_get_loop_prop( 'total' ) ) {
		while ( have_posts() ) {
			the_post();

			/**
			 * Hook: woocommerce_shop_loop.
			 *
			 * @hooked WC_Structured_Data::generate_product_data() - 10
			 */
			do_action( 'woocommerce_shop_loop' );

			wc_get_template_part( 'content', 'product' );
		}
	} else {
		do_action( 'woocommerce_shop_loop' );

		wc_get_template_part( 'content', 'product-cat' );
	}

	woocommerce_product_loop_end();


	/**
	 * Hook: woocommerce_after_shop_loop.
	 *
	 * @hooked woocommerce_pagination - 10
	 */
	do_action( 'woocommerce_after_shop_loop' );
} else {
	/**
	 * Hook: woocommerce_no_products_found.
	 *
	 * @hooked wc_no_products_found - 10
	 */
	do_action( 'woocommerce_no_products_found' );
}

/**
 * Hook: woocommerce_after_main_content.
 *
 * @hooked woocommerce_output_content_wrapper_end - 10 (outputs closing divs for the content)
 */
do_action( 'woocommerce_after_main_content' );

/**
 * Hook: woocommerce_sidebar.
 *
 * @hooked woocommerce_get_sidebar - 10
 */
do_action( 'woocommerce_sidebar' );
