<?php
define( 'WP_CACHE', true );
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
define( 'DB_NAME', 'u222796052_FoZi2' );

/** Database username */
define( 'DB_USER', 'u222796052_UQWmH' );

/** Database password */
define( 'DB_PASSWORD', 'AfZiY1SGqM' );

/** Database hostname */
define( 'DB_HOST', '127.0.0.1' );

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
define( 'AUTH_KEY',          'SB,]+K`DJ8 WV`+oHWtjss[4f|%]s>bm@V}/|(r)d|OqN#c9t3kE*x|^fTb#Z{Mh' );
define( 'SECURE_AUTH_KEY',   '#xtM-Y+MPT}rjXys>ti>so{_%nRMIZcnFFN1Kx/`!IE*Gbkf0{|pk7Mbf-x!tzX2' );
define( 'LOGGED_IN_KEY',     'nZWfgZLzW MYbU?ZUTPk5)QoAUFeR-3~ dhl52VM{E:e|c1v)O28cV/oOe)T+5eC' );
define( 'NONCE_KEY',         '@f+H@[3XVW%Vj],MGmEYP 2EDpD0rB>_CW26tuPo?F~i]Mj[S[y0LL_c9*lA8zk`' );
define( 'AUTH_SALT',         '_^w*V4I[OHz=h3|Bgu.vY:6N)<kC}qJsyJ[a1aq9)[#:@dcf];z^6}qik;/ !GYz' );
define( 'SECURE_AUTH_SALT',  'Y8pK|vbt])]?P,M7`,7kn^<t)}E{_I=>m0_El_;o;{_~7d!recsR^?9l6E^Gy[%W' );
define( 'LOGGED_IN_SALT',    '>QDBm-I;$CF^($$5]ab-CYoj@[+z3{B1MkriUZs(WDj%~Me:vSXIKKqu9D_IZkL`' );
define( 'NONCE_SALT',        'c8PDb:VS*+$*Myn.zgxXhg@hN#KNy=Q$7=X9rz50U~(a9=_RNeh8Y3_+X3];f%)e' );
define( 'WP_CACHE_KEY_SALT', 'OOjS=v~N c/ZFI8,rj/r[V(p&d^c4hi6>V EN94,F #|HG7hTQ:lD#<y)&%GX}.c' );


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

define( 'FS_METHOD', 'direct' );
define( 'WP_AUTO_UPDATE_CORE', 'minor' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
