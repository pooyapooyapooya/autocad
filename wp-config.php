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
define( 'DB_NAME', 'auto' );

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
define( 'AUTH_KEY',         'J-+` Tr01N)QDhqDn/StpWG_3h>81(hIvAbH4e~:&z1l@*1n(1{ujuS=[l/$I6E{' );
define( 'SECURE_AUTH_KEY',  '2H_KC437@,fb2RFlt$g~K$UW!ofM)lrZnn?x*CDo;L)D|#KO0@0+6J/o5;=%,>gU' );
define( 'LOGGED_IN_KEY',    '9zvm@ !?AWx+Yl{k:3:iFJNped1EL[:/o)ZUay(Wm BEzf{Gk8$-D+LAk1v78r8;' );
define( 'NONCE_KEY',        'm*^c5E]AOJPY`]jON1Z?4hq+!?jt;7AcHVS^xVUc<3l^l1P;5vS2eXD2C-et=g,*' );
define( 'AUTH_SALT',        'L1v9GCq:*1_S*U_UkROWT$Td4@o^nbTo>_GSs-t&p_o`{8|pv}/rl]Q9pxrsG#%#' );
define( 'SECURE_AUTH_SALT', 'b>eJn<`J,BW0X]C]h: mapD88%&SDf3)S6@q_g~=h]cALQq_!l$WX08!:5QMpx*G' );
define( 'LOGGED_IN_SALT',   'jbFecIE]oD$93$6S<:0nYTo+CyuQlV,D*^TF]F9WuNynqOYLLp(w=o7+1HNs^pmO' );
define( 'NONCE_SALT',       'rqjz!aDJq`mAkSusW2W.F@M-[}hs[R~uY(y2tWz%@tkEc[,^5:dg+GQiQ|t%k%mU' );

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
