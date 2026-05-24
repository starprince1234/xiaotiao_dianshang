<?php
if ( ! defined( 'GROCERY_AND_ORGANIC_STORE_VERSION' ) ) {
	// Replace the version number of the theme on each release.
	define( 'GROCERY_AND_ORGANIC_STORE_VERSION', wp_get_theme()->get( 'Version' ) );
}
define( 'GROCERY_AND_ORGANIC_STORE_DEBUG', defined( 'WP_DEBUG' ) && WP_DEBUG === true );
define( 'GROCERY_AND_ORGANIC_STORE_DIR', trailingslashit( get_template_directory() ) );
define( 'GROCERY_AND_ORGANIC_STORE_URL', trailingslashit( get_template_directory_uri() ) );

if ( ! function_exists( 'grocery_and_organic_store_support' ) ) :

	/**
	 * Sets up theme defaults and registers support for various WordPress features.
	 *
	 * @since walker_fse 1.0.0
	 *
	 * @return void
	 */
	function grocery_and_organic_store_support() {
		// Add default posts and comments RSS feed links to head.
		add_theme_support( 'automatic-feed-links' );
		// Add support for block styles.
		add_theme_support( 'wp-block-styles' );
		add_theme_support( 'post-thumbnails' );
		// Enqueue editor styles.
		add_editor_style( 'style.css' );
		// Removing default patterns.
		remove_theme_support( 'core-block-patterns' );
	}

endif;
add_action( 'after_setup_theme', 'grocery_and_organic_store_support' );

/*
----------------------------------------------------------------------------------
Enqueue Styles
-----------------------------------------------------------------------------------*/
if ( ! function_exists( 'grocery_and_organic_store_styles' ) ) :
	function grocery_and_organic_store_styles() {
		// registering style for theme
		wp_enqueue_style( 'grocery-and-organic-store-style', get_stylesheet_uri(), array(), GROCERY_AND_ORGANIC_STORE_VERSION );
		wp_enqueue_style( 'grocery-and-organic-store-blocks-style', get_template_directory_uri() . '/assets/css/blocks.css' );
		wp_enqueue_style( 'grocery-and-organic-store-aos-style', get_template_directory_uri() . '/assets/css/aos.css' );
		if ( is_rtl() ) {
			wp_enqueue_style( 'grocery-and-organic-store-rtl-css', get_template_directory_uri() . '/assets/css/rtl.css', 'rtl_css' );
		}
		wp_enqueue_script( 'grocery-and-organic-store-aos-scripts', get_template_directory_uri() . '/assets/js/aos.js', array(),GROCERY_AND_ORGANIC_STORE_VERSION, true );
		wp_enqueue_script( 'grocery-and-organic-store-scripts', get_template_directory_uri() . '/assets/js/grocery-and-organic-store-scripts.js', array(), GROCERY_AND_ORGANIC_STORE_VERSION, true );
	}
endif;

add_action( 'wp_enqueue_scripts', 'grocery_and_organic_store_styles' );

/* Enqueue mega menu adjustment script (for vertical layout height sync) */
function grocery_and_organic_store_mega_menu_scripts() {
	$script_path = get_template_directory() . '/assets/js/mega-menu-adjust.js';
	$script_uri  = get_template_directory_uri() . '/assets/js/mega-menu-adjust.js';
	if ( file_exists( $script_path ) ) {
		wp_enqueue_script( 'grocery-and-organic-mega-adjust', $script_uri, array(), filemtime( $script_path ), true );
	}
}
add_action( 'wp_enqueue_scripts', 'grocery_and_organic_store_mega_menu_scripts', 25 );

/* Enqueue script to sync block-group width to product image width */
function btplus_sync_group_width_scripts() {
	$script_path = get_template_directory() . '/assets/js/btp-sync-width.js';
	$script_uri  = get_template_directory_uri() . '/assets/js/btp-sync-width.js';
	if ( file_exists( $script_path ) ) {
		wp_enqueue_script( 'btplus-sync-width', $script_uri, array(), filemtime( $script_path ), true );
	}
}
add_action( 'wp_enqueue_scripts', 'btplus_sync_group_width_scripts', 30 );

/* Enqueue topselling width sync script */
function btplus_enqueue_topselling_sync() {
	$script_path = get_template_directory() . '/assets/js/topselling-sync.js';
	$script_uri  = get_template_directory_uri() . '/assets/js/topselling-sync.js';
	if ( file_exists( $script_path ) ) {
		wp_enqueue_script( 'btplus-topselling-sync', $script_uri, array(), filemtime( $script_path ), true );
	}
}
add_action( 'wp_enqueue_scripts', 'btplus_enqueue_topselling_sync', 31 );

/**
 * Enqueue scripts for admin area
 */
function grocery_and_organic_store_admin_style() {
	$hello_notice_current_screen = get_current_screen();
	if ( ! empty( $_GET['page'] ) && 'about-grocery-and-organic-store' === $_GET['page'] || $hello_notice_current_screen->id === 'themes' || $hello_notice_current_screen->id === 'dashboard' ) {
		wp_enqueue_style( 'grocery-and-organic-store-admin-style', get_template_directory_uri() . '/assets/css/admin-style.css', array(), GROCERY_AND_ORGANIC_STORE_VERSION, 'all' );
		wp_enqueue_script( 'grocery-and-organic-store-admin-scripts', get_template_directory_uri() . '/assets/js/grocery-and-organic-store-admin-scripts.js', array(), GROCERY_AND_ORGANIC_STORE_VERSION, true );
		wp_localize_script(
			'grocery-and-organic-store-admin-scripts',
			'grocery_and_organic_store_admin_localize',
			array(
				'ajax_url' => admin_url( 'admin-ajax.php' ),
				'nonce'    => wp_create_nonce( 'grocery_and_organic_store_admin_nonce' ),
			)
		);
		wp_enqueue_script( 'grocery-and-organic-store-welcome-notice', get_template_directory_uri() . '/inc/admin/js/grocery-and-organic-store-welcome-notice.js', array( 'jquery' ), GROCERY_AND_ORGANIC_STORE_VERSION, true );
		wp_localize_script(
			'grocery-and-organic-store-welcome-notice',
			'grocery_and_organic_store_localize',
			array(
				'ajax_url'     => admin_url( 'admin-ajax.php' ),
				'nonce'        => wp_create_nonce( 'grocery_and_organic_store_welcome_nonce' ),
				'redirect_url' => admin_url( 'themes.php?page=_cozy_companions' ),
			)
		);
	}
}
add_action( 'admin_enqueue_scripts', 'grocery_and_organic_store_admin_style' );



/**
 * Enqueue assets scripts for both backend and frontend
 */
function grocery_and_organic_store_block_assets() {
	wp_enqueue_style( 'grocery-and-organic-store-blocks-style', get_template_directory_uri() . '/assets/css/blocks.css' );
}
add_action( 'enqueue_block_assets', 'grocery_and_organic_store_block_assets' );

/**
 * Load core file.
 */
require_once get_template_directory() . '/inc/core/init.php';

/**
 * Load welcome page file.
 */
require_once get_template_directory() . '/inc/admin/welcome-notice.php';

function grocery_and_organic_store_add_woocommerce_support() {
	add_theme_support( 'woocommerce' );
}
add_action( 'after_setup_theme', 'grocery_and_organic_store_add_woocommerce_support' );


/**
 * Theme bootstrap for UM auth pages, assets, and login redirect.
 */

/**
 * Return UM core form ID (or slug) for a given mode.
 *
 * @param string $mode 'login' or 'register'.
 * @return int|string
 */
function btplus_get_um_form_id( $mode ) {
	$args = array(
		'post_type'      => 'um_form',
		'posts_per_page' => 1,
		'post_status'    => 'publish',
		'meta_query'     => array(
			array(
				'key'     => 'mode',
				'value'   => $mode,
				'compare' => '=',
			),
		),
	);
	$forms = get_posts( $args );
	if ( ! empty( $forms ) ) {
		return (int) $forms[0]->ID;
	}

	// Fallback: look up by slug (default UM core slugs are 'login' and 'register').
	$form = get_page_by_path( $mode, OBJECT, 'um_form' );
	if ( $form ) {
		return (int) $form->ID;
	}

	// Final fallback: allow UM to resolve by slug when using the shortcode.
	return $mode;
}

/**
 * Ensure login & register pages exist with correct shortcodes.
 */
function btplus_ensure_um_auth_pages() {
	$definitions = array(
		'login'    => array(
			'title'     => __( 'Login', 'bigtallplus' ),
			'option'    => 'btplus_um_login_page_id',
		),
		'register' => array(
			'title'     => __( 'Register', 'bigtallplus' ),
			'option'    => 'btplus_um_register_page_id',
		),
	);

	foreach ( $definitions as $mode => $def ) {
		$form_id    = btplus_get_um_form_id( $mode );
		$shortcode  = sprintf( '[ultimatemember form_id="%s"]', esc_attr( $form_id ) );
		$option_key = $def['option'];
		$page_id    = (int) get_option( $option_key );

		$needs_content = false;
		if ( $page_id > 0 ) {
			$page = get_post( $page_id );
			if ( ! $page || 'trash' === $page->post_status ) {
				$page_id = 0;
			} elseif ( strpos( $page->post_content, '[ultimatemember' ) === false ) {
				$needs_content = true;
			}
		}

		if ( $page_id === 0 ) {
			$page_id = wp_insert_post(
				array(
					'post_title'   => $def['title'],
					'post_status'  => 'publish',
					'post_type'    => 'page',
					'post_content' => $shortcode,
				)
			);
			if ( $page_id && ! is_wp_error( $page_id ) ) {
				update_option( $option_key, $page_id );
			}
		} elseif ( $needs_content ) {
			wp_update_post(
				array(
					'ID'           => $page_id,
					'post_content' => $shortcode,
				)
			);
		}
	}
}
add_action( 'init', 'btplus_ensure_um_auth_pages', 12 );

/**
 * Enqueue custom auth assets.
 */
function btplus_enqueue_auth_assets() {
	$theme_uri  = get_stylesheet_directory_uri();
	$theme_path = get_stylesheet_directory();

	$js_path = $theme_path . '/custom-auth.js';
	$css_path = $theme_path . '/custom-auth.css';

	wp_enqueue_script(
		'btplus-custom-auth',
		$theme_uri . '/custom-auth.js',
		array( 'jquery' ),
		file_exists( $js_path ) ? filemtime( $js_path ) : null,
		true
	);

	wp_enqueue_style(
		'btplus-custom-auth',
		$theme_uri . '/custom-auth.css',
		array(),
		file_exists( $css_path ) ? filemtime( $css_path ) : null
	);
}
add_action( 'wp_enqueue_scripts', 'btplus_enqueue_auth_assets' );

/**
 * Force UM login redirect to current page or /dashboard, never wp-admin.
 */
function btplus_um_login_redirect( $url, $user_id, $args ) {
	if ( ! empty( $_SERVER['HTTP_REFERER'] ) ) {
		return esc_url_raw( $_SERVER['HTTP_REFERER'] );
	}
	return home_url( '/dashboard' );
}
add_filter( 'um_login_redirect_url', 'btplus_um_login_redirect', 10, 3 );

/**
 * Also guard the generic WordPress login redirect.
 */
function btplus_wp_login_redirect( $redirect_to, $request, $user ) {
	$target = ! empty( $_SERVER['HTTP_REFERER'] ) ? $_SERVER['HTTP_REFERER'] : home_url( '/dashboard' );
	return esc_url_raw( $target );
}
add_filter( 'login_redirect', 'btplus_wp_login_redirect', 10, 3 );

/**
 * Enqueue custom auth script and expose login state to JS.
 */
function my_theme_enqueue_custom_auth_scripts() {
	$script_path = get_template_directory() . '/assets/js/custom-auth.js';
	$script_uri  = get_template_directory_uri() . '/assets/js/custom-auth.js';

	wp_enqueue_script(
		'my-theme-custom-auth',
		$script_uri,
		array( 'jquery' ),
		file_exists( $script_path ) ? filemtime( $script_path ) : null,
		true
	);

	wp_localize_script(
		'my-theme-custom-auth',
		'wp_data',
		array(
			'is_logged_in' => is_user_logged_in(),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'my_theme_enqueue_custom_auth_scripts', 20 );

$btplus_smtp_config = get_template_directory() . '/smtp-config.php';
if ( file_exists( $btplus_smtp_config ) ) {
	require_once $btplus_smtp_config;
}
