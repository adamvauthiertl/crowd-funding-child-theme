jQuery(document).ready(function(){
	
		if(Cookies.get('affwp_ref') != undefined && jQuery('select#affiliate').length > 0){
			jQuery('select#affiliate').val(Cookies.get('affwp_ref'));
			console.log(jQuery('select#affiliate').val());
		}
	
		jQuery('.ignitiondeck.idc_lightbox .form-row.total input').each(function(){
				jQuery(this).prop('disabled', true);				
		});
	
		jQuery('.idc-dropdown__select.level_select').on('change', function(){
			if(jQuery(this).val() == 7){
				jQuery('.ignitiondeck.idc_lightbox .form-row.total input').prop('disabled', false);
			}
			else {
				jQuery('.ignitiondeck.idc_lightbox .form-row.total input').prop('disabled', true);
			}
		});
	
		jQuery('.icon-image').click(function(){
			jQuery('#imageinput').trigger('click');
		});
	
		jQuery('[for="affwp-user-name"]').text('Business Name / Name');
		jQuery('.woocommerce-form-login').prev().hide();
		jQuery('.memberdeck.checkout-wrapper').appendTo('.vc_custom_1673148344169');
		jQuery('#affwp-user-url').val('https://');
		jQuery('.copy-shower-link').click(function(){
			  $copyText = jQuery('.copy-shower-link .link').text();
			  jQuery(this).find('.fa-copy').css('color', '#ccc');
			  jQuery(this).find('.tiny-text').show();
			  navigator.clipboard.writeText($copyText);
		});
	
		jQuery('#share-shower-link').val(jQuery('.copy-shower-link .link').text());
	
		if (document.cookie.indexOf("modalSeen=true") == -1) {
			document.cookie = "modalSeen=true; max-age=86400"; // 86400: seconds in a day
			var modalTimer = setInterval(function() {
			clearInterval(modalTimer);
			jQuery('#home-modal').modal();	
			}, 25000);
		}
	
		$window = jQuery(window);
		var windowsize = $window.width();
		if (windowsize < 768) {
			var cartTimer = setInterval(function() {
			clearInterval(cartTimer);
			jQuery('.wpmenucartli').appendTo(jQuery('.menu_mobile_nav'));
			}, 1000);
		}
	
		jQuery('#sc_button_shower_share').click(function(){
			jQuery('#share-modal').modal();
			jQuery('.wpkqcg_qrcode_wrapper').hide();
			jQuery('.sms-form-holder').hide();
			jQuery('.sms-message').hide();
		});

			jQuery('.wpkqcg_qrcode_wrapper').append('<span class="qrclick">Click to download!</span>');
			$outref = jQuery('.wpkqcg_qrcode_wrapper').find('img').attr('src');
		    $outref = '<a href="'+$outref+'" download="diapershowerqr.png"></a>';
			jQuery('.wpkqcg_qrcode_wrapper').wrap($outref);
			jQuery('.fa-qrcode').click(function(){
				jQuery('.wpkqcg_qrcode_wrapper').fadeToggle();
				jQuery('.sms-form-holder').hide();
			});
			jQuery('.fa-sms').click(function(){
				jQuery('.wpkqcg_qrcode_wrapper').hide();
				jQuery('.sms-form-holder').fadeToggle();
				jQuery('.sms-form .button').click(function(e){
					e.preventDefault();
					$recipient = jQuery('.sms-form .recipient').val();
					$name = jQuery('.sms-form .name').val();
					$showerU = jQuery('#share-modal .link').text();
					jQuery.ajax({
					  method: "GET",
					  url: "/sibsms/smsout.php",
					  data: { recipient: $recipient, fname: $name, showerURL: $showerU }
					}).done(function( msg ) {
						jQuery('.sms-form').hide();
						jQuery('.sms-message').show();
					});
				});
			});
		
		jQuery('.related_wrap').insertBefore('.footer_wrap');
		jQuery('.related_wrap').addClass('content_wrap');
		
		jQuery('.contribute-now').click(function(){
			jQuery('.level-binding:first-child').trigger('click');
		});
	
		jQuery('#project_diapers').change(function(){
			$value = jQuery(this).val();
			if($value == 30){
				jQuery('#project_goal').val('80.00');
			}
			else if($value == 60){
				jQuery('#project_goal').val('160.00');
			}
			else if($value == 90){
				jQuery('#project_goal').val('240.00');
			}
			else if($value == 180){
				jQuery('#project_goal').val('480.00');
			}
			else if($value == 365){
				jQuery('#project_goal').val('960.00');
			}
			else if($value == 547){
				jQuery('#project_goal').val('1440.00');
			}
			else if($value == 739){
				jQuery('#project_goal').val('1920.00');
			}
		});
		 
		jQuery('.post-1065 #project_long_description').val('--');
		jQuery('.post-1065 .project_category select').change(function(){
			if(jQuery(this).val() == "Yes"){
				jQuery('.post-1065 .form-row #recipient').val($emailCheck);
				jQuery('.post-1065 .form-row.recipient').hide();
			}
			else {
				jQuery('.post-1065 .form-row.recipient').show();
			}
		});
		jQuery('.post-1065 #fes').submit(function(e){
			if(jQuery('.post-1065 .project_category select').val() == "No" && jQuery('.post-1065 .form-row.recipient input').val() == $emailCheck){
				e.preventDefault();
				jQuery('.post-1065 .form-row.recipient input').css('border-color', 'red');
				jQuery('.post-1065 .form-row.recipient label').css('color', 'red');
				jQuery('.post-1065 .form-row.recipient label').append(' This field can not be the same email as the creator');
				
				document.querySelector('.post-1065 .form-row.project_category label').scrollIntoView({
    				behavior: 'smooth'
				});
			}
		});
		jQuery('.post-1065 #project_levels').val('7');
		jQuery('input#project_levels.required.number-field').trigger('change');
		jQuery('.post-1065 #project_level_1_title').val('THREE DAYS of DIAPERS');
		jQuery('.post-1065 #project_level_1_price').val('10');
	    jQuery('.post-1065 #project_level_1_description').val('-');
		jQuery('.post-1065 #project_level_1_long_description').text('-');
		jQuery('.post-1065 #project_level_2_title').val('ONE WEEK of Diapers');
		jQuery('.post-1065 #project_level_2_price').val('20');
		jQuery('.post-1065 #project_level_2_description').val('-');
		jQuery('.post-1065 #project_level_2_long_description').text('-');
		jQuery('.post-1065 #project_level_3_title').val('TWO WEEKS of Diapers');
		jQuery('.post-1065 #project_level_3_price').val('40');
		jQuery('.post-1065 #project_level_3_description').val('-');
		jQuery('.post-1065 #project_level_3_long_description').text('-');
		jQuery('.post-1065 #project_level_4_title').val('ONE MONTH of Diapers');
		jQuery('.post-1065 #project_level_4_price').val('80');
		jQuery('.post-1065 #project_level_4_description').val('-');
		jQuery('.post-1065 #project_level_4_long_description').text('-');
		jQuery('.post-1065 #project_level_5_title').val('TWO MONTHS of Diapers');
		jQuery('.post-1065 #project_level_5_price').val('160');
		jQuery('.post-1065 #project_level_5_description').val('-');
		jQuery('.post-1065 #project_level_5_long_description').text('-');
		jQuery('.post-1065 #project_level_6_title').val('THREE MONTHS of Diapers');
		jQuery('.post-1065 #project_level_6_price').val('240');
		jQuery('.post-1065 #project_level_6_description').val('-');
		jQuery('.post-1065 #project_level_6_long_description').text('-');
		jQuery('.post-1065 #project_level_7_title').val('Custom Amount');
		jQuery('.post-1065 #project_level_7_price').val('0');
		jQuery('.post-1065 #project_level_7_description').val('-');
		jQuery('.post-1065 #project_level_7_long_description').text('-');
		jQuery('.project_levels').hide();
		jQuery('.page-id-1294 .ignitiondeck').addClass('id-mini');
	
jQuery(document).mouseup(function(e) 
{
    var container = jQuery(".menu_mobile");

    // if the target of the click isn't the container nor a descendant of the container
    if (!container.is(e.target) && container.has(e.target).length === 0) 
    {
        jQuery('.menu_mobile_close').trigger('click');
    }
});
	
});