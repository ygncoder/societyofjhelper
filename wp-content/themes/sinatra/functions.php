<?php
/**
 * Theme functions and definitions.
 *
 * @package Sinatra
 * @author  Sinatra Team <hello@sinatrawp.com>
 * @since   1.0.0
 */

/**
 * Main Sinatra class.
 *
 * @since 1.0.0
 */
final class Sinatra {

	/**
	 * Singleton instance of the class.
	 *
	 * @since 1.0.0
	 * @var object
	 */
	private static $instance;

	/**
	 * Theme version.
	 *
	 * @since 1.0.0
	 * @var string
	 */
	public $version = '1.3';

	/**
	 * Main Sinatra Instance.
	 *
	 * Insures that only one instance of Sinatra exists in memory at any one
	 * time. Also prevents needing to define globals all over the place.
	 *
	 * @since 1.0.0
	 * @return Sinatra
	 */
	public static function instance() {

		if ( ! isset( self::$instance ) && ! ( self::$instance instanceof Sinatra ) ) {
			self::$instance = new Sinatra();

			self::$instance->constants();
			self::$instance->includes();
			self::$instance->objects();

			// Hook now that all of the Sinatra stuff is loaded.
			do_action( 'sinatra_loaded' );
		}
		return self::$instance;
	}

	/**
	 * Primary class constructor.
	 *
	 * @since 1.0.0
	 * @return void
	 */
	public function __construct() {
	}

	/**
	 * Setup constants.
	 *
	 * @since 1.0.0
	 * @return void
	 */
	private function constants() {

		if ( ! defined( 'SINATRA_THEME_VERSION' ) ) {
			define( 'SINATRA_THEME_VERSION', $this->version );
		}

		if ( ! defined( 'SINATRA_THEME_URI' ) ) {
			define( 'SINATRA_THEME_URI', get_parent_theme_file_uri() );
		}

		if ( ! defined( 'SINATRA_THEME_PATH' ) ) {
			define( 'SINATRA_THEME_PATH', get_parent_theme_file_path() );
		}
	}

	/**
	 * Include files.
	 *
	 * @since  1.0.0
	 * @return void
	 */
	public function includes() {

		require_once SINATRA_THEME_PATH . '/inc/common.php';
		require_once SINATRA_THEME_PATH . '/inc/deprecated.php';
		require_once SINATRA_THEME_PATH . '/inc/helpers.php';
		require_once SINATRA_THEME_PATH . '/inc/widgets.php';
		require_once SINATRA_THEME_PATH . '/inc/template-tags.php';
		require_once SINATRA_THEME_PATH . '/inc/template-parts.php';
		require_once SINATRA_THEME_PATH . '/inc/icon-functions.php';
		require_once SINATRA_THEME_PATH . '/inc/breadcrumbs.php';
		require_once SINATRA_THEME_PATH . '/inc/class-sinatra-dynamic-styles.php';

		// Core.
		require_once SINATRA_THEME_PATH . '/inc/core/class-sinatra-options.php';
		require_once SINATRA_THEME_PATH . '/inc/core/class-sinatra-enqueue-scripts.php';
		require_once SINATRA_THEME_PATH . '/inc/core/class-sinatra-fonts.php';
		require_once SINATRA_THEME_PATH . '/inc/core/class-sinatra-theme-setup.php';
		require_once SINATRA_THEME_PATH . '/inc/core/class-sinatra-db-updater.php';

		// Compatibility.
		require_once SINATRA_THEME_PATH . '/inc/compatibility/woocommerce/class-sinatra-woocommerce.php';
		require_once SINATRA_THEME_PATH . '/inc/compatibility/socialsnap/class-sinatra-socialsnap.php';
		require_once SINATRA_THEME_PATH . '/inc/compatibility/class-sinatra-wpforms.php';
		require_once SINATRA_THEME_PATH . '/inc/compatibility/class-sinatra-jetpack.php';
		require_once SINATRA_THEME_PATH . '/inc/compatibility/class-sinatra-endurance.php';
		require_once SINATRA_THEME_PATH . '/inc/compatibility/class-sinatra-beaver-themer.php';
		require_once SINATRA_THEME_PATH . '/inc/compatibility/class-sinatra-elementor.php';
		require_once SINATRA_THEME_PATH . '/inc/compatibility/class-sinatra-elementor-pro.php';
		require_once SINATRA_THEME_PATH . '/inc/compatibility/class-sinatra-hfe.php';

		if ( is_admin() ) {
			require_once SINATRA_THEME_PATH . '/inc/utilities/class-sinatra-plugin-utilities.php';
			require_once SINATRA_THEME_PATH . '/inc/admin/class-sinatra-admin.php';
		}

		// Customizer.
		require_once SINATRA_THEME_PATH . '/inc/customizer/class-sinatra-customizer.php';
	}

	/**
	 * Setup objects to be used throughout the theme.
	 *
	 * @since  1.0.0
	 * @return void
	 */
	public function objects() {

		sinatra()->options    = new Sinatra_Options();
		sinatra()->fonts      = new Sinatra_Fonts();
		sinatra()->icons      = new Sinatra_Icons();
		sinatra()->customizer = new Sinatra_Customizer();

		if ( is_admin() ) {
			sinatra()->admin = new Sinatra_Admin();
		}
	}
}

/**
 * The function which returns the one Sinatra instance.
 *
 * Use this function like you would a global variable, except without needing
 * to declare the global.
 *
 * Example: <?php $sinatra = sinatra(); ?>
 *
 * @since 1.0.0
 * @return object
 */
function sinatra() {
	return Sinatra::instance();
}

remove_filter('the_content', 'wpautop');
remove_filter('the_excerpt', 'wpautop');

sinatra();

// login start


// Protect specific pages and posts
function protect_specific_pages() {
    // Array of page/post IDs to protect
    $protected_ids = array(286, 2397); // Replace with your page/post IDs

    // Check if the current page/post is in the array
    if (is_page($protected_ids) || is_single($protected_ids)) {
        if (!is_user_logged_in()) {
            // Display the custom login form and prevent access to the content
            add_filter('the_content', 'show_custom_login_form');
        }
    }
}
add_action('template_redirect', 'protect_specific_pages');

// Display custom login form
function show_custom_login_form($content) {
    if (!is_user_logged_in()) {
        $login_form = '
        <div style="display: flex; justify-content: center; align-items: center; min-height: 60vh; padding: 20px;">
            <form name="qsm-login-form" id="qsm-login-form" action="' . esc_url(wp_login_url()) . '" method="post" style="border: 1px solid #ccc; padding: 20px; background-color: #f9f9f9; border-radius: 10px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); max-width: 400px; width: 100%;">
                <p class="login-username" style="margin-bottom: 15px;">
                    <label for="user_login">Username or Email Address</label>
                    <input type="text" name="log" id="user_login" autocomplete="username" class="input" value="" size="20" style="width: 100%; padding: 10px; margin-top: 5px;">
                </p>
                <p class="login-password" style="margin-bottom: 15px;">
                    <label for="user_pass">Password</label>
                    <input type="password" name="pwd" id="user_pass" autocomplete="current-password" spellcheck="false" class="input" value="" size="20" style="width: 100%; padding: 10px; margin-top: 5px;">
                </p>
                <p class="login-remember" style="margin-bottom: 15px;">
                    <label><input name="rememberme" type="checkbox" id="rememberme" value="forever"> Remember Me</label>
                </p>
                <p class="login-submit" style="margin-bottom: 15px;">
                    <input type="submit" name="wp-submit" id="wp-submit" class="button button-primary" value="Log In" style="width: 100%; padding: 10px;">
                    <input type="hidden" name="redirect_to" value="' . esc_url(get_permalink()) . '">
                </p>
            </form>
        </div>';
        return $login_form; // Only return the login form if the user is not logged in
    }
    return $content;
}


// login end


// Redirect subscribers from the WordPress dashboard to the homepage
function redirect_subscribers_from_admin() {
    if (current_user_can('subscriber') && is_admin() && !defined('DOING_AJAX')) {
        wp_redirect(home_url());
        exit;
    }
}
add_action('admin_init', 'redirect_subscribers_from_admin');


//remove qsm plugin's menu start
function custom_remove_qsm_menus() {
    $menu_slug = 'qsm_dashboard';

    // Remove the 'Addons' menu
    remove_submenu_page($menu_slug, 'qmn_addons');
    
    // Remove the 'Get a Free Addon!' menu
    remove_submenu_page($menu_slug, 'qsm-free-addon');
    
    // Remove the 'About' menu
    remove_submenu_page($menu_slug, 'qsm_quiz_about');
	
	// Remove the 'Dashboard' menu
    remove_submenu_page($menu_slug, 'qsm_dashboard');
	
	// Remove the 'Question Categories' menu
    remove_submenu_page($menu_slug, 'qsm_category');
	
	// Remove the 'Answer Labels' menu
    remove_submenu_page($menu_slug, 'qsm-answer-label');
}
add_action('admin_menu', 'custom_remove_qsm_menus', 999);

//remove qsm plugin's menu end




