<?php
/**
 * PHPUnit bootstrap.
 *
 * @package CorrectCookieConsent
 */

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound,WordPress.PHP.DiscouragedPHPFunctions.runtime_configuration_putenv

$ccc_root = dirname( __DIR__, 2 );

require_once $ccc_root . '/vendor/autoload.php';

putenv( 'WP_PHPUNIT__TESTS_CONFIG=' . __DIR__ . '/wp-tests-config.php' );

$ccc_wp_phpunit = $ccc_root . '/vendor/wp-phpunit/wp-phpunit';

require_once $ccc_wp_phpunit . '/includes/functions.php';

tests_add_filter(
	'muplugins_loaded',
	static function () use ( $ccc_root ) {
		// Optional: load Elementor so the integration test can run (CCC_ELEMENTOR_PATH=/path/to/elementor.php).
		$ccc_elementor = getenv( 'CCC_ELEMENTOR_PATH' );
		if ( $ccc_elementor && is_readable( $ccc_elementor ) ) {
			require $ccc_elementor;
		}
		require $ccc_root . '/correct-cookie-consent.php';
	}
);

require $ccc_wp_phpunit . '/includes/bootstrap.php';

// Most tests exercise a live site: mark one finished scan. Tests about the pre-scan state clear it.
\CorrectCookieConsent\Settings::set(
	'last_scan',
	array(
		'time'   => '2026-01-01T00:00:00+00:00',
		'pages'  => 1,
		'failed' => 0,
	)
);
