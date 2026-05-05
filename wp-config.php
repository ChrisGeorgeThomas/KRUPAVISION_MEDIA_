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
define( 'DB_PASSWORD', 'wordpress' );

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
define( 'AUTH_KEY',         'Z!mUM@}0wX^}064K*~QQ^J<Y(q=bNHO%C*=V3he&3KE^7+%D~OnvXDj]U`~s:+(X' );
define( 'SECURE_AUTH_KEY',  'b_a_KHVTOD|An[Y&.RdW}3p;X1H8xmcERwLx8`Q{k46:p,2<hH`.}>d88HAQT&;;' );
define( 'LOGGED_IN_KEY',    'mjwCX}LWf$l}%o(C < @Qytf**cJaU^O]~viO%JnS3o?Rj`BXbbR5.Gk6aXr@#Mb' );
define( 'NONCE_KEY',        'pVa2S4=D;CzP>]zKdx+RQ=!JJE*iT J#!|W= }QU=KP<O/_Mf.+&AJP6Qn7WB^bR' );
define( 'AUTH_SALT',        'orM5zbFgn18N<f&TJGs0LF&!R:Z!F_DZXR,N&_]J~M?iZ9;[rLRe9chfd-}7R!OZ' );
define( 'SECURE_AUTH_SALT', 'DaG$a|D;,cT|P*/7!us(4(C/_tX`nk(qfQn*,n cE4p>zFd[aS4Ou{8_(-0I,+jm' );
define( 'LOGGED_IN_SALT',   'r8pHkg]N6?}4i[HG!@^DRJ;_)e%_UQ4^`Y,F}Q,-OroY3Mk9|-3},y-U:k-+*BOn' );
define( 'NONCE_SALT',       'D)[{I4<1tD=0>y~>58&N/N)s5c{@av8j2 ZNtniJDaijtpvvZ7w,tU?Mz`7)8jUb' );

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
define( 'WP_DEBUG', true );
define( 'WP_DEBUG_LOG', true );
define( 'WP_DEBUG_DISPLAY', false );

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
