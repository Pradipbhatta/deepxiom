<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the website, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'deepxiom' );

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
define( 'AUTH_KEY',         ',bcn&<Z=_[,eEP~Bt|9i>l7B$,<,ZC#<[j1+A0&_Z wX|dB7mwPq%!{f&$ 2;T{+' );
define( 'SECURE_AUTH_KEY',  ',C~>e)KrIC-/X(-Vk2&t1lXLy)lN/;|jama|GFlXTQ|{Q:HhctW-qGz/OM9BM|MC' );
define( 'LOGGED_IN_KEY',    '-(A(sa/=<:,Kea,:>Plf,^$;/aEe{F?U0l#?0ko! :Y.GFGPj6B6K%t=07(jmSX=' );
define( 'NONCE_KEY',        '@s%PvaS9B[Aq;J32Hz( x[@6vTrl+YR=h02]b.BU8n]7=.AQuj/gEEk3 r4d$K(3' );
define( 'AUTH_SALT',        '=|L6)L]uf >&l[rg{*?{)P(DF!jey+Y%(<g`F|z+eJ|a8~-cpP-b2R=K_Hd{976Y' );
define( 'SECURE_AUTH_SALT', 'f7d?w8c_[B)#2DcuWK[G#M?3^1]Csc+Q_sDq#0_wTKrMr4h(TT(-PIJaoG[4DMn}' );
define( 'LOGGED_IN_SALT',   'cTO8O3|987[TV_&KQCr#z+qM69g34/)KnLZ.|E6(?5?_<~V@/icX}~kZteMU9 v}' );
define( 'NONCE_SALT',       'x!dCm@`c7P[7>})]9bu`5<-D6,7#^c((@Lv#]#;:)nFpYh2g$L]A]YT>ZY5CfRF4' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 *
 * At the installation time, database tables are created with the specified prefix.
 * Changing this value after WordPress is installed will make your site think
 * it has not been installed.
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/#table-prefix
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
 * @link https://developer.wordpress.org/advanced-administration/debug/debug-wordpress/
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
