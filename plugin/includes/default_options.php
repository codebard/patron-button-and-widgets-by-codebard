<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly


$this->opt = array_replace_recursive(

	$this->opt,

	array(
	
		'quickstart'=> array(
		
			'site_account' => 'Delete this and enter your Site or your personal (admin) Patreon account here',
			'redirect_url'=>'',	
			'site_support_message'=>'Support {sitename} on Patreon!',	
			'open_new_window'=>'no',
			'force_site_button'=>'no',
			'old_button'=>'no',
			'button_choice'=>'new',
			'new_button_bg_color'=>'#ffffff',
			'show_patreon_button'=>'yes',
			'custom_button'=>'',
			'new_window'=>'yes',
		),
			
		'post_button'=> array(
						
			'show_button_under_posts'=>'yes',	
			'append_to_content_order'=>'99',	
			'show_message_over_post_button'=>'yes',
			'message_over_post_button_font_size'=>'24px',	
			'insert_text_align'=>'center',	
			'insert_margin'=>'15px',
			'message_over_post_button'=>'Liked it? Take a second to support {authorname} on Patreon!',
			'message_over_post_button_margin'=>'10px',
			'button_margin'=>'10px',
		),
		'sidebar_widgets'=> array(
			'hide_site_widget_on_single_post_page'=>'no',				
			'insert_text_align'=>'center',	
			'message_font_size'=>'18px',	
			'message_over_post_button_margin'=>'10px',
			'button_margin'=>'10px',
		),
		'providers'=> array(
			'kofi'=> array(
				'show'=>'no',
				'site_account'=>'',
				'button_label'=>'Support on Ko-fi',
				'button_style'=>'support_dark',
			),
			'buymeacoffee'=> array(
				'show'=>'no',
				'site_account'=>'',
				'button_label'=>'Buy me a coffee',
				'button_style'=>'yellow',
			),
			'custom_url'=> array(
				'show'=>'no',
				'url'=>'',
				'button_label'=>'Support us',
			),
		),
		'extras'=> array(
				
			'insert_text_align'=>'center',	
		),
		'support'=> array(
				
			'insert_text_align'=>'center',	
		),
			
		'template'=> 'default',
		'assign_tickets_to_admins'=> 'yes',
		'send_ticket_update_email_notification_to_users'=> 'yes',
		'send_ticket_update_email_notification_to_staff'=> 'yes',

		'setup_done' => false,
		'pro_pitch_done' => false,
		'setup_being_done' => false,
		'pro_pitch_being_done' => false,
		

)
);


?>
