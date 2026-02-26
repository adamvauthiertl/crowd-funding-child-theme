<?php 	
/**
 * The Header: Logo and main menu
 *
 * @package WordPress
 * @subpackage HAPPY_BABY
 * @since HAPPY_BABY 1.0
 */
if(isset($_GET['edit_project'])){
	global $wpdb;    
	$result = $wpdb->get_results( "SELECT * FROM `launch_shower` WHERE `LaunchTrue` = 1");
	$results = explode(',', $result[0]->LaunchVars);
	new_shower_sb_call( $results[0], $results[1], $results[2] ); 
	$result2 = $wpdb->get_results( "UPDATE `launch_shower` SET `LaunchTrue` = '0' WHERE `launch_shower`.`LaunchTrue` = 1");
}

if(isset($_GET['memberdeck_notify']) && $_GET['memberdeck_notify'] == 'stripe-checkout'){
	$args = array(
	  'post_type' => 'ignition_product',
	  'meta_key' => 'ign_project_id',
	  'meta_value' => $_GET['project_id'],
	  'meta_compare' => '=='
	);
	
	$my_query = new WP_Query( $args );
	if ( $my_query->have_posts() ) :
	  while ( $my_query->have_posts() ) : $my_query->the_post();
		$post_id = get_the_ID(); /* We get ID here */
	  endwhile;
	endif;

	$redirect_link = "Location: ".get_permalink($post_id);
	header($redirect_link);
	die();
}
?><!DOCTYPE html>
<html <?php language_attributes(); ?> class="no-js scheme_<?php
										 // Class scheme_xxx need in the <html> as context for the <body>!
										 echo esc_attr(happy_baby_get_theme_option('color_scheme'));
										 ?>">
<head>
	<?php wp_head(); ?>

</head>

<body <?php	body_class(); ?>>
    <?php wp_body_open(); ?>

	<?php do_action( 'happy_baby_action_before' ); ?>

	<div class="body_wrap">

		<div class="page_wrap">

			<?php
			// Desktop header
			$happy_baby_header_style = happy_baby_get_theme_option("header_style");
			
			if (strpos($happy_baby_header_style, 'header-custom-')===0) $happy_baby_header_style = 'header-custom';

			get_template_part( "templates/{$happy_baby_header_style}");

			// Side menu
			if (in_array(happy_baby_get_theme_option('menu_style'), array('left', 'right'))) {
				get_template_part( 'templates/header-navi-side' );
			}

			// Mobile header
			get_template_part( 'templates/header-mobile');
			?>

			<div class="page_content_wrap scheme_<?php echo esc_attr(happy_baby_get_theme_option('color_scheme')); ?>">

				<?php if (happy_baby_get_theme_option('body_style') != 'fullscreen') { ?>
				<div class="content_wrap">
				<?php } ?>

					<?php
					// Widgets area above page content
					happy_baby_create_widgets_area('widgets_above_page');
					?>				

					<div class="content">
						<?php
						// Widgets area inside page content
						happy_baby_create_widgets_area('widgets_above_content');
						?>				
