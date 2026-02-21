<?php
//Begin Really Simple Security Server variable fix
   $_SERVER["HTTPS"] = "on";
//END Really Simple Security
//Begin Really Simple Security session cookie settings
@ini_set('session.cookie_httponly', true);
@ini_set('session.cookie_secure', true);
@ini_set('session.use_only_cookies', true);
//END Really Simple Security cookie settings
//Begin Really Simple Security key
define('RSSSL_KEY', 'Ztn3H8JcqrMbaiatlytxKHDC7hzd5C7lr8Pn3YKBt0YgFNYyLvh654wEMO85AQZu');
//END Really Simple Security key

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
define( 'DB_NAME', 'nithyashreelovepanipoori' );

/** Database username */
define( 'DB_USER', 'admin' );

/** Database password */
define( 'DB_PASSWORD', 'Nithya1234' );

/** Database hostname */
define( 'DB_HOST', 'read-old-rep.ct04mamum7qy.ap-south-1.rds.amazonaws.com' );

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
define( 'AUTH_KEY',         ']zn0>YDJK|g=!Ya@<1<##1gtE#FY;.>b6u~ XJ*ibK|rAQ(SGLyfI[|~+nNgJ,Nx' );
define( 'SECURE_AUTH_KEY',  'w~bwW5f~w0f|VFQ$Av@/t&+,w$Pgxy p#RDq5P0~a@l;i+h!6&+=9_(k-/xNwkZ ' );
define( 'LOGGED_IN_KEY',    'z0}SFv{_I1<F8^z4P/M.8_l)!+wW?|,i@S(}ct<+g*IyjA?oubh,#CKNZkG Jyu_' );
define( 'NONCE_KEY',        '5`CiECfcrGASA[PIvs-4)?fE;ds[B~c{w YTIl^tXM8t@ae3ekH;Q7)AAi//YRF)' );
define( 'AUTH_SALT',        'k!<WE}L)AAa=F:9+=R+x%|ht}n[5B;j{latNXX5,n;eZl4=WrLbaWW-Q*S1`[oI2' );
define( 'SECURE_AUTH_SALT', 'nQ@{ZCo(%oad@!?BYQM|^vq,D7msP;cy]6`P[|>8;e(Cd}k^QQp2hnq Dwc87mj9' );
define( 'LOGGED_IN_SALT',   'bPTYXCiJXddSBc(*C%3{B WkuEU.~ 5jR7XGXi:eb2kAMIspE^]$$ |v,Nzi>e|D' );
define( 'NONCE_SALT',       'K!cp^sHs%.w>vj`wSOZ3R0v}plEf2=CPi.F,D;Z) 9{iC/U{X7%P$yfx/[ZE_}Wa' );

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
define('WP_HOME', 'https://merog.org');
define('WP_SITEURL', 'https://merog.org');
