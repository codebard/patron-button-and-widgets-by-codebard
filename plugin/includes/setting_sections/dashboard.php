<?php 
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
	// $this->check_woocommerce_exists();


	
	
	if($this->check_addon_exists('patron_plugin_pro')=='active')
	{

	
		$pro_manual='<button class="cb_p6_admin_button" onclick="window.open(\'https://codebard.com/patron-plugin-pro-manual?utm_content=cb_p6_dashboard_pro_manual&utm_medium=patron_button_and_widgets_plugin&utm_campaign=member_plugin_pro&utm_term=&utm_source=wp_admin\');" target="_blank" aria-label="Read Pro Manual">'.wp_kses_post($this->lang['setup_read_pro_manual']).'</button>';

	}
	else
	{
		$pro_manual='';
	}
	?>
	<div class="cb_p6_setup_wizard_one_col" style="text-align : center;font-size : 100%; max-width : 600px;padding-top: 30px;">
	
			<button class="cb_p6_admin_button" onclick="window.open('https://codebard.com/patreon-button-and-plugin-manual?utm_content=cb_p6_dashboard_manual&utm_medium=patron_button_and_widgets_plugin&utm_campaign=patron_button_widgets_plugin&utm_term=&utm_source=wp_admin');" target="_blank" aria-label="Read Manual"><?php echo esc_html($this->lang['setup_read_manual']);?></button>
	
			
		<?php 	echo $pro_manual; 	?>

	</div>
	<div class="cb_p6_setup_wizard_two_col" style="max-width : 600px;">
	
		<div class="cb_p6_setup_wizard_col_33" style="text-align : center; max-width : 600px;">
		
			<?php echo esc_html($this->lang['setup_wizard_follow_us_on_twitter']);?><br><br><a href="https://twitter.com/codebardcom" class="twitter-follow-button" data-show-count="false"  aria-label="Follow at Twitter"><?php echo esc_html($this->lang['setup_wizard_twitter_follow_label_prefix']);?> @CodeBard</a>
			
		</div>
	
		<div class="cb_p6_setup_wizard_col_33" style="text-align : center;">
		
			<?php echo esc_html($this->lang['setup_wizard_join_list']); ?>
			<br><br>
	
			<button  aria-label="Join mailing list" class="cb_p6_admin_button" onclick="window.open('<?php echo esc_url($this->lang['newsletter_link']) ?>');" target="_blank"><?php echo esc_html($this->lang['setup_wizard_join_mailing_list_link_label']);?></button>
		</div>
		

		<div class="cb_p6_setup_wizard_col_33" style="text-align : center;">
		
			<a href="<?php echo esc_url($this->lang['tell_your_friends_tweet']); ?>" target="_blank" aria-label="Tell your friends"><?php echo esc_html($this->lang['tell_your_friends']); ?></a>
			<br><br>
	
		</div>
		

	</div>
