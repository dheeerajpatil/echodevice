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
define( 'DB_NAME', 'echopcmz_db_echo' );

/** Database username */
define( 'DB_USER', 'echopcmz_ux_echo' );

/** Database password */
define( 'DB_PASSWORD', '0{2X0&1y2^kB' );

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
define( 'AUTH_KEY',         'DVC-#>|wjzlxLE^{.` `.^=G`CEK7oa]HEw{{8#T`?w^V1PZdh/WgEcCIqayyF@p' );
define( 'SECURE_AUTH_KEY',  'L-Zc=tu)X5NI?~fF:aNA-IInY>R`s[ztt<9r_PTEJ_vT.n(/ej]ZKME)EOhvW4I^' );
define( 'LOGGED_IN_KEY',    '5W]2FuC`D|,b.9au+3zJe6(-)Z,!B8</#:68J5q?3BXWuth:)8kaFV$RBIJ86[=|' );
define( 'NONCE_KEY',        'LG1g6|+)`/)U3sBj0[]rA|[B69^$&pQ`e@mTq/ad T~J<qb$~>YnXo@yA.?`?cVG' );
define( 'AUTH_SALT',        'x+s =SJK?5;Z;]#zB.4u]MU]Y1uGSZ3yT`0CN4wk?kuDq2w+<IJyiKacc(.,*>^K' );
define( 'SECURE_AUTH_SALT', '9O9_O$~[C;# Ef<~)qd@_)K -Te8{bw[6,, 7QF*UP_{QzeUkpu88ZKI k<XPE0J' );
define( 'LOGGED_IN_SALT',   'qgCUvrhTwI[dlR:`bB[Ji6f~dCnM}@W/D*els1MHSe./n0YY(NN}|q|ew.=/^CO%' );
define( 'NONCE_SALT',       'gw<,`]C#K 0(s,{gBUkKV%q$LTbs+]VDTB`jyV=sQc_LG)4iKA59;w7WPR0aLj$v' );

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
// define('DISABLE_WP_CRON', true);
// define('DISALLOW_FILE_MODS', true);

set_time_limit(300);


