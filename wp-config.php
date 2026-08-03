<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the web site, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * Localized language
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'local' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );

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
define( 'AUTH_KEY',          '?Y[$.$EjIl=:DQd?d5_9.$N<un3%c?AGXW7MKG^)aZL4} 0.N8W_V~MXJh52mGJ(' );
define( 'SECURE_AUTH_KEY',   '(s}J~^4,3^Q@J=@%3Ilhf3`Rumozl!em^&*=etL2UEg#$Lm2UMge..O&/BahoHH@' );
define( 'LOGGED_IN_KEY',     'V24^upmXjHaOQ|TTbe,NVxBJtEmt$R1YtXN5Gu69Qb8AZNhkk{3Bo`ls+G{S3=6G' );
define( 'NONCE_KEY',         'FK28xc`sH7?)[z0TFd{]d4g:`Z*eowi0p?S(Q$W.&GvOFX7Dt&!SN@EKhn=x_Q_M' );
define( 'AUTH_SALT',         'kX8@42hB>d}~UH3U8}>NRa8_saE/m5Pq}c+Nan.6%,J><U)j3+!x`.vOz0+`}*Nc' );
define( 'SECURE_AUTH_SALT',  'kFLBc1B|X2piU|icgy X_ *sHRGR&64OAbt#pP}+4T@IY(J7ay>a|o(CmrgX1Ct,' );
define( 'LOGGED_IN_SALT',    'OUC&22buHLZ$1u+^ a/^iE) ?gT`-lyS;Y%!,miv6&>:!EN#Fj!23c?QfN5{=tl9' );
define( 'NONCE_SALT',        'wJ;&^I|K ci&S<Ck=lA[1(xyQxiBfl=P(HJ`Eh^xw+RU5,S~i^35fD5Fb3n7Hq}j' );
define( 'WP_CACHE_KEY_SALT', 'V7u><+@q]Wi(M>,kFj@0C7E&@g1cj2K+:_[^<CjliBd@1!PS@2eMeWaanzuO@TZ1' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';


/* Add any custom values between this line and the "stop editing" line. */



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
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
 */
if ( ! defined( 'WP_DEBUG' ) ) {
	define( 'WP_DEBUG', false );
}

define( 'WP_ENVIRONMENT_TYPE', 'local' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
