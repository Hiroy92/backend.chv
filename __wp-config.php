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

define('DB_NAME', 'chvcl_main');



/** Database username */

define('DB_USER', 'chvcl_core');



/** Database password */

define('DB_PASSWORD', 'S*6hE5Q%0B4l7Btp');



/** Database hostname */

define('DB_HOST', 'localhost');



/** Database charset to use in creating database tables. */

define('DB_CHARSET', 'utf8mb4');



/** The database collate type. Don't change this if in doubt. */

define('DB_COLLATE', '');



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

define('AUTH_KEY',         'VfWLfm`uU]1!FJDbsk{n+g]Nf.J{N#~KzQNA}wv%}Z:n:,!<Gs~io#/w6]X)T5b~');

define('SECURE_AUTH_KEY',  'b]LFvI2(&=>NOb0,@/x&]/TQd5-Ee!5r68D4,@)Xe/&=$@BJwd9oy`7(^_O8TkG-');

define('LOGGED_IN_KEY',    'eJkUEv1vB?$~R~l=/B/^A5aj8D|]ovw/`K+CFb2wKGKruDy?/Yp0y8kc`sSg8Wx6');

define('NONCE_KEY',        'VvW7B9ui9zPcC+LvO[k*w/;@bG9mv!{@5At^{z3N{Oj~<L$%hBHX=6xXdTe%OmkU');

define('AUTH_SALT',        'NsCgozoyd73vYViJ&sUriNo`Z/GZLC{~8r7i,TC+]&C?VVJ4L+R6B,>oJ7q5]Z}G');

define('SECURE_AUTH_SALT', 'I0L=LVq9`;.vD&;j1 1gmJFi.!{g!DMwl&V@!W@-ks87iP_86l0D[|S-~/3E,Ve0');

define('LOGGED_IN_SALT',   'y2T3T~Ine=O91G{(0G|W2CchX71@$}==$/x?`# y59sc(|#I>&UWAPfWOzc_oM,$');

define('NONCE_SALT',       'FbtzDE7@[1QtKdO}aHn!C}HmpnC0bCvLJK$rjQ/P%!EgT-7xDXa/t|_}bM~ha6sy');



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

define('WP_DEBUG', false);



/* Add any custom values between this line and the "stop editing" line. */



$_SERVER['HTTPS'] = 'on';

define('WP_AUTO_UPDATE_CORE', false);

define('WP_MEMORY_LIMIT', '4096M');
//define( 'WP_DEBUG_LOG', true );
//define( 'WP_DEBUG_DISPLAY', true );
define('DISALLOW_FILE_EDIT',true);
define('DISALLOW_FILE_MODS',true);



/* That's all, stop editing! Happy publishing. */



/** Absolute path to the WordPress directory. */

if (! defined('ABSPATH')) {

	define('ABSPATH', __DIR__ . '/');
}



/** Sets up WordPress vars and included files. */

require_once ABSPATH . 'wp-settings.php';
