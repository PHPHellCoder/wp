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
define( 'DB_NAME', 'wordpress' );

/** Database username */
define( 'DB_USER', 'wordpress' );

/** Database password */
define( 'DB_PASSWORD', '02022001' );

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
define( 'AUTH_KEY',         'QGGpqxzmlZ4UBGiU&1W.dK*/8?@y9kWnr4{TR(T(9ZH~VjA1`g/x@Y|;#EgfVJRD' );
define( 'SECURE_AUTH_KEY',  ')~8yfM:Wvl.~2g7*L.p54[9/U7pz8%!+.s!V)F&PmV g5IS/YN2v/&YI,N`daKZa' );
define( 'LOGGED_IN_KEY',    'T@^/yd=Hxd^i[75r-.YT_ypWmknr~^6o4XJL+:R04Omid>(P`m}S7+ %o%IVy;3L' );
define( 'NONCE_KEY',        'f8n`Wy(.W&A&&5+m<`k3J]byMW1p[@;]NfyXgJ,IcAR@LwCB;m.YH5;6cZ]yhF@Z' );
define( 'AUTH_SALT',        '6fMqd|#-gI#xbV}T?O+gHCZ~*]_ZZB+_B3,Jwi&h:df)*oV|zdUy(_Klbk?TDv`L' );
define( 'SECURE_AUTH_SALT', '&rGM7~[9X@RHQ[H.i$k&otRLcv;=z(^AB?4*uJ3Ly_}bhPvD8yAqPPW>x9{UH6<<' );
define( 'LOGGED_IN_SALT',   '-9vTRs aHP+)=R2d@s!Gb`XsD,HzwRi<B<)G-)]0k5m/@_66:*wkCZg7G>&jj:Bm' );
define( 'NONCE_SALT',       'C9v:r`jZOU#ER9F?_C,g#p.cO5:V^|u7Xpu#T4rG`5-xxAQ-Ea$sl}*w@XI3<S[D' );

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

define('FS_METHOD', 'direct');

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
