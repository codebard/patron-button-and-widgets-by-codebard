<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

// Verify nonce
if(!isset($_REQUEST['cb_plugins_nonce_setup_wizard']) OR !wp_verify_nonce( sanitize_key( $_REQUEST['cb_plugins_nonce_setup_wizard'] ), 'cb_plugins_nonce_setup_wizard' ))
{
	$this->error[]=$this->lang['error_operation_failed_no_permission'];
	$this->opt['setup_is_being_done']=true;
	$this->update_opt();
	require($this->internal['plugin_path'].'plugin/includes/setup_modal.php');
	return;
}

if(isset($_REQUEST['site_account']) AND ($_REQUEST['site_account']=='' OR $_REQUEST['site_account']=='Delete this and enter your Site or your personal (admin) Patreon account here'))
{
	// Error!!!

	$this->error[]=$this->lang['error_wizard_empty_profile_name'];
	$this->opt['setup_is_being_done']=true;
	$this->update_opt();
	require($this->internal['plugin_path'].'plugin/includes/setup_modal.php');
	
}
else
{

	$this->opt['quickstart']['site_account']=sanitize_text_field($_REQUEST['site_account']);
		
	$this->opt['queue_modal']=false;
	$this->opt['setup_done'] = true;
	$this->opt['setup_done'] = true;
	$this->opt['pro_pitch_done'] = true;
	$this->opt['setup_is_being_done'] = false;
	$this->update_opt();
	
?>



<div class="<?php echo esc_attr($this->internal['prefix']);?>settings">


	<div style="font-size:175%;font-weight:bold;margin-top:30px;display:inline-table;width:100%;">Great! Patreon Button & Plugin by <a href="http://codebard.com/?utm_content=cb_p6_setup_complete_brand_logo&utm_medium=patron_button_and_widgets_plugin&utm_campaign=patron_button_widgets_plugin&utm_term=&utm_source=wp_admin" target="_blank"><img src="<?php echo esc_url($this->internal['plugin_url']); ?>images/codebard_very_small.png"></a> is now ready!</div>

	
	<div style="font-size:150%;font-weight:bold;margin-top:30px;margin-bottom:15px;display:inline-table;width:100%;">Now if you wish, you can: 
<br><br> <a href="<?php echo esc_url($this->internal['admin_url']); ?>widgets.php" target="_blank">Put Patreon Widgets to your Sidebar</a>
<br><br> <a href="<?php echo esc_url($this->internal['admin_url'].'admin.php?page=settings_'.$this->internal['id']); ?>" target="_blank">Choose which buttons to use and customize them, the button messages and their features</a>
</div>

	<div style="font-size:200%;font-weight:bold;margin-top:10px;margin-bottom:15px;display:inline-table;width:100%;line-height: 1;">Turn more of your supporters into recurring members - with Patreon, without it, or both.</div>
	<div style="font-size:150%;font-weight:bold;margin-top:0px;margin-bottom:15px;display:inline-table;width:100%;line-height: 1;">
		<a href="https://codebard.com/member-plugin-pro-for-patreon?utm_content=cb_p6_setup_complete_member_plugin_pro_for_patreon_intro&utm_medium=patron_button_and_widgets_plugin&utm_campaign=member_plugin_pro&utm_term=&utm_source=wp_admin" target="_blank">Member Plugin Pro</a> helps you earn more predictable income from your audience. Whether you use Patreon, Ko-fi, Buy Me a Coffee, your own support links or a mix, use Member Plugin Pro to get more fans to become members, stay and pay every month.
	</div>
	<div style="font-size:150%;font-weight:bold;margin-top:0px;margin-bottom:15px;display:inline-table;width:100%;line-height: 1;">
		Already using Patreon? Increase your patrons and pledges!
		<ul class="ul-disc">
			<li>Monetize your website content with 7 powerful gating methods not available at Patreon</li>
			<li>Turn casual readers into patrons with one-click Patreon login and direct links to your Patreon page.</li>
			<li>Run Patreon and on-site memberships side by side, so every supporter can choose how to join.</li>
			<li>Keep locked content truly exclusive by protecting excerpts and listings from leaks.</li>
			<li>Use ready-made Patron-only notices, banners, and content locks for any post type - or your entire site.</li>
		</ul>
	</div>
	<div style="font-size:150%;font-weight:bold;margin-top:0px;margin-bottom:15px;display:inline-table;width:100%;line-height: 1;">
		Not using Patreon? Build recurring income on your own site - or run both!
		<ul class="ul-disc">
			<li>Earn recurring income directly from your audience with on-site memberships and payments via Stripe - no Patreon required.</li>
			<li>Let members choose their tier and manage their own membership, so you spend less time on admin.</li>
			<li>Keep the Ko-fi, Buy Me a Coffee, or custom support buttons you already use and add a recurring membership option alongside them.</li>
			<li>Turn listeners into paying subscribers with private podcasts, gated episodes, and per-listener RSS feeds.</li>
		</ul>
	</div>
	<div style="font-size:175%;font-weight:bold;margin-top:0px;margin-bottom:15px;display:inline-table;width:100%;"> <a href="https://codebard.com/member-plugin-pro-for-patreon?utm_content=cb_p6_setup_complete_member_plugin_pro_for_patreon_cta&utm_medium=patron_button_and_widgets_plugin&utm_campaign=member_plugin_pro&utm_term=&utm_source=wp_admin" target="_blank">Explore Member Plugin Pro</a> and see how you can start earning more predictable income in 15 minutes.</div>

		

		
	
<?php

?>

<?php
}


?>
