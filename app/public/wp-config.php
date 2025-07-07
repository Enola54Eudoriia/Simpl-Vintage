<?php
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
 * * Localized language
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'local' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );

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
define( 'AUTH_KEY',          'AHh-SS9H/0>@!:2-B^,, =VE_+&.j{Ztvj0rOkzgl>$D),Cqem3wI*c-Rx7 k&~P' );
define( 'SECURE_AUTH_KEY',   'cq}^y2]D.Y>#wt3oWEM?W{S0Nc?D1A}YZ89Y&HO(^aK!EvP4_  A7i!bfo:EJ$fV' );
define( 'LOGGED_IN_KEY',     'P=![Ev!Il0;bT8t>hf)|~1O^c8uX$H@83$4{.LQp*B.A/B2t]T)Lj{9I*pPi9@$[' );
define( 'NONCE_KEY',         'D!4.iVu48Z4.EwD2axjm..x 5nw}%qeEMEae_kP~&<!4F0O=)_,{$8ZCY-RWA$?V' );
define( 'AUTH_SALT',         '1qA#xdr^6kb{L`wJ][ o/l6L/gwFw;pAY[8W+nDEd^Hb&A+e=pHe !G!3?97D#W|' );
define( 'SECURE_AUTH_SALT',  '?O<OK0Z7-q%9|E&u|]:9u7iz-gnv/{}O]f0R1{Q/;ij&jQzK6tLF_VkXF8pnt)my' );
define( 'LOGGED_IN_SALT',    'a0hw49l2=kXk3Ry7b<[Cy;$(cqk ;_H@tLKx``7jkP}A)7UtO0TY)y Xv![AvN^i' );
define( 'NONCE_SALT',        '+MUy aK}oPuJiT$9>)S$UBxB1<np>b1b,/71glLQPr-T;/3GkZ3-`esq>^pc J3e' );
define( 'WP_CACHE_KEY_SALT', '=jM>^E$w5kt@{<]Xs|~O|LCBi~^%*IQYv~Q-dQ6vCgT^3CWSw$js2V7,vk|nJr:G' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';


/* Add any custom values between this line and the "stop editing" line. */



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
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
 */
if ( ! defined( 'WP_DEBUG' ) ) {
	define( 'WP_DEBUG', false );
}

define( 'WP_ENVIRONMENT_TYPE', 'local' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
