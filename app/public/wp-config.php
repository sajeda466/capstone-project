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
define( 'AUTH_KEY',          '[h1 RL98k_<0Bpg18Yj.{Kl]|$R;!C[oNy %Q{(bc} b>x]PMHC7c`4|^8S_m=IJ' );
define( 'SECURE_AUTH_KEY',   'wfkOSr+-~U?T~h{ liJj>ek/nc=kS{]e[6gGS5vre$2VjKoA&Rw_=z<NT^ ]P~D`' );
define( 'LOGGED_IN_KEY',     'A[*wgB4*0uKy@{XJh-Kl/+CD#.ObwZCDBkR xplV+jzvnk[(6_QX?u^r1Qax3.e5' );
define( 'NONCE_KEY',         '5P eTTpI6:fZPV`6AIKh_ufK0YufXqNmRe@j^y^e9K1GSmA& t6avU740efP4mnc' );
define( 'AUTH_SALT',         'cWUOwI0I5RSqcti1F{_BQl,`q`kf>?h@@M8,>|H_7ov8PW28]qMh-cU!M=hcC3H3' );
define( 'SECURE_AUTH_SALT',  ';/=M74!r~2/fi5FU3hF$,&:oYnv$Bs1L##J-+38M?z21h)050F=bjEpGu}[!5f1+' );
define( 'LOGGED_IN_SALT',    'e+zx#r.0/UZMT5Bz=HbWYvqdGQ0zXg[~V5!A-E^YhR%ut#3MA|0[}u6m%xps/<Nd' );
define( 'NONCE_SALT',        'jSWXl!e_@ipwU5Y#Z?BX_*&N_^m4H%i9?CqUDoh@yMnqv+jAXFc,I%PhX<!HDiV=' );
define( 'WP_CACHE_KEY_SALT', '3@:O< d}(mIY%qI,9<?c9/-HU)cL^f5[#/#tp~@jubeE(Wk0+G1z+ZoRqhPfJ+S3' );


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
