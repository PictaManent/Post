<?php
/**
 * Form contatti della home: endpoint REST, archivio delle richieste ed email.
 *
 * Il form (template-parts/home/contatti.php, assets/js/main.js) invia a
 * POST /wp-json/postsrl/v1/contatti. Ogni richiesta valida viene salvata nel tipo di
 * contenuto privato "Richieste contatto" (così nessuna va persa se l'email non arriva)
 * e inviata a postsrl_form_email() con Reply-To dell'utente.
 *
 * @package PostSrl
 */

defined( 'ABSPATH' ) || exit;

/**
 * Destinatario delle richieste. Si cambia con la costante POSTSRL_FORM_EMAIL in wp-config.php.
 *
 * @return string
 */
function postsrl_form_email() {
	return defined( 'POSTSRL_FORM_EMAIL' ) ? POSTSRL_FORM_EMAIL : 'marketing@redabissi.com';
}

/**
 * Servizi selezionabili nel form (valori ammessi).
 *
 * @return string[]
 */
function postsrl_form_services() {
	return array( 'Prodotto digitale', 'Sito web', 'App', 'Experience digitale', 'UX/UI design', 'Strategia e consulenza', 'AI Metrik', 'Altro' );
}

// Archivio delle richieste in bacheca (non pubblico, non creabile a mano).
add_action(
	'init',
	function () {
		register_post_type(
			'postsrl_richiesta',
			array(
				'labels'          => array(
					'name'          => __( 'Richieste contatto', 'postsrl' ),
					'singular_name' => __( 'Richiesta contatto', 'postsrl' ),
					'menu_name'     => __( 'Richieste', 'postsrl' ),
					'edit_item'     => __( 'Richiesta contatto', 'postsrl' ),
					'search_items'  => __( 'Cerca richieste', 'postsrl' ),
					'not_found'     => __( 'Nessuna richiesta', 'postsrl' ),
				),
				'public'          => false,
				'show_ui'         => true,
				'show_in_menu'    => true,
				'menu_position'   => 25,
				'menu_icon'       => 'dashicons-email-alt',
				'supports'        => array( 'title', 'editor' ),
				'capability_type' => 'post',
				'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
				'map_meta_cap'    => true,
			)
		);
	}
);

add_action(
	'rest_api_init',
	function () {
		register_rest_route(
			'postsrl/v1',
			'/contatti',
			array(
				'methods'             => 'POST',
				'callback'            => 'postsrl_form_submit',
				'permission_callback' => '__return_true',
			)
		);
	}
);

/**
 * Riceve una richiesta dal form.
 *
 * @param WP_REST_Request $request Richiesta.
 * @return WP_REST_Response
 */
function postsrl_form_submit( WP_REST_Request $request ) {
	// Campo anti-spam nascosto: se è compilato fingiamo che sia andato tutto bene.
	if ( '' !== trim( (string) $request->get_param( '_honey' ) ) ) {
		return new WP_REST_Response( array( 'success' => true ), 200 );
	}

	// Al massimo 5 invii ogni 10 minuti dallo stesso indirizzo.
	$ip_key = 'postsrl_form_' . md5( isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '' );
	$count  = (int) get_transient( $ip_key );
	if ( $count >= 5 ) {
		return postsrl_form_error( __( 'Hai inviato troppe richieste: riprova tra qualche minuto.', 'postsrl' ), 429 );
	}

	$data     = array(
		'nome'      => sanitize_text_field( (string) $request->get_param( 'nome' ) ),
		'azienda'   => sanitize_text_field( (string) $request->get_param( 'azienda' ) ),
		'email'     => sanitize_email( (string) $request->get_param( 'email' ) ),
		'telefono'  => sanitize_text_field( (string) $request->get_param( 'telefono' ) ),
		'messaggio' => sanitize_textarea_field( (string) $request->get_param( 'messaggio' ) ),
	);
	$services = array_map( 'strval', (array) $request->get_param( 'servizi' ) );
	$services = array_values( array_intersect( postsrl_form_services(), $services ) );

	if ( '' === $data['nome'] || '' === $data['messaggio'] || ! is_email( $data['email'] ) ) {
		return postsrl_form_error( __( 'Compila nome, email valida e messaggio.', 'postsrl' ), 400 );
	}
	if ( ! $request->get_param( 'privacy' ) ) {
		return postsrl_form_error( __( 'Per inviare la richiesta devi accettare l’informativa privacy.', 'postsrl' ), 400 );
	}

	set_transient( $ip_key, $count + 1, 10 * MINUTE_IN_SECONDS );

	$rows = array(
		__( 'Nome e cognome', 'postsrl' ) => $data['nome'],
		__( 'Azienda', 'postsrl' )        => $data['azienda'] ? $data['azienda'] : '-',
		__( 'Email', 'postsrl' )          => $data['email'],
		__( 'Telefono', 'postsrl' )       => $data['telefono'] ? $data['telefono'] : '-',
		__( 'Servizi', 'postsrl' )        => $services ? implode( ', ', $services ) : '-',
		__( 'Privacy', 'postsrl' )        => __( 'Accettata', 'postsrl' ),
	);
	$text = '';
	foreach ( $rows as $label => $value ) {
		$text .= $label . ': ' . $value . "\n";
	}
	$text .= "\n" . __( 'Messaggio', 'postsrl' ) . ":\n" . $data['messaggio'] . "\n";

	$post_id = wp_insert_post(
		array(
			'post_type'    => 'postsrl_richiesta',
			'post_status'  => 'private',
			'post_title'   => $data['nome'] . ( $data['azienda'] ? ' — ' . $data['azienda'] : '' ),
			'post_content' => $text,
			'meta_input'   => $data + array( 'servizi' => implode( ', ', $services ) ),
		),
		true
	);

	$sent = wp_mail(
		postsrl_form_email(),
		sprintf( 'Nuova richiesta dal sito POST — %s', $data['nome'] ),
		/* translators: %s: indirizzo del sito. */
		$text . "\n--\n" . sprintf( __( 'Inviata dal form contatti di %s', 'postsrl' ), home_url( '/' ) ),
		array( 'Reply-To: ' . $data['nome'] . ' <' . $data['email'] . '>' )
	);

	if ( ! is_wp_error( $post_id ) ) {
		update_post_meta( $post_id, 'email_inviata', $sent ? 'sì' : 'no' );
	}

	// Va bene se almeno una delle due strade (archivio o email) ha funzionato.
	if ( is_wp_error( $post_id ) && ! $sent ) {
		return postsrl_form_error( __( 'Si è verificato un errore nell’invio.', 'postsrl' ), 500 );
	}
	return new WP_REST_Response( array( 'success' => true ), 200 );
}

/**
 * Risposta di errore del form.
 *
 * @param string $message Messaggio per l'utente.
 * @param int    $status  Codice HTTP.
 * @return WP_REST_Response
 */
function postsrl_form_error( $message, $status ) {
	return new WP_REST_Response(
		array(
			'success' => false,
			'message' => $message,
		),
		$status
	);
}

// Colonne utili nell'elenco delle richieste.
add_filter(
	'manage_postsrl_richiesta_posts_columns',
	function ( $columns ) {
		return array(
			'cb'      => $columns['cb'],
			'title'   => __( 'Nome', 'postsrl' ),
			'email'   => __( 'Email', 'postsrl' ),
			'servizi' => __( 'Servizi', 'postsrl' ),
			'inviata' => __( 'Email inviata', 'postsrl' ),
			'date'    => $columns['date'],
		);
	}
);
add_action(
	'manage_postsrl_richiesta_posts_custom_column',
	function ( $column, $post_id ) {
		$map = array(
			'email'   => 'email',
			'servizi' => 'servizi',
			'inviata' => 'email_inviata',
		);
		if ( isset( $map[ $column ] ) ) {
			echo esc_html( get_post_meta( $post_id, $map[ $column ], true ) );
		}
	},
	10,
	2
);
