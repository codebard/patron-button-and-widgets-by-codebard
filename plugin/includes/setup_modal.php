<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly


?>

<?php if(!isset($_REQUEST['setup_stage'])){ ?>
<dialog class="<?php echo esc_attr($this->internal['prefix']);?>setup_modal" id="<?php echo esc_attr($this->internal['prefix']);?>setup_modal" aria-label="Patreon Button & Plugin setup">
	<button type="button" class="<?php echo esc_attr($this->internal['prefix']);?>setup_modal_close" aria-label="Close">&times;</button>
<?php } else { ?>
<div class="<?php echo esc_attr($this->internal['prefix']);?>setup_modal">
<?php } ?>

	<div style="font-size:175%;font-weight:bold;margin-top:30px;display:inline-table;width:100%;">Patreon Button & Plugin by <a href="https://codebard.com/?utm_content=cb_p6_setup_modal_brand_logo&utm_medium=patron_button_and_widgets_plugin&utm_campaign=patron_button_widgets_plugin&utm_term=&utm_source=wp_admin" target="_blank"><img src="<?php echo esc_url($this->internal['plugin_url']); ?>images/codebard_very_small.png"></a> is almost ready!</div>

	
	<div style="font-size:150%;font-weight:bold;margin-top:30px;margin-bottom:15px;display:inline-table;width:100%;">Just one thing - you must fill in your Patreon profile address or account name below:</div>

	<?php 
	
		if(isset($this->error) AND count($this->error)>0)
		{
			foreach($this->error as $key => $value)
			{
				echo '<hr>';
				echo '<span style="color : #ff0000;">'.wp_kses_post($this->error[$key]).'</span>';
				echo '<hr>';
			
			
			
			}		
		
		}
		if(!isset($_REQUEST['site_account']))
		{
			$_REQUEST['site_account']=$this->opt['quickstart']['site_account'];
			
		}
		
		// Quotes, tags are not allowable or usable in site account names or urls
		$_REQUEST['site_account'] = str_replace('"', "", $_REQUEST['site_account']);
		$_REQUEST['site_account'] = str_replace("'", "", $_REQUEST['site_account']);
		$_REQUEST['site_account'] = str_replace("<", "", $_REQUEST['site_account']);
		$_REQUEST['site_account'] = str_replace(">", "", $_REQUEST['site_account']);
		// Extra sanitization
		$_REQUEST['site_account'] = esc_attr(sanitize_text_field($_REQUEST['site_account']));
		
	?>
	
	<form method="post" action="<?php echo esc_url($this->internal['admin_url'].'admin.php?page=settings_'.$this->internal['id']); ?>">
	
		<?php $site_account = isset($_REQUEST['site_account']) ? sanitize_text_field($_REQUEST['site_account']) : ''; ?>
		<input type="text" style="max-width : 700px;width:100%;font-size:150%;" name="site_account" id="site_account_setup" value="<?php echo esc_attr($site_account); ?>"  onfocus="if(this.value == '<?php echo esc_js($site_account); ?>') {this.value=''}" onblur="if(this.value == ''){this.value ='<?php echo esc_js($site_account); ?>'}">
		<input type="submit" style="font-size:150%;margin-top:8px;" value="	Save!	">


	<input type="hidden" name="<?php echo esc_attr($this->internal['id']);?>_action" value="dud">
	<input type="hidden" name="setup_stage" value="1">
	<input type="hidden" name="cb_plugins_nonce_setup_wizard" value="<?php echo esc_attr(wp_create_nonce('cb_plugins_nonce_setup_wizard')); ?>">
	</form>

	<div style="font-size:125%;font-weight:bold;margin-top:30px;margin-bottom:15px;display:inline-table;width:100%;">If you don't know how to do that, <a href="https://codebard.com/patreon-button-and-plugin-how-to-find-your-profile-address-or-account-name?utm_content=cb_p6_setup_modal_profile_guide&utm_medium=patron_button_and_widgets_plugin&utm_campaign=patron_button_widgets_plugin&utm_term=&utm_source=wp_admin" target="_blank">click here to read the guide</a> - its easy!</div>

	<div style="font-size:110%;font-weight:bold;margin-top:8px;margin-bottom:15px;display:inline-table;width:100%;color:#555555;">Note: You can turn on and configure Ko-fi, Buy Me a Coffee and custom link buttons later in the plugin settings (Providers tab) and decide which of them to use.</div>

<?php if(!isset($_REQUEST['setup_stage'])){ ?>
</dialog>
<?php } else { ?>
</div>
<?php } ?>

<?php


?>
