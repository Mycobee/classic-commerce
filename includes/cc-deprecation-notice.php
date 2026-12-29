<?php
/**
 * Shows the deprecation notice on every admin screen.
 *
 * Each user can dismiss the notice. The notice comes back after each update.
 *
 * @package ClassicCommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Returns the deprecation message.
 *
 * @return string
 */
function cc_deprecation_message() {
	return __( 'Classic Commerce is deprecated and no longer maintained. It gets no security fixes. There is no replacement plugin. Move your store to another e-commerce solution.', 'classic-commerce' );
}

/**
 * Returns the installed Classic Commerce version.
 *
 * @return string
 */
function cc_deprecation_plugin_version() {
	$plugin_data = get_file_data( WC_PLUGIN_FILE, array( 'Version' => 'Version' ) );
	return $plugin_data['Version'];
}

/**
 * Shows the notice unless the user dismissed it for this version.
 *
 * @return void
 */
function cc_deprecation_notice() {
	if ( ! current_user_can( 'activate_plugins' ) ) {
		return;
	}

	$dismissed_version = get_user_meta( get_current_user_id(), 'cc_deprecation_notice_dismissed', true );
	if ( cc_deprecation_plugin_version() === $dismissed_version ) {
		return;
	}

	$dismiss_url = wp_nonce_url( add_query_arg( 'cc-dismiss-deprecation-notice', '1' ), 'cc_dismiss_deprecation_notice' );

	echo '<div class="notice notice-error">';
	echo '<p><strong>' . esc_html( cc_deprecation_message() ) . '</strong></p>';
	echo '<p><a href="' . esc_url( $dismiss_url ) . '">' . esc_html__( 'Dismiss', 'classic-commerce' ) . '</a></p>';
	echo '</div>';
}
add_action( 'admin_notices', 'cc_deprecation_notice' );

/**
 * Saves the dismissal for the current user and the installed version.
 *
 * @return void
 */
function cc_dismiss_deprecation_notice() {
	if ( ! isset( $_GET['cc-dismiss-deprecation-notice'] ) ) {
		return;
	}

	check_admin_referer( 'cc_dismiss_deprecation_notice' );

	update_user_meta( get_current_user_id(), 'cc_deprecation_notice_dismissed', cc_deprecation_plugin_version() );

	wp_safe_redirect( remove_query_arg( array( 'cc-dismiss-deprecation-notice', '_wpnonce' ) ) );
	exit;
}
add_action( 'admin_init', 'cc_dismiss_deprecation_notice' );
