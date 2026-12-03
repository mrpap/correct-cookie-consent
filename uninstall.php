<?php
/**
 * Uninstall: remove tables, options, transients and cron.
 *
 * @package CorrectCookieConsent
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

global $wpdb;

// phpcs:disable WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared

$wpdb->query( $wpdb->prepare( 'DROP TABLE IF EXISTS %i', $wpdb->prefix . 'correct_cookie_consent_items' ) );
$wpdb->query( $wpdb->prepare( 'DROP TABLE IF EXISTS %i', $wpdb->prefix . 'correct_cookie_consent_consent_log' ) );

delete_option( 'correct_cookie_consent_settings' );
delete_option( 'correct_cookie_consent_db_version' );
delete_option( 'correct_cookie_consent_frontend_cache' );
delete_option( 'correct_cookie_consent_frontend_gen' );
delete_option( 'correct_cookie_consent_scan_epoch' );

// Update checker state.
delete_site_option( 'external_updates-correct-cookie-consent' );
delete_option( 'external_updates-correct-cookie-consent' );

$wpdb->query(
	$wpdb->prepare(
		"DELETE FROM {$wpdb->options} WHERE option_name LIKE %s OR option_name LIKE %s",
		$wpdb->esc_like( '_transient_correct_cookie_consent_' ) . '%',
		$wpdb->esc_like( '_transient_timeout_correct_cookie_consent_' ) . '%'
	)
);

wp_clear_scheduled_hook( 'correct_cookie_consent_daily' );
wp_clear_scheduled_hook( 'puc_cron_check_updates-correct-cookie-consent' );
