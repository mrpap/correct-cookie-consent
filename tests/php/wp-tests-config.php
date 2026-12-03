<?php
/**
 * WordPress test-suite configuration.
 *
 * @package CorrectCookieConsent
 */

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedConstantFound,WordPress.WP.GlobalVariablesOverride.Prohibited

define( 'ABSPATH', dirname( __DIR__ ) . '/.wp-core/' );

define( 'WP_DEBUG', true );

define( 'DB_NAME', getenv( 'CCC_DB_NAME' ) ? getenv( 'CCC_DB_NAME' ) : 'correct_cookie_consent_tests' );
define( 'DB_USER', getenv( 'CCC_DB_USER' ) ? getenv( 'CCC_DB_USER' ) : 'root' );
define( 'DB_PASSWORD', getenv( 'CCC_DB_PASS' ) ? getenv( 'CCC_DB_PASS' ) : '' );
define( 'DB_HOST', getenv( 'CCC_DB_HOST' ) ? getenv( 'CCC_DB_HOST' ) : '127.0.0.1' );
define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );

define( 'AUTH_KEY', 'ccc-tests' );
define( 'SECURE_AUTH_KEY', 'ccc-tests' );
define( 'LOGGED_IN_KEY', 'ccc-tests' );
define( 'NONCE_KEY', 'ccc-tests' );
define( 'AUTH_SALT', 'ccc-tests' );
define( 'SECURE_AUTH_SALT', 'ccc-tests' );
define( 'LOGGED_IN_SALT', 'ccc-tests' );
define( 'NONCE_SALT', 'ccc-tests' );

$table_prefix = 'wptests_'; // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound

define( 'WP_TESTS_DOMAIN', 'example.org' );
define( 'WP_TESTS_EMAIL', 'admin@example.org' );
define( 'WP_TESTS_TITLE', 'Test Blog' );
define( 'WP_PHP_BINARY', 'php' );
define( 'WPLANG', '' );
