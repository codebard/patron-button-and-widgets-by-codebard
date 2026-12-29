<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly


class cb_p6_plugin extends cb_p6_core
{
    public $error = array();

	public function maybe_mark_fresh_install_notice_baseline_p()
	{
		// Runs when the plugin file loads, before core activation creates default options/languages.
		// This lets fresh activations be distinguished from existing installations.
		if(get_option('cb_p6_install_notice_baseline', false))
		{
			return;
		}

		if(!$this->has_existing_install_data_p())
		{
			update_option('cb_p6_install_notice_baseline', $this->internal['version']);
		}
	}
	public function plugin_construct()
	{
		$this->maybe_mark_fresh_install_notice_baseline_p();

		add_action('init', array(&$this, 'init'));
		
		add_action('upgrader_process_complete', array(&$this, 'upgrade'),10, 2);
					
		register_activation_hook( __FILE__, array(&$this,'activate' ));
		
		register_deactivation_hook(__FILE__, array(&$this,'deactivate'));
		
		if(is_admin())
		{
			add_action('init', array(&$this, 'admin_init'));
		}
		else
		{
			add_action('init', array(&$this, 'frontend_init'),99);
		}
		
		add_action( 'init', array( &$this, 'check_plugin_activation_date_for_existing_installs' ) );
		add_action('admin_init',array(&$this,'check_redirect_to_setup_wizard'),99);			
		
	}
	public function add_admin_menus_p()
	{
		
		add_menu_page( 'Patron Button & Widgets', 'Patron Button & Widgets', 'administrator', 'settings_'.$this->internal['id'], array(&$this,'do_settings_pages'), $this->internal['plugin_url'].'images/admin_menu_icon.png', 86 );
		add_submenu_page( '', 'Patron Button, Widgets and Plugin Admin Message', 'Admin message', 'manage_options', $this->internal['id'] . 'admin_message', array( &$this, 'admin_message_page' ) );
		
	}
	public function admin_init_p() {

		$this->maybe_queue_existing_install_notice_p();

		add_action( 'admin_enqueue_scripts', array(&$this, 'enqueue_admin_scripts'));
		
		add_action( 'admin_enqueue_scripts',  array(&$this, 'load_pointers' ) );
		add_filter( $this->internal['prefix'].'admin_pointers-dashboard', array( &$this, 'widgets_pointer' ) );
		add_action( 'cb_p6_action_before_do_admin_page_tabs', array( &$this, 'pro_pitch' ) );
		add_action( 'wp_ajax_cb_p6_dismiss_admin_notice', array( $this, 'dismiss_admin_notice' ), 10, 1 );

		/* Old Widget notice  - can be used to show new notices.
	   if(!isset($this->opt['widget_update_notice_shown']) AND !$this->opt['setup_is_being_done']) {
			$this->queue_notice($this->lang['updated_widgets_notice'],'info','widget_update_notice','perma',true);	
			$this->opt['widget_update_notice_shown']=true;
			$this->update_opt();
	   }
		*/
		// Do setup wizard if it was not done
		if( isset( $this->opt['setup_is_being_done'] ) AND $this->opt['setup_is_being_done'] )
		{
			add_action($this->internal['prefix'].'action_before_do_settings_pages',array(&$this,'do_setup_wizard'),99,1);
		}
		
		add_action( 'admin_notices', array( $this, 'admin_notices' ) );
		
	}
	public function frontend_init_p()
	{
		
	}
	public function init_p()
	{
	
		// Below function checks the request in any way necessary, and queues any action/filter depending on request. This way, we avoid filtering content or putting any actions in pages or operations not relevant to plugin
				
		add_action( 'wp', array(&$this, 'route_request'));
		
		add_action( 'template_redirect', array(&$this, 'template_redirections'));
		
		$upload_dir = wp_upload_dir();
		
		$this->internal['attachments_dir'] = $upload_dir['basedir'] . '/'.$this->internal['prefix'].'ticket_attachments/';
	
		$this->internal['attachment_url'] =  $upload_dir['baseurl'] . '/'.$this->internal['prefix'].'ticket_attachments/';
		
		// Get relative attachment dir/url :
		
		$this->internal['attachment_relative_url']=substr(wp_make_link_relative($upload_dir['baseurl']),1).'/'.$this->internal['prefix'].'ticket_attachments/';
		
		
		$this->internal['plugin_update_url'] =  wp_nonce_url(get_admin_url().'update.php?action=upgrade-plugin&plugin='.$this->internal['plugin_id'].'/index.php','upgrade-plugin_'.$this->internal['plugin_id'].'/index.php');
		

		add_action( 'show_user_profile', array(&$this, 'add_custom_user_field') );
		add_action( 'edit_user_profile', array(&$this, 'add_custom_user_field') );

		add_action( 'personal_options_update', array(&$this, 'save_custom_user_field') );
		add_action( 'edit_user_profile_update', array(&$this, 'save_custom_user_field') );

		// Register the support buttons block for the block editor and block themes.

		$this->register_support_buttons_block_p();

		// Make the frontend stylesheet available in the block editor canvas as well.

		add_action( 'enqueue_block_assets', array(&$this, 'enqueue_frontend_styles'));
		
		
		
	}
	public function load_options_p()
	{
		// Initialize and modify plugin related variables

		$options = $this->internal['core_return'];

		if(!is_array($options))
		{
			$options = $this->opt;
		}

		// Existing installations keep using the Patreon button they were using before.
		// If the button choice was never saved, map the previous old_button setting once.

		$saved_options = get_option($this->internal['prefix'].'options');

		if(is_array($saved_options) AND count($saved_options)>0 AND !isset($saved_options['quickstart']['button_choice']))
		{
			$button_choice = 'become_a_patron';

			if(isset($saved_options['quickstart']['old_button']) AND $saved_options['quickstart']['old_button']=='yes')
			{
				$button_choice = 'support_on_patreon';
			}

			if(!isset($saved_options['quickstart']) OR !is_array($saved_options['quickstart']))
			{
				$saved_options['quickstart'] = array();
			}

			$saved_options['quickstart']['button_choice'] = $button_choice;

			update_option($this->internal['prefix'].'options', $saved_options);

			if(!isset($options['quickstart']) OR !is_array($options['quickstart']))
			{
				$options['quickstart'] = array();
			}

			$options['quickstart']['button_choice'] = $button_choice;
		}

		$this->opt = $options;

		return $options;

	}

	public function title_filters_p($title)
	{
		global $post;

		
		return esc_html( $title );
	}
	public function content_filters_p($wordpress_content)
	{
		global $post;
	
		
		if(is_singular() AND (($this->show_patreon_button_p() AND isset($this->opt['post_button']['show_button_under_posts']) AND $this->opt['post_button']['show_button_under_posts']=='yes') OR $this->has_enabled_providers_p()))
		{
			
			$wordpress_content = $this->append_to_content($wordpress_content,$this->opt['post_button']['append_to_content_order']);
			return $wordpress_content;
		}
	
		return $wordpress_content;
	}
	public function template_redirections_p($link)
	{
		global $post;

		return $link;
	}
	public function setup_languages_p()
	{
		// Here we do plugin specific language procedures. 
		
		// Set up the custom post type and its taxonomy slug into options:
		
		$current_lang=get_option($this->internal['prefix'].'lang_'.$this->opt['lang']);
		
		// Get current options

		$current_options=get_option($this->internal['prefix'].'options');

		$current_options['ticket_post_type_slug']=$current_lang['ticket_post_type_slug'];
		$current_options['ticket_category_slug']=$current_lang['ticket_post_type_category_slug'];
		
		// Update options :
		
		update_option($this->internal['prefix'].'options',$current_options);
		
		// Set current options the same as well :
		
		$this->opt=$current_options;
		
	}
 	public function activate_p()
	{
		// Mark fresh installations so the existing-installation notice is not shown to them.
		if ( $this->has_existing_install_data_p() ) {
			$this->maybe_queue_existing_install_notice_p();
		} else {
			update_option( 'cb_p6_install_notice_baseline', $this->internal['version'] );
		}

		// Not setting the default return to 0 like the one in init check here because we dont want to overwrite the value 0 for installs existing at the date this code was implemented
		$plugin_first_activated   = get_option( 'cb_p6_first_activated', false );
				
		if ( !$plugin_first_activated ) {
			
			update_option( 'cb_p6_first_activated', time() );
		
		}
	}

	public function check_redirect_to_setup_wizard_p()
	{

		if(!is_user_logged_in())
		{
			return;
		}
		$setup_stage = isset($_REQUEST['setup_stage']) ? sanitize_text_field($_REQUEST['setup_stage']) : '';
		// If setup was not done, redirect to wizard
		if($this->opt['quickstart']['site_account']=='Delete this and enter your Site or your personal (admin) Patreon account here' AND $setup_stage == '')
		{

			$this->opt['setup_is_being_done']=true;
			$this->update_opt();
			$this->queue_modal('setup');
			return;
				
		}

		// If setup was not done, redirect to wizard
		if(!$this->opt['pro_pitch_done'] AND $setup_stage == '')
		{
		
			$this->opt['setup_is_being_done']=true;
			$this->update_opt();
			
			$this->queue_modal('pro_pitch');
			
		}
		
		
	}
	public function load_language_p()
	{
		return $this->add_codebard_utm_to_language_p($this->internal['core_return']);
	}
	public function add_codebard_utm_to_language_p($language)
	{
		if(!is_array($language))
		{
			return $language;
		}

		foreach($language as $key => $value)
		{
			if(!is_string($value) OR stripos($value, 'codebard.com') === false)
			{
				continue;
			}

			$matches = array();

			preg_match_all('/https?:\/\/(?:www\.)?codebard\.com[^\s"\'<>]*/i', $value, $matches);

			if(empty($matches[0]))
			{
				continue;
			}

			foreach($matches[0] as $url)
			{
				if(strpos($url, 'utm_') !== false)
				{
					continue;
				}

				$campaign = $this->get_codebard_utm_campaign_p($url);
				$utm_content = 'cb_p6_lang_'.$key;
				$value = str_replace($url, $this->add_codebard_utm_p($url, $utm_content, $campaign), $value);
			}

			$language[$key] = $value;
		}

		return $language;
	}
	public function add_codebard_utm_p($url, $utm_content, $utm_campaign = 'patron_button_widgets_plugin')
	{
		if(stripos($url, 'codebard.com') === false OR strpos($url, 'utm_') !== false)
		{
			return $url;
		}

		$separator = (strpos($url, '?') === false) ? '?' : '&';

		return $url.$separator.'utm_content='.rawurlencode($utm_content).'&utm_medium=patron_button_and_widgets_plugin&utm_campaign='.rawurlencode($utm_campaign).'&utm_term=&utm_source=wp_admin';
	}
	public function get_codebard_utm_campaign_p($url)
	{
		$url = strtolower((string) $url);

		if(strpos($url, 'member-plugin-pro') !== false OR strpos($url, 'patron-plugin-pro') !== false OR strpos($url, 'patron-pro-addon') !== false)
		{
			return 'member_plugin_pro';
		}

		if(strpos($url, 'help-desk') !== false OR strpos($url, '/support') !== false)
		{
			return 'codebard_help_desk';
		}

		if(strpos($url, 'nimblepress') !== false)
		{
			return 'nimblepress';
		}

		if(strpos($url, 'affiliates') !== false)
		{
			return 'affiliate_program';
		}

		return 'patron_button_widgets_plugin';
	}
	public function enqueue_frontend_styles_p()
	{
		if(isset($this->internal['frontend_styles_enqueued']) AND $this->internal['frontend_styles_enqueued'])
		{
			return;
		}

		$this->internal['frontend_styles_enqueued'] = true;

		wp_enqueue_style( $this->internal['id'].'-css-main', $this->internal['template_url'].'/'.$this->opt['template'].'/style.css', false, $this->internal['version'] );

		if(function_exists('wp_add_inline_style'))
		{
			wp_add_inline_style( $this->internal['id'].'-css-main', '.'.esc_attr($this->internal['prefix'].'patreon_button_link').'{display:inline-block;line-height:0;}'.'.'.esc_attr($this->internal['prefix'].'patreon_button_link').' img{display:block;}'.'.'.esc_attr($this->internal['prefix'].'patreon_button_new').'{display:inline-block;line-height:0;}'.'.'.esc_attr($this->internal['prefix'].'patreon_button_new').' img{display:block;background-color:'.esc_attr($this->get_new_button_bg_color_p()).';}' );
		}
	}
	public function enqueue_admin_styles_p()
	{
		$current_screen=get_current_screen();

		if($current_screen->base=='toplevel_page_settings_'.$this->internal['id'] )
		{
			wp_enqueue_style( $this->internal['id'].'-css-admin', $this->internal['plugin_url'].'plugin/includes/css/admin.css', false, $this->internal['version'] );
			
		}
	}
	public function enqueue_frontend_scripts_p()
	{
	
	
	
		
	}	
	public function enqueue_admin_scripts_p()
	{
	
		// This will enqueue the Media Uploader script
		wp_enqueue_media();	
		wp_enqueue_script( $this->internal['id'].'-js-admin', $this->internal['plugin_url'].'plugin/includes/scripts/admin.js' );
		
		wp_localize_script( $this->internal['id'].'-js-admin', 'cbp6Admin', array(
			'ajax_nonce' => wp_create_nonce( 'cb_p6_nonce_dismiss_notice' ),
		) );
		
	}	
	public function route_request_p()
	{
		global $post;
		
		$current_term = get_queried_object();
		$current_user = wp_get_current_user();
		
		// Placeholder queuer
		
		// Support desk main page. Queue content filter or any necessary function
		
		$this->queue_content_filters();

		
			
		
		
	}
	public function queue_title_filters_p()
	{
		// This function is a wrapper for queueing content filter
		
		if(!isset($this->internal['title_filter_queued']))
		{
			$this->internal['title_filter_queued']=true;
			add_filter('the_title', array(&$this, 'title_filters'));		
		}
	}
	public function queue_content_filters_p()
	{
		// This function is a wrapper for queueing content filter
		
		if(!isset($this->internal['content_filter_queued']))
		{
			$this->internal['content_filter_queued']=true;
			add_filter('the_content', array(&$this, 'content_filters'));		
		}
	}
	public function choose_language_p($v1)
	{
		
		// Check if language was successfully changed and hook to create pages if necessary:
		if($this->internal['core_return'])
		{
			add_action( 'admin_init', array(&$this, 'check_create_pages'));			
		}
	}
	public function check_for_update($checked_data) 
	{
			global $wp_version, $plugin_version, $plugin_base;
		
			if ( empty( $checked_data->checked ) ) {
				return $checked_data;
			}

			if(isset($checked_data->response[$this->internal['plugin_id'].'/index.php']) AND version_compare( $this->internal['version'], $checked_data->response[$this->internal['plugin_id'].'/index.php']->new_version, '<' ))
			{
					
			}
			return $checked_data;
		
	}	
	public function upgrade_p($v1,$v2)
	{
		
		$upgrader_object = $v1;
		$options = $v2;
		$this->opt=get_option($this->internal['prefix'].'options');
		
		// The path to our plugin's main file
		 $our_plugin = $this->internal['plugin_slug'];

		 // If an update has taken place and the updated type is plugins and the plugins element exists
		if( $options['action'] == 'update' && $options['type'] == 'plugin' && isset( $options['plugins'] ) ) {
		  // Iterate through the plugins being updated and check if ours is there
			foreach( $options['plugins'] as $plugin ) {
	
				if( $plugin == $our_plugin ) {
				   
									
				
				}
			}
		}
		
		if(!current_user_can('manage_options'))
		{
			$this->queue_notice($this->lang['error_operation_failed_no_permission'],'error','error_operation_failed_no_permission','admin');
			return false;
		}


		
	}
	public function do_setup_wizard_p($v1)
	{

		if(!current_user_can('manage_options'))
		{
			return false;		
		}

		if($this->opt['quickstart']['site_account']=='Delete this and enter your Site or your personal (admin) Patreon account here')
		{
			$this->internal['setup_is_being_done']=true;
			
			// No setup was done in this install. do setup
		$setup_stage_post = isset($_POST['setup_stage']) ? sanitize_text_field($_POST['setup_stage']) : '';
		if($setup_stage_post == '1')
		{
			
			require($this->internal['plugin_path'].'plugin/includes/setup_2.php');
		
			}	
			return;
		}
		
		// Return left here for future modifications
		return;

	}
	public function pro_pitch_p()
	{
		// This function displays pro pitch after page admin header
		
		if($this->check_addon_exists('patron_plugin_pro')=='notinstalled')
		{
			$pitch_key = $this->show_patreon_button_p() ? 'cb_p6_pro_pitch_patreon_enabled' : 'cb_p6_pro_pitch_patreon_disabled';

			if(!isset($this->lang[$pitch_key]))
			{
				$pitch_key = 'cb_p6_a1_addon_available';
			}

			echo '<div class="cb_p6_pro_pitch">';
			echo wp_kses_post($this->lang[$pitch_key]);
			echo '</div>';
		}
		
	}
	public function display_addons_p()
	{
		// This function displays addons from internal vars
		echo '<div class="cb_addons_list">';
		foreach($this->internal['addons'] as $key => $value)
		{
			echo wp_kses_post($this->display_addon($key));
			
		}
		echo '</div>';
		
		
	}
	public function display_addon_p($v1)
	{
		$addon_key=$v1;
		
		$addon=$this->internal['addons'][$addon_key];
		
		// This function displays a particular addon
	
		echo '<div class="cb_addon_listing">';	
		echo '<div class="cb_addon_icon"><a href="'.$this->internal['addons'][$addon_key]['link'].'" target="_blank"><img src="'.$this->internal['plugin_url'].'images/'.$addon['icon'].'" /></a></div>';echo '<div class="cb_addon_title"><a href="'.$this->internal['addons'][$addon_key]['link'].'" target="_blank">'.wp_kses_post($this->lang['addon_'.$addon_key.'_title']).'</a></div>';		
		echo '<div class="cb_addon_status">'.wp_kses_post($this->check_addon_status($addon_key)).'</div>';
		echo '</div>';			
		
	}
	public function wrapper_check_addon_license_p($v1)
	{
		// Wrapper solely for the purpose of letting addons check their licenses
		
	}
	public function check_addon_status_p($v1)
	{
		// Checks addon status, license, and provides links if inecessary
		
		$addon_key = $v1;
		
		// Check if addon is active:
		
		if ( is_plugin_active( $this->internal['addons'][$addon_key]['slug'] ) ) 
		{
			//plugin is active
			
			echo wp_kses_post($this->wrapper_check_addon_license($addon_key));
			
		}
		else
		{
			// Check if plugin exists:
		
			if(file_exists(WP_PLUGIN_DIR.'/'.$this->internal['addons'][$addon_key]['slug']))
			{
			
				return $this->lang['inactive']; 
				
			}
			else			
			{
		
				// Not installed. 
				return '<a href="'.$this->internal['addons'][$addon_key]['link'].'" class="cb_get_addon_link" target="_blank">'.$this->lang['get_this_addon'].'</a>';
				
			}
			
		}
		
		
	}
	public function check_addon_exists_p($v1)
	{
		// Checks addon status, license, and provides links if inecessary
		
		$addon_key = $v1;
		
		// Check if addon is active:
		
		if ( is_plugin_active( $this->internal['addons'][$addon_key]['slug'] ) ) 
		{
			//plugin is active
			
			return 'active';
			
		}
		else
		{
			// Check if plugin exists:
			
			if(file_exists(WP_PLUGIN_DIR.'/'.$this->internal['addons'][$addon_key]['slug']))
			{
				
				return 'notactive';
				
			}
			else			
			{
				// Not installed. 
				return 'notinstalled';
				
			}
			
		}
		
		
	}
	public function add_custom_user_field_p($v1)
	{
		$user=$v1;
		?>

					<table class="form-table">
						<tr><th>
						<label for="address"><?php esc_html_e('Your Patreon User', 'patron-button-and-widgets-by-codebard'); ?>
							</label></th>
							<td>
								<input type="text" name="<?php echo $this->internal['id'];?>_patreon_user" id="<?php echo $this->internal['id'];?>_patreon_user" value="<?php echo esc_attr( get_the_author_meta( $this->internal['prefix'].'patreon_user', $user->ID ) ); ?>" class="regular-text" /><br />
								<span class="description"><?php esc_html_e('Please enter your Patreon user.', 'patron-button-and-widgets-by-codebard'); ?></span>
							</td>
						</tr>
						<?php
						$providers = cb_p6_get_providers();

						foreach($providers as $provider_id => $provider)
						{
							if($provider_id == 'patreon' OR !isset($provider['user_meta_key']))
							{
								continue;
							}
							?>
						<tr>
							<th>
								<label for="<?php echo esc_attr($this->internal['id'].'_'.$provider_id.'_user'); ?>"><?php echo esc_html(sprintf('Your %s account', $provider['label'])); ?></label>
							</th>
							<td>
								<input type="text" name="<?php echo esc_attr($this->internal['id'].'_'.$provider_id.'_user'); ?>" id="<?php echo esc_attr($this->internal['id'].'_'.$provider_id.'_user'); ?>" value="<?php echo esc_attr( get_the_author_meta( $this->internal['prefix'].$provider['user_meta_key'], $user->ID ) ); ?>" class="regular-text" /><br />
								<span class="description"><?php echo esc_html(sprintf('Please enter your %s username. Leave empty to use the site account.', $provider['label'])); ?></span>
							</td>
						</tr>
							<?php
						}
						?>
					</table>

		<?php

	}
	
	


	public function save_custom_user_field_p($v1)
	{
		// WP user save form has nonce - not needed here
		$user_id=$v1;

		if ( !current_user_can( 'edit_user', $user_id ) ) $return = FALSE;

		if(isset($_POST[$this->internal['prefix'].'patreon_user']))
		{
			update_user_meta( $user_id, $this->internal['prefix'].'patreon_user', sanitize_text_field($_POST[$this->internal['prefix'].'patreon_user']) );
		}

		$providers = cb_p6_get_providers();

		foreach($providers as $provider_id => $provider)
		{
			if($provider_id == 'patreon' OR !isset($provider['user_meta_key']))
			{
				continue;
			}

			$post_key = $this->internal['prefix'].$provider['user_meta_key'];

			if(isset($_POST[$post_key]))
			{
				update_user_meta( $user_id, $post_key, sanitize_text_field($_POST[$post_key]) );
			}
		}

	}

	public function site_sidebar_widget_p($v1)
	{
		//************************Site Sidebar Widget**********************//
		$content=$v1;
		//if(in_array('get_the_excerpt', $GLOBALS['wp_current_filter']) OR 'post' !== get_post_type()) $return = $content;
			
		global $post;
		
		$get_url=get_permalink();	
		$append = '';
		$append.='<div class="'.$this->internal['prefix'].'patreon_site_widget" style="text-align:'.esc_attr($this->opt['sidebar_widgets']['insert_text_align']).' !important;">';
		$show_patreon_button = $this->show_patreon_button_p();

		if(!$show_patreon_button AND !$this->has_enabled_providers_p())
		{
			return '';
		}

		if($show_patreon_button)
		{

		

		if($this->opt['quickstart']['redirect_url']=='')
		{
			$redirect=$get_url;
		
		}
		else
		{
			$redirect=$this->opt['quickstart']['redirect_url'];
		
		}	

		$user=$this->opt['quickstart']['site_account'];

		$url = $this->make_to_patreon_url( $user, 'site_sidebar_widget' );

		// Lets shove in the target=_blank if open in new window is set :
		
		if($this->opt['quickstart']['open_new_window']=='yes')
		{
			$new_window=' target="_blank"';
		
		}
		
		$selected_button = $this->get_selected_button_p();
		$button = $selected_button['image'];
		$max_width = $selected_button['max_width'];
		if($this->opt['quickstart']['open_new_window']=='yes')
		{
			$new_window=true;
		}
		else
		{
			$new_window=false;
		}

		if (filter_var($url, FILTER_VALIDATE_URL) === FALSE) {
			if ( current_user_can( 'manage_options' ) ) {
				$button = 'Patreon button not appearing because you have not saved your Patreon profile url in Button settings - click <a href="'. esc_url( admin_url( 'admin.php?page=settings_cb_p6&cb_p6_tab=quickstart' ) ) .'">here</a> to save it. Only you as an admin can see this message.';
			}
			else {
				$button = '';
			}
		}
		else {
			$button = $this->make_to_patreon_link($url,$button,$this->opt['sidebar_widgets']['button_margin'],$max_width,$new_window);
		}
		
		
		$append.=$button;
		
		}

		$append.=$this->render_enabled_providers_p('site_sidebar_widget', 0, $this->opt['sidebar_widgets']['insert_text_align']);
		$append.='</div>';

		return $append;	


		//************************Site Sidebar Widget EOF*********************************//
		
	}


	public function return_plugin_name_p($v1)
	{
		// Wrapper to modify the plugin name when shown anywhere
		
		return $this->lang['plugin_name']; 
		
	}
	public function append_to_content_p($v1,$v2)
	{

		//************************APPEND TO CONTENT*********************************//
		
		$content=$v1;
		$append_to_content_order=$v2;
	
				
		if(in_array('get_the_excerpt', $GLOBALS['wp_current_filter']) OR 'page' == get_post_type() OR !is_singular() ) {
			
			return $content;
		
		}

		global $post;
			
		$get_url=get_permalink();
			

		// form array of items set to 1
		$append='<div class="'.$this->internal['prefix'].'patreon_button" style="text-align:'.esc_attr($this->opt['post_button']['insert_text_align']).' !important;margin-top:'.esc_attr($this->opt['post_button']['insert_margin']).';margin-bottom:'.esc_attr($this->opt['post_button']['insert_margin']).';">';
		if(!$this->show_patreon_button_p() AND !$this->has_enabled_providers_p())
		{
			return $content;
		}
			

			
		$show_patreon_button = (isset($this->opt['post_button']['show_button_under_posts']) AND $this->opt['post_button']['show_button_under_posts']=='yes' AND $this->show_patreon_button_p());

		$author_id=get_the_author_meta('ID');

		$providers_output = $this->render_enabled_providers_p('post_button', $author_id, $this->opt['post_button']['insert_text_align']);

		if($this->opt['post_button']['show_message_over_post_button']=='yes' AND ($show_patreon_button OR $providers_output != ''))
		{
			$author_name=get_the_author_meta('display_name');

			if($this->opt['quickstart']['force_site_button']=='yes')
			{
				$author_name=	$site_name=$bloginfo = get_bloginfo( 'name', 'raw' );

			}	

			$insert_message=str_replace('{authorname}',$author_name,$this->opt['post_button']['message_over_post_button']);

			$insert_message=$this->get_provider_support_message_p($insert_message);

			$append.='<div class="'.$this->internal['prefix'].'message_over_post_button" style="font-size:'.esc_attr($this->opt['post_button']['message_over_post_button_font_size']).';margin-top:'.esc_attr($this->opt['post_button']['message_over_post_button_margin']).';margin-bottom:'.esc_attr($this->opt['post_button']['message_over_post_button_margin']).';">'.wp_kses_post($insert_message).'</div>';
		}

		if($show_patreon_button)
		{
		$user=esc_attr( get_the_author_meta( $this->internal['prefix'].'patreon_user', $author_id ) );
		
		
		if($this->opt['quickstart']['force_site_button']=='yes' OR $user=='')
		{
			$user=$this->opt['quickstart']['site_account'];
		}
		
		$url = $this->make_to_patreon_url( $user, 'post_button' );		

		$selected_button = $this->get_selected_button_p();
		$button = $selected_button['image'];
		$max_width = $selected_button['max_width'];
		if(@$this->opt['quickstart']['open_new_window']=='yes')
		{
			$new_window=' target="_blank"';
			
		}
		else
		{
			$new_window='';
		}
		

		if($this->opt['quickstart']['force_site_button']=='yes')
		{

			if (filter_var($url, FILTER_VALIDATE_URL) === FALSE) {
				if ( current_user_can( 'manage_options' ) ) {
					$append.= 'Patreon button not appearing because you have not saved your profile url in Button settings - click <a href="'. esc_url( admin_url( 'admin.php?page=settings_cb_p6&cb_p6_tab=quickstart' ) ) .'">here</a> to save it. Only you as an admin can see this message.';
				}
				else {
					$append.= '';
				}
			}
			else {
				$append.= $this->make_to_patreon_link($url,$button,$this->opt['sidebar_widgets']['button_margin'],$max_width,$new_window);
			}			
			
		}
		else
		{

			if (filter_var($url, FILTER_VALIDATE_URL) === FALSE) {
				if ( current_user_can( 'manage_options' ) ) {
					$append.= 'This author has to set his or her Patreon vanity profile name in his profile before widget can link to his profile. Additionally we can\'t show the site Patreon profile link in its place either because have not saved site profile url in Button settings - either one of them must be saved for the widget to show the link - click <a href="'. esc_url( admin_url( 'admin.php?page=settings_cb_p6&cb_p6_tab=quickstart' ) ) .'">here</a> to save site profile name for site\'s Patreon. Only you as an admin can see this message.';
				}
				else {
					$append.= '';
				}
			}
			else {
				
				$append.= $this->make_to_patreon_link_to_profile($url,$button,$this->opt['sidebar_widgets']['button_margin'],$max_width,$new_window);
			}					

		}
	
			

		}

		$append.=$providers_output;

		$append.='</div>';	
		
		return $content.$append;

	}
	public function author_sidebar_widget_p($v1)
	{
		

		$content=$v1;
				
		//if(in_array('get_the_excerpt', $GLOBALS['wp_current_filter']) OR 'post' !== get_post_type()) $return = $content;
	
		global $post;
		
		$get_url=get_permalink();
		$append='';
		$append.='<div class="'.$this->internal['prefix'].'patreon_author_widget" style="text-align:'.esc_attr($this->opt['sidebar_widgets']['insert_text_align']).' !important;">';

		

		$author_id=get_the_author_meta('ID');

		$show_patreon_button = $this->show_patreon_button_p();

		if(!$show_patreon_button AND !$this->has_enabled_providers_p())
		{
			return '';
		}

		if($show_patreon_button)
		{
		
		$user=esc_attr( get_the_author_meta( $this->internal['prefix'].'patreon_user', $author_id ) );

		if($this->opt['quickstart']['force_site_button']=='yes' OR $user=='')
		{
			$user=$this->opt['quickstart']['site_account'];			
			
		}
		
		$url = $this->make_to_patreon_url( $user, 'author_sidebar_widget' );		

		$selected_button = $this->get_selected_button_p();
		$button = $selected_button['image'];
		$max_width = $selected_button['max_width'];
		if($this->opt['quickstart']['open_new_window']=='yes')
		{
			$new_window=true;
		}
		else
		{
			$new_window=false;
		}

		if($this->opt['quickstart']['force_site_button']=='yes')
		{

			if (filter_var($url, FILTER_VALIDATE_URL) === FALSE) {
				if ( current_user_can( 'manage_options' ) ) {
					$button = 'Patreon button not appearing because you have not saved your profile url in Button settings - click <a href="'. esc_url( admin_url( 'admin.php?page=settings_cb_p6&cb_p6_tab=quickstart' ) ) .'">here</a> to save it. Only you as an admin can see this message.';
				}
				else {
					$button = '';
				}
			}
			else {
				$button = $this->make_to_patreon_link($url,$button,$this->opt['sidebar_widgets']['button_margin'],$max_width,$new_window);
			}			
			
		}
		else
		{

			if (filter_var($url, FILTER_VALIDATE_URL) === FALSE) {
				if ( current_user_can( 'manage_options' ) ) {
					$button = 'This author has to set his or her Patreon vanity profile name in his profile before widget can link to his profile. Additionally we can\'t show the site Patreon profile link in its place either because have not saved site profile url in Button settings - either one of them must be saved for the widget to show the link - click <a href="'. esc_url( admin_url( 'admin.php?page=settings_cb_p6&cb_p6_tab=quickstart' ) ) .'">here</a> to save site profile name for site\'s Patreon. Only you as an admin can see this message.';
				}
				else {
					$button = '';
				}
			}
			else {
				
				$button = $this->make_to_patreon_link_to_profile($url,$button,$this->opt['sidebar_widgets']['button_margin'],$max_width,$new_window);
			}					

		}
		
	
		$append.=$button;
		
		}

		$append.=$this->render_enabled_providers_p('author_sidebar_widget', $author_id, $this->opt['sidebar_widgets']['insert_text_align']);
		$append.='</div>';

		return $append;
		
	}
	public function site_goals_sidebar_widget_p($v1)
	{
		return '';
	}
	public function author_sidebar_widget_message_p($message)
	{
	
		global $post;
		if($this->opt['quickstart']['force_site_button']=='yes')
		{
			$site_name=$bloginfo = get_bloginfo( 'name', 'raw' );
			$message=str_replace('{authorname}',$site_name,$message);			
			
		}
		else
		{
			$author_name=get_the_author_meta('display_name');
			$message=str_replace('{authorname}',$author_name,$message);
		}
		$message=$this->get_provider_support_message_p($message);
		return $message;			
		
	}
	public function site_goals_sidebar_widget_message_p($message)
	{
	
		global $post;
		
		if( class_exists( 'Patreon_Wordpress' ) ) {
			
			if($this->opt['quickstart']['force_site_button']=='yes')
			{
				$site_name=$bloginfo = get_bloginfo( 'name', 'raw' );
				$message=str_replace('{authorname}',$site_name,$message);			
	
			}
			else
			{
				$author_name=get_the_author_meta('display_name');
				$message=str_replace('{authorname}',$author_name,$message);
			}			
				
			$message=$this->get_provider_support_message_p($message);
			return $message;
		}
		
		
		
	}
	
	public function site_sidebar_widget_message_p($message)
	{
	
		$site_name=$bloginfo = get_bloginfo( 'name', 'raw' );
		$message=str_replace('{sitename}',$site_name,$message);			
						
		
		$message=$this->get_provider_support_message_p($message);
		return $message;			
		
	}
	
	public function get_selected_button_p()
	{
		// Returns the button image and max width to use based on the saved button settings.
		// A custom button takes precedence over the built-in Patreon buttons.

		$quickstart = (isset($this->opt['quickstart']) AND is_array($this->opt['quickstart'])) ? $this->opt['quickstart'] : array();

		$max_width = '200';

		if(isset($quickstart['custom_button']) AND $quickstart['custom_button']!='')
		{
			if(isset($quickstart['custom_button_width']) AND $quickstart['custom_button_width']!='')
			{
				$max_width = $quickstart['custom_button_width'];
			}

			return array('image' => $quickstart['custom_button'], 'max_width' => $max_width, 'choice' => 'custom');
		}

		$button_choice = '';

		if(isset($quickstart['button_choice']))
		{
			$button_choice = $quickstart['button_choice'];
		}

		// Fall back to the previous old_button setting for installations which have not been migrated yet:
		if($button_choice != 'new' AND $button_choice != 'become_a_patron' AND $button_choice != 'support_on_patreon')
		{
			if(isset($quickstart['old_button']) AND $quickstart['old_button']=='yes')
			{
				$button_choice = 'support_on_patreon';
			}
			else
			{
				$button_choice = 'become_a_patron';
			}
		}

		if($button_choice == 'new')
		{
			return array('image' => $this->internal['plugin_url'].'images/'."patreon_lockup_horizontal_black_padded.png", 'max_width' => $max_width, 'choice' => 'new');
		}

		if($button_choice == 'support_on_patreon')
		{
			return array('image' => $this->internal['plugin_url'].'images/'."patreon-medium-button.png", 'max_width' => $max_width, 'choice' => 'support_on_patreon');
		}

		return array('image' => $this->internal['plugin_url'].'images/'."become_a_patron_button.png", 'max_width' => $max_width, 'choice' => 'become_a_patreon');
	}
	public function get_provider_p($provider_id)
	{
		$providers = cb_p6_get_providers();

		if(isset($providers[$provider_id]))
		{
			return $providers[$provider_id];
		}

		return false;
	}
	public function show_patreon_button_p()
	{
		if(isset($this->opt['quickstart']['show_patreon_button']) AND $this->opt['quickstart']['show_patreon_button']=='no')
		{
			return false;
		}

		return true;
	}
	public function get_new_button_bg_color_p()
	{
		$color = isset($this->opt['quickstart']['new_button_bg_color']) ? trim($this->opt['quickstart']['new_button_bg_color']) : '';

		if($color == '')
		{
			return '#ffffff';
		}

		if(preg_match('/^#?[0-9a-fA-F]{3,8}$/', $color))
		{
			if(substr($color, 0, 1) != '#')
			{
				$color = '#'.$color;
			}

			return $color;
		}

		return '#ffffff';
	}

	public function get_enabled_providers_p()
	{
		$providers = cb_p6_get_providers();

		$enabled = array();

		foreach($providers as $provider_id => $provider)
		{
			if($provider_id == 'patreon')
			{
				continue;
			}

			if(isset($this->opt['providers'][$provider_id]['show']) AND $this->opt['providers'][$provider_id]['show']=='yes')
			{
				$enabled[] = $provider_id;
			}
		}

		return $enabled;
	}
	public function has_enabled_providers_p()
	{
		$enabled = $this->get_enabled_providers_p();

		if(count($enabled) > 0)
		{
			return true;
		}

		return false;
	}
	public function get_provider_support_message_p($message)
	{
		// When any non-Patreon provider is enabled, the support messages should not single out Patreon.
		// This covers extra providers shown next to Patreon as well as Patreon being disabled in favor of other providers.

		if(!is_string($message) OR !$this->has_enabled_providers_p())
		{
			return $message;
		}

		$stripped = preg_replace('/(?:\s|&nbsp;|\x{00A0})+on(?:\s|&nbsp;|\x{00A0})+patreon\b/iu', '', $message);

		if($stripped === null)
		{
			return $message;
		}

		return $stripped;
	}
	public function render_enabled_providers_p($context, $author_id = 0, $align = 'center')
	{
		$providers = cb_p6_get_providers();

		$enabled = $this->get_enabled_providers_p();

		if(count($enabled) < 1)
		{
			return '';
		}

		$new_window = ($this->opt['quickstart']['open_new_window']=='yes');

		$justify = 'center';

		if($align == 'left')
		{
			$justify = 'flex-start';
		}
		elseif($align == 'right')
		{
			$justify = 'flex-end';
		}

		$buttons = '';

		foreach($enabled as $provider_id)
		{
			$account = $this->get_provider_account_p($provider_id, $author_id);

			$url = $this->make_provider_url($provider_id, $account, $context);

			if (filter_var($url, FILTER_VALIDATE_URL) === FALSE) {

				if ( current_user_can( 'manage_options' ) ) {

					$provider_label = isset($providers[$provider_id]['label']) ? $providers[$provider_id]['label'] : $provider_id;

					$buttons .= $provider_label.' button not appearing because it has no valid URL or account saved - click <a href="'. esc_url( admin_url( 'admin.php?page=settings_cb_p6&cb_p6_tab=providers' ) ) .'">here</a> to save it. Only you as an admin can see this message.';
				}

				continue;
			}

			$buttons .= $this->make_provider_button_html_p($provider_id, $url, $new_window, '0');
		}

		if($buttons == '')
		{
			return '';
		}

		return '<div class="'.$this->internal['prefix'].'support_providers '.$this->internal['prefix'].'support_providers_align_'.esc_attr($justify).'" style="display:flex;flex-wrap:wrap;gap:12px;align-items:center;justify-content:'.$justify.';margin-top:6px;margin-bottom:10px;">'.$buttons.'</div>';
	}
	public function register_support_buttons_block_p()
	{
		if(!function_exists('register_block_type'))
		{
			return;
		}

		$script_handle = $this->internal['id'].'-block-support-buttons';

		$script_deps = array('wp-blocks', 'wp-element', 'wp-i18n', 'wp-components', 'wp-block-editor');

		if(function_exists('wp_script_is') AND wp_script_is('wp-server-side-render', 'registered'))
		{
			$script_deps[] = 'wp-server-side-render';
		}

		if(function_exists('wp_register_script'))
		{
			wp_register_script(
				$script_handle,
				$this->internal['plugin_url'].'plugin/includes/blocks/support-buttons/index.js',
				$script_deps,
				$this->internal['version'],
				true
			);

			if(function_exists('wp_localize_script'))
			{
				$default_message = isset($this->opt['post_button']['message_over_post_button']) ? $this->opt['post_button']['message_over_post_button'] : '';

				wp_localize_script($script_handle, 'cbP6SupportButtonsBlock', array(
					'defaultMessage' => $default_message,
				));
			}
		}

		register_block_type('cb-p6/support-buttons', array(
			'editor_script' => $script_handle,
			'render_callback' => array(&$this, 'render_support_buttons_block_p'),
			'attributes' => array(
				'align' => array('type' => 'string', 'default' => 'center'),
				'source' => array('type' => 'string', 'default' => 'site'),
				'showMessage' => array('type' => 'string', 'default' => 'inherit'),
				'message' => array('type' => 'string', 'default' => ''),
			),
		));
	}
	public function render_support_buttons_block_p($attributes = array(), $content = '', $block = null)
	{
		$attributes = is_array($attributes) ? $attributes : array();

		$align = isset($attributes['align']) ? sanitize_text_field($attributes['align']) : 'center';
		if(!in_array($align, array('left', 'center', 'right'), true))
		{
			$align = 'center';
		}

		$source = isset($attributes['source']) ? sanitize_text_field($attributes['source']) : 'site';
		if(!in_array($source, array('site', 'post_author'), true))
		{
			$source = 'site';
		}

		$show_message = isset($attributes['showMessage']) ? $attributes['showMessage'] : 'inherit';
		if(is_bool($show_message))
		{
			$show_message = $show_message ? 'yes' : 'no';
		}
		else
		{
			$show_message = sanitize_text_field($show_message);
		}
		if(!in_array($show_message, array('inherit', 'yes', 'no'), true))
		{
			$show_message = 'inherit';
		}

		$message_override = isset($attributes['message']) ? trim(sanitize_text_field($attributes['message'])) : '';

		$force_site_button = (isset($this->opt['quickstart']['force_site_button']) AND $this->opt['quickstart']['force_site_button']=='yes');

		$author_id = 0;

		if($source == 'post_author' AND !$force_site_button)
		{
			$post = function_exists('get_post') ? get_post() : null;
			if(is_object($post) AND isset($post->post_author))
			{
				$author_id = (int) $post->post_author;
			}
		}

		$patreon_output = '';

		if($this->show_patreon_button_p())
		{
			$user = '';

			if($author_id)
			{
				$user = get_the_author_meta($this->internal['prefix'].'patreon_user', $author_id);

				if($force_site_button OR $user=='')
				{
					$user = $this->opt['quickstart']['site_account'];
				}
			}
			else
			{
				$user = $this->opt['quickstart']['site_account'];
			}

			if(trim((string) $user)=='')
			{
				$url = '';
			}
			else
			{
				$url = $this->make_to_patreon_url($user, 'support_block');
			}

			$selected_button = $this->get_selected_button_p();
			$button = $selected_button['image'];
			$max_width = $selected_button['max_width'];

			$new_window = (isset($this->opt['quickstart']['open_new_window']) AND $this->opt['quickstart']['open_new_window']=='yes');

			if(filter_var($url, FILTER_VALIDATE_URL) === FALSE)
			{
				if(current_user_can('manage_options'))
				{
					if($author_id)
					{
						$patreon_output = 'This author has to set his or her Patreon vanity profile name in his profile before widget can link to his profile. Additionally we can\'t show the site Patreon profile link in its place either because have not saved site profile url in Button settings - either one of them must be saved for the widget to show the link - click <a href="'. esc_url( admin_url( 'admin.php?page=settings_cb_p6&cb_p6_tab=quickstart' ) ) .'">here</a> to save site profile name for site\'s Patreon. Only you as an admin can see this message.';
					}
					else
					{
						$patreon_output = 'Patreon button not appearing because you have not saved your profile url in Button settings - click <a href="'. esc_url( admin_url( 'admin.php?page=settings_cb_p6&cb_p6_tab=quickstart' ) ) .'">here</a> to save it. Only you as an admin can see this message.';
					}
				}
			}
			else
			{
				if($author_id)
				{
					$patreon_output = $this->make_to_patreon_link_to_profile($url, $button, $this->opt['sidebar_widgets']['button_margin'], $max_width, $new_window);
				}
				else
				{
					$patreon_output = $this->make_to_patreon_link($url, $button, $this->opt['sidebar_widgets']['button_margin'], $max_width, $new_window);
				}
			}
		}

		$providers_output = $this->render_enabled_providers_p('support_block', $author_id, $align);

		$wrapper_class = $this->internal['prefix'].'support_block '.$this->internal['prefix'].'support_block_align_'.$align;

		$wrapper_attrs = array(
			'class' => $wrapper_class,
			'style' => 'text-align:'.esc_attr($align).' !important;',
		);

		if(function_exists('get_block_wrapper_attributes'))
		{
			$wrapper_open = get_block_wrapper_attributes($wrapper_attrs);
		}
		else
		{
			$wrapper_open = 'class="'.esc_attr($wrapper_attrs['class']).'" style="'.esc_attr($wrapper_attrs['style']).'"';
		}

		if($patreon_output == '' AND $providers_output == '')
		{
			if(defined('REST_REQUEST') AND REST_REQUEST AND current_user_can('manage_options'))
			{
				return '<div '.$wrapper_open.'><div class="'.esc_attr($this->internal['prefix'].'support_block_notice').'">'.esc_html('No support buttons are enabled. Enable the Patreon button or a support provider in the plugin settings.').'</div></div>';
			}

			return '';
		}

		$show_message_flag = false;

		if($show_message == 'yes')
		{
			$show_message_flag = true;
		}
		elseif($show_message == 'no')
		{
			$show_message_flag = false;
		}
		else
		{
			$show_message_flag = (isset($this->opt['post_button']['show_message_over_post_button']) AND $this->opt['post_button']['show_message_over_post_button']=='yes');
		}

		$message_html = '';

		if($show_message_flag)
		{
			if($message_override != '')
			{
				$message = $message_override;
			}
			else
			{
				$message = isset($this->opt['post_button']['message_over_post_button']) ? $this->opt['post_button']['message_over_post_button'] : '';
			}

			if($message != '')
			{
				$site_name = get_bloginfo( 'name', 'raw' );
				$author_name = $site_name;

				if($author_id)
				{
					$display_name = get_the_author_meta('display_name', $author_id);
					if($display_name != '')
					{
						$author_name = $display_name;
					}
				}

				$message = str_replace('{authorname}', $author_name, $message);
				$message = str_replace('{sitename}', $site_name, $message);
				$message = $this->get_provider_support_message_p($message);

				$font_size = isset($this->opt['post_button']['message_over_post_button_font_size']) ? $this->opt['post_button']['message_over_post_button_font_size'] : '24px';
				$message_margin = isset($this->opt['post_button']['message_over_post_button_margin']) ? $this->opt['post_button']['message_over_post_button_margin'] : '10px';

				$message_html = '<div class="'.esc_attr($this->internal['prefix'].'message_over_post_button '.$this->internal['prefix'].'support_block_message').'" style="font-size:'.esc_attr($font_size).';margin-top:'.esc_attr($message_margin).';margin-bottom:'.esc_attr($message_margin).';">'.wp_kses_post($message).'</div>';
			}
		}

		return '<div '.$wrapper_open.'>'.$message_html.$patreon_output.$providers_output.'</div>';
	}
	public function get_provider_account_p($provider_id, $author_id = 0)
	{
		$provider = $this->get_provider_p($provider_id);

		if($provider === false)
		{
			return '';
		}

		if(isset($provider['type']) AND $provider['type'] == 'url')
		{
			return isset($this->opt['providers'][$provider_id]['url']) ? $this->opt['providers'][$provider_id]['url'] : '';
		}

		$user = '';

		if($author_id AND isset($provider['user_meta_key']))
		{
			$user = get_the_author_meta( $this->internal['prefix'].$provider['user_meta_key'], $author_id );
		}

		if($this->opt['quickstart']['force_site_button']=='yes' OR $user=='')
		{
			if($provider_id == 'patreon')
			{
				$user = $this->opt['quickstart']['site_account'];
			}
			else
			{
				$user = isset($this->opt['providers'][$provider_id]['site_account']) ? $this->opt['providers'][$provider_id]['site_account'] : '';
			}
		}

		return $user;
	}
	public function append_utm_to_url_p($url, $utm_content)
	{
		$utm_source_url = site_url();

		global $post;

		if ( $post ) {
			$utm_source_url = get_permalink( $post );
		}

		$utm_params = 'utm_content=' . rawurlencode($utm_content) . '&utm_medium=patron_button_and_widgets_plugin&utm_campaign=' . rawurlencode( get_option( 'patreon-campaign-id', '' ) ) .'&utm_term=&utm_source=' . rawurlencode( $utm_source_url );

		$append_with = '?';
		if ( strpos( $url, '?' ) !== false ) {
			$append_with = '&';
		}

		return $url . $append_with . $utm_params;
	}
	public function make_provider_url_p($provider_id, $account, $utm_content)
	{
		$provider = $this->get_provider_p($provider_id);

		if($provider === false)
		{
			return '';
		}

		if($provider_id == 'patreon')
		{
			return $this->make_to_patreon_url($account, $utm_content);
		}

		$account = trim((string)$account);

		if($account == '')
		{
			return '';
		}

		if(substr($account, 0, 4) == 'http')
		{
			$url = $account;
		}
		elseif(isset($provider['url_prefix']) AND $provider['url_prefix'] != '')
		{
			$url = $provider['url_prefix'] . ltrim($account, '/');
		}
		else
		{
			return '';
		}

		return $this->append_utm_to_url_p($url, $utm_content);
	}
	public function get_provider_button_label_p($provider_id)
	{
		$provider = $this->get_provider_p($provider_id);

		if($provider === false)
		{
			return '';
		}

		if(isset($this->opt['providers'][$provider_id]['button_label']) AND trim($this->opt['providers'][$provider_id]['button_label']) != '')
		{
			return $this->opt['providers'][$provider_id]['button_label'];
		}

		if(isset($provider['default_label']))
		{
			return $provider['default_label'];
		}

		return 'Support us';
	}
	public function get_provider_button_style_p($provider_id)
	{
		$provider = $this->get_provider_p($provider_id);

		if($provider === false OR !isset($provider['button_styles']) OR !is_array($provider['button_styles']) OR count($provider['button_styles'])<1)
		{
			return false;
		}

		$style_key = isset($this->opt['providers'][$provider_id]['button_style']) ? $this->opt['providers'][$provider_id]['button_style'] : '';

		if(!isset($provider['button_styles'][$style_key]))
		{
			$style_keys = array_keys($provider['button_styles']);
			$style_key = $style_keys[0];
		}

		$style = $provider['button_styles'][$style_key];

		if(!isset($style['file']) OR $style['file'] == '')
		{
			return false;
		}

		if(isset($this->internal['plugin_path']) AND !file_exists($this->internal['plugin_path'].'images/'.$style['file']))
		{
			return false;
		}

		$style['key'] = $style_key;

		return $style;
	}
	public function make_provider_button_html_p($provider_id, $url, $new_window = false, $margin = 10)
	{
		$label = $this->get_provider_button_label_p($provider_id);

		$target = '';
		if($new_window)
		{
			$target = ' target="_blank"';
		}

		$provider_style = $this->get_provider_button_style_p($provider_id);

		if($provider_style !== false)
		{
			$image_url = $this->internal['plugin_url'].'images/'.$provider_style['file'];

			$img_style = 'display:block;width:100%;max-width:200px;height:auto;margin-top:'.esc_attr($margin).';margin-bottom:'.esc_attr($margin).';';

			return '<a rel="nofollow"'.$target.' href="'.esc_url($url).'" class="'.esc_attr($this->internal['prefix'].'support_button_image '.$this->internal['prefix'].'support_button_'.$provider_id).'" style="display:inline-block;line-height:0;" aria-label="'.esc_attr($label).'"><img style="'.esc_attr($img_style).'" src="'.esc_url($image_url).'" alt="'.esc_attr($label).'"></a>';
		}

		$style = 'display:inline-block;margin-top:'.esc_attr($margin).';margin-bottom:'.esc_attr($margin).';padding:10px 18px;background:#222222;color:#ffffff;border-radius:6px;text-decoration:none;font-weight:bold;line-height:1.2;';

		return '<a rel="nofollow"'.$target.' href="'.esc_url($url).'" class="'.esc_attr($this->internal['prefix'].'support_button '.$this->internal['prefix'].'support_button_'.$provider_id).'" style="'.esc_attr($style).'" aria-label="'.esc_attr($label).'">'.esc_html($label).'</a>';
	}
	public function make_to_patreon_link_p($url, $button, $margin=10, $max_width=200, $new_window=false)
	{
		if($new_window)
		{
			$new_window = ' target="_blank"';
			
		}
		else
		{
			$new_window='';
		
		}
		
		$button_link_classes = array($this->internal['prefix'].'patreon_button_link');
		$button_img_style = '';

		$selected_button = $this->get_selected_button_p();

		if(isset($selected_button['choice']) AND $selected_button['choice'] == 'new')
		{
			$button_link_classes[] = $this->internal['prefix'].'patreon_button_new';
			$button_img_style = 'display:block;background-color:'.esc_attr($this->get_new_button_bg_color_p()).';';
		}

		$button_link_class = ' class="'.esc_attr(implode(' ', $button_link_classes)).'"';

		return '<a rel="nofollow"'.$new_window.' href="'.esc_url($url).'"'.$button_link_class.' aria-label="Click to become a patron at Patreon!"><img style="'.$button_img_style.'margin-top: '.esc_attr($this->opt['sidebar_widgets']['button_margin']).';margin-bottom: '.esc_attr($this->opt['sidebar_widgets']['button_margin']).';max-width:'.esc_attr($max_width).'px;width:100%;height:auto;" src="'.esc_url($button).'" alt="Become a patron at Patreon!"></a>';
		
		
	}
	public function make_to_patreon_link_to_profile_p($url, $button, $margin=10, $max_width=200, $new_window=false)
	{
		if($new_window)
		{
			$new_window = ' target="_blank"';
			
		}
		else
		{
			$new_window='';
		
		}
		
		$button_link_classes = array($this->internal['prefix'].'patreon_button_link');
		$button_img_style = '';

		$selected_button = $this->get_selected_button_p();

		if(isset($selected_button['choice']) AND $selected_button['choice'] == 'new')
		{
			$button_link_classes[] = $this->internal['prefix'].'patreon_button_new';
			$button_img_style = 'display:block;background-color:'.esc_attr($this->get_new_button_bg_color_p()).';';
		}

		$button_link_class = ' class="'.esc_attr(implode(' ', $button_link_classes)).'"';

		return '<a rel="nofollow"'.$new_window.' href="'.esc_url($url).'"'.$button_link_class.' aria-label="Click to become a patron at Patreon!"><img style="'.$button_img_style.'margin-top: '.esc_attr($this->opt['sidebar_widgets']['button_margin']).';margin-bottom: '.esc_attr($this->opt['sidebar_widgets']['button_margin']).';max-width:'.esc_attr($max_width).'px;width:100%;height:auto;" src="'.esc_url($button).'" alt="Become a patron at Patreon!"></a>';
		
		
	}
	public function make_to_patreon_url_p( $user, $utm_content )
	{
		// wrapper to add some params and filter the url.		

		// Lets check if what is saved is an url
		if(substr($user,0,4)=='http') {
			// It is! Load the value to url value
			$url = $user;
		}
		else {
			
			// Check if an int user id was dropped in
			if ( is_numeric( $user ) ) {
				// This is a user name/slug. Make the url :
				$url = 'https://www.patreon.com/user?u='.$user;
				
			}
			else {
				// This is a user id. Make relevant link.
				
				$url = 'https://www.patreon.com/'.$user;
			}
			
		}
		
		// Add utm params
		
		$utm_source_url = site_url();
		
		// Check if this is a post.
		
		global $post;
		
		if ( $post ) {
			// Override with content url if there is content
			$utm_source_url =  get_permalink( $post );
		}
		
		$utm_params = 'utm_content=' . $utm_content . '&utm_medium=patron_button_and_widgets_plugin&utm_campaign=' . get_option( 'patreon-campaign-id', '' ) .'&utm_term=&utm_source=' . $utm_source_url;
		
		// Simple check to see if creator url has ? (for non vanity urls)
		$append_with = '?';
		if ( strpos( $url, '?' ) !== false ) {
			$append_with = '&';
		}

		$url .= $append_with . $utm_params;
		
		return $url;
		
		
	}
	public function queue_modal_p($modal)
	{
		// This function queues modals as necessary. 

		// We want our styles in even if we arent on our own admin page:
	
		wp_enqueue_style( $this->internal['id'].'-css-admin', $this->internal['plugin_url'].'plugin/includes/css/admin.css', false, $this->internal['version'] );
		
		add_action('admin_footer',array(&$this,'queue_footer_modal'));
	
		$this->internal['queue_modal']=$modal;
		$this->opt['queue_modal']=$modal;
		$this->update_opt();

		// The setup modal uses the native HTML dialog element and vanilla JS.
		if($modal != 'setup')
		{
			wp_enqueue_script( 'jquery-ui-dialog' );
			wp_enqueue_style( 'wp-jquery-ui-dialog' );
		}
		
		wp_enqueue_script( $this->internal['id'].'-js-'.$modal, $this->internal['plugin_url'].'plugin/includes/scripts/'.$modal.'_modal.js' );
	
	}
	public function queue_footer_modal_p($v1)
	{
	
		include($this->internal['plugin_path'].'plugin/includes/'.$this->internal['queue_modal'].'_modal.php');
		
		$this->internal['setup_is_being_done']=true;
		
		if($this->internal['queue_modal']=='pro_pitch')
		{
			$this->opt['pro_pitch_done']=true;
		}
		$this->opt['queue_modal']=false;
		$this->update_opt();
	
	}

	public function is_plugin_installed_p( $slug ) {
	  if ( ! function_exists( 'get_plugins' ) ) {
		require_once ABSPATH . 'wp-admin/includes/plugin.php';
	  }
	  $all_plugins = get_plugins();
	   
	  if ( !empty( $all_plugins[$slug] ) ) {
		return true;
	  } else {
		return false;
	  }
	}
	
	// Plugin installer block EOF	
	
    public function admin_message_page_p() {
		
		if(!current_user_can('manage_options')) {
			
			echo 'Sorry, you need to be an admin to view this page';
			return;
		}
		
		echo '<div id="cb_p6_admin_message_screen">';
	
			// Put some defaults so sites with warnings on will be fine
			$heading = $this->lang['admin_message_default_title'];
			$content = $this->lang['admin_message_default_content'];
			
			if ( isset( $_REQUEST['cb_p6_admin_message_title'] ) ) {
				$heading_key = sanitize_text_field( $_REQUEST['cb_p6_admin_message_title'] );
				$heading = isset( $this->lang[ $heading_key ] ) ? $this->lang[ $heading_key ] : $heading;
			}
			if ( isset( $_REQUEST['cb_p6_admin_message_content'] ) ) {
				$content_key = sanitize_text_field( $_REQUEST['cb_p6_admin_message_content'] );
				$content = isset( $this->lang[ $content_key ] ) ? $this->lang[ $content_key ] : $content;
			}
			
			echo '<div id="cb_p6_admin_message_page"><h1 style="margin-top: 0px;">' . wp_kses_post( $heading ) . '</h1><div id="cb_p6_admin_message_content">' . wp_kses_post( $content ) . '</div></div>';
		
			echo '</div>';
		
    }
	public function get_plugin_version_p( $slug ) {
		
		$plugin_data = get_plugin_data( $slug );
		return $plugin_data['Version'];
		
	}
	public function load_pointers_p( $hook_suffix ) {

		// Taken from wptuts tutorial
			 
		$screen = get_current_screen();
		$screen_id = $screen->id;
		
		// Get pointers for this screen
		$pointers = apply_filters( 'cb_p6_admin_pointers-' . $screen_id, array() );
		 
		if ( ! $pointers || ! is_array( $pointers ) ) {
			return;
		}
	 
		// Get dismissed pointers
		$dismissed = explode( ',', (string) get_user_meta( get_current_user_id(), 'dismissed_wp_pointers', true ) );
		$valid_pointers =array();
	 
		// Check pointers and remove dismissed ones.
		foreach ( $pointers as $pointer_id => $pointer ) {
	 
			// Sanity check
			if ( in_array( $pointer_id, $dismissed ) || empty( $pointer )  || empty( $pointer_id ) || empty( $pointer['target'] ) || empty( $pointer['options'] ) ) {
				continue;
			}
				
			$pointer['pointer_id'] = $pointer_id;
	 
			// Add the pointer to $valid_pointers array
			$valid_pointers['pointers'][] =  $pointer;
		}
			
		// No valid pointers? Stop here.
		if ( empty( $valid_pointers ) ) {
			return;
		}

		// Add pointers style to queue.
		wp_enqueue_style( 'wp-pointer' );
	 
		// Add pointers script to queue. Add custom script.
		wp_enqueue_script( $this->internal['id'] . '-pointer', $this->internal['plugin_url'] . 'plugin/includes/scripts/pointers.js', array( 'wp-pointer' ) );
	 
		// Add pointer options to script.
		wp_localize_script( $this->internal['id'] . '-pointer', 'cbp6Pointer', $valid_pointers );
				
	}

	public function widgets_pointer_p( $p ) {
		
		$widget_pointer_message = $this->lang['new_patreon_widget_pointer_message'];
		
		if ( is_plugin_active( 'patron-plugin-pro/index.php' ) ) {
			$widget_pointer_message = $this->lang['new_patreon_widget_pointer_message_for_pp_users'];		
		}
		
		$p['xyz140'] = array(
			'target' => '#menu-appearance',
			'options' => array(
				'content' => sprintf( '<h3> %s </h3> <p> %s </p>',
					$this->lang['new_patreon_widget_pointer_title'],
					$widget_pointer_message
				),
				'position' => array( 'edge' => 'top', 'align' => 'middle' )
			)
		);
		return $p;
	}
	
	public static function check_plugin_activation_date_for_existing_installs_p() {
	
		// Checks if plugin first activation date is saved for existing installs. Its here for backwards compatibility for existing installs before this version (2.1.1), and in case this meta info is lost in the db for any reason
		
		$plugin_first_activated = get_option( 'cb_p6_first_activated', 'NONE' );

		if ( $plugin_first_activated == 'NONE' ) {
			// If no date was set, set it to 0. This will mark existing installs
			update_option( 'cb_p6_first_activated', 0 );
		}
		
	}
	
	
	public function check_days_after_last_non_system_notice_p( $days ) {
		// Calculates if $days many days passed after last non system notice was showed. Used in deciding if and when to show admin wide notices
		
		$last_non_system_notice_shown_date = get_option( 'cb_p6_last_non_system_notice_shown_date', 0 );
		
		// Calculate if $days days passed since last notice was shown
		if ( ( time() - $last_non_system_notice_shown_date ) > ( $days * 24 * 3600 ) ) {
			// More than $days days. Set flag
			return true;
		}

		return false;
		
	}
	
	
	public function check_days_after_last_system_notice_p( $days ) {
		// Calculates if $days many days passed after last non system notice was showed. Used in deciding if and when to show admin wide notices
		
		$last_non_system_notice_shown_date = get_option( 'cb_p6_last_system_notice_shown_date', 0 );
		
		// Calculate if $days days passed since last notice was shown
		if ( ( time() - $last_non_system_notice_shown_date ) > ( $days * 24 * 3600 ) ) {
			// More than $days days. Set flag
			return true;
		}

		return false;
		
	}

	public function calculate_days_after_first_activation_p( $days ) {
		
		// Used to calculate days passed after first plugin activation. 
		
		$plugin_first_activated   = get_option( 'cb_p6_first_activated', 0 );
				
		// Calculate if $days days passed since last notice was shown		
		if ( ( time() - $plugin_first_activated ) > ( $days * 24 * 3600 ) ) {
			// More than $days days. Set flag
			return true;
		}

		return false;
			
	}
	
	public function has_existing_install_data_p()
	{
		$sentinel = '__CB_P6_MISSING__';

		if(get_option('cb_p6_first_activated', $sentinel) !== $sentinel)
		{
			return true;
		}

		if(get_option('cb_p6_options', $sentinel) !== $sentinel)
		{
			return true;
		}

		if(get_option('cb_p6_lang_en-US', $sentinel) !== $sentinel)
		{
			return true;
		}

		return false;
	}

	public function maybe_queue_existing_install_notice_p()
	{
		$sentinel = '__CB_P6_MISSING__';

		if(get_option('cb_p6_install_notice_baseline', $sentinel) !== $sentinel)
		{
			return;
		}

		if($this->has_existing_install_data_p())
		{
			update_option('cb_p6_existing_install_notice_eligible', 1);

			if(!get_option('cb_p6_existing_install_notice_dismissed', false) AND !$this->check_plugin_exists('patron-plugin-pro'))
			{
				update_option('cb_p6_existing_install_notice_pending', 1);
			}
		}

		update_option('cb_p6_install_notice_baseline', $this->internal['version']);
	}

	public function should_show_existing_install_notice_p($current_screen)
	{
		if(!current_user_can('manage_options'))
		{
			return false;
		}

		if(!get_option('cb_p6_existing_install_notice_pending', false))
		{
			return false;
		}

		if(get_option('cb_p6_existing_install_notice_dismissed', false))
		{
			return false;
		}

		if(is_object($current_screen) AND isset($current_screen->id) AND $current_screen->id == 'plugins')
		{
			return false;
		}

		if($this->check_plugin_exists('patron-plugin-pro'))
		{
			return false;
		}

		return true;
	}

	public function get_member_plugin_pro_notice_html_p($context = '30_day', $notice_id = 'cb_p6_member_plugin_pro_pitch')
	{
		if($context == 'existing_install')
		{
			$notice_url = 'https://codebard.com/member-plugin-pro-for-patreon?utm_content=cb_p6_admin_notice_member_plugin_pro_patreon_enabled_in_the_existing_install_notice&utm_medium=patron_button_and_widgets_plugin&utm_campaign=member_plugin_pro&utm_term=&utm_source=wp_admin';
			$notice_heading = 'You can now use the new style Patreon button and add  Ko-fi and Buy Me a Coffee buttons';
			$notice_body = '
			Your Patron Button & Widgets Plugin now has the <a href="' . esc_url( admin_url( 'admin.php?page=settings_cb_p6&cb_p6_tab=quickstart' ) ) . '" target="_blank">new style Patreon button</a> that you can use on your website, alongside a supporter block that allows you to add Patreon and other support buttons to block themes and pages. It also brings <a href="' . esc_url( admin_url( 'admin.php?page=settings_cb_p6&cb_p6_tab=providers' ) ) . '" target="_blank">Ko-fi and Buy Me a Coffee buttons</a> of different styles if you choose to add them. 
<br><br>
			Moreover, if you upgrade to the premium version of the plugin, <a href="https://codebard.com/member-plugin-pro-for-patreon?utm_content=cb_p6_admin_notice_existing_install_body_member_plugin_pro&utm_medium=patron_button_and_widgets_plugin&utm_campaign=member_plugin_pro&utm_term=&utm_source=wp_admin" target="_blank">Member Plugin Pro</a>, you can now use 7 monetization methods not available on patreon.com and add on-site memberships & payments and private podcasting to your website. <a href="https://codebard.com/member-plugin-pro-for-patreon?utm_content=cb_p6_admin_notice_existing_install_body_check_it_out&utm_medium=patron_button_and_widgets_plugin&utm_campaign=member_plugin_pro&utm_term=&utm_source=wp_admin" target="_blank">Check it out here</a>.

		';
		}
		else
		{
			if($this->show_patreon_button_p())
			{
				$notice_url = 'https://codebard.com/member-plugin-pro-for-patreon?utm_content=cb_p6_admin_notice_member_plugin_pro_patreon_enabled_in_the_30_day_admin_notice&utm_medium=patron_button_and_widgets_plugin&utm_campaign=member_plugin_pro&utm_term=&utm_source=wp_admin';
				$notice_heading = 'Upgrade your Patron Button & Widgets Plugin to Member Plugin Pro and increase your Patreon income with features not available at Patreon!';
				$notice_body = 'Use <b>7 new monetization methods not available at patreon.com</b> to turn more visitors into patrons! Automatically sync your Patreon posts to your site, allow your users to login with Patreon, give them VIP and custom $ memberships, and even run on-site memberships and private podcasts side-by-side with Patreon!';
			}
			else
			{
				$notice_url = 'https://codebard.com/member-plugin-pro?utm_content=cb_p6_admin_notice_member_plugin_pro_providers_in_the_30_day_admin_notice&utm_medium=patron_button_and_widgets_plugin&utm_campaign=member_plugin_pro&utm_term=&utm_source=wp_admin';
				$notice_heading = 'Don&rsquo;t stop at tips. Upgrade your Patron Button & Widgets Plugin to Member Plugin Pro to add on-site memberships, member-only posts, private podcasts to your WordPress site.';
				$notice_body = 'Keep your Ko-fi, Buy Me a Coffee, or custom support buttons and give your audience a simple way to become recurring members on your site. Use <b>7 monetization methods not available on any platform</b> to increase your membership income! Add private podcasts to your WordPress site!';
			}
		}

		return '<div class="notice notice-success is-dismissible cb_p6_notice" id="'.esc_attr($notice_id).'"><p><div style="display: flex; flex-wrap: wrap; flex-direction: row;"><a href="'.esc_url($notice_url).'" target="_blank"><img class="addon_upsell" src="'.esc_url($this->internal['plugin_url'].'images/patron_plugin_pro.png').'" style="width:192px; height: auto; margin: 10px; margin-right: 20px;" alt="Member Plugin Pro" /></a><div style="max-width: 1200px; width: 100%;"><div style="max-width:1200px; width: auto; float:left; display:inline-box"><h2 style="margin-top: 0px; font-size: 150%; font-weight: bold;">'.wp_kses_post($notice_heading).'</h2></div><div style="width:100%; font-size: 125% !important;clear:both; ">'.wp_kses_post($notice_body).'<br /><br /><a href="'.esc_url($notice_url).'" target="_blank">Check out all features here</a></div></div></div></p></div>';
	}

	public function admin_notices_p() {


		$current_page = isset( $_REQUEST['page'] ) ? sanitize_text_field( $_REQUEST['page'] ) : '';
		if ( $current_page == 'patreon_wordpress_setup_wizard' ) {
			return;
		}

		if ( isset( $this->opt['setup_is_being_done'] ) AND $this->opt['setup_is_being_done'] ) {
			return;
		}

		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		// Wp org wants non-error / non-functionality related notices to be shown infrequently and one per admin-wide page load, and be dismissable permanently.

		$already_showed_non_system_notice = false;
		$current_screen = get_current_screen();

		// One-time notice for installations that existed before this release. It has its own dismissal state and takes priority for this request.
		if($this->should_show_existing_install_notice_p($current_screen))
		{
			echo $this->get_member_plugin_pro_notice_html_p('existing_install', 'cb_p6_existing_install_notice');

			$GLOBALS['member_plugin_pro_pitch_being_shown'] = true;
			return;
		}

		$member_plugin_pro_pitch_shown = get_option( 'member_plugin_pro_pitch_shown', false );

		// The Member Plugin Pro upsell must be admin wide, permanently dismissable, and must not appear in plugin manager page in admin

		if( !$member_plugin_pro_pitch_shown AND !get_option('cb_p6_existing_install_notice_eligible', false) AND !$this->check_plugin_exists('patron-plugin-pro') AND $current_screen->id != 'plugins' AND ( ($this->check_days_after_last_non_system_notice( 7 ) AND $this->calculate_days_after_first_activation( 30 ) ) ) AND !$already_showed_non_system_notice AND !isset($GLOBALS['member_plugin_pro_pitch_being_shown']) ) {

			echo $this->get_member_plugin_pro_notice_html_p('30_day', 'cb_p6_member_plugin_pro_pitch');

			$already_showed_non_system_notice = true;
			$GLOBALS['member_plugin_pro_pitch_being_shown'] = true;

		}

	}

	public function check_plugin_exists_p( $plugin_dir ) {

		// Simple function to check if a plugin is installed (may be active, or not active) in the WP instalation
		
		// Plugin dir is the wp's plugin dir together with the plugin's dir

		if ( file_exists( WP_PLUGIN_DIR . '/' . $plugin_dir ) ) {
			return true;
		}
	}	
	public function dismiss_admin_notice_p() {
		
		if( !( is_admin() && current_user_can( 'manage_options' ) ) ) {
			return;
		}
		
		// Mapping what comes from REQUEST to a given value avoids potential security problems and allows custom actions depending on notice

		$notice_id = isset( $_REQUEST['notice_id'] ) ? sanitize_text_field( $_REQUEST['notice_id'] ) : '';
		if ( $notice_id == 'cb_p6_existing_install_notice' ) {
			update_option( 'cb_p6_existing_install_notice_dismissed', true);
			delete_option( 'cb_p6_existing_install_notice_pending' );
			$this->set_last_non_system_notice_shown_date();
		}
		if ( $notice_id == 'cb_p6_member_plugin_pro_pitch' ) {
			
			update_option( 'member_plugin_pro_pitch_shown', true);
			
			// Set the last notice shown date
			$this->set_last_non_system_notice_shown_date();
		}
		
		
	}
	
	public function set_last_non_system_notice_shown_date_p() {
		
		// Sets the last non system notice shown date to now whenever called. Used for decicing when to show admin wide notices that are not related to functionality. 
		
		update_option( 'cb_p6_last_non_system_notice_shown_date', time() );
			
	}
	public function set_last_system_notice_shown_date_p() {
		
		// Sets the last non system notice shown date to now whenever called. Used for decicing when to show admin wide notices that are not related to functionality. 
		
		update_option( 'cb_p6_system_notice_shown_date', time() );
			
	}
	
}

$cb_p6 = cb_p6_plugin::get_instance();

function cb_p6_get()
{

	// This function allows any plugin to easily retieve this plugin object
	return cb_p6_plugin::get_instance();

}

?>
