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
define( 'DB_NAME', 'sitecim' );

/** Database username */
define( 'DB_USER', 'sitecim' );

/** Database password */
define( 'DB_PASSWORD', 'Selena11.' );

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
define( 'AUTH_KEY',         'Pa]v&8S%&H=jtW#/IpqvexO+y[eS:VKDNKI|c&.N9kL?Vsgt8*PQ!62N55gISo$X' );
define( 'SECURE_AUTH_KEY',  'n9X^~.zub19celB0=oITRVG)X{Xg#gRxb3+$v5kv(+ZcB5d/4q@4?w^33bG=cREX' );
define( 'LOGGED_IN_KEY',    '!s#_y(#C+`z98.6fy46-@&1-gI;fP)|zwSv+OdX48duuJiqs$QgrJO%N,ZSOBw!i' );
define( 'NONCE_KEY',        '}o~_Je:U9tkp/duA t#S_gsVk;p.(I*x+vJUR?{qZ`:Acyq5(r. 2>v<F49+JEFa' );
define( 'AUTH_SALT',        '*iCbBXntdsefBvF=0>~El@z9MNSBT|,lGDZPsX#sWSU,YQ6!).p`evL[fHN6m$~3' );
define( 'SECURE_AUTH_SALT', 'tR[8m@oV>mA9gIR#6#IPAUN?jy4vx^hA.rg1nbmMhF~gO:<2m,ucKX$!Q#NhD$.i' );
define( 'LOGGED_IN_SALT',   'Xc$mR#]I<A$p35twT7iKQuI@!Hcjc]T{K`:j`)K_f)OZ)0Q5i8HggU]k|Bj}9TU/' );
define( 'NONCE_SALT',       ')L2Yv0o7Q{g6:C^.?OcZZDg=2n!Fz]5KZYP1oUa(*tN4Dt).tf(G_sc{hpQUY7<W' );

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
