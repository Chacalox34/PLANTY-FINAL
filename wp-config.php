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
define( 'DB_NAME', 'dije1344_wp693' );

/** Database username */
define( 'DB_USER', 'dije1344_wp693' );

/** Database password */
define( 'DB_PASSWORD', 'M7r9]p8@S0' );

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
define( 'AUTH_KEY',         'mdtxgyzu3fwssp7n7oelah9xrm9d0t9axyjkd952jnfa3hhpph9flk69phemctx2' );
define( 'SECURE_AUTH_KEY',  'utgqrznsevsztfbjth0wpxlouchndwlrhousab68nrpobo32tycu2wvjyr7kswn4' );
define( 'LOGGED_IN_KEY',    'fdkfygp22nps0ygqbfocx3jskzjuna8vyugrmfpzy8tseiecmfngov9gs3bgbirk' );
define( 'NONCE_KEY',        'qq5ombu8th9c5kyyichfwsrcxdnmens7kjr0hpb6arwgtlrujxkrlibzy8pm8yfb' );
define( 'AUTH_SALT',        'l8swhn7avwxav5rcpbrkftqaosecrkqqhaqb6brvi3nqwwqlcvnnx8cqwol40jis' );
define( 'SECURE_AUTH_SALT', '4lkwfxr03fzyxymcilosmjpavegrvgsirspmgfcrliylq5swgitsbtzeutjqt2n8' );
define( 'LOGGED_IN_SALT',   'lor8wtczfya8jscvwkkpbzucepki4qjyubb7wcratx34zeacn8upde17k9bugixf' );
define( 'NONCE_SALT',       '9w0suon8mtvzswqqt5rx81kwapivdlwcjkmf9ryn318halsaox3bfbmxgidhwjns' );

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
$table_prefix = 'wp8k_';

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
