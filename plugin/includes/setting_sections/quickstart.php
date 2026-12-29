<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

$tab=isset($_REQUEST[$this->internal['prefix'].'tab']) ? sanitize_text_field($_REQUEST[$this->internal['prefix'].'tab']) : 'quickstart';


echo wp_kses($this->do_admin_settings_form_header($tab), $this->internal['form_kses_allowed']);

		if(isset($_REQUEST[$this->internal['prefix'].'tab']))
		{
			
			$tab=sanitize_text_field($_REQUEST[$this->internal['prefix'].'tab']);
		}
		
		$open_new_window_checked_yes = '';
		$open_new_window_checked_no = '';
		$force_site_checked_yes = '';
		$force_site_checked_no = '';
		$button_choice_new = '';
		$button_choice_become_a_patreon = '';
		$button_choice_support_on_patreon = '';
		$show_patreon_button_yes = '';
		$show_patreon_button_no = '';


		if(isset($this->opt[$tab]['open_new_window']) AND $this->opt[$tab]['open_new_window']=='yes')
		{
		
			$open_new_window_checked_yes=" CHECKED";
		
		}
		else
		{
			$open_new_window_checked_no=" CHECKED";	
		}	

		if(isset($this->opt[$tab]['force_site_button']) AND $this->opt[$tab]['force_site_button']=='yes')
		{
		
			$force_site_checked_yes=" CHECKED";
		
		}
		else
		{
			$force_site_checked_no=" CHECKED";	
		}
		
		
		$current_button_choice = '';
		if(isset($this->opt[$tab]['button_choice']))
		{
			$current_button_choice = $this->opt[$tab]['button_choice'];
		}
		if($current_button_choice!='new' AND $current_button_choice!='become_a_patreon' AND $current_button_choice!='support_on_patreon')
		{
			// Fall back to the previous old_button setting for installations which have not been migrated yet:
			if(isset($this->opt[$tab]['old_button']) AND $this->opt[$tab]['old_button']=='yes')
			{
				$current_button_choice = 'support_on_patreon';
			}
			else
			{
				$current_button_choice = 'become_a_patreon';
			}
		}
		if($current_button_choice=='new')
		{
			$button_choice_new = " CHECKED";
		}
		if($current_button_choice=='become_a_patreon')
		{
			$button_choice_become_a_patreon = " CHECKED";
		}
		if($current_button_choice=='support_on_patreon')
		{
			$button_choice_support_on_patreon = " CHECKED";
		}

		if(isset($this->opt[$tab]['show_patreon_button']) AND $this->opt[$tab]['show_patreon_button']=='no')
		{
			$show_patreon_button_no = " CHECKED";
		}
		else
		{
			$show_patreon_button_yes = " CHECKED";
		}

		$new_button_bg_color = isset($this->opt[$tab]['new_button_bg_color']) ? trim($this->opt[$tab]['new_button_bg_color']) : '';
		if($new_button_bg_color == '')
		{
			$new_button_bg_color = '#ffffff';
		}
		if(preg_match('/^#?([0-9a-fA-F]{3})$/', $new_button_bg_color, $color_matches))
		{
			$new_button_bg_color = '#'.$color_matches[1][0].$color_matches[1][0].$color_matches[1][1].$color_matches[1][1].$color_matches[1][2].$color_matches[1][2];
		}
		elseif(preg_match('/^[0-9a-fA-F]{6}$/', $new_button_bg_color))
		{
			$new_button_bg_color = '#'.$new_button_bg_color;
		}
		elseif(!preg_match('/^#[0-9a-fA-F]{6}$/', $new_button_bg_color))
		{
			$new_button_bg_color = '#ffffff';
		}
		
		if(!isset($this->opt[$tab]['custom_button']))
		{
		
			$this->opt[$tab]['custom_button']='';
		
		}
		if(!isset($this->opt[$tab]['custom_button_width']))
		{
		
			$this->opt[$tab]['custom_button_width']='';
		
		}
		
		
		
?>
			<h3>Site's Patreon user</h3>
			If you chose not to use Patreon accounts of Authors, or an Author does not have any Patreon username saved in his/her author profile page, this Patreon username will be used for Buttons for users to support in any single post. This affects both the <b>Buttons under Posts</b>, and the <b>Author Patreon sidebar widget</b>.<br><br>
			<input type="text" style="width : 500px" name="opt[<?php echo esc_attr($tab); ?>][site_account]" value="<?php echo esc_attr($this->opt[$tab]['site_account']); ?>"  aria-label="The Patreon account to use for the entire site">
			
			
			<h3>Show Patreon Button</h3>
			If set to 'No', Patreon buttons will not be shown. Buttons for other support platforms (such as Ko-fi) will still be shown if they are enabled in the Providers tab.
			<br><br>
			Yes <input type="radio" name="opt[<?php echo esc_attr($tab); ?>][show_patreon_button]" value="yes"<?php echo $show_patreon_button_yes; ?> aria-label="Yes">
			No <input type="radio" name="opt[<?php echo esc_attr($tab); ?>][show_patreon_button]" value="no"<?php echo $show_patreon_button_no; ?> aria-label="No">
			<br><br>

			<h3>Open pages in new window?</h3>
			If 'Yes', Your Patreon Profile will be opened in a new window when users click your Patreon Buttons.
			
			<br><br>
			Yes <input type="radio" name="opt[<?php echo esc_attr($tab); ?>][open_new_window]" value="yes"<?php echo $open_new_window_checked_yes; ?>  aria-label="Yes">
			No <input type="radio" name="opt[<?php echo esc_attr($tab); ?>][open_new_window]" value="no"<?php echo $open_new_window_checked_no; ?>  aria-label="No">
			<br><br>		
			
			
			<h3>Force Site Button instead of Author</h3>
			If 'Yes', Site's own Patreon account will be used for <b>Buttons under Posts</b> and <b>Author Patreon sidebar widget</b> instead of Authors' own accounts.
			
			<br><br>
			Yes <input type="radio" name="opt[<?php echo esc_attr($tab); ?>][force_site_button]" value="yes"<?php echo $force_site_checked_yes; ?>  aria-label="Yes">
			No <input type="radio" name="opt[<?php echo esc_attr($tab); ?>][force_site_button]" value="no"<?php echo $force_site_checked_no; ?>  aria-label="No">
			<br><br>
			
			<h3>Patreon Button</h3>
			Choose which Patreon button to use. New installations use the new Patreon button by default. You can also choose one of the original Patreon buttons, or upload your own button below.
			
			<br><br>
			<label style="display:inline-block;margin-bottom:10px;"><input type="radio" name="opt[<?php echo esc_attr($tab); ?>][button_choice]" value="new"<?php echo $button_choice_new; ?> aria-label="Use the new Patreon button"> Use the new Patreon button</label>
			<br>
			<img src="<?php echo esc_url($this->internal['plugin_url'].'images/patreon_lockup_horizontal_black_padded.png'); ?>" style="max-width:200px;height:auto;vertical-align:middle;background-color:<?php echo esc_attr($new_button_bg_color); ?>;" alt="New Patreon button preview">
			<br><br>
			<label style="display:inline-block;margin-bottom:10px;"><input type="radio" name="opt[<?php echo esc_attr($tab); ?>][button_choice]" value="become_a_patron"<?php echo $button_choice_become_a_patreon; ?> aria-label="Use the original Become a Patron button"> Use the original "Become a Patron" button</label>
			<br>
			<img src="<?php echo esc_url($this->internal['plugin_url'].'images/become_a_patron_button.png'); ?>" style="max-width:200px;height:auto;vertical-align:middle;" alt="Original Become a Patron button preview">
			<br><br>
			<label style="display:inline-block;margin-bottom:10px;"><input type="radio" name="opt[<?php echo esc_attr($tab); ?>][button_choice]" value="support_on_patreon"<?php echo $button_choice_support_on_patreon; ?> aria-label="Use the original Support on Patreon button"> Use the original "Support on Patreon" button</label>
			<br>
			<img src="<?php echo esc_url($this->internal['plugin_url'].'images/patreon-medium-button.png'); ?>" style="max-width:200px;height:auto;vertical-align:middle;" alt="Original Support on Patreon button preview">
			<br><br>
			<h3>New Patreon Button Background Color</h3>
			Choose a background color for the new Patreon button. The default is white (#ffffff).
			<br><br>
			<input type="color" name="opt[<?php echo esc_attr($tab); ?>][new_button_bg_color]" value="<?php echo esc_attr($new_button_bg_color); ?>" aria-label="New Patreon button background color">
			<br><br>
			<h3>Use a custom Button</h3>
			A custom button takes precedence over the Patreon buttons above. You can use a custom image for your button! Just click on below field to be taken to your WordPress media library to select your button or upload a new button and select that one. After selecting your button, save options and your new custom button will be made active.
			
			<br><br>			
			 <input class="cb_p6_file_upload" type="text" id="opt[<?php echo esc_attr($tab); ?>]_custom_button" size="36" name="opt[<?php echo esc_attr($tab); ?>][custom_button]" value="<?php echo esc_attr($this->opt[$tab]['custom_button']); ?>"   aria-label="Upload the image to use as a custom button" /> <a href="" class="cb_p6_clear_prevfield"   aria-label="Clear">Clear</a>
		<br><br>
		Current custom button :
		<br>
		<?php
			if($this->opt[$tab]['custom_button']!='')
			{
				echo '<a rel="nofollow"'.@$new_window.' href="'.@$url.'"><img style="margin-top: '.esc_attr($this->opt['sidebar_widgets']['button_margin']).';margin-bottom: '.esc_attr($this->opt['sidebar_widgets']['button_margin']).';max-width:50px;width:100%;height:auto;" src="'.esc_url($this->opt[$tab]['custom_button']).'"></a>';				
				
			}
		?>
			<h3>Width for your custom button</h3>
			You can set the width for your custom button if you want to have it display larger or smaller. Height will be adjusted automatically. If you leave this empty, default width of 200px will be used - something close to official Patreon button. Experiment with this value if you think your custom button is larger/smaller than you wish. 
			<br><br>
			<input type="text" style="width : 50px" name="opt[<?php echo esc_attr($tab); ?>][custom_button_width]" value="<?php echo esc_attr($this->opt[$tab]['custom_button_width']); ?>"  aria-label="The numeric value for the width of your custom button image">
		
		<br><br>
		

<?php


$this->do_setting_section_additional_settings($tab);

echo wp_kses($this->do_admin_settings_form_footer($tab), $this->internal['form_kses_allowed']);

?>
