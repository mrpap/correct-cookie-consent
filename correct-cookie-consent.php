<?php
/**
 * Plugin Name:       Correct Cookie Consent
 * Description:       Self-contained cookie consent for WordPress: local scan, real cookie declaration, configurable banner and real blocking of scripts and embeds until consent.
 * Version:           1.0.0
 * Requires at least: 6.5
 * Requires PHP:      7.4
 * Author:            Antonios Papadopoulos
 * Author URI:        https://github.com/mrpap
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       correct-cookie-consent
 * Domain Path:       /languages
 * Update URI:        https://github.com/mrpap/correct-cookie-consent
 *
 * @package CorrectCookieConsent
 */

use CorrectCookieConsent\Autoloader;
use CorrectCookieConsent\Installer;
use CorrectCookieConsent\Plugin;

defined( 'ABSPATH' ) || exit;

define( 'CORRECT_COOKIE_CONSENT_VERSION', '1.0.0' );
define( 'CORRECT_COOKIE_CONSENT_FILE', __FILE__ );
define( 'CORRECT_COOKIE_CONSENT_PATH', plugin_dir_path( __FILE__ ) );
define( 'CORRECT_COOKIE_CONSENT_URL', plugin_dir_url( __FILE__ ) );
define( 'CORRECT_COOKIE_CONSENT_UPDATE_REPO', 'https://github.com/mrpap/correct-cookie-consent/' );

if ( file_exists( CORRECT_COOKIE_CONSENT_PATH . 'vendor/autoload.php' ) ) {
	require_once CORRECT_COOKIE_CONSENT_PATH . 'vendor/autoload.php';
}

require_once CORRECT_COOKIE_CONSENT_PATH . 'includes/class-autoloader.php';
Autoloader::register();

register_activation_hook( CORRECT_COOKIE_CONSENT_FILE, array( Installer::class, 'activate' ) );
register_deactivation_hook( CORRECT_COOKIE_CONSENT_FILE, array( Installer::class, 'deactivate' ) );
add_action( 'plugins_loaded', array( Plugin::instance(), 'boot' ) );
