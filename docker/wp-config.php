<?php
/**
 * Configurazione per l'ambiente locale Docker (vedi docker-compose.yml).
 * Sostituisce nel container il wp-config.php di produzione: non va mai caricato sul server.
 */

define( 'DB_NAME', 'wordpress' );
define( 'DB_USER', 'wordpress' );
define( 'DB_PASSWORD', 'wordpress' );
define( 'DB_HOST', 'db' );
define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );

$table_prefix = 'wp_';

// Chiavi valide solo in locale.
define( 'AUTH_KEY',         'local-postsrl-auth-key' );
define( 'SECURE_AUTH_KEY',  'local-postsrl-secure-auth-key' );
define( 'LOGGED_IN_KEY',    'local-postsrl-logged-in-key' );
define( 'NONCE_KEY',        'local-postsrl-nonce-key' );
define( 'AUTH_SALT',        'local-postsrl-auth-salt' );
define( 'SECURE_AUTH_SALT', 'local-postsrl-secure-auth-salt' );
define( 'LOGGED_IN_SALT',   'local-postsrl-logged-in-salt' );
define( 'NONCE_SALT',       'local-postsrl-nonce-salt' );

$local_url = getenv( 'WP_LOCAL_URL' ) ?: 'http://localhost:9040';
define( 'WP_HOME', $local_url );
define( 'WP_SITEURL', $local_url );
define( 'WP_ENVIRONMENT_TYPE', 'local' );

define( 'WP_DEBUG', true );
define( 'WP_DEBUG_LOG', false );
define( 'WP_DEBUG_DISPLAY', true );

define( 'FS_METHOD', 'direct' );

// Niente cron automatico in locale (il container non ha un server di posta: le email non partono).
define( 'DISABLE_WP_CRON', true );

if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

require_once ABSPATH . 'wp-settings.php';
