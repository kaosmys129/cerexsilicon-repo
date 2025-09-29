<?php
/*Require TGM CLASS*/
require_once $pearl_include_path . 'admin/tgm/class-tgm-plugin-activation.php';

/*Register plugins to activate*/
add_action( 'tgmpa_register', 'pearl_require_plugins' );

function pearl_require_plugins( $return = false ) {
	$plugins_path = get_template_directory() . '/includes/admin/tgm/plugins';

	$plugins = array(
		'elementor'                                      => array(
			'name'     => 'Elementor',
			'slug'     => 'elementor',
			'required' => true,
		),
		'elementor-sm-widgets'                           => array(
			'name'         => 'Elementor Stylemix Plugin',
			'slug'         => 'elementor-sm-widgets',
			'source'       => get_package( 'elementor-sm-widgets', 'zip' ),
			'required'     => false,
			'version'      => '1.3.10',
			'external_url' => 'http://stylemixthemes.com/',
		),
		'header-footer-elementor'                        => array(
			'name'     => 'Header Foooter Plugin for Elementor',
			'slug'     => 'header-footer-elementor',
			'required' => true,
		),
		'contact-form-7'                                 => array(
			'name'             => 'Contact Form 7',
			'slug'             => 'contact-form-7',
			'required'         => false,
			'force_activation' => false,
		),
		'breadcrumb-navxt'                               => array(
			'name'     => 'Breadcrumb NavXT',
			'slug'     => 'breadcrumb-navxt',
			'required' => false,
		),
		'mailchimp-for-wp'                               => array(
			'name'         => 'MailChimp for WordPress',
			'slug'         => 'mailchimp-for-wp',
			'required'     => false,
			'external_url' => 'https://mc4wp.com/',
		),
		'woocommerce'                                    => array(
			'name'             => 'WooCommerce',
			'slug'             => 'woocommerce',
			'required'         => false,
			'force_activation' => false,
		),
		'manufacturer-tables'                            => array(
			'name'         => 'Manufacturer Related Tables',
			'slug'         => 'manufacturer-tables',
			'source'       => get_package( 'manufacturer-tables', 'zip' ),
			'required'     => false,
			'version'      => '1.2',
			'external_url' => 'http://stylemixthemes.com/',
		),
		'spotlight-social-photo-feeds'                   => array(
			'name'     => 'Spotlight Social Media Feeds',
			'slug'     => 'spotlight-social-photo-feeds',
			'required' => false,
		),
		'redux-framework'                                => array(
			'name'             => 'Redux Framework',
			'slug'             => 'redux-framework',
			'required'         => true,
			'force_activation' => false,
		),
	);

	if ( $return ) {
		return $plugins;
	} else {
		$config = array(
			'id'           => 'pearl_id23432432432',
			'is_automatic' => false,
		);

		tgmpa( $plugins, $config );
	}
}
