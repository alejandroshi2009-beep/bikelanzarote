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
define( 'DB_NAME', 'docker' );

/** Database username */
define( 'DB_USER', 'docker' );

/** Database password */
define( 'DB_PASSWORD', 'docker' );

/** Database hostname */
define( 'DB_HOST', 'database' );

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
define( 'AUTH_KEY',         'G+UwQaze/R]F&yRNzb=,,&YbT3KT.M-DuY}m,#RVcEv*U]Q`&?QEFOBck}-g`3cN' );
define( 'SECURE_AUTH_KEY',  ']D!(-!zpY-ng;zo?xq#4P}}@57#~Na|cjDE4F:a.IW<uc*7{R?n4]npT#{t_mk E' );
define( 'LOGGED_IN_KEY',    '}*8#{2P)G,70N,h8kPvNa2RjC&)$oKz=6/$l/W*4`hetHtg:MLKr;`Su8h2EA.RI' );
define( 'NONCE_KEY',        'J )v+W+7XZ0o!X3cue#Ofp!f@=o~yJ[Qy O[#2XH >jpXl,K=.uFM3mo#w5uTPT@' );
define( 'AUTH_SALT',        'Xvz8n]!}>T| E%{q[g{=:V$j;N]frDu[I!#XdmL+:VJrm0}&!B?x(1Ttq?53P5UI' );
define( 'SECURE_AUTH_SALT', '4](Lb3TUbc_CXYZZD>0FX.AiJo4q] d/zB&m7$@M w5<u|[@r]d$B2YHk0x~dz>~' );
define( 'LOGGED_IN_SALT',   'UC>l1LKcdjLaDb.po,i Vua0o@Sxt2IJSj1fJV~a({br^WY`F~M)^G|tEl<(2p}i' );
define( 'NONCE_SALT',       'J6~2wN|{5&a(-yZG~l+#RvZkThRZq<lo@2Uf- Zu3UL.R!V(+!V69$=VDz->:j{K' );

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
