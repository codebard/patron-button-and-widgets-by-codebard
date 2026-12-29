<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

$setup_mode = isset($_REQUEST['setup_mode']) ? sanitize_text_field($_REQUEST['setup_mode']) : 'patreon';
if(!in_array($setup_mode, array('patreon', 'providers', 'skip'), true))
{
    $setup_mode = 'patreon';
}

?>

<?php if(!isset($_REQUEST['setup_stage'])){ ?>
<dialog class="<?php echo esc_attr($this->internal['prefix']);?>setup_modal" id="<?php echo esc_attr($this->internal['prefix']);?>setup_modal" aria-label="Patreon Button & Plugin setup">
    <button type="button" class="<?php echo esc_attr($this->internal['prefix']);?>setup_modal_close" aria-label="Close">&times;</button>
<?php } else { ?>
<div class="<?php echo esc_attr($this->internal['prefix']);?>setup_modal">
<?php } ?>

    <div style="font-size:175%;font-weight:bold;margin-top:30px;display:inline-table;width:100%;">Patreon Button & Plugin by <a href="https://codebard.com/?utm_content=cb_p6_setup_modal_brand_logo&utm_medium=patron_button_and_widgets_plugin&utm_campaign=patron_button_widgets_plugin&utm_term=&utm_source=wp_admin" target="_blank"><img src="<?php echo esc_url($this->internal['plugin_url']); ?>images/codebard_very_small.png"></a> is almost ready!</div>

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
            $_REQUEST['site_account']=isset($this->opt['quickstart']['site_account']) ? $this->opt['quickstart']['site_account'] : '';
        }
        
        // Quotes, tags are not allowable or usable in site account names or urls
        $_REQUEST['site_account'] = str_replace('"', "", $_REQUEST['site_account']);
        $_REQUEST['site_account'] = str_replace("'", "", $_REQUEST['site_account']);
        $_REQUEST['site_account'] = str_replace("<", "", $_REQUEST['site_account']);
        $_REQUEST['site_account'] = str_replace(">", "", $_REQUEST['site_account']);
        // Extra sanitization
        $_REQUEST['site_account'] = esc_attr(sanitize_text_field($_REQUEST['site_account']));

        $setup_provider_values = array('kofi' => '', 'buymeacoffee' => '', 'custom_url' => '');
        $setup_provider_fields = array('kofi' => 'site_account', 'buymeacoffee' => 'site_account', 'custom_url' => 'url');

        if(isset($_REQUEST['setup_providers']) AND is_array($_REQUEST['setup_providers']))
        {
            foreach($setup_provider_values as $provider_id => $unused)
            {
                if(isset($_REQUEST['setup_providers'][$provider_id]))
                {
                    $setup_provider_values[$provider_id] = sanitize_text_field($_REQUEST['setup_providers'][$provider_id]);
                }
            }
        }

        foreach($setup_provider_values as $provider_id => $value)
        {
            if($value == '' AND isset($setup_provider_fields[$provider_id]) AND isset($this->opt['providers'][$provider_id][$setup_provider_fields[$provider_id]]))
            {
                $setup_provider_values[$provider_id] = $this->opt['providers'][$provider_id][$setup_provider_fields[$provider_id]];
            }
        }
    ?>

    <form method="post" action="<?php echo esc_url($this->internal['admin_url'].'admin.php?page=settings_'.$this->internal['id']); ?>">

        <div style="font-size:150%;font-weight:bold;margin-top:30px;margin-bottom:15px;display:inline-table;width:100%;">Just choose how you want to accept support:</div>

        <div style="font-size:125%;font-weight:bold;margin-top:0px;margin-bottom:15px;display:inline-table;width:100%;line-height:1.5;">
            <label><input type="radio" name="setup_mode" value="patreon"<?php echo ($setup_mode == 'patreon' ? ' CHECKED' : ''); ?>> I use Patreon</label><br>
            <label><input type="radio" name="setup_mode" value="providers"<?php echo ($setup_mode == 'providers' ? ' CHECKED' : ''); ?>> I don't use Patreon - set up Ko-fi, Buy Me a Coffee, or a custom support link</label><br>
            <label><input type="radio" name="setup_mode" value="skip"<?php echo ($setup_mode == 'skip' ? ' CHECKED' : ''); ?>> Skip setup for now - I'll configure buttons later</label>
        </div>

        <div id="cb_p6_setup_patreon_fields" style="display:<?php echo ($setup_mode == 'patreon' ? 'block' : 'none'); ?>;">
            <div style="font-size:150%;font-weight:bold;margin-top:10px;margin-bottom:15px;">Enter your Patreon profile address or account name:</div>
            <?php $site_account = isset($_REQUEST['site_account']) ? sanitize_text_field($_REQUEST['site_account']) : ''; ?>
            <input type="text" style="max-width : 700px;width:100%;font-size:150%;" name="site_account" id="site_account_setup" value="<?php echo esc_attr($site_account); ?>" onfocus="if(this.value == '<?php echo esc_js($site_account); ?>') {this.value=''}" onblur="if(this.value == ''){this.value ='<?php echo esc_js($site_account); ?>'}">
        </div>

        <div id="cb_p6_setup_provider_fields" style="display:<?php echo ($setup_mode == 'providers' ? 'block' : 'none'); ?>;">
            <div style="font-size:150%;font-weight:bold;margin-top:10px;margin-bottom:15px;">Enter a username or URL for at least one platform, or choose "Skip Patreon for now" above:</div>
            <div style="font-size:125%;font-weight:bold;margin-top:10px;">Ko-fi username:</div>
            <input type="text" style="max-width : 700px;width:100%;font-size:125%;margin-bottom:10px;" name="setup_providers[kofi]" value="<?php echo esc_attr($setup_provider_values['kofi']); ?>" aria-label="Ko-fi username">
            <div style="font-size:125%;font-weight:bold;margin-top:10px;">Buy Me a Coffee username:</div>
            <input type="text" style="max-width : 700px;width:100%;font-size:125%;margin-bottom:10px;" name="setup_providers[buymeacoffee]" value="<?php echo esc_attr($setup_provider_values['buymeacoffee']); ?>" aria-label="Buy Me a Coffee username">
            <div style="font-size:125%;font-weight:bold;margin-top:10px;">Custom support URL:</div>
            <input type="text" style="max-width : 700px;width:100%;font-size:125%;margin-bottom:10px;" name="setup_providers[custom_url]" value="<?php echo esc_attr($setup_provider_values['custom_url']); ?>" aria-label="Custom support URL">
        </div>

        <input type="submit" style="font-size:150%;margin-top:8px;" value="Save and continue">

    <input type="hidden" name="<?php echo esc_attr($this->internal['id']);?>_action" value="dud">
    <input type="hidden" name="setup_stage" value="1">
    <input type="hidden" name="cb_plugins_nonce_setup_wizard" value="<?php echo esc_attr(wp_create_nonce('cb_plugins_nonce_setup_wizard')); ?>">
    </form>

    <div style="font-size:125%;font-weight:bold;margin-top:30px;margin-bottom:15px;display:inline-table;width:100%;">If you don't know how to do that, <a href="https://codebard.com/patreon-button-and-plugin-how-to-find-your-profile-address-or-account-name?utm_content=cb_p6_setup_modal_profile_guide&utm_medium=patron_button_and_widgets_plugin&utm_campaign=patron_button_widgets_plugin&utm_term=&utm_source=wp_admin" target="_blank">click here to read the guide</a> - its easy!</div>

    <div style="font-size:110%;font-weight:bold;margin-top:8px;margin-bottom:15px;display:inline-table;width:100%;color:#555555;">Note: You can turn on and configure Patreon, Ko-fi, Buy Me a Coffee, custom link buttons, decide which of them to use and choose their styles later in the plugin settings (Providers tab).</div>

<?php if(!isset($_REQUEST['setup_stage'])){ ?>
</dialog>
<?php } else { ?>
</div>
<?php } ?>

<?php


?>
