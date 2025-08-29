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
define( 'AUTH_KEY',         'w7&Im1MQ,}6S>Yxco>I5R8;b!n}QM+O*~JPML2Kz*cu`&i}ST63+0)eM&bEOsQ>i' );
define( 'SECURE_AUTH_KEY',  '^Mg7=5L*l`^0o}d:zW+@:1Pz)*8Qf;,T{xB^9/OIpa| aCl(N0OkXH[KysM]*ROG' );
define( 'LOGGED_IN_KEY',    '^m:J<(GXNNEe2l$_y#SugRloz4giaG6QN]x|>lZtpUrm-pDxx{IF1lw4/XfDKRw,' );
define( 'NONCE_KEY',        'h^1iI1fUjg.I.Aj(xS0!&<5Z&HmP5/4oWtxFXN!+hGy$^cDW3.tN0gz3}h2piv- ' );
define( 'AUTH_SALT',        'NY#U>-z+9K#8G0^;|:;at1C(jH5.h_l8?3~FIC9vUlPBPbwe)%Zlf+*~ON@*GW9M' );
define( 'SECURE_AUTH_SALT', 'p<B2jaLxwYMliZ1hU$l&+62Otho0*n9+J:KKXt#{ha^ig{cnRAZZ+t$)(%,0UqRg' );
define( 'LOGGED_IN_SALT',   'U:i&&>L<6DA)< 6:IVKvY1U;o#0.}Q^BB!cAT.kHm?7Jr`L,rk9x nfnEiw0xvre' );
define( 'NONCE_SALT',       'VQBRR>xp a6-4hugzUT%Om@2%b2Gdg%/y/Xw82B<ZZ(1kLj7cx.lif}YgX|aj]5B' );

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
