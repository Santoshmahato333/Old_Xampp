<?php
//Begin Really Simple SSL session cookie settings
@ini_set('session.cookie_httponly', true);
@ini_set('session.cookie_secure', true);
@ini_set('session.use_only_cookies', true);
//END Really Simple SSL cookie settings
//Begin Really Simple SSL key
define('RSSSL_KEY', 'vOVYMPBKfAY10cc83w2FQkkHsYM4vOPzrO45S0NBsDAuJ0LXtx7buwbxhW1ttZRQ');
//END Really Simple SSL key

/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the web site, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://wordpress.org/documentation/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'wordpress' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

/**#@+
 * Authentication unique keys and salts.
 *
 * Change these to different unique phrases! You can generate these using
 * the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}.
 *
 * You can change these at any point in time to invalidate all existing cookies.
 * This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',         '?|Rs<mZPi%~SeDhn1jSOzBbuCo=3d$8Ppyz_TPF E^bJ|a|~P0%u7(v;Y!Y%UcNx' );
define( 'SECURE_AUTH_KEY',  '-C^n[[2YxZP$CR87}lSm~*l//l.E./S{8PNW)3InnjbB&Xo6::9-f+IYoy./9}1=' );
define( 'LOGGED_IN_KEY',    'Hrq*PB@<4BZ[O8Q:4Y2DsWQy~T{CL8=,[_W%qxX#)jABsS#]h-S?Jhj7(DU[TW]_' );
define( 'NONCE_KEY',        'w/p$V,vRgW1n|Q,|DBQwF91PQBIctd#]qP~Fwnzl^k;RkjUKDtkGyCTsTUjp|C9g' );
define( 'AUTH_SALT',        'kwbFC(;9`$sz-[pl!=p.D<Ou+0.Us$*%D2fT%Vc<=3:9Oh~sXZwhf]of(c|?zcdI' );
define( 'SECURE_AUTH_SALT', '7~Ht+rU$AY6rGcc900[iQ4xAee2q-qszg<jl7B{;KLX,~iApMryh}3mh6:ZrJ)AV' );
define( 'LOGGED_IN_SALT',   '15XqC8L63/Q^F+l.VE.F`4bC^7ZuG[l:=ZX>E5=)a:o+97k>:9iz(FIH%RRk23mF' );
define( 'NONCE_SALT',       'XDAMn+.sVSPyIdF$D&qLlg%/]18$8g=NWv(c4@vM*5YH,}2;e[D@_92etH@+?^GN' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';

/**
 * For developers: WordPress debugging mode.
 *
 * Change this to true to enable the display of notices during development.
 * It is strongly recommended that plugin and theme developers use WP_DEBUG
 * in their development environments.
 *
 * For information on other constants that can be used for debugging,
 * visit the documentation.
 *
 * @link https://wordpress.org/documentation/article/debugging-in-wordpress/
 */
define( 'WP_DEBUG', false );

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
