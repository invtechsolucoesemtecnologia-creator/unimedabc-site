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
define( 'DB_NAME', 'u222796052_T5AQQ' );

/** Database username */
define( 'DB_USER', 'u222796052_1HLMv' );

/** Database password */
define( 'DB_PASSWORD', '8VLTbvnESk' );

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
define( 'AUTH_KEY',          '&R$6aa>bPDK:Q>@V(t6VQ/eF1/5dXn,ta!Zui!m^/ObRfZb~I}08O:r}JU881`r2' );
define( 'SECURE_AUTH_KEY',   'JYl=-6:1Ej|LuCCff#NiyFY^<#)`Rc_VN:r,tBPw?23856Mo%2u|H*}%+*g$z9vX' );
define( 'LOGGED_IN_KEY',     '{s NAsTql#N?kOhJ:~{.HK#QwU ,wpqLSkj?v6,~,-`{^z|7-Q:/Ch8%W!weL6ef' );
define( 'NONCE_KEY',         'OsU.QLap4G-?@&&pov<J6%fz8m8w{%2 @oY$*s @,DDcY#=fOm/h|{g0LxE1jJFn' );
define( 'AUTH_SALT',         'xSLqj^-Gdu{^i[7}c#e8B:0;:0`JyZOwvF|WG.P+YfZ_`phIAr]Qb[J9mXrk5W,S' );
define( 'SECURE_AUTH_SALT',  'xn:=4+Z)`JuHu9Y/WR^WMalpU[eivzH+0H Y c${HC3Na~KU5zv/gopbEQS8 vy}' );
define( 'LOGGED_IN_SALT',    'Sb<mZu:-1m Ns`s>Y2=Esg9B*s-9rpx|!=cYH+#^l?M$:;rjbHymwu@ =9<{gC&q' );
define( 'NONCE_SALT',        'eMs*5u8Irx.td~BUuw*zJtd#@&En1B<tE4k[~Y:9U*&{mfqb|Mv/a:H_E2ZuAlSj' );
define( 'WP_CACHE_KEY_SALT', 's+sjk#EO}$~`*Nh,1w&pkW}zsU- PUIz+ Pm`#%R~}?,rQQzd652/WJ:# ) 8X=H' );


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
