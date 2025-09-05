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
define('FS_METHOD', 'direct');

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'babber' );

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
define( 'AUTH_KEY',         '&=3LU <t#*_8{?;?nQsW_P:86v~i=;8YkL,>{FC[>C^v?C2Br)s$+GYH&&0pP9<P' );
define( 'SECURE_AUTH_KEY',  '05OFYawz?E]t^L9_ :xvy1zOBH0)`i/5kX4hSpJOCzaSt3b[IP@!~C$AZQn$vrHg' );
define( 'LOGGED_IN_KEY',    '7i%XjbK>!_SMDx!PdJBpgq*cRN<{;j_qY1?hE4/:b]a4;6Xuheq^?4>,dzIAu_HQ' );
define( 'NONCE_KEY',        'Uj%6^(l3H&FIf)ab6$K/!lW&&ZGHMK%=Tp^{)_p2i/jNe%#Fy`#6|I{Ti^s[]6^C' );
define( 'AUTH_SALT',        'ol$kTUCZdk(+w:rYRpPiz ADdYQYz(^n#6F}N5A==SkX$ sdr%.wrTmC.@FpT2>q' );
define( 'SECURE_AUTH_SALT', '+O]Z7REkURe9lW^XBT?{.!~S[68UP963$0bstnKjJ)*!O4zi4?|2h>Q9&OA3GoI0' );
define( 'LOGGED_IN_SALT',   'Gv#-l4;/N;lRxEXCGOXm7^w^Lh..>gl{4|VaMI{/303A`JPb%+<ot((%CLMX6ygS' );
define( 'NONCE_SALT',       'Azu(TA>&qRA;,^BM-{mz?ITEYf61aEhr0$qh)`.McFjIWMNf,tBf86<[PaqLqS3+' );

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
