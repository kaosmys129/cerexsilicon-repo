<?php
/**
 * The template for displaying product search form
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/product-searchform.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 7.0.1
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

?>
<?php $unique_id = esc_attr( uniqid( 'product-search-form-' ) ); ?>

<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>" >
	<div>
		<label class="screen-reader-text" for="<?php echo esc_attr($unique_id); ?>"><?php echo esc_attr__( 'Search for:', 'manufacturer' ); ?></label><?php // phpcs:ignore ?>
		<input type="text" value="<?php get_search_query(); ?>" id="<?php echo esc_attr($unique_id); ?>" class="search-field" placeholder="<?php echo esc_attr__( 'Search Product', 'manufacturer' ); ?>" name="s" /><?php // phpcs:ignore ?>
		<button type="submit" class="man_search_btn">
			<i class="ti ti-search"></i>
		</button>
	</div>
</form>
