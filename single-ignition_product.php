<?php
  global $post;
  $id = $post->ID;
  $project_id = get_post_meta($id, 'ign_project_id', true);
  if(get_the_post_thumbnail_url($id)) {
  	$project_background = get_the_post_thumbnail_url($id, 'full');
  }
  else {
	 $project_background =  "/wp-content/uploads/2023/03/sleeping_baby.jpeg";
  }
?>
<?php get_header(); ?>
<style>
	.vc_custom_1499416211413{ background: linear-gradient(rgba(0, 0, 0, 0.3), rgba(0, 0, 0, 0.3)), url(<?php echo $project_background; ?>) !important;background-position: center !important;background-repeat: no-repeat !important;background-size: cover !important;}
	.vc_custom_1673147486044 { background: #f9f9f9; }
	.vc_custom_1673148344169{ width:100%; }
	.vc_custom_1671583166923{background: #93d5ce url(http://diapershower.com/wp-content/uploads/2017/06/bg-style-3.png?id=503) !important;background-position: 0 0 !important;background-repeat: repeat !important;}
	@media (max-width: 762px) {.vc_custom_1499416211413 {background-size: contain !important;}}
</style>
<div id="primary">
  <div id="content">
    <?php /* The loop */ ?>
    <?php while ( have_posts() ) : the_post(); 
	  $desc =  do_shortcode('[project_short_desc product="'.$project_id.'"]');
	  //$the_content = the_content();
	   echo do_shortcode('[vc_row css=".vc_custom_1499416211413{background-image: url(/wp-content/uploads/2023/03/sleeping_baby.jpeg) !important;background-position: center !important;background-repeat: no-repeat !important;background-size: cover !important;}"][vc_empty_space height="25em" alter_height="none" hide_on_mobile=""][/vc_row]'); ?>
	  <?php if(isset($_GET['purchaseform']) ): ?>
	  <div class="vc_row wpb_row vc_inner vc_row-fluid vc_custom_1673148344169 vc_column-gap-30"><div class="vc_column-inner"><div class="wpb_wrapper"><div class="product-details" style="clear: both;"><?php if(is_user_logged_in()) { //the_content(); 
	  }?></div></div></div></div>
	  <?php
	  the_content();
	  
	   else: 
	  ?>
	  <div class="vc_row wpb_row vc_inner vc_row-fluid vc_custom_1673148344169 vc_column-gap-30"><div class="vc_empty_space" style="height: 1em"><span class="vc_empty_space_inner"></span></div><div class="wpb_column vc_column_container vc_col-sm-6 sc_layouts_column_icons_position_left product_lower_padding"><div class="vc_column-inner"><div class="wpb_wrapper"><div class="product-details" style="clear: both;">
		  <h1>
			  <?php
			  echo get_the_title();
			  ?>
		  </h1>
		  <h6 class="topped">Diaper Shower Story:</h6><?php echo $desc; ?></div><div class="diaper-shower-details-goal">
		  <h3>Diaper Goal:</h3>
		  <span class = "project-goal-text"><?php echo do_shortcode('[project_goal product="'.$project_id.'"]'); ?></span>
		  <?php echo do_shortcode('[vc_column width="full" icons_position="left"][project_percentage_bar product="'.$project_id.'"]<span class="project-zero">$0</span>[project_goal_digit product="'.$project_id.'"]'); ?>
		  </div>
		  
		  </div></div></div><div class="wpb_column vc_column_container vc_col-sm-6 sc_layouts_column_icons_position_left mobile-center supporters"><div class="vc_column-inner"><div class="wpb_wrapper"><span class="days-left">Days Left: <?php echo do_shortcode('[project_daystogo product="'.$project_id.'"]'); ?></span><div class="sc_item_button sc_button_wrap sc_align_left"><span id="sc_button_1226770660" class="sc_button color_style_dark sc_button_default yellow-button-white hero-home-button contribute-now sc_button_size_large sc_button_icon_left"><span class="sc_button_text"><span class="sc_button_title">Give Diapers Now!</span></span><!-- /.sc_button_text --></span><!-- /.sc_button --></div><div class="sc_item_button share_shower sc_button_wrap sc_align_left"><span id="sc_button_shower_share" class="sc_button color_style_dark sc_button_default yellow-button-white hero-home-button sc_button_size_large sc_button_icon_left"><span class="sc_button_text"><span class="sc_button_title">Share This Shower!</span></span><!-- /.sc_button_text --></span><!-- /.sc_button --></div><?php the_content(); ?><h4 class="supporters">Supporters</h4><div class="supporters-comments"><?php echo do_shortcode('[shower_comments]'); ?></div></div></div></div></div>
	  
	  <?php
	  endif;
	  ?>
	  </div>
		<?php echo do_shortcode('[vc_row full_width="stretch_row_content_no_spaces"][vc_column][trx_sc_line line_type="top" line_style="color_3" line_variant="1"][/vc_column][/vc_row][vc_row full_width="stretch_row" css=".vc_custom_1671583166923{background: #93d5ce url(http://diapershower.com/wp-content/uploads/2017/06/bg-style-3.png?id=503) !important;background-position: 0 0 !important;background-repeat: repeat !important;}"][vc_column icons_position="left"][vc_empty_space height="4em" alter_height="" hide_on_mobile="1"][trx_sc_title title_style="default" title_align="center" scheme="dark" class="white-h3" title="That\'s a lot of diapers!"][rev_slider slidertitle="Slider 1" alias="slider-1"][/vc_column][/vc_row][vc_row full_width="stretch_row_content_no_spaces"][vc_column][trx_sc_line line_type="bottom" line_style="color_3" line_variant="1"][/vc_column][/vc_row]'); ?>
	  <div id="share-modal" class="modal"><div class="modal-wrap-a"><div class="modalwrap"></div></div><div class="modalbody">
		 	<h1>Share This Shower</h1>
			Showers shared on social get up to 5x more diapers!
                <div class="copy-shower-link">
					<span class="link"><?php echo "https://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]"; ?></span>
					<i class="fa fa-copy"></i>
					<div class="tiny-text">Copied!</div>
		  		</div>
                <div class="a2a_kit share">
				<a class="addthis_button_facebook a2a_button_facebook social_icon social_facebook" data-media="<?php echo get_the_post_thumbnail_url(); ?>"><i data-feather="facebook" class="fi-fb"></i></a>
				<a class="addthis_button_twitter a2a_button_twitter social_icon social_twitter" data-media="<?php echo get_the_post_thumbnail_url(); ?>"><i data-feather="twitter" class="fi-twitter"></i></a>
			   <i class="fa fa-qrcode" aria-hidden="true"></i>
           	   <i class="fa fa-sms"></i>
					</div>
		  <div class="sms-form-holder">
			  Send SMS To:
				   <form class="sms-form">
					   <input type="text" class="recipient" placeholder="Cell #" /><input type="text" placeholder="Name" class="name" /><div class="button">Send</div>
			  </form>
			  <div class="sms-message">
				  SMS sent successfully!
			  </div>
		  </div>
		  <?php 
	  echo do_shortcode('[kaya_qrcode content="'.get_the_permalink().'" size="100px"]'); 
		  ?>
		  <h2>
			  Add Email Addresses
		  </h2>
		  <form action="" method="post" class="email-invite-form" aria-label="Contact form" novalidate="novalidate" data-status="sent">
			<p><span class="wpcf7-form-control-wrap" data-name="text-27"><input size="40" class="wpcf7-form-control wpcf7-text" id="share-shower-link" aria-invalid="false" value="" type="text" name="text-27"></span><label> We'll help you invite people! Simply type in email addresses separated by commas or copy and paste them from an email.<br>
			<span class="wpcf7-form-control-wrap" data-name="your-message"><grammarly-extension data-grammarly-shadow-root="true" style="position: absolute; top: 0px; left: 0px; pointer-events: none;" class="dnXmp"></grammarly-extension><grammarly-extension data-grammarly-shadow-root="true" style="position: absolute; top: 0px; left: 0px; pointer-events: none;" class="dnXmp"></grammarly-extension><textarea cols="40" rows="5" class="wpcf7-form-control wpcf7-textarea" aria-invalid="false" name="your-message" spellcheck="false"></textarea></span> </label>
			</p>
			  <div class="sc_button color_style_dark sc_button_default yellow-button-white hero-home-button sc_button_size_large sc_button_icon_left">Submit</div><span class="wpcf7-spinner"></span>
			<div class="email-invite-response-output" aria-hidden="true">Thanks! These people have been invited to this shower!</div>
		</form>
		 <?php
	    if($_GET['firstView']):?>
		  <script>
		  jQuery(document).ready(function(){ var modalTimer = setInterval(function() {
			clearInterval(modalTimer);
			jQuery('#share-modal').modal();	
			},4000); 		
			gtag("event", "start_shower", {
			  startshower: 'startshower',
			});
		}); 
		  </script>
		  <?php endif; $current_user = wp_get_current_user();  ?>
		  <script>
		  jQuery('.email-invite-form .sc_button_default').click(function(){
			$emails = jQuery(this).parent().find('.wpcf7-textarea').val();
			jQuery.ajax({
			  method: "POST",
			  url: "https://example.com/sibsms/shareInvitesForm.php",
			  data: { emails: $emails, showerUrl:"<?php echo get_the_permalink(); ?>", showerN:"<?php echo htmlentities(get_the_title()); ?>", hostN:"<?php echo $current_user->first_name; ?>"  }
			}).done(function( msg ) {
				jQuery('.wpcf7-textarea').attr("disabled", "disabled");
				jQuery('.email-invite-response-output').show();
				jQuery('.wpcf7-textarea').val('');
				jQuery('.wpcf7-textarea').removeAttr("disabled");
			});
		});
		  </script>
		  </div></div>
	  
    <?php endwhile; ?>

  </div><!-- #content -->
</div><!-- #primary -->
<?php get_footer(); ?>