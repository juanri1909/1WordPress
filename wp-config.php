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
define( 'AUTH_KEY',          'Bg_yU_&x0*G9vS(:YqCe{MA@bfmEm.oHc{[>kPo~%57a`~-%FA[ ]G|a$UVY[r4o' );
define( 'SECURE_AUTH_KEY',   'si.ZjRHZjECW8sa90~9F$e`(ss~191Lek5@?LpAVm#31rTy2j{/HjIru@=7jk2n[' );
define( 'LOGGED_IN_KEY',     '7fhT]v%Cq_$H5Ci[OwgHGh+xGtau!Zr}aa7f)` 8u$u7s=|JC)|iP5tq2:&6$Z<Q' );
define( 'NONCE_KEY',         'F5]MthD#bS/-NP@Xgx^-k#|sv,!2k?zxX=!a@LJxzZ{aHL_9b}*MQwVTSN=SqZmw' );
define( 'AUTH_SALT',         'v5J-RO-7]r$f{+lC}JbR(WlmI=%fCJylE/-yZfm,s9<_ck&a&_ok2PR SRS,vV!C' );
define( 'SECURE_AUTH_SALT',  '{?]2;/]ax-@m.`*)CXj[A ru|/%&MAST1D|z@EUiTY:/;Yd?/0)<_Zrf{@Cl(F>s' );
define( 'LOGGED_IN_SALT',    'Hf5!+Nq1}oV~CTf@V>@.RC~=p_b6*Yty]=1reJ#nv[f}=NIpGnXXV=-k=$QWNH3`' );
define( 'NONCE_SALT',        'd=}H=x38` $!Qn`OpJJ=>7.Yg2/^ckYYDHLe1]o}gf*vscA{z^vL#JW~0S~E?Fbr' );
define( 'WP_CACHE_KEY_SALT', ':qyLG=}fBw(&To 8$JT(y~fHt-py 0}z)aM(@=X#S[aVzC_Sdpp5#[JZRf18![>q' );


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
