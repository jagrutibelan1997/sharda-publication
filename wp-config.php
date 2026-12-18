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
 * 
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
define( 'AUTH_KEY',          'uMMIn0S_#ek%$jCsS5^d@8jX&-f ) R`Ltn]hc><aRKL{C1N<y82=BiL8$RdbZH^' );
define( 'SECURE_AUTH_KEY',   'vy4h&+Pyz4%Hb[r1G|>}WF=iIDYm,/}*C{LZpbNfJL(E62FMJ^[s`0hqvrX9.&!q' );
define( 'LOGGED_IN_KEY',     'Ri6tJP9{%fZ)NVg|)h!!:;{k@G_CmZ4*y{HM^teZo~%zF7tK!q6q:Y9b!pVVb!P]' );
define( 'NONCE_KEY',         'St*gAyIo~8kC{8o:w#=<8~c%`7O#-i #g}3ihk4&n9~YlE#gO}*Fts)^r:=xqYTR' );
define( 'AUTH_SALT',         'V.-GtA1g[A6kaoyQ|mpx,)J1w*eaTe[Piq6x|lnpemN:MbC$>]~AVgq<,E 9{Ueb' );
define( 'SECURE_AUTH_SALT',  'xDk&zE6R{ep={H/b).nxQ6kfD4q>zt5+%qmx~|)n7!P%,9D#)W7rZU?h8cw0r}OP' );
define( 'LOGGED_IN_SALT',    'F13-s_BA)UXTg[9{)hlIM*dQd7=w`70Z7IRn(>nKNQCVx} Dh1%2:7v=j7@*~Mxs' );
define( 'NONCE_SALT',        '~M:U!7C/nd6Px|Etb7^sw3mJCRjK{)9wUln5[[O{A0fy`iu~pStf{WvN[EjO%)%3' );
define( 'WP_CACHE_KEY_SALT', '!d&5MnI|]-<z=PJ]Lzxbq:BhqW^}:opOrlCm{7F)/JIcX~62$utA,]@@c2@!ik.*' );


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

