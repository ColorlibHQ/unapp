<?php
/** Runs inside import.php's rollback-only transaction. */
$designs = array();
$footers = array();
foreach ( unapp_get_starter_sites() as $key => $definition ) {
	$labels = array_column( unapp_section_choices( $definition ), 'title' );
	$expect( count( $labels ) === count( array_unique( $labels ) ), "design: distinct $key setup labels" );
	$variation = unapp_starter_variation( $definition );
	$designs[] = wp_json_encode( $variation['styles'] );
	$footers[] = $definition['footer'];
	$journal   = unapp_starter_journal( $key );
	$expect( $journal['title'] && has_block( 'post-template', unapp_get_pattern_markup( $journal['pattern'] ) ), "journal: $key has a native post loop" );
	$expect( ( 'shop' === $key ? 12 : ( in_array( $key, array( 'coach', 'photographer', 'nonprofit', 'cleaning', 'salon', 'home-services' ), true ) ? 2 : 6 ) ) === count( unapp_sample_rows( $key ) ), "samples: $key matches demo inventory" );
	foreach ( $definition['pages'] as $page_key => $page ) {
		$markup = unapp_get_starter_page_markup( $page );
		$expect( 1 === substr_count( $markup, '<h1 ' ) && false !== strpos( $markup, 'unapp-page-' . $key ), "design: $key/$page_key has its own opening" );
	}
	if ( 'shop' !== $key ) {
		$preview = unapp_starter_preview_data( $key );
		$expect( $variation['styles'] === $preview['variation']['styles'], "design: $key preview shares the importer styles" );
	}
}
$expect( 19 === count( array_unique( $designs ) ) && 19 === count( array_unique( $footers ) ), 'design: each starter has its own site styles and footer' );
$expect( ! unapp_wizard_brand_from( array() )['include_samples'] && ! unapp_wizard_brand_from( array( 'include_samples' => array( '1' ) ) )['include_samples'], 'samples: require explicit opt-in' );
$expect( unapp_wizard_brand_from( array( 'include_samples' => '1' ) )['include_samples'], 'samples: final setup choice accepted' );
$sample_request = 0;
$offline = static function ( $response, $args, $url ) use ( &$sample_request ) {
	if ( 0 === strpos( $url, 'https://colorlibhub.com/' ) ) {
		++$sample_request;
		return new WP_Error( 'offline' );
	}
	return $response;
};
add_filter( 'pre_http_request', $offline, 10, 3 );
$original_home = get_option( 'page_on_front' );
$previous = get_option( UNAPP_STARTER_UNDO_OPTION );
$expect( is_wp_error( unapp_sample_photo( array( 'image' => 'https://elsewhere.test/photo.jpg' ) ) ) && ! $sample_request, 'samples: reject external image sources' );
$sample_failure = unapp_apply_starter_site( 'cleaning', array( 'include_samples' => true ) );
$expect( 1 === $sample_request && is_wp_error( $sample_failure ) && 'unapp_sample_image' === $sample_failure->get_error_code(), 'samples: stop at a failed photo' );
$expect( get_option( 'page_on_front' ) === $original_home && get_option( UNAPP_STARTER_UNDO_OPTION ) === $previous && ! get_option( UNAPP_STARTER_LOCK ), 'samples: failed media preserves setup and releases lock' );
$owner = get_current_user_id();
wp_set_current_user( 0 );
$expect( is_wp_error( unapp_prepare_samples( 'cleaning' ) ) && 1 === $sample_request, 'samples: no fetch without publishing permissions' );
wp_set_current_user( $owner );
$plain = unapp_apply_starter_site( 'cleaning' );
$expect( is_array( $plain ) && 1 === $sample_request, 'samples: default import stays offline' );
remove_filter( 'pre_http_request', $offline, 10 );
$plain_record = get_option( UNAPP_STARTER_UNDO_OPTION );
$expect( true === unapp_undo_starter_site( $plain_record['id'] ), 'samples: default import remains reversible' );

// A library attachment fixture lets the real import, guard and Undo run offline.
$sample_row = unapp_sample_rows( 'cleaning' )[0];
$photo_id = wp_insert_attachment( array( 'post_title' => 'Test photo', 'post_status' => 'inherit', 'post_mime_type' => 'image/jpeg' ) );
update_post_meta( $photo_id, '_source_url', 'https://colorlibhub.com/' . $sample_row['image'] );
update_post_meta( $photo_id, '_wp_attached_file', 'unapp-photo-fixture.jpg' );
$existing = wp_insert_post( array( 'post_type' => 'post', 'post_name' => $sample_row['name'], 'post_title' => 'My post', 'post_status' => 'publish' ) );
$request = wp_generate_uuid4();
$with_samples = unapp_apply_starter_site( 'cleaning', array( 'include_samples' => true ), $request );
$record = get_option( UNAPP_STARTER_UNDO_OPTION );
$examples = array_keys( $record['new'], 'post', true );
$expect( is_array( $with_samples ) && 1 === count( $examples ) && 'My post' === get_post( $existing )->post_title, 'samples: skip owner content and import the remaining example' );
$example = $examples[0];
$expect( get_post_thumbnail_id( $example ) === $photo_id && ! unapp_prepare_samples( 'cleaning' ), 'samples: reuse the library photo and skip duplicates' );
$expect( $with_samples === unapp_apply_starter_site( 'cleaning', array( 'include_samples' => true ), $request ), 'samples: browser replay is idempotent' );
update_post_meta( $example, 'review', 'owner edit' );
$expect( is_wp_error( unapp_undo_starter_site( $record['id'] ) ), 'samples: edited example blocks Undo' );
delete_post_meta( $example, 'review' );
$expect( true === unapp_undo_starter_site( $record['id'] ) && in_array( get_post_status( $example ), array( 'draft', 'trash' ), true ), 'samples: unchanged example is recoverable' );
$expect( 'publish' === get_post_status( $existing ) && 'attachment' === get_post_type( $photo_id ), 'samples: Undo retains existing content and media' );
