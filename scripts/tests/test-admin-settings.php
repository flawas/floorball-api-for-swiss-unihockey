<?php
/**
 * Tests of the Partner API secret field: never printed, kept when submitted empty, removed only on request.
 *
 * @package SWFL
 */

// Loaded by run.php after bootstrap.php, which defines ABSPATH on the command line only.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Field definition of the secret as the settings page builds it.
 *
 * @return array Field arguments.
 */
function swfl_test_secret_field() {
	return array(
		'type'         => 'input',
		'subtype'      => 'password',
		'id'           => 'swfl_api_secret',
		'name'         => 'swfl_api_secret',
		'required'     => '',
		'value_type'   => 'normal',
		'wp_data'      => 'option',
		'hide_value'   => true,
		'autocomplete' => 'new-password',
	);
}

/**
 * Render the secret field and return its markup.
 *
 * @return string Markup.
 */
function swfl_test_render_secret_field() {
	ob_start();
	( new SWFL_Admin_Settings() )->settings_page_render_settings_field( swfl_test_secret_field() );

	return (string) ob_get_clean();
}

swfl_test(
	'settings: the stored secret is never printed, the field shows a placeholder and a remove checkbox instead',
	function () {
		$GLOBALS['swfl_t']['options']['swfl_api_secret'] = 'top-"secret"';
		$html = swfl_test_render_secret_field();
		swfl_same( false, strpos( $html, 'top-' ), 'secret not in the markup' );
		swfl_same( true, false !== strpos( $html, 'value=""' ), 'field is empty' );
		swfl_same( true, false !== strpos( $html, 'placeholder="Stored' ), 'placeholder tells that a secret is stored' );
		swfl_same( true, false !== strpos( $html, 'autocomplete="new-password"' ), 'browser does not fill in the login password' );
		swfl_same( true, false !== strpos( $html, 'name="' . SWFL_Admin_Settings::SECRET_REMOVE_FIELD . '"' ), 'remove checkbox' );

		$GLOBALS['swfl_t']['options']['swfl_api_secret'] = '';
		$html = swfl_test_render_secret_field();
		swfl_same( false, strpos( $html, 'placeholder=' ), 'no placeholder without a stored secret' );
		swfl_same( false, strpos( $html, SWFL_Admin_Settings::SECRET_REMOVE_FIELD ), 'no remove checkbox without a stored secret' );
	}
);

swfl_test(
	'settings: an empty secret keeps the stored one, a new one replaces it, the checkbox removes it',
	function () {
		$settings = new SWFL_Admin_Settings();
		$token    = SWFL_Client::TOKEN_TRANSIENT;
		$GLOBALS['swfl_t']['options']['swfl_api_secret'] = 'old';
		$GLOBALS['swfl_t']['transients'][ $token ]       = array( 'token', 0, 1800 );
		unset( $_POST[ SWFL_Admin_Settings::SECRET_REMOVE_FIELD ] );

		swfl_same( 'old', $settings->sanitize_partner_secret( '' ), 'empty keeps' );
		swfl_same( 'old', $settings->sanitize_partner_secret( " \t\n" ), 'whitespace only keeps' );
		swfl_same( 'old', $settings->sanitize_partner_secret( array( 'x' ) ), 'non-scalar keeps' );
		swfl_same( 'old', $settings->sanitize_partner_secret( 'old' ), 'same value' );
		swfl_same( true, isset( $GLOBALS['swfl_t']['transients'][ $token ] ), 'token kept while the secret is unchanged' );

		swfl_same( 'new <secret> %20', $settings->sanitize_partner_secret( " new <secret> %20\r\n" ), 'replaces, keeps printable characters' );
		swfl_same( false, isset( $GLOBALS['swfl_t']['transients'][ $token ] ), 'token dropped for a new secret' );

		$_POST[ SWFL_Admin_Settings::SECRET_REMOVE_FIELD ] = '1';
		swfl_same( '', $settings->sanitize_partner_secret( '' ), 'checkbox removes' );
		swfl_same( 'typed', $settings->sanitize_partner_secret( 'typed' ), 'a typed secret wins over the checkbox' );
		$_POST[ SWFL_Admin_Settings::SECRET_REMOVE_FIELD ] = 'yes';
		swfl_same( 'old', $settings->sanitize_partner_secret( '' ), 'only the value 1 removes' );
		unset( $_POST[ SWFL_Admin_Settings::SECRET_REMOVE_FIELD ] );
	}
);
