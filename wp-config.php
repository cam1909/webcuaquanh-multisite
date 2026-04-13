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
define( 'AUTH_KEY',         '-+R-Uld^Zt4?rQ$MM1[y8AD)U7Zi^15FL{6,n}ewdZZ6,i|7yT_IaJzl=,4DP?H`' );
define( 'SECURE_AUTH_KEY',  'Int~aV;KL0mYKtgda}qvu&v9)xU1PubO)#^a#A23ekpb`euq*_~ZK_^Md^X6yx<O' );
define( 'LOGGED_IN_KEY',    '9iybr+ueLi,#q|r4z7i9zo=yK_ad!gITlsl`vhfjR5%a)p5E*@q|M>X&G3_LzCm-' );
define( 'NONCE_KEY',        'u6V>L{g4|#65L4W(jEw-,vv6<]|5&~n;D-,NN?Of+$7zfGF$F-H$>32[!U%IM8LJ' );
define( 'AUTH_SALT',        'r=a9zeXbtm~*txTw*Ug`Fv|$Q/Ax0kk:Z.@]&0W)DYs+REwEOOtuWhT?l&|N0+XI' );
define( 'SECURE_AUTH_SALT', 'gVk3(8cNWWN/<ZQrcV,a9KhP{e?Td;Msv>*TLZ#N=(Tf*K0lTv2>-m](_<edbj~+' );
define( 'LOGGED_IN_SALT',   '{0E/LPphYp^o#e6d@>;maQ,1(5afOsV 4IBa>M8/dkyK6PJ^a:R* Y&;0ORw*M&t' );
define( 'NONCE_SALT',       'Z.v{:9Tm#!f|`LW.Wq^074IP< 5@CS[db.H[gzZR@D?6;?_HTN[mmQ?mXxffaI`4' );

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


define( 'WP_ALLOW_MULTISITE', true );
define( 'MULTISITE', true );
define( 'SUBDOMAIN_INSTALL', false );
define( 'DOMAIN_CURRENT_SITE', 'localhost' );
define( 'PATH_CURRENT_SITE', '/webcuaquanh/' );
define( 'SITE_ID_CURRENT_SITE', 1 );
define( 'BLOG_ID_CURRENT_SITE', 1 );

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
