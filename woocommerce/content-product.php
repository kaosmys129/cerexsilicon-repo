<?php
/**
 * The template for displaying product content within loops
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/content-product.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce/Templates
 * @version 3.6.0
 */

defined( 'ABSPATH' ) || exit;

global $product;

// Ensure visibility.
if ( empty( $product ) || ! $product->is_visible() ) {
	return;
}
$theme_options = man_theme_options();

$sizes   = wp_get_additional_image_sizes();
$image   = wp_get_attachment_image_src( $product->get_image_id(), 'manufacturer_wc_medium' );
$src_set = true;

if ( isset( $sizes['manufacturer_wc_medium'] ) && isset( $image ) && isset( $image[1] ) && isset( $image[2] ) ) {
	if ( $image[1] < $sizes['manufacturer_wc_medium']['width'] || $image[2] < $sizes['manufacturer_wc_medium']['height'] ) {
		$src_set = false;
	}
}

$attachment_image_src  = wp_get_attachment_image_src( $product->get_image_id(), 'manufacturer_wc_thumbnail' );
$image_srcset          = wp_get_attachment_image_srcset( $product->get_image_id(), 'manufacturer_wc_medium' );
$image_src             = ( is_array( $attachment_image_src ) && isset( $attachment_image_src[0] ) ) ? $attachment_image_src[0] : wc_placeholder_img_src( 'manufacturer_wc_thumbnail' );
$image_sizes           = wp_get_attachment_image_sizes( $product->get_image_id(), 'manufacturer_wc_medium' );
$product_category_list = wc_get_product_category_list( $product->get_id(), ', ', '<div class="product-categories">', '</div>' );
?>

<div class="stm-product-item">

	<a class="stm-product-item__image" href="<?php echo esc_url( $product->get_permalink() ); ?>">
		<img
				src="<?php echo esc_url( $image_src ); ?>"
			<?php if ( $src_set ) : ?>
				srcset="<?php echo esc_attr( $image_srcset ); ?>"
			<?php endif; ?>
				sizes="<?php echo esc_attr( $image_sizes ); ?>"
				alt="<?php echo esc_attr( get_the_title( $product->get_id() ) ); ?>"
		/>
	</a>
	<div class="stm-product-item__content">
		<div class="meta-top">
			<?php echo wp_kses_post( $product_category_list ); ?>
			<a class="stm-product-item__title" href="<?php echo esc_url( $product->get_permalink() ); ?>"><?php echo esc_attr( get_the_title( $product->get_id() ) ); ?></a>
		</div>
		<div class="meta-middle">
			<div class="meta-middle-unit">
				<?php wc_display_product_attributes( $product ); ?>
			</div>
		</div>
		<div class="meta-bottom">
			<div class="stm-product-item__price">
				<?php
				$sale_price    = $product->get_sale_price();
				$regular_price = $product->get_regular_price();
				$price         = $product->get_price();
				?>
				<?php if ( ! empty( $sale_price ) ) : ?>
					<div class="sale_price"><?php echo wp_kses_post( wc_price( $regular_price ) ); ?></div>
					<div class="regular_price"><?php echo wp_kses_post( wc_price( $sale_price ) ); ?></div>
				<?php else : ?>
					<?php if ( ! empty( $price ) ) : ?>
						<div class="regular_price">
							<?php echo wp_kses_post( wc_price( $price ) ); ?>
						</div>
					<?php endif; ?>
				<?php endif; ?>
			</div>
			<div class="stm-product-item__add_cart man_button_round">
				<?php
				if ( 1 === $theme_options['shopsettings-send'] ) {
					echo '<a href="' . esc_url( $product->get_permalink() . $theme_options['shopsettings-send-link'] ) . '" class="button product_type_simple add_to_cart_button" title="' . esc_attr__( 'Send Enquiry', 'manufacturer' ) . '"><i class="add_to_cart_button__icon ti ti-arrow-right"></i> <span class="add_to_cart_button__text">' . esc_attr__( 'Send Enquiry', 'manufacturer' ) . '</span></a>';
				} else {
					do_action( 'woocommerce_after_shop_loop_item' );
				}
				?>
			</div>
		</div>
	</div>

</div>
