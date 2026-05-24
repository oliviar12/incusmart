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
define( 'DB_NAME', 'IncuSmart-Tech' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

if ( !defined('WP_CLI') ) {
    define( 'WP_SITEURL', $_SERVER['REQUEST_SCHEME'] . '://' . $_SERVER['HTTP_HOST'] );
    define( 'WP_HOME',    $_SERVER['REQUEST_SCHEME'] . '://' . $_SERVER['HTTP_HOST'] );
}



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
define( 'AUTH_KEY',         'zrsTX6EYqgLh3Ud7xRoZiAZ31dibtjGguDF5yRiK96B3ypuoK7tUzZDwfdg0eqJp' );
define( 'SECURE_AUTH_KEY',  'oPCJMAwP2NbxoR1LjmOAdyzNToOnbR0YEXgoOtnVMg6RLU2zvLz2sSWtNk8ZcMhH' );
define( 'LOGGED_IN_KEY',    'Y29KFdFgu6TWX3st4z7nhzBj778oLiWGjRI5evJhj9KPjNuXKrK8RgIgx0bcIcmR' );
define( 'NONCE_KEY',        'aOtawMFU2ushVBzEOVrzg5oWEx21pN5Tdte5AkW3UaPdcZuKK7SJvUf8bCEeX6bA' );
define( 'AUTH_SALT',        'eEPerVnr9CkTC6qA1iQfh3BRJMXPPehiVOOyyGTEN0YSlfgg5fMMj9uz1gjsDUwA' );
define( 'SECURE_AUTH_SALT', '05Xwd6KFB9vZXHo5x2CMkAMzsJNhpS8ny8xVEaJ4wPHG0vrDEDAv7ITV0vQWDyBR' );
define( 'LOGGED_IN_SALT',   'Ggz0Aw9T679pUsNqEtUlaK9xlhtJBnDf2F98fveLiiklRihh20Ihdbo1XY0rFW16' );
define( 'NONCE_SALT',       '7v6OwJZd9807dzYSOIfCffzl6MNYWKw0shDhj6kX984AFfwpBjEOMaRmSXqRCiCw' );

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
