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
define( 'DB_NAME', 'chvcl_main' );

/** Database username */
// define( 'DB_USER', 'chvcl_core' );
define( 'DB_USER', 'root' );

/** Database password */
// define( 'DB_PASSWORD', 'S*6hE5Q%0B4l7Btp' );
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
define( 'AUTH_KEY',         '*Q6Odb}MC1(vWs$$XGb~fK|5;p;2mon+QR0jp] nq59LcCeixzQLdpV;OIX*KWb|' );
define( 'SECURE_AUTH_KEY',  '!r/Y9u*A*,=443Pkjc9s.] 74<V#Z.(:SJIqe.+tlcdHXR~$@<iTJuf{RfJd9b*7' );
define( 'LOGGED_IN_KEY',    'g.sL1#+[pdOiS<G,1<1r|$V| *%_?fd3pkq`ZW#od*&G#M_G/~!m3E0i4}MH%0;U' );
define( 'NONCE_KEY',        'Fs.i`k8&s7QGc#N0&&YR @i2 Srvbe$eBY+yi+u@}2bS$f5p%|QmdF6TbT,D3uug' );
define( 'AUTH_SALT',        'gmIrA-9/DK&JT~-J9XGg*mgL]ghgw|qZz7`P06Af,(Ua7x>a@OltUOIICHXW]n6H' );
define( 'SECURE_AUTH_SALT', 'NdE]!`R<1X@,c4ZQCh@@J>EvAKP7&SDXMMpPsGV.bX%FMRRpO(oz;`TH5SA:*M1}' );
define( 'LOGGED_IN_SALT',   'B[sk.h(T2F$q3R gF<EmkwEZX(r{gg6*/7pwQ1]Q}0ri1Vrq>T2<%A]5W?@noXEq' );
define( 'NONCE_SALT',       ':=Hn^;xSChyq@v5foT4PIo.~`G`C5/NR38: y/2|d5mm~0Ur~F-b!(,8K&!U*<6M' );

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

$_SERVER['HTTPS'] = 'on';

define('WP_AUTO_UPDATE_CORE', false);

// define('DISALLOW_FILE_EDIT',true);
// define('DISALLOW_FILE_MODS',true);

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
