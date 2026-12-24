<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

$tab=isset($_REQUEST[$this->internal['prefix'].'tab']) ? sanitize_text_field($_REQUEST[$this->internal['prefix'].'tab']) : 'providers';

echo wp_kses($this->do_admin_settings_form_header($tab), $this->internal['form_kses_allowed']);

$providers = cb_p6_get_providers();
?>
<h3>Support Platforms</h3>
The Patreon button continues to use the existing settings on the Quickstart, Post Button and Sidebar Widgets tabs. Additional support platforms can each be shown by turning them on below. Their settings are stored separately and do not change any Patreon settings.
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
Show <?php echo esc_html($provider['label']); ?> button?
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
<?php
if(isset($provider['button_styles']) AND is_array($provider['button_styles']) AND count($provider['button_styles'])>0)
{
$button_style = isset($this->opt['providers'][$provider_id]['button_style']) ? $this->opt['providers'][$provider_id]['button_style'] : '';
if(!isset($provider['button_styles'][$button_style]))
{
$button_style_keys = array_keys($provider['button_styles']);
$button_style = $button_style_keys[0];
}
?>
Button style:<br><br>
<?php
foreach($provider['button_styles'] as $style_key => $style_def)
{
$style_checked = '';
if($style_key == $button_style)
{
$style_checked = ' CHECKED';
}
?>
<label style="display:inline-block;margin:0 15px 10px 0;vertical-align:top;text-align:center;">
<input type="radio" name="opt[providers][<?php echo esc_attr($provider_id); ?>][button_style]" value="<?php echo esc_attr($style_key); ?>"<?php echo $style_checked; ?> aria-label="<?php echo esc_attr($style_def['label']); ?>"> <?php echo esc_html($style_def['label']); ?>
<?php if(isset($style_def['file']) AND $style_def['file'] != ''){ ?>
<br><img src="<?php echo esc_url($this->internal['plugin_url'].'images/'.$style_def['file']); ?>" style="max-width:120px;height:auto;display:block;margin:4px auto 0;" alt="<?php echo esc_attr($style_def['label']); ?>">
<?php } ?>
</label>
<?php
}
?>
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
