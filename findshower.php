<?php 

/*
Template Name: Find A Shower
*/

get_header(); ?>

<h3 style="margin-bottom: 10px;">
	Find A Diaper Shower
</h3>
<span style="font-weight: 600;
    display: block;
    margin-bottom: 15px;
    line-height: 18px;
    font-size: 17px;
    color: #00000099;">Find a Shower and chip in on one of the biggest <br> expenses of early parenthood - diapers! </span>

	<?php
	while ( have_posts() ) { the_post();
			echo do_shortcode('[wpdreams_ajaxsearchlite]');
	} ?>
			<h3 class="find3">
			Recent Showers
</h3>
	<?php query_posts(array('post_type'=>'ignition_product', 'posts_per_page' => '8'));
	while ( have_posts() ) { the_post();
	$parent_ID = get_post_meta(get_the_ID(), 'recipient', true);
	$parents = get_user_meta($parent_ID, 'last_name', true);
	?>

			<a href="<?php echo get_the_permalink(); ?>"> 
				<div class="shower-name"><?php echo get_the_title(); ?></div>
				<div class="shower-desc"><?php echo get_post_meta(get_the_ID(), 'parents', true); ?></div>
			<?php $project_id = get_post_meta(get_the_ID(), 'ign_project_id', true);
			//echo do_shortcode('[project_percentage_bar product="'.$project_id.'"]'); ?>
			</a>
	<?php 
						echo do_shortcode('[vc_row][vc_column][vc_separator color="custom" style="border" border_width="1" accent_color="#fec0bc"][/vc_column][/vc_row]');
						   }
echo do_shortcode('[wpdreams_ajaxsearchlite]');
wp_reset_query();
get_footer();
?>