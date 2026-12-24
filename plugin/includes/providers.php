<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/**
 * Returns the available support platform providers.
 *
 * Third party plugins and addons can add or modify providers using the
 * cb_p6_providers filter.
 */
function cb_p6_get_providers()
{
$providers = array(

'patreon' => array(
'label' => 'Patreon',
'type' => 'patreon',
'user_meta_key' => 'patreon_user',
'default_label' => 'Become a Patron',
),

'kofi' => array(
'label' => 'Ko-fi',
'type' => 'profile',
'user_meta_key' => 'kofi_user',
'url_prefix' => 'https://ko-fi.com/',
'default_label' => 'Support on Ko-fi',
'button_styles' => array(
'support_dark' => array('label' => 'Support me on Ko-fi - Dark', 'file' => 'support_me_on_kofi_dark.png'),
'support_red' => array('label' => 'Support me on Ko-fi - Red', 'file' => 'support_me_on_kofi_red.png'),
'support_blue' => array('label' => 'Support me on Ko-fi - Blue', 'file' => 'support_me_on_kofi_blue.png'),
'support_beige' => array('label' => 'Support me on Ko-fi - Beige', 'file' => 'support_me_on_kofi_beige.png'),
'badge_dark' => array('label' => 'Badge - Dark', 'file' => 'support_me_on_kofi_badge_dark.png'),
'badge_red' => array('label' => 'Badge - Red', 'file' => 'support_me_on_kofi_badge_red.png'),
'badge_blue' => array('label' => 'Badge - Blue', 'file' => 'support_me_on_kofi_badge_blue.png'),
'badge_beige' => array('label' => 'Badge - Beige', 'file' => 'support_me_on_kofi_badge_beige.png'),
),
),

'buymeacoffee' => array(
'label' => 'Buy Me a Coffee',
'type' => 'profile',
'user_meta_key' => 'buymeacoffee_user',
'url_prefix' => 'https://www.buymeacoffee.com/',
'default_label' => 'Buy me a coffee',
'button_styles' => array(
'yellow' => array('label' => 'Buy me a coffee - Yellow', 'file' => 'bmc_button_yellow.png'),
'black' => array('label' => 'Buy me a coffee - Black', 'file' => 'bmc_button_black.png'),
'blue' => array('label' => 'Buy me a coffee - Blue', 'file' => 'bmc_button_blue.png'),
'green' => array('label' => 'Buy me a coffee - Green', 'file' => 'bmc_button_green.png'),
'orange' => array('label' => 'Buy me a coffee - Orange', 'file' => 'bmc_button_orange.png'),
'red' => array('label' => 'Buy me a coffee - Red', 'file' => 'bmc_button_red.png'),
'violet' => array('label' => 'Buy me a coffee - Violet', 'file' => 'bmc_button_violet.png'),
'white' => array('label' => 'Buy me a coffee - White', 'file' => 'bmc_button_white.png'),
),
),

'custom_url' => array(
'label' => 'Custom URL',
'type' => 'url',
'default_label' => 'Support us',
),

);

return apply_filters( 'cb_p6_providers', $providers );
}
