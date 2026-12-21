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
),

'buymeacoffee' => array(
'label' => 'Buy Me a Coffee',
'type' => 'profile',
'user_meta_key' => 'buymeacoffee_user',
'url_prefix' => 'https://www.buymeacoffee.com/',
'default_label' => 'Buy me a coffee',
),

'custom_url' => array(
'label' => 'Custom URL',
'type' => 'url',
'default_label' => 'Support us',
),

);

return apply_filters( 'cb_p6_providers', $providers );
}
