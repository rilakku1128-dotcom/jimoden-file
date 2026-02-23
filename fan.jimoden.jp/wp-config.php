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
 * * ABSPATH
 *
 * @link https://wordpress.org/documentation/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'denkikouji_xqwxf' );

/** Database username */
define( 'DB_USER', 'denkikouji_w9t19' );

/** Database password */
define( 'DB_PASSWORD', 'q3ec37fzoz' );

/** Database hostname */
define( 'DB_HOST', 'mysql7069.xserver.jp' );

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
define( 'AUTH_KEY',         '(J~^I_$_h&IX<(Nr/SzQQViCUffo=~YAvN1-MBI-}bQoc]);n7d*oqrJ:D^}<f.9' );
define( 'SECURE_AUTH_KEY',  'R|<8s!FEDH6M1goaNzr?B[z%s]rCh$|8*927M|{h!$OV.Y%Wd%^>!t,I%P#w!+Hm' );
define( 'LOGGED_IN_KEY',    '^DV]g5e]e9,{/SKK|<Fj#k`zsgph4)}:F#F5}(D3Gzd^[jp3FD=2a5<m2>]0~$Er' );
define( 'NONCE_KEY',        'Gg^ $P+l{]Oi:I#7/@TB;$*t{G fN1ju07Q;A/Lv;lZ;HMU%v$tTPH,,.uEE7TyT' );
define( 'AUTH_SALT',        'DRySCS|Ir98zKPixDgr8lAmH8GjaCD{K;JY1V*=Dphi00uN5}^A;7JbdUVwb$3lm' );
define( 'SECURE_AUTH_SALT', '6OUt@cFi3kuf]jR-u%-$4SUB1SX}@^zrs?Ow>qv(1ElIU!e1nR5]X v%JF`0{^6l' );
define( 'LOGGED_IN_SALT',   'OY=`]X`j82;pI>JG!xV>2XSZWB!)/t:AEUH|>H@|#5MX?;0^K|[X!1y@zy$_ID7P' );
define( 'NONCE_SALT',       '.L&g.9k6PqLlx:X2|L/%*-6mC_?Gd:a{mvh*/~!O3*.es%^DfUe$<9Qe w>UyMX>' );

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
