<?php
/** Native Global Styles and journal templates for new starters. @package Unapp */
defined( 'ABSPATH' ) || exit;

/**
 * Each row sets heading weight and tracking, button corners, navigation case,
 * paragraph spacing, journal layout and title. Keep palette and font choices
 * independent so the wizard can change either without resetting the design.
 */
function unapp_starter_designs() {
	return array(
		'saas'          => array( '600', '-0.035em', '10px',  'none',      '1.4rem', 'grid',    __( 'Product notes', 'unapp' ) ),
		'portfolio'     => array( '700', '-0.05em',  '0',     'none',      '1.8rem', 'gallery', __( 'Studio journal', 'unapp' ) ),
		'church'        => array( '500', '-0.01em',  '999px', 'none',      '1.6rem', 'rows',    __( 'Parish news', 'unapp' ) ),
		'blog'          => array( '600', '-0.025em', '2px',   'uppercase', '1.7rem', 'rows',    __( 'All essays', 'unapp' ) ),
		'fitness'       => array( '700', '-0.035em', '3px',   'uppercase', '1.2rem', 'grid',    __( 'Training log', 'unapp' ) ),
		'restaurant'    => array( '400', '-0.02em',  '0',     'uppercase', '1.8rem', 'gallery', __( 'From the kitchen', 'unapp' ) ),
		'agency'        => array( '600', '-0.045em', '4px',   'none',      '1.5rem', 'rows',    __( 'Studio dispatches', 'unapp' ) ),
		'shop'          => array( '600', '-0.025em', '8px',   'none',      '1.5rem', 'gallery', __( 'Workshop stories', 'unapp' ) ),
		'realestate'    => array( '500', '-0.025em', '2px',   'none',      '1.6rem', 'grid',    __( 'Market notes', 'unapp' ) ),
		'medical'       => array( '600', '-0.02em',  '999px', 'none',      '1.5rem', 'rows',    __( 'Patient guides', 'unapp' ) ),
		'education'     => array( '700', '-0.03em',  '14px',  'none',      '1.6rem', 'grid',    __( 'School notebook', 'unapp' ) ),
		'events'        => array( '700', '-0.04em',  '0',     'uppercase', '1.25rem', 'rows',    __( 'Conference updates', 'unapp' ) ),
		'coach'         => array( '500', '-0.035em', '999px', 'none',      '1.9rem', 'rows',    __( 'Coaching reflections', 'unapp' ) ),
		'photographer'  => array( '400', '-0.035em', '0',     'uppercase', '2rem',   'gallery', __( 'Field notes', 'unapp' ) ),
		'nonprofit'     => array( '700', '-0.015em', '16px',  'none',      '1.5rem', 'gallery', __( 'Community stories', 'unapp' ) ),
		'home-services' => array( '700', '-0.02em',  '4px',   'uppercase', '1.25rem', 'rows',    __( 'Home maintenance tips', 'unapp' ) ),
		'cleaning'      => array( '600', '-0.03em',  '999px', 'none',      '1.6rem', 'gallery', __( 'Cleaning guides', 'unapp' ) ),
		'salon'         => array( '400', '0',        '999px', 'none',      '1.9rem', 'gallery', __( 'Studio notes', 'unapp' ) ),
		'finance'       => array( '600', '-0.01em',  '0',     'none',      '1.5rem', 'rows',    __( 'Planning insights', 'unapp' ) ),
	);
}

/** Shared by imports, public demo provisioning and both private previews. */
function unapp_starter_variation( $site ) {
	$variation = unapp_compose_variation( $site['colors'] ?? '', $site['type'] ?? '' );
	if ( ! $variation ) {
		$file = get_theme_file_path( 'styles/' . ( $site['style'] ?? '' ) . '.json' );
		return is_file( $file ) ? wp_json_file_decode( $file, array( 'associative' => true ) ) : null;
	}
	$slug   = $site['thumb'] ?? '';
	$design = unapp_starter_designs()[ $slug ] ?? null;
	if ( ! $design ) {
		return $variation;
	}

	list( $weight, $tracking, $radius, $case, $gap ) = $design;
	$heading = array(
		'fontWeight'    => $weight,
		'letterSpacing' => $tracking,
		'textTransform' => in_array( $slug, array( 'fitness', 'events' ), true ) ? 'uppercase' : 'none',
	);
	$label = array(
		'textTransform' => $case,
		'letterSpacing' => 'uppercase' === $case ? '0.075em' : '0',
		'fontWeight'    => $weight,
	);
	$styles = array(
		'elements' => array(
			'heading' => array( 'typography' => $heading ),
			'button'  => array(
				'border' => array( 'radius' => $radius ),
				'typography' => array_merge( $label, array( 'fontWeight' => (string) max( 500, (int) $weight ) ) ),
			),
		),
		'blocks' => array(
			'core/site-title'   => array( 'typography' => $heading ),
			'core/navigation'   => array( 'typography' => $label ),
			'core/post-title'   => array( 'typography' => $heading ),
			'core/query-title'  => array( 'typography' => $heading ),
			'core/post-date'    => array( 'typography' => $label ),
			'core/post-content' => array( 'spacing' => array( 'blockGap' => $gap ) ),
			'core/quote'        => array( 'typography' => array( 'fontFamily' => 'var:preset|font-family|heading', 'fontWeight' => $weight ) ),
		),
	);
	return unapp_merge_variation( $variation, array( 'styles' => $styles ) );
}

/** Existing sites keep their original templates until a new setup is applied. */
function unapp_starter_journal( $slug = null ) {
	if ( null === $slug ) {
		$active = get_option( UNAPP_STARTER_OPTION, array() );
		$slug   = ! empty( $active['journal'] ) ? ( $active['slug'] ?? '' ) : '';
	}
	$design = unapp_starter_designs()[ $slug ] ?? null;
	return array(
		'pattern' => 'unapp/hidden-posts-' . ( $design[5] ?? 'grid' ),
		'title'   => $design[6] ?? '',
	);
}

/** Use the same native title block for the public blog and private preview. */
function unapp_journal_heading( $journal ) {
	if ( ! $journal['title'] ) {
		return unapp_get_pattern_markup( 'unapp/hidden-blog-heading' );
	}
	return '<!-- wp:heading {"level":1,"align":"wide","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|50"}}}} -->'
		. '<h1 class="wp-block-heading alignwide" style="margin-bottom:var(--wp--preset--spacing--50)">'
		. esc_html( $journal['title'] ) . '</h1><!-- /wp:heading -->';
}
