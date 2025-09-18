<?php
/**
 * Keep Quotes Format on English Plugin
 *
 * @package Quotes_Format_EN
 */

/**
 * Plugin Name: Quotes Format EN
 * Plugin URI:  https://github.com/jimolina/quotes-format-en
 * Description: Automatically Prevents wptexturize from changing straight quotes, but maintains the rest of the typographical improvements. No configuration required.
 * Version:     1.0.0
 * Author:      Jose Molina
 * Author URI:  https://josemolinaresume.com/
 * License:     GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: quotes-format-en
 * Domain Path: /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

// Include the filters file.
require_once plugin_dir_path( __FILE__ ) . 'includes/filters.php';
