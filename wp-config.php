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
define( 'DB_NAME', 'tanvir' );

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
define( 'AUTH_KEY',         'v/V`MyTp8+ <|>8vKFb]9oxohW0Nt1@W0=^9FDD_a=_osJhZxBpB4,}Le*8Sfl2-' );
define( 'SECURE_AUTH_KEY',  '^9,tr+1Zin-i@ S}0q-NE[I/u9g?N3I%J+|z5l)%QpYvQ|,]L!8`qbO.u*XrQP[6' );
define( 'LOGGED_IN_KEY',    'Ih?O29SA#mzXor][Zxb*XPpw;ku}Tt-H178I8B@|)n0FD(5oC7;h#,;Quzj<Wpi3' );
define( 'NONCE_KEY',        '_%#`6S+BL&(exPx[9F>%NA8&)9_5F+zn7jjBlMA4J xqW|T.s71:d!e}S7mL0TC.' );
define( 'AUTH_SALT',        ':$xeNOBLFJXrYw6uJ!3ZFCkGf<w xSK;Ld<7}[x]iBh{Bk$kZ|_%&ZceuQG~Ute5' );
define( 'SECURE_AUTH_SALT', ' sR+QjkqbmTZkQG}Buy<4L%#{S6{+7OCcYQj/?T{?-F&o*c]iN/u2AO)mez:j8::' );
define( 'LOGGED_IN_SALT',   'OWyIXJU i?jY=_ a<Grk2ru@f}Z.^~w~WGMj-n7M1z!(Vj[{T5>{P)S56)7R?E:c' );
define( 'NONCE_SALT',       'c~J0Oa+kctPop[6$TT%naIz5RIDu~8PFjRYfkP8WKx7?hZ]`4&l=jNaUMY<&DQGk' );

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
define( 'WP_DEBUG', true );
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', false);

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
