<?php
/**
 * Checks the demo importer and the widgets inside WordPress.
 *
 *     wp eval-file tests/regression.php
 *
 * It creates and deletes posts and changes the front page settings, so it only
 * runs where WP_ENVIRONMENT_TYPE is "local". Use a disposable site.
 */

if ( 'local' !== wp_get_environment_type() ) {
	echo "Refusing to run: WP_ENVIRONMENT_TYPE is not \"local\".\n";
	exit( 1 );
}

$shapely_failed = 0;
$shapely_check  = function ( $label, $ok ) use ( &$shapely_failed ) {
	echo ( $ok ? 'PASS ' : 'FAIL ' ) . $label . "\n";
	$shapely_failed += $ok ? 0 : 1;
};

$shapely_user = function ( $role ) {
	$id = wp_insert_user(
		array(
			'user_login' => 'shapely_test_' . $role . '_' . wp_rand(),
			'user_pass'  => wp_generate_password(),
			'role'       => $role,
		)
	);
	return (int) $id;
};

$shapely_render = function ( $class, $instance ) {
	// Not the_widget(): the plugin registers the portfolio and testimonial widgets only next to Jetpack.
	$args = array_fill_keys( array( 'before_widget', 'after_widget', 'before_title', 'after_title' ), '' );
	ob_start();
	( new $class() )->widget( $args, $instance );
	return ob_get_clean();
};

$admin       = $shapely_user( 'administrator' );
$contributor = $shapely_user( 'contributor' );
$image       = wp_insert_attachment(
	array(
		'post_title'     => 'Test image',
		'post_mime_type' => 'image/png',
		'post_status'    => 'inherit',
	),
	'shapely-test.png'
);

// --- Demo import: unpublished posts are left alone.
wp_set_current_user( $admin );

$draft = wp_insert_post(
	array(
		'post_title'  => 'Waiting for review',
		'post_name'   => 'sample-post-1',
		'post_status' => 'draft',
		'post_author' => $contributor,
	)
);
$private = wp_insert_post(
	array(
		'post_type'   => 'page',
		'post_title'  => 'Internal page',
		'post_name'   => 'front-page',
		'post_status' => 'private',
	)
);
// A draft page that shares its slug with a published one, and is older.
$hiding = wp_insert_post(
	array(
		'post_type'   => 'page',
		'post_title'  => 'Blog draft',
		'post_name'   => 'blog',
		'post_status' => 'draft',
	)
);
$blog = wp_insert_post(
	array(
		'post_type'   => 'page',
		'post_title'  => 'Blog',
		'post_name'   => 'blog',
		'post_status' => 'publish',
	)
);
// Core gave the published page "blog-2". Sites end up with the pair when the draft is renamed later.
$GLOBALS['wpdb']->update( $GLOBALS['wpdb']->posts, array( 'post_name' => 'blog' ), array( 'ID' => $blog ) );
clean_post_cache( $blog );

$log = array();
shapely_companion_import_sample_posts( $log );
shapely_companion_import_static_front_page( $log );

$sample = get_posts(
	array(
		'post_type'   => 'post',
		'post_status' => 'any',
		'meta_key'    => '_shapely_companion_demo',
		'meta_value'  => 'sample-post-1',
	)
);

$shapely_check( 'import leaves another user\'s draft unpublished', 'draft' === get_post_status( $draft ) );
$shapely_check( 'import creates its own sample post instead', 1 === count( $sample ) && $draft !== $sample[0]->ID && 'publish' === $sample[0]->post_status );
$shapely_check( 'import leaves a private page private', 'private' === get_post_status( $private ) );
$shapely_check( 'import does not make the private page the front page', (int) get_option( 'page_on_front' ) !== $private );
$shapely_check( 'import still adopts a published page with the slug', (int) get_option( 'page_for_posts' ) === $blog );
$shapely_check( 'import leaves the draft page that shares that slug alone', 'draft' === get_post_status( $hiding ) );

$before = array_sum( (array) wp_count_posts( 'post' ) ) + array_sum( (array) wp_count_posts( 'page' ) );
shapely_companion_import_sample_posts( $log );
shapely_companion_import_static_front_page( $log );
$after = array_sum( (array) wp_count_posts( 'post' ) ) + array_sum( (array) wp_count_posts( 'page' ) );
$shapely_check( 'a second import creates nothing new', $before === $after );

// --- Parallax widget: iframes need unfiltered_html to be saved.
$parallax = new Shapely_Home_Parallax();
$body     = '<p>Map</p><iframe src="https://example.com/map" width="400"></iframe>';

$saved_by_admin = $parallax->update( array( 'body_content' => $body ), array() );
$shapely_check( 'parallax keeps an iframe for a user with unfiltered_html', false !== strpos( $saved_by_admin['body_content'], '<iframe' ) );
$shapely_check( 'parallax still shows a saved iframe', false !== strpos( $shapely_render( 'Shapely_Home_Parallax', $saved_by_admin ), '<iframe' ) );

wp_set_current_user( $contributor );
$saved_by_other = $parallax->update( array( 'body_content' => $body ), array() );
$shapely_check( 'parallax drops an iframe for a user without unfiltered_html', false === strpos( $saved_by_other['body_content'], '<iframe' ) );
$shapely_check( 'parallax keeps the rest of that text', false !== strpos( $saved_by_other['body_content'], '<p>Map</p>' ) );

// --- Portfolio and testimonials: password-protected items are left out.
wp_set_current_user( 0 );
$made = array();
foreach ( array( 'jetpack-portfolio', 'jetpack-testimonial' ) as $type ) {
	if ( ! post_type_exists( $type ) ) {
		register_post_type( $type, array( 'public' => true, 'supports' => array( 'title', 'editor', 'thumbnail' ) ) );
	}
	foreach ( array( 'open' => '', 'locked' => 'secret' ) as $name => $password ) {
		$made[] = $id = wp_insert_post(
			array(
				'post_type'     => $type,
				'post_title'    => "$type $name item",
				'post_content'  => "$name text",
				'post_status'   => 'publish',
				'post_password' => $password,
			)
		);
		set_post_thumbnail( $id, $image );
		update_post_meta( $id, 'shapely_companion_portfolio_link', "https://example.com/$name" );
	}
}

$html = $shapely_render( 'Shapely_Home_Portfolio', array( 'title' => 'Work', 'postsnumber' => 10, 'category' => 0 ) );
$shapely_check( 'portfolio shows an open project', false !== strpos( $html, 'https://example.com/open' ) );
$shapely_check( 'portfolio does not show a protected project\'s link', false === strpos( $html, 'https://example.com/locked' ) );

$html = $shapely_render( 'Shapely_Home_Testimonials', array( 'title' => 'Clients', 'limit' => 10 ) );
$shapely_check( 'testimonials show an open item', false !== strpos( $html, 'jetpack-testimonial open item' ) );
$shapely_check( 'testimonials leave out a protected item', false === strpos( $html, 'locked item' ) && false === strpos( $html, 'post-password-form' ) );

// --- Clean up.
wp_set_current_user( $admin );
$tagged = get_posts(
	array(
		'post_type'      => array( 'post', 'page' ),
		'post_status'    => 'any',
		'meta_key'       => '_shapely_companion_demo',
		'posts_per_page' => -1,
		'fields'         => 'ids',
	)
);
foreach ( array_unique( array_merge( $tagged, $made, array( $draft, $private, $hiding, $blog, $image ) ) ) as $id ) {
	wp_delete_post( $id, true );
}
update_option( 'show_on_front', 'posts' );
delete_option( 'page_on_front' );
delete_option( 'page_for_posts' );
require_once ABSPATH . 'wp-admin/includes/user.php';
wp_delete_user( $contributor );
wp_delete_user( $admin );

echo $shapely_failed ? "\n$shapely_failed failed\n" : "\nall passed\n";
exit( $shapely_failed ? 1 : 0 );
