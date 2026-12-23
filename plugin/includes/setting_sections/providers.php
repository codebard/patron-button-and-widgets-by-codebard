<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

$tab=isset($_REQUEST[$this->internal['prefix'].'tab']) ? sanitize_text_field($_REQUEST[$this->internal['prefix'].'tab']) : 'providers';

echo wp_kses($this->do_admin_settings_form_header($tab), $this->internal['form_kses_allowed']);

$providers = cb_p6_get_providers();
?>
<h3>Support Platforms</h3>
The Patreon button continues to use the existing settings on the Quickstart, Post Button and Sidebar Widgets tabs. Additional support platforms can each be shown alongside the Patreon button by turning them on below. Their settings are stored separately and do not change any Patreon settings.
<br><br>
<?php
foreach($providers as $provider_id => $provider)
{
if($provider_id == 'patreon')
{
continue;
}

$show = isset($this->opt['providers'][$provider_id]['show']) ? $this->opt['providers'][$provider_id]['show'] : 'no';
$show_yes = '';
$show_no = '';

if($show == 'yes')
{
$show_yes = ' CHECKED';
}
else
{
$show_no = ' CHECKED';
}

$site_account = isset($this->opt['providers'][$provider_id]['site_account']) ? $this->opt['providers'][$provider_id]['site_account'] : '';
$custom_url = isset($this->opt['providers'][$provider_id]['url']) ? $this->opt['providers'][$provider_id]['url'] : '';
$button_label = isset($this->opt['providers'][$provider_id]['button_label']) ? $this->opt['providers'][$provider_id]['button_label'] : '';
$default_label = isset($provider['default_label']) ? $provider['default_label'] : '';
?>
<h3><?php echo esc_html($provider['label']); ?></h3>
Show <?php echo esc_html($provider['label']); ?> button alongside the Patreon button?
<br><br>
Yes <input type="radio" name="opt[providers][<?php echo esc_attr($provider_id); ?>][show]" value="yes"<?php echo $show_yes; ?> aria-label="Yes">
No <input type="radio" name="opt[providers][<?php echo esc_attr($provider_id); ?>][show]" value="no"<?php echo $show_no; ?> aria-label="No">
<br><br>
<?php
if(isset($provider['type']) AND $provider['type'] == 'url')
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
