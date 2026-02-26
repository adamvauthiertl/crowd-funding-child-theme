<?php
function countDigits($number) {
    $digitCount = 0;
    while ($number != 0) {
        $number = (int)($number / 10);
        $digitCount++;
    }
    return $digitCount;
}

function id_comments(){
		global $wpdb;
		$output = "";
		$postID = get_the_ID();
		$shower_id = get_post_meta($postID, 'ign_project_id', true); 
	    $id_count = countDigits($shower_id);
		//echo $shower_id;
		$sql_statement_1 = $wpdb->prepare('SELECT * FROM ' . $wpdb->prefix . 'ign_pay_info WHERE product_id = ' . $shower_id);
		//echo $sql_statement_1;
	    $orders_out = $wpdb->get_results($sql_statement_1, 'ARRAY_A');
		$orders = "";
		$supporters = array();
		foreach($orders_out as $order_id){
			$thisID = (int)$order_id['id'] + 1;
			//echo $thisID." ";
			$orders .= $thisID.",";
			$supporters[$thisID] = $order_id['first_name'].' '.$order_id['last_name'];
		}
		//print_r($supporters);
		//print_r($orders);
		$sql_statement = $wpdb->prepare('SELECT * FROM `app_memberdeck_order_meta` WHERE `meta_value` REGEXP \'"project_id";s:'.$id_count.':"'.$shower_id.'"\'');
		
	    // echo $sql_statement;
		$comments_out = $wpdb->get_results($sql_statement, 'ARRAY_A');
		//print_r($comments_out);
		$i = 0;
		foreach($comments_out as $comment){
			$comment = maybe_unserialize($comment);
			$comment = maybe_unserialize($comment['meta_value']);
			//print_r($comment);
			$comments_from = ID_Member_Order::get_order_meta($comment['order_id'], 'idc_checkout_comments_from', true);
			$commentout = str_replace('src=\"', 'src="', $comment['idc_checkout_comments']);
			//echo $commentout;
			$commentout = stripcslashes($commentout);
			if($commentout != ""){
				if($comment['idc_checkout_comments_from'] != ""){
					$output .='<div class="comment"><div class="gifter"><span>'.$comment['idc_checkout_comments_from'].'</span> made a gift.</div><div class="text">'.$commentout.'</div></div>';
				}
				else {
					$output .='<div class="comment"><div class="gifter"><span>'.$comment['first_name'].'</span> made a gift.</div><div class="text">'.$commentout.'</div></div>';
				}
			}
		
			$i++;
		}
		if(isset($output)){
		return $output;
		}
}

add_shortcode('shower_comments', 'id_comments');

function id_gifters(){
		global $wpdb;
		$current_user = wp_get_current_user();
		$showers = get_posts(array(
			'posts_per_page'    => -1,
			'post_type'     => 'ignition_product',
			'meta_key'      => 'shower_recipient',
			'meta_value'    => $current_user->ID
		));
		if($showers){
		foreach($showers as $shower){
		$shower_id = get_post_meta($shower->ID, 'ign_project_id', true);
		$shower_name = $shower->post_title;
		$sql_statement_1 = $wpdb->prepare('SELECT * FROM ' . $wpdb->prefix . 'ign_pay_info WHERE product_id = ' . $shower_id);
	    $orders_out = $wpdb->get_results($sql_statement_1, 'ARRAY_A');
		$orders = "";
		$supporters = array();
		foreach($orders_out as $order_id){
			$thisID = (int)$order_id['id'];
			$orders .= $thisID.",";
			$supporters[$thisID] = '<td class="woocommerce-store-credit-code" data-title="Code">'.$order_id['first_name'].' '.$order_id['last_name'].'</td><td class="woocommerce-store-credit-credit" data-title="Credit"><span class="woocommerce-Price-amount amount"><span class="woocommerce-Price-currencySymbol">$</span>'.$order_id['prod_price'].'</span></td>';
		}
		}
		}
		$i = 0;
		$output = '<h4>Supporters</h4><table class="shop_table shop_table_responsive">
		<thead>
			<tr>
				<th class="woocommerce-store-credit-code" style="text-align:left"><span class="nobr">Gifter</span></th>
				<th class="woocommerce-store-credit-credit" style="text-align:left"><span class="nobr">Amount</span></th>
			</tr>
		</thead>
		<tbody>';
	    if($supporters){
		foreach($supporters as $supporter){
			$output .='<tr class="woocommerce-store-credit-row">'.$supporter.'</tr>';
			$i++;
		}
		$output .='</tbody></table>';
		return $output;
		}
	else {
		echo '<h4>No gifts yet! Share your shower to let your friends and family know where to leave a gift.</h4>';
	}
}

add_shortcode('shower_gifters', 'id_gifters');
?>