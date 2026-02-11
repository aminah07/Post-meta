<?php
/*
Plugin Name: Post And Taxonomy Selector
Plugin URI:
Description: Demonstration of creating taxonomy meta field
Version: 1.0
Author: Aminah
License: GPLv2 or later
Text Domain: post-tax-metafield
Domain Path: /languages/
*/

defined( 'ABSPATH' ) || exit;

/**
 * Load plugin textdomain // Step - 1
 */
function ptmf_load_textdomain() {
	load_plugin_textdomain(
		'post-tax-metafield',
		false,
		dirname( plugin_basename( __FILE__ ) ) . '/languages'
	);
}
add_action( 'plugins_loaded', 'ptmf_load_textdomain' );

/**
 * Enqueue admin assets // Step - 4
 */
function ptmf_admin_assets( $hook ) {
	wp_enqueue_style(
		'ptmf-admin-style',
		plugin_dir_url( __FILE__ ) . 'assets/admin/css/style.css',
		array(),
		time()
	);
}
add_action( 'admin_enqueue_scripts', 'ptmf_admin_assets' );

/**
 * Register metabox // Step - 2
 */
function ptmf_add_metabox() {
	add_meta_box(
		'ptmf_select_posts_mb',
		__( 'Select Post', 'post-tax-metafield' ),
		'ptmf_display_metabox',
		'page',
		'side',
		'default'
	);
}
add_action( 'add_meta_boxes', 'ptmf_add_metabox' );

/**
 * Display metabox UI // Step - 3
 */
function ptmf_display_metabox( $post ) {

	$selected_post_id = (int) get_post_meta( $post->ID, 'ptmf_selected_post', true );

	wp_nonce_field( 'ptmf_posts_action', 'ptmf_posts_nonce' );

	$query = new WP_Query(
		array(
			'post_type'      => 'post',
			'posts_per_page' => -1,
			'post_status'    => 'publish',
		)
	);

	?>
	<div class="ptmf-fields">
		<label for="ptmf_posts"><?php esc_html_e( 'Select Post', 'post-tax-metafield' ); ?></label>

		<select name="ptmf_posts" id="ptmf_posts">
			<option value="0"><?php esc_html_e( '— Select —', 'post-tax-metafield' ); ?></option>

			<?php
			if ( $query->have_posts() ) :
				while ( $query->have_posts() ) :
					$query->the_post();
					?>
					<option value="<?php echo esc_attr( get_the_ID() ); ?>"
						<?php selected( get_the_ID(), $selected_post_id ); ?>>
						<?php echo esc_html( get_the_title() ); ?>
					</option>
					<?php
				endwhile;
			endif;
			?>
		</select>
	</div>
	<?php

	wp_reset_postdata();
}

/**
 * Save metabox value // Step - 5
 */
function ptmf_save_metabox( $post_id ) {

	if ( ! ptmf_is_secured( 'ptmf_posts_nonce', 'ptmf_posts_action', $post_id ) ) {
		return;
	}

	if ( ! isset( $_POST['ptmf_posts'] ) ) {
		return;
	}

	$selected_post = absint( $_POST['ptmf_posts'] );

	if ( $selected_post > 0 ) {
		update_post_meta( $post_id, 'ptmf_selected_post', $selected_post );
	} else {
		delete_post_meta( $post_id, 'ptmf_selected_post' );
	}
}
add_action( 'save_post', 'ptmf_save_metabox' );

/**
 * Security helper
 */
function ptmf_is_secured( $nonce_field, $action, $post_id ) {

	if ( ! isset( $_POST[ $nonce_field ] ) ) {
		return false;
	}

	if ( ! wp_verify_nonce( $_POST[ $nonce_field ], $action ) ) {
		return false;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return false;
	}

	if ( wp_is_post_autosave( $post_id ) || wp_is_post_revision( $post_id ) ) {
		return false;
	}

	return true;
}