<?php
define( 'WP_CACHE', true );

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
define( 'DB_NAME', 'sallyzito' );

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
define( 'AUTH_KEY',         'X4W]dW@$p&0RH8}!;]d}S|QRg_`HGf]f,7.T(*bS5f~!=K z,@(Id N%=AKFN9(C' );
define( 'SECURE_AUTH_KEY',  '9yBLzs} TzRSm^]T[S>h9`T-]?~D4#=?__X/?g67K(Q(`/m=C1;K)/>5aH;9J##>' );
define( 'LOGGED_IN_KEY',    '*AjApN{s3>&:A=5B{,yj%/(:w Ves[A5X`1(PDKHWU)k(>gBE^5de6OYd<UzKUPv' );
define( 'NONCE_KEY',        '_D`Kt_j#y[;:k%YXsK0NS)T@>N58Hsy]i46 V,qKZNYq%[sLQ)VuvOA1K_-y=SP;' );
define( 'AUTH_SALT',        '[g$M.koYVDji[O?T3v]2$JU>@U?^chvJ6kq,I%Mj+--qh,1&tzp|Be]NcXN X=.l' );
define( 'SECURE_AUTH_SALT', 'C9}4o`qcS<;ZtEd0l0o{T:5=FouW$)^.y5q$el/vugxI~Q#9bmRLIbeI?Edoj;w^' );
define( 'LOGGED_IN_SALT',   'y#D^Fl|LVm,aj!:=9wy[;OeiK>X9RUl}CihiZe:# 8qRj,~<,GHBvi50Ja1V~O*E' );
define( 'NONCE_SALT',       '1c=~z=R9RYEKH+}P[roh3i0uqXIUl_vxyWj?$9o0ZqKjs?WfhwwDa:J<OI(%8a&v' );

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
