<?php
/** Optional, explicitly requested demo content. @package Unapp */
defined( 'ABSPATH' ) || exit;

/** The manifest is bundled. Only the chosen starter's JPEGs need a connection. */
function unapp_sample_rows( $slug ) {
	static $rows;
	if ( null === $rows ) {
		$rows = wp_json_file_decode( get_parent_theme_file_path( 'assets/starter-samples.json' ), array( 'associative' => true ) );
	}
	return $rows[ $slug ] ?? array();
}

/** Require the same privileges as the corresponding native editing screens. */
function unapp_can_add_samples( $slug ) {
	$capabilities = array( 'edit_theme_options', 'upload_files', 'publish_posts', 'manage_categories' );
	if ( 'shop' === $slug ) {
		$capabilities[] = 'publish_products';
		$capabilities[] = 'manage_product_terms';
		if ( ! class_exists( 'WC_Product_Simple' ) ) {
			return false;
		}
	}
	foreach ( $capabilities as $capability ) {
		if ( ! current_user_can( $capability ) ) {
			return false;
		}
	}
	return true;
}

/** This field is only displayed on a nonce-protected final submission. */
function unapp_sample_choice( $slug ) {
	if ( ! unapp_can_add_samples( $slug ) || ! unapp_sample_rows( $slug ) ) {
		return;
	}
	$description_id = wp_unique_id( 'unapp-sample-details-' );
	?>
	<p><label><input type="checkbox" name="include_samples" value="1" aria-describedby="<?php echo esc_attr( $description_id ); ?>">
		<strong><?php esc_html_e( 'Include demo content', 'unapp' ); ?></strong></label><br>
		<span id="<?php echo esc_attr( $description_id ); ?>">
			<?php
			$count = count( wp_list_filter( unapp_sample_rows( $slug ), array( 'type' => 'post' ) ) );
			/* translators: %d: number of sample posts. */
			printf( esc_html__( 'Publish up to %d example posts and download photos from colorlibhub.com.', 'unapp' ), $count );
			?>
			<?php if ( 'shop' === $slug ) : ?>
				<?php esc_html_e( 'Also publish six out-of-stock example products. Prices use your store currency. Stores that hide out-of-stock items will hide these examples.', 'unapp' ); ?>
			<?php endif; ?>
			<?php esc_html_e( 'For test sites. Existing items are skipped. Undo keeps the photos and categories.', 'unapp' ); ?>
		</span>
	</p>
	<?php
}

/** Reuse media imported by an earlier setup, including after Undo. */
function unapp_sample_photo( $row ) {
	$path = $row['image'];
	if ( ! preg_match( '~^unapp[-a-z]*/wp-content/uploads/sites/[0-9]+/[0-9]{4}/[0-9]{2}/[a-zA-Z0-9_-]+\.jpg$~D', $path ) ) {
		return new WP_Error( 'unapp_sample_image' );
	}
	$url = 'https://colorlibhub.com/' . $path;
	$ids = get_posts( array(
		'post_type' => 'attachment', 'post_status' => 'inherit', 'numberposts' => 1,
		'meta_key' => '_source_url', 'meta_value' => $url, 'fields' => 'ids',
	) );
	if ( $ids && wp_attachment_is_image( $ids[0] ) && current_user_can( 'read_post', $ids[0] ) ) {
		return $ids[0];
	}

	// Stream to WordPress's temporary directory and never follow a redirect.
	$tmp = wp_tempnam( $path );
	if ( ! $tmp ) {
		return new WP_Error( 'unapp_sample_image' );
	}
	try {
		$response = wp_safe_remote_get( $url, array(
			'stream' => true, 'filename' => $tmp, 'timeout' => 6,
			'redirection' => 0, 'limit_response_size' => MB_IN_BYTES,
		) );
		if ( 200 !== wp_remote_retrieve_response_code( $response ) || ! is_file( $tmp )
			|| filesize( $tmp ) >= MB_IN_BYTES || 'image/jpeg' !== wp_get_image_mime( $tmp ) ) {
			return new WP_Error( 'unapp_sample_image' );
		}
		$id = media_handle_sideload( array( 'name' => wp_basename( $path ), 'tmp_name' => $tmp ), 0 );
		if ( ! is_wp_error( $id ) ) {
			update_post_meta( $id, '_source_url', $url );
			update_post_meta( $id, '_wp_attachment_image_alt', sanitize_text_field( $row['alt'] ) );
		}
		return $id;
	} finally {
		if ( file_exists( $tmp ) ) {
			wp_delete_file( $tmp );
		}
	}
}

/** Resolve collisions and fetch all media before changing the front page. */
function unapp_prepare_samples( $slug ) {
	if ( ! unapp_can_add_samples( $slug ) || ! unapp_sample_rows( $slug ) ) {
		return new WP_Error( 'unapp_sample_unavailable' );
	}
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';

	$pending = array();
	foreach ( unapp_sample_rows( $slug ) as $row ) {
		$type = $row['type'];
		if ( 'post' !== $type && ( 'product' !== $type || 'shop' !== $slug ) ) {
			return new WP_Error( 'unapp_sample_unavailable' );
		}
		$row['key'] = $slug . '/' . $row['name'];
		if ( get_page_by_path( $row['name'], OBJECT, array( $type ) ) || get_posts( array(
			'post_type' => $type, 'post_status' => 'any', 'numberposts' => 1,
			'meta_key' => '_unapp_sample', 'meta_value' => $row['key'], 'fields' => 'ids',
		) ) ) {
			continue;
		}
		$row['photo'] = unapp_sample_photo( $row );
		if ( is_wp_error( $row['photo'] ) || ! $row['photo'] ) {
			return new WP_Error( 'unapp_sample_image' );
		}
		$pending[] = $row;
	}
	return $pending;
}

/** Only track items this import creates. Plugin side effects never enter Undo. */
function unapp_add_samples( $rows, &$new ) {
	foreach ( $rows as $index => $row ) {
		$product  = 'product' === $row['type'];
		$taxonomy = $product ? 'product_cat' : 'category';
		list( $slug, $name ) = $row['category'];
		$term = get_term_by( 'slug', $slug, $taxonomy );
		if ( ! $term ) {
			$term = wp_insert_term( $name, $taxonomy, array( 'slug' => $slug ) );
			if ( is_wp_error( $term ) ) {
				return $term;
			}
			$term = get_term( $term['term_id'], $taxonomy );
		}
		if ( ! $term instanceof WP_Term ) {
			return new WP_Error( 'unapp_sample_category' );
		}

		// Preserve the demo order without scheduling future posts.
		$date = time() - ( count( $rows ) - 1 - $index );
		if ( $product ) {
			$item = new WC_Product_Simple();
			$item->set_name( $row['title'] );
			$item->set_slug( $row['name'] );
			$item->set_description( $row['content'] );
			$item->set_short_description( $row['excerpt'] );
			$item->set_regular_price( $row['price'] );
			$item->set_stock_status( 'outofstock' );
			$item->set_backorders( 'no' );
			$item->set_image_id( $row['photo'] );
			$item->set_category_ids( array( $term->term_id ) );
			$item->set_date_created( $date );
			$item->set_status( 'publish' );
			$item->add_meta_data( '_unapp_sample', $row['key'], true );
			$id = $item->save();
		} else {
			$id = wp_insert_post( wp_slash( array(
				'post_type' => 'post', 'post_status' => 'publish', 'post_name' => $row['name'],
				'post_title' => $row['title'], 'post_excerpt' => $row['excerpt'],
				'post_content' => $row['content'], 'post_date' => wp_date( 'Y-m-d H:i:s', $date ),
				'comment_status' => 'closed', 'ping_status' => 'closed',
				'post_category' => array( $term->term_id ),
				'meta_input' => array( '_unapp_sample' => $row['key'], '_thumbnail_id' => $row['photo'] ),
			) ), true );
		}
		if ( is_wp_error( $id ) || ! $id ) {
			return new WP_Error( 'unapp_sample_save' );
		}
		$new[ $id ] = $row['type'];
		if ( 'publish' !== get_post_status( $id ) || (int) $row['photo'] !== get_post_thumbnail_id( $id )
			|| get_post_meta( $id, '_unapp_sample', true ) !== $row['key'] ) {
			return new WP_Error( 'unapp_sample_save' );
		}
	}
	return true;
}

/** Keep the examples easy to find even after a later design change. */
function unapp_sample_review() {
	$types = array( 'post' => __( 'Review demo posts', 'unapp' ), 'product' => __( 'Review demo products', 'unapp' ) );
	foreach ( $types as $type => $label ) {
		if ( ! post_type_exists( $type ) || ! current_user_can( get_post_type_object( $type )->cap->edit_posts ) ) {
			continue;
		}
		$posts = get_posts( array(
			'post_type' => $type, 'post_status' => 'publish', 'numberposts' => 1,
			'meta_key' => '_unapp_sample', 'fields' => 'ids',
		) );
		if ( $posts ) {
			$url = add_query_arg( array( 'post_type' => $type, 'unapp_samples' => '1' ), admin_url( 'edit.php' ) );
			echo '<p><a class="button" href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a> ' . esc_html__( 'Replace or trash the examples before launch.', 'unapp' ) . '</p>';
		}
	}
}

/** Limit the native list screen to sample content on explicit request. */
function unapp_sample_list( $query ) {
	global $pagenow;
	if ( ! is_admin() || 'edit.php' !== $pagenow || ! $query->is_main_query() || ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only list filter.
	if ( '1' === ( $_GET['unapp_samples'] ?? '' ) && in_array( $query->get( 'post_type' ) ?: 'post', array( 'post', 'product' ), true ) ) {
		$conditions = array( array( 'key' => '_unapp_sample', 'compare' => 'EXISTS' ) );
		if ( $query->get( 'meta_query' ) ) {
			$conditions[] = $query->get( 'meta_query' );
		}
		$query->set( 'meta_query', $conditions );
	}
}
add_action( 'pre_get_posts', 'unapp_sample_list' );
