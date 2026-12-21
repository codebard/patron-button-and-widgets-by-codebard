<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

$tab=isset($_REQUEST[$this->internal['prefix'].'tab']) ? sanitize_text_field($_REQUEST[$this->internal['prefix'].'tab']) : 'providers';

echo wp_kses($this->do_admin_settings_form_header($tab), $this->internal['form_kses_allowed']);

$providers = cb_p6_get_providers();

$selected_provider = isset($this->opt['quickstart']['provider']) ? $this->opt['quickstart']['provider'] : 'patreon';

if(!isset($providers[$selected_provider]))
{
$selected_provider = 'patreon';
}
?>
<h3>Support Platform</h3>
Choose which support platform the button under posts and the sidebar widgets should link to. Patreon is the default. Accounts can be set per author in the author's WordPress profile, or site-wide below.
<br><br>
<select name="opt[quickstart][provider]" aria-label="Support platform">
<?php
foreach($providers as $provider_id => $provider)
{
$selected = '';

if($provider_id == $selected_provider)
{
$selected = ' selected';
}

echo '<option value="'.esc_attr($provider_id).'"'.$selected.'>'.esc_html($provider['label']).'</option>';
}
?>
</select>
<br><br>
<?php
foreach($providers as $provider_id => $provider)
{
if($provider_id == 'patreon')
{
continue;
}

$site_account = isset($this->opt['providers'][$provider_id]['site_account']) ? $this->opt['providers'][$provider_id]['site_account'] : '';
$custom_url = isset($this->opt['providers'][$provider_id]['url']) ? $this->opt['providers'][$provider_id]['url'] : '';
$button_label = isset($this->opt['providers'][$provider_id]['button_label']) ? $this->opt['providers'][$provider_id]['button_label'] : '';
$default_label = isset($provider['default_label']) ? $provider['default_label'] : '';
?>
<h3><?php echo esc_html($provider['label']); ?></h3>
<?php
if($provider['type'] == 'url')
{
?>
URL to send visitors to:<br>
<input type="text" style="width : 500px" name="opt[providers][<?php echo esc_attr($provider_id); ?>][url]" value="<?php echo esc_attr($custom_url); ?>" aria-label="<?php echo esc_attr($provider['label']); ?> URL">
<br><br>
<?php
}
else
{
?>
Site's <?php echo esc_html($provider['label']); ?> username:<br>
<input type="text" style="width : 500px" name="opt[providers][<?php echo esc_attr($provider_id); ?>][site_account]" value="<?php echo esc_attr($site_account); ?>" aria-label="<?php echo esc_attr($provider['label']); ?> username">
<br><br>
<?php
}
?>
Button text (leave empty for default: <?php echo esc_html($default_label); ?>):<br>
<input type="text" style="width : 500px" name="opt[providers][<?php echo esc_attr($provider_id); ?>][button_label]" value="<?php echo esc_attr($button_label); ?>" aria-label="<?php echo esc_attr($provider['label']); ?> button text">
<br><br>
<?php
}

echo wp_kses($this->do_admin_settings_form_footer($tab), $this->internal['form_kses_allowed']);

?>
