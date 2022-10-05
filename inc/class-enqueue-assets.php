<?php
namespace DEL\OLD\Posts\Cls\Assets;

/**
 * Enqueue Assets
 */

class Enqueue_Assets {

	/**
	 * Constructor.
	 */
	public function __construct() {

		/**
		 * Actions.
		 */
		add_action( 'admin_enqueue_scripts', [ $this, 'deloldp_EnqueueAssets' ] );
		add_filter( 'style_loader_src', [ $this, 'deloldp_StyleandScriptSrcVerStrip' ], 10, 2 );
		add_filter( 'script_loader_src', [ $this, 'deloldp_StyleandScriptSrcVerStrip' ], 10, 2 );
	}

	/**
	 * Enqueue editor scripts & styles.
	 *
	 */
	public function deloldp_EnqueueAssets() {
		global $wp;

		/**
		 * check the page url
		 */
        $current_url = home_url($_SERVER['REQUEST_URI']);
		
		/**
		 * load assets only if is page of the plugin
		 */
		if( stristr( $current_url, 'page=delete-old-posts' ) !== false ) {
			wp_enqueue_style	( 'tailwind', plugin_dir_url( __FILE__ ) . '../assets/css/tailwind.css', false,'1.2','all');
			wp_enqueue_script	( 'alpine', plugin_dir_url( __FILE__ ) . '../assets/js/alpine.min.js', [], '1.1', true);
			wp_enqueue_script	( 'script', plugin_dir_url( __FILE__ ) . '../assets/js/deloldp_script.js', [], '1.1', true);
		}
	}

	/**
	 * Strip WP Version in Stylesheets/Scripts
	*/
	function deloldp_StyleandScriptSrcVerStrip( $src, $handle ) {
		/**
		 * use it for external css or js
		 */
		if(stristr($src,'alpinejs')) $src = remove_query_arg( 'ver', $src );
		return $src;
	}
}

// new Enqueue_Assets();
