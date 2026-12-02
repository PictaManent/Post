<?php
/**
 * Solo in locale (montato da docker-compose.yml): le email di WordPress vanno a Mailpit,
 * visibili su http://localhost:9042. Non va mai caricato sul server.
 */

add_action(
	'phpmailer_init',
	function ( $phpmailer ) {
		$phpmailer->isSMTP();
		$phpmailer->Host     = 'mailpit';
		$phpmailer->Port     = 1025;
		$phpmailer->SMTPAuth = false;
	}
);

// In locale il dominio è "localhost", che PHPMailer non accetta come mittente.
add_filter(
	'wp_mail_from',
	function () {
		return 'wordpress@postsrl.com';
	}
);
