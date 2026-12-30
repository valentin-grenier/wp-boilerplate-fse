<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Studio Val contact details used by the admin bar.
 *
 * Override per project via the `sv_boilerplate_studioval_contact` filter.
 *
 * @return array{email:string,phone:string,phone_display:string,website:string,meeting:string}
 */
function sv_boilerplate_get_studioval_contact() {
	$contact = array(
		'email'         => 'valentin@studio-val.fr',
		'phone'         => '+33625402641',
		'phone_display' => '+33 6 25 40 26 41',
		'website'       => 'https://studio-val.fr',
		'meeting'       => 'https://app.lemcal.com/@valentin-grenier',
	);

	return apply_filters( 'sv_boilerplate_studioval_contact', $contact );
}

/**
 * Remove dashboard widgets
 *
 * @return void
 */
function sv_boilerplate_remove_dashboard_widgets() {
	// Core WordPress widgets
	// remove_meta_box('dashboard_activity',       'dashboard', 'normal'); // Activity
	remove_meta_box( 'dashboard_right_now', 'dashboard', 'normal' ); // At a Glance
	remove_meta_box( 'dashboard_quick_press', 'dashboard', 'side' );   // Quick Draft
	// remove_meta_box('dashboard_primary',        'dashboard', 'side');   // WordPress Events and News

	// Plugin-related widgets (if installed)
	remove_meta_box( 'yoast_db_widget', 'dashboard', 'normal' ); // Yoast SEO
	remove_meta_box( 'rg_forms_dashboard', 'dashboard', 'normal' ); // Gravity Forms
	remove_meta_box( 'wpe_dify_news_feed', 'dashboard', 'normal' ); // WP Engine
	// remove_meta_box('dashboard_site_health',    'dashboard', 'normal'); // Site Health (WP 5.2+)
	// remove_meta_box('dashboard_php_nag',        'dashboard', 'normal'); // PHP Update Required
	remove_meta_box( 'jetpack_summary_widget', 'dashboard', 'normal' ); // Jetpack
	remove_meta_box( 'woocommerce_dashboard_status', 'dashboard', 'normal' ); // WooCommerce
	// remove_meta_box('dashboard_browser_nag',    'dashboard', 'normal'); // Browser outdated notice
}
add_action( 'wp_dashboard_setup', 'sv_boilerplate_remove_dashboard_widgets' );

/**
 * Customize the WordPress admin logo
 *
 * @return void
 */
function sv_boilerplate_custom_admin_logo() {
	$icon_url = get_stylesheet_directory_uri() . '/dist/assets/theme/admin-logo.svg';

	echo '<style type="text/css">
        /*
         * Admin bar logo, painted on the icon box itself. Core content is hidden:
         * a Dashicon in ::before up to WordPress 7.1, an inline SVG since 7.2.
         */
        #wpadminbar #wp-toolbar #wp-admin-bar-wp-logo > .ab-item .ab-icon {
            width: 67px;
            height: 24px;
            margin-right: 0;
            background: url(' . esc_url( $icon_url ) . ') center / 67px 20px no-repeat !important; /* Core resets it with !important. */
        }

        #wpadminbar #wp-toolbar #wp-admin-bar-wp-logo > .ab-item .ab-icon::before,
        #wpadminbar #wp-toolbar #wp-admin-bar-wp-logo > .ab-item .ab-icon svg {
            display: none;
        }

        @media screen and (max-width: 782px) {
            #wpadminbar #wp-toolbar #wp-admin-bar-wp-logo > .ab-item .ab-icon {
                height: 46px;
            }
        }

        /* Custom submenu styling */
        #wpadminbar .ab-top-secondary .menupop .ab-sub-wrapper {
            min-width: 150px;
        }
    </style>';
}
add_action( 'admin_head', 'sv_boilerplate_custom_admin_logo' );
add_action( 'login_head', 'sv_boilerplate_custom_admin_logo' );
add_action( 'wp_head', 'sv_boilerplate_custom_admin_logo' );

/**
 * Customize WordPress logo submenu in admin bar
 *
 * @return void
 */
function sv_boilerplate_custom_admin_bar_menu() {
	global $wp_admin_bar;

	if ( ! is_admin_bar_showing() ) {
		return;
	}

	// Remove some default WordPress submenu items (keep wp-logo-external for "Get Involved")
	$wp_admin_bar->remove_menu( 'about' );
	$wp_admin_bar->remove_menu( 'wporg' );
	$wp_admin_bar->remove_menu( 'documentation' );
	$wp_admin_bar->remove_menu( 'support-forums' );
	$wp_admin_bar->remove_menu( 'feedback' );
	$wp_admin_bar->remove_menu( 'learn' );

	$contact = sv_boilerplate_get_studioval_contact();

	// Add custom submenu items under "Get Involved".
	$wp_admin_bar->add_menu(
		array(
			'parent' => 'wp-logo-external',
			'id'     => 'studioval-boilerplate',
			'title'  => __( 'Studio Val', 'studioval-boilerplate' ),
			'href'   => $contact['website'],
			'meta'   => array(
				'target' => '_blank',
				'title'  => __( 'Visit Studio Val website', 'studioval-boilerplate' ),
			),
		)
	);

	$wp_admin_bar->add_menu(
		array(
			'parent' => 'wp-logo-external',
			'id'     => 'contact-support',
			'title'  => __( 'Need help?', 'studioval-boilerplate' ),
			'href'   => 'mailto:' . $contact['email'] . '?subject=' . rawurlencode( '[' . get_bloginfo( 'name' ) . '] Support request' ),
			'meta'   => array(
				'title' => __( 'Contact support', 'studioval-boilerplate' ),
			),
		)
	);

	$wp_admin_bar->add_menu(
		array(
			'parent' => 'wp-logo-external',
			'id'     => 'meeting',
			'title'  => __( 'Book a meeting', 'studioval-boilerplate' ),
			'href'   => $contact['meeting'],
			'meta'   => array(
				'target' => '_blank',
				'title'  => __( 'Book a meeting with Studio Val', 'studioval-boilerplate' ),
			),
		)
	);
}
add_action( 'wp_before_admin_bar_render', 'sv_boilerplate_custom_admin_bar_menu' );
