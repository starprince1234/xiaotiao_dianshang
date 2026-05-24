<?php
/**
 * Example SMTP override for local development.
 *
 * Copy this file to smtp-config.php only when your local WordPress setup needs
 * to force WP Mail SMTP settings from code. The real smtp-config.php file is
 * intentionally ignored by git because it may contain deployment-specific
 * credentials.
 */

add_filter(
	'wp_mail_smtp_custom_options',
	function ( $phpmailer ) {
		$phpmailer->isSMTP();
		$phpmailer->Host       = getenv( 'SMTP_HOST' ) ?: 'localhost';
		$phpmailer->Port       = (int) ( getenv( 'SMTP_PORT' ) ?: 1025 );
		$phpmailer->SMTPAuth   = filter_var( getenv( 'SMTP_AUTH' ) ?: false, FILTER_VALIDATE_BOOLEAN );
		$phpmailer->Username   = getenv( 'SMTP_USERNAME' ) ?: '';
		$phpmailer->Password   = getenv( 'SMTP_PASSWORD' ) ?: '';
		$phpmailer->SMTPSecure = getenv( 'SMTP_SECURE' ) ?: false;
		$phpmailer->From       = getenv( 'SMTP_FROM_EMAIL' ) ?: get_option( 'admin_email' );
		$phpmailer->FromName   = getenv( 'SMTP_FROM_NAME' ) ?: get_bloginfo( 'name' );

		return $phpmailer;
	}
);
