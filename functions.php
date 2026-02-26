<?php 
add_action( 'wp_enqueue_scripts', 'diaper_shower_enqueue_styles', 30 );
function diaper_shower_enqueue_styles() {
 	wp_enqueue_style( 'parent-style', get_template_directory_uri() . '/style.css', '', false ); 
	wp_enqueue_style( 'sib-style', get_stylesheet_directory_uri() . '/includes/sicfrm.css','', false ); 
	wp_enqueue_script('shower-form', get_stylesheet_directory_uri().'/includes/shower.js', array('jquery'), false, true);
	wp_enqueue_script('modal-jq', 'https://cdnjs.cloudflare.com/ajax/libs/jquery-modal/0.9.1/jquery.modal.min.js', array('jquery'), false, true);
	wp_enqueue_script('addToAny', 'https://static.addtoany.com/menu/page.js', array('jquery'), false, true);
	wp_enqueue_style('modal-css', "https://cdnjs.cloudflare.com/ajax/libs/jquery-modal/0.9.1/jquery.modal.min.css", '', false );
	wp_dequeue_style('font-awesome-css');
} 

/* Header Featured Image Switch */
add_action('wp_footer', 'header_image_single');
function header_image_single(){
	if(!is_front_page() && get_field('header_banner') !== null):
		$headerBack = get_field('header_banner');
	endif;
?>
<script>
	jQuery(document).ready(function(){
		<?php if (get_field('header_banner')): ?>
		$headUrl = "linear-gradient( rgba(0, 0, 0, 0.3), rgba(0, 0, 0, 0.3) ), url(<?php echo $headerBack; ?>)";
		jQuery('.header-banner').css('background', $headUrl);
		jQuery('.vc_custom_1674324770745').css('padding', '5em 0')
		<?php endif; 
		if(get_the_ID() == 1065){
			global $current_user;
			get_currentuserinfo();
					echo '$emailCheck = "'.$current_user->user_email.'";';
			}
		?>
	});
</script>
<?php	
};

//add_action('wp_footer', 'modal_popup');
function modal_popup(){
	
	if(is_user_logged_in()){
		echo '<script>document.cookie = "modalSeen=true; max-age=86400";</script>';
	}
	else {
		$mypost = get_post(2223, 'display');
	echo '<div id="home-modal" class="modal"><a href="'.get_field('modal_link', 2223).'">'.apply_filters('the_content',$mypost->post_content).'</a></div>';
		echo '<style type="text/css" data-type="vc_shortcodes-custom-css">'.get_post_meta( 2223, '_wpb_shortcodes_custom_css', true ),'</style>';

	}
}

/* Hide Log In */
add_action('wp_footer', 'hide_log_in');
function hide_log_in(){
	if (is_user_logged_in()) { ?>
<style>.hide-log-in { display:none; }</style>
<?php }
else { ?>
<script>
	jQuery('[href="/dashboard/?create_project=1"]').each(function(){
		jQuery(this).attr('href', '/dashboard/?action=register');
	});
	jQuery('#id-reg-submit').text('Next Step');
	jQuery('#id-reg-submit').addClass('sc_button');
	jQuery('#id-reg-submit').addClass('color_style_dark');
</script>
<style>.hide-log-out { display:none; }</style>
<?php }
}

/** to change the position of excerpt WooCommerce **/
remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_excerpt', 20 );
add_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_excerpt', 31 );

/** Remove product Addiational data tabs WooCommerce */
 
add_filter( 'woocommerce_product_tabs', 'my_remove_product_tabs', 98 );
 
function my_remove_product_tabs( $tabs ) {
  unset( $tabs['additional_information'] ); // To remove the additional information tab
  return $tabs;
}
add_action( 'id_payment_success', 'a_new_order', 10, 3 );

function a_new_order($data){
	     $args = array();
		 $order = new ID_Order( $data );
		 $order_data = $order->get_order();
		 $project = new ID_Project( $order_data->product_id );
		 $product_data = $project->the_project();
		 $priceID = $data;
		 global $wpdb;    
		 $result = $wpdb->get_results( "SELECT `price` FROM `app_memberdeck_orders` WHERE `id` = '".$priceID."'
");
		 $price = 0;
		 foreach($result as $price){
		 $price = $price->price;
		 }
		 $updateResult = $wpdb->get_results("UPDATE `app_ign_pay_info` SET `prod_price` = '".$price."' WHERE `app_ign_pay_info`.`id` = ".$data);
		 $post_id = $project->get_project_postid();
		 $host = get_field('shower_host',$post_id);
		 $hostEmail = $host['user_email'];
		 $recipient = get_field('shower_recipient', $post_id);
		 $recipient_email = get_the_author_meta('user_email', $recipient);
		 $parents_names = get_field('parents_names', $post_id);
		 $donor = $order_data->first_name.' '.$order_data->last_name;
		 $donor_email = $order_data->email;
		 $projectName = stripslashes(html_entity_decode(get_the_title($post_id)));
	     $fee = new WC_Order_Item_Fee();
		 $fee->set_name( 'Baby Shower Gift - '.$projectName );
		 $fee->set_amount( $price );
		 $fee->set_total( $price );
		 // add to order
		 $order = wc_create_order();
		 $order->add_item( $fee );
		 $order->calculate_totals();
		 $donorID = get_user_by('email', $donor_email);
		 $order->set_customer_id( $donorID->ID );
		 $order->set_status( 'wc-completed' );
		 $order->save();
		 $customer = wc_store_credit_get_customer( $recipient );
		 $prevCoupon = "";
		 $coupons = wc_store_credit_get_customer_coupons( $customer );
		 if(is_array($coupons) && count($coupons) > 0){
			 $customerTotal = "";
			 $shower = "";
			 $couponID = "";
			 foreach($coupons as $coupon){
					$customerTotal = $coupon->get_amount();
					$shower = $coupon->get_description();
					$couponID = $coupon->get_ID();
			 }
			 $the_coupon = wc_store_credit_get_coupon($couponID); 
			 $currentExcerpt = get_the_excerpt($couponID);
			 if(strpos($currentExcerpt, stripslashes(html_entity_decode(get_the_title($post_id)))) === false){
			 	$newExcerpt = $currentExcerpt.' ,'.stripslashes(html_entity_decode(get_the_title($post_id)));
			 }
			 else {
				$newExcerpt = $currentExcerpt;
			 }
			 
			 $the_post = array(
				  'ID'           => $couponID,
				  'post_excerpt' => $newExcerpt,
			  );
			 wp_update_post( $the_post );
			 wc_update_store_credit_coupon_balance( $the_coupon, $price, $action = 'increase' );
			 			 	
		 }
		 else {
		 $args['description'] = $projectName = stripslashes(html_entity_decode(get_the_title($post_id)));
		 wc_store_credit_send_credit_to_customer( $recipient_email, $price, $args );
		 }

		 $ch = curl_init();
		$curlConfig = array(
		CURLOPT_URL            => "https://example.com/sibsms/newShowerDonate.php",
		CURLOPT_POST           => true,
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_POSTFIELDS     => array(
			'gifter' => $donor,
			'showerUrl' => get_the_permalink( $post_id ),
			'donorEmail' => $donor_email,
			'recipients' => $parents_names,
			'emailsa' => $hostEmail,
			'emailsb' => $recipient_email
		)
	);
	curl_setopt_array($ch, $curlConfig);
	$result = curl_exec($ch);
	curl_close($ch);
	 $ch2 = curl_init();
		$curlConfig2 = array(
		CURLOPT_URL            => "https://example.com/sibsms/newDonationParent.php",
		CURLOPT_POST           => true,
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_POSTFIELDS     => array(
			'gifter' => $donor,
			'showerUrl' => get_the_permalink( $post_id ),
			'donorEmail' => $donor_email,
			'recipients' => $parents_names,
			'emailsa' => $hostEmail,
			'emailsb' => $recipient_email
		)
	);
	curl_setopt_array($ch2, $curlConfig2);
	$result2 = curl_exec($ch2);
	curl_close($ch2);
	if($recipient_email !== $hostEmail){
		$ch3 = curl_init();
		$curlConfig3 = array(
		CURLOPT_URL            => "https://example.com/sibsms/newShowerDonor.php",
		CURLOPT_POST           => true,
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_POSTFIELDS     => array(
			'gifter' => $donor,
			'showerUrl' => get_the_permalink( $post_id ),
			'donorEmail' => $donor_email,
			'recipients' => $parents_names,
			'emailsa' => $recipient_email,
		)
	);
	curl_setopt_array($ch3, $curlConfig3);
	$result3 = curl_exec($ch3);
	curl_close($ch3);
	}
	if ( function_exists('sg_cachepress_purge_cache') ) { sg_cachepress_purge_cache(); }
	wp_mail( get_option('admin_email'), "Donation Given", $recipient_email );
}
function send_welcome_email_to_new_user($user_id) {
	$wc = new WC_Emails();
	$wc->customer_new_account($user_id);
}
add_action('user_register', 'send_welcome_email_to_new_user');
include('comments-shortcode.php');
add_action( 'wp_login_failed', 'custom_login_failed' );
function custom_login_failed( $username )
{
    $referrer = wp_get_referer();

    if ( $referrer && ! strstr($referrer, 'wp-login') && ! strstr($referrer,'wp-admin') )
    {
        wp_redirect( add_query_arg('login', 'failed', $referrer) );
        exit;
    }
}
  
function add_myshower_endpoint() {
    add_rewrite_endpoint( 'my-shower', EP_ROOT | EP_PAGES );
}
  
add_action( 'init', 'add_myshower_endpoint' );
  
function myshower_query_vars( $vars ) {
    $vars[] = 'my-shower';
    return $vars;
}
  
add_filter( 'query_vars', 'myshower_query_vars', 0 );
  
function add_myshower_my_account( $items ) {
    $items['my-shower'] = 'My Showers';
    return $items;
}
  
add_filter( 'woocommerce_account_menu_items', 'add_myshower_my_account' );
  
function myshower_content() {
   $current_user = wp_get_current_user();
   echo do_shortcode( ' [project_grid author="'.$current_user->user_login.'"] ' );
}

add_action( 'woocommerce_account_my-shower_endpoint', 'myshower_content' );

function add_mygifters_endpoint() {
    add_rewrite_endpoint( 'my-gifters', EP_ROOT | EP_PAGES );
}
  
add_action( 'init', 'add_mygifters_endpoint' );
  
function mygifters_query_vars( $vars ) {
    $vars[] = 'my-gifters';
    return $vars;
}
  
add_filter( 'query_vars', 'mygifters_query_vars', 0 );
  
function add_mygifters_my_account( $items ) {
    $items['my-gifters'] = 'My Gifts';
	$items['store-credit'] = 'My Coupons';
    return $items;
}
  
add_filter( 'woocommerce_account_menu_items', 'add_mygifters_my_account' );
  
function mygifters_content() {
   echo do_shortcode( ' [shower_gifters] ' );
}
add_action( 'woocommerce_account_my-gifters_endpoint', 'mygifters_content' );  

function new_shower_sb_call( $old_status, $new_status, $post_ID ) {
   if(get_post_type( $post_ID ) == "ignition_product" && $new_status == 'publish' && $old_status == 'new' || get_post_type( $post_ID ) == "ignition_product" && $new_status == 'publish' && $old_status == 'draft'):
	$post = get_post($post_ID);
	$showeruser = get_user_by( 'ID', get_post_meta( $post->ID, 'recipient', true ) );
	$loggedin_user = wp_get_current_user();
	update_field( 'field_64ade7460afff', $loggedin_user->ID, $post_ID );
	//send_welcome_email_to_new_user($showeruser->ID);
	$current_user = wp_get_current_user();
	if ($showeruser->ID == $current_user->ID){
		$flow = "https://example.com/sibsms/newShowerEvent.php";
	}
	else{
		$flow = "https://example.com/sibsms/newShowerEventNP.php";
		$flow2 = "https://example.com/sibsms/newShowerEventNPR.php";
	}
	$ch = curl_init();
	$curlConfig = array(
		CURLOPT_URL            => $flow,
		CURLOPT_POST           => true,
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_POSTFIELDS     => array(
			'endDate' => get_post_meta( $post->ID, 'ign_fund_end', true ),
			'showerUrl' => get_the_permalink( $post->ID ),
			'userEmail' => $current_user->user_email,
			'firstN' => $current_user->first_name,
			'lastN' => $current_user->last_name,
			'parentsName' => get_post_meta( $post->ID, 'parents_names', true )
		)
	);
	curl_setopt_array($ch, $curlConfig);
	$result = curl_exec($ch);
	curl_close($ch);
	
	if(isset($flow2)){
	$ch2 = curl_init();
	$curlConfig2 = array(
		CURLOPT_URL            => $flow2,
		CURLOPT_POST           => true,
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_POSTFIELDS     => array(
			'endDate' => get_post_meta( $post->ID, 'ign_fund_end', true ),
			'showerUrl' => get_the_permalink( $post->ID ),
			'userEmail' => $showeruser->user_email,
			'firstN' => $showeruser->first_name,
			'lastN' => $showeruser->last_name,
			'hostEmail' =>  $current_user->user_email,
			'hostName' => $current_user->first_name.' '.$current_user->last_name,
			'parentsName' => get_post_meta( $post->ID, 'parents_names', true )
		)
	);
	curl_setopt_array($ch2, $curlConfig2);
	$result2 = curl_exec($ch2);
	//echo $result2;
	curl_close($ch2);
	}
	wp_mail( get_option('admin_email'), "New Shower Created",  get_the_permalink( $post->ID ) );
	return;
	endif;
}
function new_shower_sb_call_wait( $new_status, $old_status, $post ) {
	if(get_post_type( $post->ID ) == "ignition_product" && $new_status == 'publish' && $old_status == 'new' || get_post_type( $post_ID ) == "ignition_product" && $new_status == 'publish' && $old_status == 'draft'):
	$vars_out = $old_status.','.$new_status.','.$post->ID;
	global $wpdb;    
	$result = $wpdb->get_results( "INSERT INTO `launch_shower` (`id`, `LaunchTrue`, `LaunchVars`) VALUES (NULL, '1', '$vars_out');");
	endif;
	return;
}
add_action( 'transition_post_status', 'new_shower_sb_call_wait', 10, 3 );

function showerLink(){
	global $wpdb;
	if($_GET['shower']){
	return '<a href="'.$_GET['shower'].'" ><div class="sc_item_button share_shower sc_button_wrap sc_align_left"><span id="sc_button_shower_share" class="sc_button color_style_dark sc_button_default yellow-button-white hero-home-button sc_button_size_large sc_button_icon_left"><span class="sc_button_text"><span class="sc_button_title">Visit Your Shower</span></span><!-- /.sc_button_text --></span><!-- /.sc_button --></div></a>';
	}
	else {
		return "";
	}

}
add_shortcode('shower_link', 'showerLink');

add_filter( 'retrieve_password_message', 'my_retrieve_password_message', 10, 4 );
function my_retrieve_password_message( $message, $key, $user_login, $user_data ) {

    // Start with the default content.
    $site_name = wp_specialchars_decode( get_option( 'blogname' ), ENT_QUOTES );
    $message = '<div style="background-color: #fec0bc !important; text-align: center; padding: 15px;"><img class="alignnone size-medium wp-image-2565" src="https://diapershower.com/wp-content/uploads/2023/03/641f51cd2e7efe161e098716-300x50.png" alt="" width="300" height="50" /></div>
<span style="font-weight: 400;">Hey there! 🌼</span>
<br /><br />
<span style="font-weight: 400;">We know how it feels to juggle a million things at once, and sometimes we just can\'t remember all those pesky passwords. So, no worries, we’ve got your back!</span>
<br /><br />
<span style="font-weight: 400;">To reset your password, simply click the link below and follow the steps. 🍼🌟</span><br /><br />';
    $message .= '<a href="' . network_site_url( "wp-login.php?action=rp&key=$key&login=" . rawurlencode( $user_login ), 'login' ) . ">\r\n".'<br /><br /><span style="font-weight: 400;">Click Here to reset your password.</span></a>
<br /><br />
<span style="font-weight: 400;">Need help? </span><a href="https://example.com/contact/"><span style="font-weight: 400;">Contact Us Here</span></a>
<br /><br />
<span style="font-weight: 400;">Thanks for being a part of our Diapers Shower family! 💕</span>
<br /><br />
<span style="font-weight: 400;">Melisa & Kirstin Ashley<br />
</span><span style="font-weight: 400;">Diaper Shower Co-Founders<br />
</span><span style="font-weight: 400;">www.example.com</span>';

    /*
     * If the problem persists with this filter, remove
     * the last line above and use the line below by
     * removing "//" (which comments it out) and hard
     * coding the domain to your site, thus avoiding
     * the network_site_url() function.
     */
    // $message .= '<http://yoursite.com/wp-login.php?action=rp&key=' . $key . '&login=' . rawurlencode( $user_login ) . ">\r\n";

    // Return the filtered message.
    return $message;
}
add_filter('retrieve_password_title', 'wpsf_update_retrieve_password_title');
function wpsf_update_retrieve_password_title($title)
{
	return str_replace('Password Reset', 'Oops, Let\'s Get You Back on Track! 🙌', $title);
}
/**
 * Change number of products that are displayed per page (shop page)
 */
add_filter( 'loop_shop_per_page', 'new_loop_shop_per_page', 20 );

function new_loop_shop_per_page( $cols ) {
  // $cols contains the current number of products per page based on the value stored on Options –> Reading
  // Return the number of products you wanna show per page.
  $cols = 24;
  return $cols;
}

$request_uri = parse_url( $_SERVER['REQUEST_URI'], PHP_URL_PATH );

$is_admin = strpos( $request_uri, '/wp-admin/' );

add_filter( 'wpcf7_load_css', '__return_false' );

add_filter( 'wpcf7_load_js', '__return_false' );

remove_action( 'wp_enqueue_scripts','wpcf7_recaptcha_enqueue_scripts', 20 );

add_filter('pre_do_shortcode_tag', 'enqueue_wpcf7_css_js_as_needed', 10, 2 );
function enqueue_wpcf7_css_js_as_needed ( $output, $shortcode ) {
    if ( 'contact-form-7' == $shortcode ) {
        wpcf7_recaptcha_enqueue_scripts();
        wpcf7_enqueue_scripts();
        wpcf7_enqueue_styles();
    }
    return $output;
}
	function my_custom_fonts() {
		wp_dequeue_style('wpmenucart');	
		wp_dequeue_style('ignitiondeck-blocks-style');
	}
	add_action('admin_print_styles', 'my_custom_fonts', 1);

function defer_parsing_of_js( $url ) {
    if ( is_user_logged_in() ) return $url; //don't break WP Admin
    if ( FALSE === strpos( $url, '.js' ) ) return $url;
    if ( strpos( $url, 'jquery.js' ) ) return $url;
	if ( strpos( $url, 'polyfill') ) return str_replace( ' src', ' defer src', $url );
	return $url;
}
add_filter( 'script_loader_tag', 'defer_parsing_of_js', 10 );
function defer_parsing_of_css( $html, $handle ) {
	//echo $handle;
	if ( strpos( $html, 'siteground-optimizer-combined-css') ) return str_replace( 'media=\'all\'', 'media=\'print\' onload="this.onload=null;this.media=\'all\'"', $html );
	return $html;
}
add_filter( 'style_loader_tag', 'defer_parsing_of_css', 300, 2 );


