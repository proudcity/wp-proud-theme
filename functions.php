<?php

use Proud\Theme\Customizer;


include_once __DIR__ . '/so-pagebuilder/so-pagebuilder.php';

/**
 * Proud includes
 *
 * The $lib_includes array determines the code library included in your theme.
 * Add or remove files to the array as needed. Supports child theme overrides.
 *
 * Please note that missing files will produce a fatal error.
 *
 * @link https://github.com/roots/lib/pull/1042
 */
$proud_includes = [
  'lib/assets.php',    // Scripts and stylesheets
  'lib/extras.php',    // Custom functions
  'lib/setup.php',     // Theme setup
  'lib/titles.php',    // Page titles
  'lib/wrapper.php',   // Theme wrapper class
  'lib/customizer.php' // Theme customizer
];

foreach ($proud_includes as $file) {
  if (!$filepath = locate_template($file)) {
    trigger_error(sprintf(__('Error locating %s for inclusion', 'proud'), $file), E_USER_ERROR);
  }

  require_once $filepath;
}
unset($file, $filepath);

function proud_customize_register($wp_customize)
{
  // Settings
  $wp_customize->add_setting('color_topnav', array(
    'default' => '#000000',
    'transport' => 'refresh',
    'sanitize_callback' => 'sanitize_hex_color',
  ));
  $wp_customize->add_setting('color_nav_topbar', array(
    'default' => get_theme_mod('color_topnav', '#000000'),
    'transport' => 'refresh',
    'sanitize_callback' => 'sanitize_hex_color',
  ));
  $wp_customize->add_setting('color_link', array(
    'default' => '#0071bc',
    'transport' => 'refresh',
    'sanitize_callback' => 'sanitize_hex_color',
  ));
  $wp_customize->add_setting('color_highlight', array(
    'default' => '#000000',
    'transport' => 'refresh',
    'sanitize_callback' => 'sanitize_hex_color',
  ));
  $wp_customize->add_setting('color_secondary', array(
    'default' => get_theme_mod('color_topnav', '#000000'),
    'transport' => 'refresh',
    'sanitize_callback' => 'sanitize_hex_color',
  ));
  $wp_customize->add_setting('color_footer', array(
    'default' => '#333333',
    'transport' => 'refresh',
    'sanitize_callback' => 'sanitize_hex_color',
  ));
  $wp_customize->add_setting('color_footer_actions', array(
    'default' => '#FFFFFF',
    'transport' => 'refresh',
    'sanitize_callback' => 'sanitize_hex_color',
  ));
  $wp_customize->add_setting('color_action_button', array(
    'default' => '#e49c11',
    'transport' => 'refresh',
    // WP_Customize_Color_Control is a JS picker only. Without a
    // sanitize_callback the POSTed value is stored verbatim, and it is
    // interpolated into <style> blocks by the icon-link and cta-button
    // widgets and the Gravity Forms submit button override.
    'sanitize_callback' => 'sanitize_hex_color',
  ));

  // Controls
  $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'color_topnav', array(
    'label' => __('Main nav color', 'proud'),
    'section' => 'colors',
    'settings' => 'color_topnav',
  )));
  // Don't show topbar setting unless enabled
  if (get_theme_mod('proud_topbar_enable', false)) {
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'color_nav_topbar', array(
      'label'    => __('Topbar color', 'proud'),
      'section'  => 'colors',
      'settings' => 'color_nav_topbar',
    )));
  }
  $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'color_link', array(
    'label' => __('Link color', 'proud'),
    'section' => 'colors',
    'settings' => 'color_link',
  )));
  $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'color_highlight', array(
    'label' => __('Primary color', 'proud'),
    'section' => 'colors',
    'settings' => 'color_highlight',
  )));
  $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'color_secondary', array(
    'label' => __('Secondary color', 'proud'),
    'section' => 'colors',
    'settings' => 'color_secondary',
  )));
  $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'color_footer_actions', array(
    'label' => __('Footer actions bar color', 'proud'),
    'section' => 'colors',
    'settings' => 'color_footer_actions',
  )));
  $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'color_footer', array(
    'label' => __('Footer color', 'proud'),
    'section' => 'colors',
    'settings' => 'color_footer',
  )));
  $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'color_action_button', array(
    'label' => __('Action Button Color', 'proud'),
    'section' => 'colors',
    'settings' => 'color_action_button',
  )));

  // Background modifications
  $wp_customize->add_setting('color_background', array(
    'default' => '#FFFFFF',
    'transport' => 'refresh',
    'sanitize_callback' => 'sanitize_hex_color',
  ));
  $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'color_background', array(
    'label' => __('Background color', 'proud'),
    'section' => 'colors',
    'settings' => 'color_background',
  )));
  $wp_customize->add_setting('background_image', array(
    'sanitize_callback' => 'esc_url_raw',
  ));
  $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'background_image', array(
    'label' => __('Background Image', 'proud'),
    'section' => 'colors',
    'settings' => 'background_image',
    'description' => __('Background image for the page.', 'proud'),
  )));

  // Logo
  $wp_customize->add_setting('proud_logo');
  $wp_customize->add_setting('proud_logo_id');
  $wp_customize->add_setting('proud_logo_includes_title');
  // Old URL based logo
  $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'proud_logo', array(
    'label' => __('Logo', 'proud'),
    'section' => 'title_tagline',
    'settings' => 'proud_logo',
    'description' => __('The logo appears in the header and footer and should have a transparent background. Check the box below if you would not like the site title to appear next to the logo.', 'proud'),
  )));
  // New MediaID-based logo
  $wp_customize->add_control(new WP_Customize_Media_Control($wp_customize, 'proud_logo_id', array(
    'label' => __('Logo', 'proud'),
    'section' => 'title_tagline',
    'settings' => 'proud_logo_id',
    'description' => __('The logo appears in the header and footer and should have a transparent background. Check the box below if you would not like the site title to appear next to the logo.', 'proud'),
  )));
  $wp_customize->add_control('proud_logo_includes_title', array(
    'label' => __('Logo includes site name', 'proud'),
    'section' => 'title_tagline',
    'settings' => 'proud_logo_includes_title',
    'type' => 'checkbox',
    'std' => '1'
  ));

  /**
   * Redefines the standard site_icon area which overrides
   * it and thus gives us control of the text so we can make it what we want
   *
   * @author Curtis
   * @since 2023.006.26
   */
  $wp_customize->add_control(
    new \WP_Customize_Site_Icon_Control(
      $wp_customize,
      'site_icon',
      array(
        'label'       => __('Site Icon'),
        'description' => sprintf(
          '<p>' . __('Site Icons, or <a href="https://help.proudcity.com/favicons-and-local-government-websites/" target="_blank">favicons</a>, are what you see in browser tabs, bookmark bars, and within the WordPress mobile apps.') . '</p>' .
            /* translators: %s: Site icon size in pixels. */
            '<p>' . __('Site Icons should be square and at least %s pixels.') . '</p>',
          '<strong>512 &times; 512</strong>'
        ),
        'section'     => 'title_tagline',
        'priority'    => 60,
        'height'      => 512,
        'width'       => 512,
      )
    )
  );


  // Top bar
  $wp_customize->add_section(
    'proud_topbar',
    array(
      'title'       => __('Top bar', 'proud'),
      //'description' => __( 'Enable the optional ProudCity Top Bar', 'proud' ),
      'priority'    => 20, //Determines what order this appears in
      'capability'  => 'edit_theme_options', //Capability needed to tweak
    )
  );

  // Fonts default lowercase for select keys
  $wp_customize->add_setting('proud_topbar_enable', array(
    'default' => false,
    'transport' => 'refresh',
  ));
  $wp_customize->add_setting('proud_topbar_logo', array());
  $wp_customize->add_setting('proud_topbar_title', array(
    'default' => '',
    'transport' => 'refresh',
  ));
  $wp_customize->add_setting('proud_topbar_link', array(
    'default' => '',
    'transport' => 'refresh',
  ));
  $wp_customize->add_setting('proud_topbar_title_attr', array(
    'default' => 'Home',
    'transport' => 'refresh',
  ));
  $wp_customize->add_setting('proud_topbar_action_icons', array(
    'default' => false,
    'transport' => 'refresh',
  ));

  $wp_customize->add_control('proud_topbar_enable', array(
    'label' => __('Show the Top Navigation Bar', 'proud'),
    'section' => 'proud_topbar',
    'settings' => 'proud_topbar_enable',
    'type' => 'checkbox',
    //'std' => '1'
  ));
  $wp_customize->add_control(new WP_Customize_Media_Control($wp_customize, 'proud_topbar_logo', array(
    'label' => __('Top Bar Logo', 'proud'),
    'section' => 'proud_topbar',
    'settings' => 'proud_topbar_logo',
    'description' => __('This optional logo appears in the top-left corner of the top bar. It is typically the city seal.', 'proud'),
  )));
  $wp_customize->add_control('proud_topbar_title', array(
    'label' => __('Top Bar title', 'proud'),
    'description' => __('Appears next to the logo on the left. Leave blank to hide.', 'proud'),
    'section' => 'proud_topbar',
    'settings' => 'proud_topbar_title',
    'type' => 'textfield',
  ));
  $wp_customize->add_control('proud_topbar_link', array(
    'label' => __('Top Bar link url', 'proud'),
    'description' => __('The URL to use as the link for the Top Bar title, if it is visible. Defaults to this site\'s homepage', 'proud'),
    'section' => 'proud_topbar',
    'settings' => 'proud_topbar_link',
    'type' => 'textfield',
  ));
  $wp_customize->add_control('proud_topbar_title_attr', array(
    'label' => __('Top Bar accessibility title', 'proud'),
    'description' => __('Appears in a tooltip when hovering over the title.', 'proud'),
    'section' => 'proud_topbar',
    'settings' => 'proud_topbar_title_attr',
    'type' => 'textfield',
  ));
  $wp_customize->add_control('proud_topbar_action_icons', array(
    'label' => __('Action Icons in Top Bar', 'proud'),
    'description' => __('Move the Action Icons (Search, Answers, etc) from the Primary Navigation to the Top Navigation Bar', 'proud'),
    'section' => 'proud_topbar',
    'settings' => 'proud_topbar_action_icons',
    'type' => 'checkbox',
    //'std' => '1'
  ));

  // If we're customizing and in preview, alter some stuff
  if ($wp_customize->is_preview() && ! is_admin()) {
    add_action('wp_footer', 'proud_customize_preview', 21);
  }





  // Fonts

  $wp_customize->add_section(
    'proud_fonts',
    array(
      'title'       => __('Fonts', 'proud'),
      'description' => __('Controls fonts for the ProudCity themes.', 'proud'),
      'priority'    => 20, //Determines what order this appears in
      'capability'  => 'edit_theme_options', //Capability needed to tweak
    )
  );

  // Fonts default lowercase for select keys
  $wp_customize->add_setting('proud_fonts_default', array(
    'default' => 'Lato',
    'sanitize_callback' => 'Proud\Theme\Customizer\customize_sanitize_select',
  ));
  $wp_customize->add_setting('proud_fonts_headings', array(
    'default' => 'Lato',
    'sanitize_callback' => 'Proud\Theme\Customizer\customize_sanitize_select',
  ));

  // Default font
  $wp_customize->add_control('proud_fonts_default', array(
    'label' => __('Default font', 'proud'),
    'section' => 'proud_fonts',
    'settings' => 'proud_fonts_default',
    'type' => 'select',
    'choices' => Customizer\customize_font_select(),
    'description' => __('Controls default font sitewide.', 'proud'),
  ));
  // Heading font
  $wp_customize->add_control('proud_fonts_headings', array(
    'label' => __('Headings font', 'proud'),
    'section' => 'proud_fonts',
    'settings' => 'proud_fonts_headings',
    'type' => 'select',
    'choices' => Customizer\customize_font_select(),
    'description' => __('Controls heading font (h1, h2, h3, h4, h5, h6) sitewide.', 'proud'),
  ));

  $wp_customize->add_setting('proud_fonts_headings_apply_topnav',     ['default' => false, 'sanitize_callback' => 'rest_sanitize_boolean']);
  $wp_customize->add_setting('proud_fonts_headings_apply_sidemenu',   ['default' => false, 'sanitize_callback' => 'rest_sanitize_boolean']);
  $wp_customize->add_setting('proud_fonts_headings_apply_breadcrumb', ['default' => false, 'sanitize_callback' => 'rest_sanitize_boolean']);
  $wp_customize->add_setting('proud_fonts_headings_apply_alertbar',   ['default' => false, 'sanitize_callback' => 'rest_sanitize_boolean']);
  $wp_customize->add_setting('proud_fonts_headings_apply_toolbar',    ['default' => false, 'sanitize_callback' => 'rest_sanitize_boolean']);

  $wp_customize->add_control('proud_fonts_headings_apply_topnav', array(
    'label'    => __('Apply headings font to top navigation', 'proud'),
    'section'  => 'proud_fonts',
    'settings' => 'proud_fonts_headings_apply_topnav',
    'type'     => 'checkbox',
  ));
  $wp_customize->add_control('proud_fonts_headings_apply_sidemenu', array(
    'label'    => __('Apply headings font to side menu', 'proud'),
    'section'  => 'proud_fonts',
    'settings' => 'proud_fonts_headings_apply_sidemenu',
    'type'     => 'checkbox',
  ));
  $wp_customize->add_control('proud_fonts_headings_apply_breadcrumb', array(
    'label'    => __('Apply headings font to breadcrumbs', 'proud'),
    'section'  => 'proud_fonts',
    'settings' => 'proud_fonts_headings_apply_breadcrumb',
    'type'     => 'checkbox',
  ));
  $wp_customize->add_control('proud_fonts_headings_apply_alertbar', array(
    'label'    => __('Apply headings font to alert bar', 'proud'),
    'section'  => 'proud_fonts',
    'settings' => 'proud_fonts_headings_apply_alertbar',
    'type'     => 'checkbox',
  ));
  $wp_customize->add_control('proud_fonts_headings_apply_toolbar', array(
    'label'    => __('Apply headings font to action toolbar (Translate, Search)', 'proud'),
    'section'  => 'proud_fonts',
    'settings' => 'proud_fonts_headings_apply_toolbar',
    'type'     => 'checkbox',
  ));

  // If we're customizing and in preview, alter some stuff
  if ($wp_customize->is_preview() && ! is_admin()) {
    add_action('wp_footer', 'proud_customize_preview', 21);
  }

  //    var_dump($wp_customize->get_section('proud_fonts'));

}

add_action('customize_register', 'proud_customize_register');

// Strip menus of all their css classes and change the active class to `active`
function wp_nav_menu_attributes_filter($classes)
{
  $classes = is_array($classes) ? array_intersect($classes, array('current-menu-item')) : '';
  return count($classes) ? array('active') : array();
}

add_filter('nav_menu_css_class', 'wp_nav_menu_attributes_filter', 100, 1);

/**
 * Enqueue Goverment font styles
 */
function proud_theme_add_gov_icon_styles()
{
  // Enqueue our css
  wp_register_style(
    'gov-icons/css',
    Proud\Theme\Assets\asset_path('fonts/govicons-master/css/govicons.min.css'),
    array()
  );
  wp_enqueue_style('gov-icons/css');
}

add_action('admin_enqueue_scripts', 'proud_theme_add_gov_icon_styles');

/**
 *  Adds additional goverment custom icons
 */
function proud_theme_icon_picker_options($options)
{
  $options['icons'] = [
    'gi-barcode',
    'gi-ruler',
    'gi-construction',
    'gi-fingerprint',
    'gi-nuclear-plant',
    'gi-radioactive',
    'gi-biohazard',
    'gi-microscope',
    'gi-dna',
    'gi-road-sign',
    'gi-road',
    'gi-road-barricade',
    'gi-submarine',
    'gi-radar',
    'gi-reticle-dot',
    'gi-reticle-crosshair',
    'gi-dogtags',
    'gi-medal-circle',
    'gi-medal-star',
    'gi-18F-logo',
    'gi-statue-of-liberty',
    'gi-liberty-bell',
    'gi-users',
    'gi-user-politician',
    'gi-shield-o',
    'gi-shield',
    'gi-us-shield',
    'gi-missile',
    'gi-satellite',
    'gi-drone',
    'gi-security-camera',
    'gi-textile',
    'gi-leaf',
    'gi-recycle',
    'gi-comment',
    'gi-comments',
    'gi-lightbulb',
    'gi-search',
    'gi-tools',
    'gi-book',
    'gi-script',
    'gi-clock-o',
    'gi-code',
    'gi-cloud-o',
    'gi-cloud',
    'gi-database',
    'gi-pie-chart',
    'gi-bar-chart',
    'gi-line-chart',
    'gi-briefcase',
    'gi-medkit',
    'gi-stethoscope',
    'gi-heartbeat',
    'gi-ship-front',
    'gi-bus-front',
    'gi-truck-front',
    'gi-truck',
    'gi-tank',
    'gi-helicopter',
    'gi-airplane',
    'gi-jet',
    'gi-gun',
    'gi-ammo',
    'gi-desktop',
    'gi-mobile',
    'gi-tablet',
    'gi-times',
    'gi-check',
    'gi-check-square-o',
    'gi-warning',
    'gi-ribbon',
    'gi-key',
    'gi-folder',
    'gi-folder-misc',
    'gi-table',
    'gi-tables',
    'gi-unlock',
    'gi-lock',
    'gi-gear',
    'gi-gears',
    'gi-money',
    'gi-usd',
    'gi-vote',
    'gi-us-tophat',
    'gi-elephant',
    'gi-donkey',
    'gi-balance',
    'gi-gavel',
    'gi-handshake',
    'gi-user-military',
    'gi-user-suit',
    'gi-user-student',
    'gi-user',
    'gi-presenter',
    'gi-file-word-o',
    'gi-file-excel-o',
    'gi-file-contract-o',
    'gi-file-text-o',
    'gi-file-text',
    'gi-file-o',
    'gi-file',
    'gi-id-card-o',
    'gi-id-card',
    'gi-dc-flag',
    'gi-dc-map',
    'gi-us-flag-wavy',
    'gi-us-flag-straight',
    'gi-us-map',
    'gi-globe',
    'gi-washington-monument',
    'gi-capitol',
    'gi-pentagon',
    'gi-building',
    'gi-540-fedapi',
    'gi-540-logo',
  ];
  $options['icon-prefix'] = 'gi';
  return $options;
}

add_filter('proud_form_icon_picker_options', 'proud_theme_icon_picker_options', 10);

/**
 * Allow Submenus
 * From http://www.ordinarycoder.com/wordpress-wp_nav_menu-show-a-submenu-only/
 * Usage:
 * $args = array(
 *   'menu'    => 'Menu Name',
 *   'submenu' => 'About Us',  // Menu title
 *  );
 * @todo: should this be in proud_core?
 */
function submenu_limit($items, $args)
{
  if (empty($args->submenu)) {
    return $items;
  }
  $parent_id = is_numeric($args->submenu) ? $args->submenu : array_pop(wp_filter_object_list($items, array('title' => $args->submenu), 'and', 'ID'));
  $children = submenu_get_children_ids($parent_id, $items);
  foreach ($items as $key => $item) {

    if (!in_array($item->ID, $children)) {
      unset($items[$key]);
    }
  }
  return $items;
}

function submenu_get_children_ids($id, $items)
{
  $ids = wp_filter_object_list($items, array('menu_item_parent' => $id), 'and', 'ID');

  foreach ($ids as $id) {

    $ids = array_merge($ids, submenu_get_children_ids($id, $items));
  }
  return $ids;
}

add_filter('wp_nav_menu_objects', 'submenu_limit', 10, 2);

/**
 * Increases or decreases the brightness of a color by a percentage of the current brightness.
 *
 * @param string $hex Supported formats: `#FFF`, `#FFFFFF`, `FFF`, `FFFFFF`
 * @param float $adjustPercent A number between -1 and 1. E.g. 0.3 = 30% lighter; -0.4 = 40% darker.
 *
 * @return  string
 */
function adjust_brightness($hex, $adjustPercent)
{
  $hex = ltrim($hex, '#');

  if (strlen($hex) == 3) {
    $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
  }

  $hex = array_map('hexdec', str_split($hex, 2));

  foreach ($hex as &$color) {
    $adjustableLimit = $adjustPercent < 0 ? $color : 255 - $color;
    $adjustAmount = ceil($adjustableLimit * $adjustPercent);

    $color = str_pad(dechex($color + $adjustAmount), 2, '0', STR_PAD_LEFT);
  }

  return '#' . implode($hex);
}

/**
 * A Customizer colour setting, guaranteed to be a hex colour.
 *
 * None of the colour settings registered in proud_customize_register() had a
 * sanitize_callback, and WP_Customize_Color_Control is a JS picker that
 * validates nothing server side, so the stored value was whatever was POSTed.
 * Those values are interpolated raw into the <style> block emitted by
 * proud_customize_css() and into the theme-color <meta> attribute, which made
 * an edit_theme_options user able to inject CSS or break out of the attribute.
 *
 * sanitize_callback has since been added to every colour setting, which closes
 * the save path. This is the read-side half: values already stored before that
 * fix, or written through the theme_mod_* filter, still have to be made safe on
 * the way out. get_theme_mod() applies theme_mod_{$name} before returning, so
 * sanitising here covers the filter too.
 *
 * Deliberately does NOT call into wp-proud-core. functions.php runs on every
 * request, and a hard dependency on a plugin would white-screen the site if the
 * plugin were ever deactivated. sanitize_hex_color() is WordPress core.
 *
 * @param string $name    Theme mod name.
 * @param string $default Hex colour to fall back to.
 * @return string A hex colour.
 */
function proud_hex_theme_mod($name, $default)
{
  $stored = get_theme_mod($name, $default);

  // Core's sanitize_hex_color() hands its argument straight to preg_match(),
  // which is a TypeError on PHP 8 for an array and a deprecation for null.
  $color = is_string($stored) ? sanitize_hex_color($stored) : null;

  if (empty($color)) {
    // Sanitise the fallback too, so the return contract holds even if a
    // future caller passes something unvalidated as $default.
    $color = is_string($default) ? sanitize_hex_color($default) : null;
    $color = empty($color) ? '#000000' : $color;
  }

  return proud_expand_hex_shorthand($color);
}

/**
 * Expands #abc to #aabbcc.
 *
 * sanitize_hex_color() accepts 3-digit shorthand, but hex_to_rgb() matches
 * three 2-digit groups and returns null for it. That null then reaches
 * implode(',', $header_rgb) in proud_customize_css(), which is an uncaught
 * TypeError on PHP 8 -- a white screen on every page, since that function runs
 * on wp_head. It is reachable whenever proud_navbar_transparent() is on and a
 * shorthand colour is stored, which the Customizer will happily accept.
 *
 * Normalising here rather than widening hex_to_rgb() also fixes
 * get_color_if_not_white(), whose white check misses #FFF for the same reason.
 *
 * @param string $color A sanitised hex colour.
 * @return string The same colour, always 6 digits.
 */
function proud_expand_hex_shorthand($color)
{
  if (is_string($color) && strlen($color) === 4 && $color[0] === '#') {
    return '#' . $color[1] . $color[1] . $color[2] . $color[2] . $color[3] . $color[3];
  }

  return $color;
}

/**
 * Gets RGB array from hex
 *
 * @param string $hex Supported formats: `#FFF`, `#FFFFFF`, `FFF`, `FFFFFF`
 *
 * @return array|null
 */
function hex_to_rgb($hex)
{
  preg_match('/^#?([a-f\d]{2})([a-f\d]{2})([a-f\d]{2})$/i', $hex, $result);
  return $result ? [
    'r' => intval($result[1], 16),
    'g' => intval($result[2], 16),
    'b' => intval($result[3], 16)
  ] : null;
}

/**
 * Black or white text, whichever contrasts more with a background color.
 *
 * Prefers wp-proud-core's helper. The same WCAG luminance test is repeated here
 * because functions.php must not hard-depend on a plugin (see
 * proud_hex_theme_mod()), and is_light_color() can pick a color under 4.5:1.
 *
 * @param string $hex A 6-digit hex color.
 * @return string '#000000' or '#ffffff'.
 */
function proud_text_color_on($hex)
{
  if (function_exists('\\Proud\\Core\\proud_contrast_color')) {
    return \Proud\Core\proud_contrast_color($hex);
  }

  return proud_color_luminance($hex) > 0.179 ? '#000000' : '#ffffff';
}

/**
 * WCAG relative luminance of a color.
 *
 * @param string $hex A 6-digit hex color.
 * @return float 0 (black) to 1 (white).
 */
function proud_color_luminance($hex)
{
  $luminance = 0;
  $weights = ['r' => 0.2126, 'g' => 0.7152, 'b' => 0.0722];
  foreach ((array) hex_to_rgb($hex) as $channel => $value) {
    $value /= 255;
    $value = $value <= 0.03928 ? $value / 12.92 : pow(($value + 0.055) / 1.055, 2.4);
    $luminance += $weights[$channel] * $value;
  }

  return $luminance;
}

/**
 * WCAG contrast ratio between two colors.
 *
 * @param string $a A 6-digit hex color.
 * @param string $b A 6-digit hex color.
 * @return float 1 to 21.
 */
function proud_contrast_ratio($a, $b)
{
  $a = proud_color_luminance($a) + 0.05;
  $b = proud_color_luminance($b) + 0.05;

  return max($a, $b) / min($a, $b);
}

/**
 * Whether white text on a background color misses WCAG's 4.5:1.
 *
 * @param string $hex A 6-digit hex color.
 * @return boolean
 */
function proud_white_text_fails($hex)
{
  return proud_contrast_ratio($hex, '#ffffff') < 4.5;
}

/**
 * Whether a background needs dark text; decides the light-background-* classes.
 *
 * Colors that already got dark text keep it, and white stays wherever it
 * reaches 4.5:1, so only sites with unreadable text change.
 *
 * @param string $hex A 6-digit hex color.
 * @return boolean
 */
function proud_needs_dark_text($hex)
{
  return is_light_color($hex) || proud_white_text_fails($hex);
}

/**
 * Darkens a color in small steps until it reads at 4.5:1 as text on white.
 *
 * @param string $hex A 6-digit hex color.
 * @return string The same color when it already passes.
 */
function proud_readable_on_white($hex)
{
  for ($i = 0; $i < 60 && proud_white_text_fails($hex); $i++) {
    $hex = adjust_brightness($hex, -0.04);
  }

  return $hex;
}

/**
 * Gets brightness value for color
 *
 * @param string $hex Supported formats: `#FFF`, `#FFFFFF`
 * @param array $rgb
 *
 * @return float 0 (black) to 255 (white); 0 when the color can't be read
 */
function get_color_lightness($hex, $rgb = [])
{

  if (!$rgb) {
    $rgb = hex_to_rgb(proud_expand_hex_shorthand($hex));
  }

  if (!$rgb) {
    return 0;
  }

  return round(((intval($rgb['r']) * 299) + (intval($rgb['g']) * 587) + (intval($rgb['b']) * 114)) / 1000);
}

/**
 * Tests if color is light
 *
 * @param string $hex Supported formats: `#FFF`, `#FFFFFF`, `FFF`, `FFFFFF`
 * @param array $rgb
 *
 * @return boolean
 */
function is_light_color($hex, $rgb = [])
{
  $o = get_color_lightness($hex, $rgb);

  return ($o > 135) ? true : false;
}

/**
 * Tests if color is light
 *
 * @param string $hex Supported formats: `#FFF`, `#FFFFFF`, `FFF`, `FFFFFF`
 * @param array $rgb
 *
 * @return boolean
 */
function is_extra_light_color($hex, $rgb = [])
{
  $o = get_color_lightness($hex, $rgb);

  return ($o > 190) ? true : false;
}


/**
 * Helper function returns either a color or '' if the color is white
 * @param $theme_mod
 *
 * @return string
 */
function get_color_if_not_white($theme_mod)
{
  // Get our background color. Sanitised because the return value is echoed
  // straight into a background-color declaration.
  $color = get_theme_mod($theme_mod, '');
  $color = is_string($color) ? (string) sanitize_hex_color($color) : '';
  // Expand shorthand so the #FFF white check below matches, and so the
  // returned value is safe for hex_to_rgb().
  $color = proud_expand_hex_shorthand($color);
  if ($color) {
    $c_hex = hex_to_rgb($color);

    if ($c_hex && $c_hex['r'] === 255 && $c_hex['g'] === 255 && $c_hex['b'] === 255) {
      return '';
    }
  }
  return $color;
}

function proud_customize_css()
{
  // Set up navbar background, allow transparent alter
  $navbar_background = proud_hex_theme_mod('color_topnav', '#000000');

  $hero_box_text = proud_navbar_transparent() && proud_needs_dark_text($navbar_background) ? '#000000' : '#ffffff';

  // See below
  $header_rgb = hex_to_rgb($navbar_background);
  if (proud_navbar_transparent()) {
    $navbar_background_rga = implode(',', $header_rgb);

    // The bar and the Hero box are 80% opaque over a photo. Keep that only if the
    // text still passes over the worst photo: white behind white text, black
    // behind dark text.
    if (!proud_needs_dark_text($navbar_background)) {
      $worst_background = adjust_brightness($navbar_background, 0.2);
      $navbar_text = '#ffffff';
    } else {
      $worst_background = adjust_brightness($navbar_background, -0.2);
      $navbar_text = is_extra_light_color($navbar_background) ? '#434343' : '#000000';
    }
    $navbar_opacity = proud_contrast_ratio($navbar_text, $worst_background) < 4.5 ? '1' : '0.8';
  }

  // Set up navbar topbar
  $topbar_background = proud_hex_theme_mod('color_nav_topbar', $navbar_background);

  $color_background = get_color_if_not_white('color_background');
  $background_image = get_theme_mod('background_image', '');

  // Deal with links
  $link_color = proud_hex_theme_mod('color_link', '#0071bc');
  if (is_light_color($link_color)) {
    $link_color_hover = adjust_brightness($link_color, -0.20);
  } else {
    $link_color_hover = adjust_brightness($link_color, 0.20);
  }

  // Primary/highlight
  $color_primary = proud_hex_theme_mod('color_highlight', '#000000');
  $is_primary_light = is_light_color($color_primary);
  if ($is_primary_light) {
    $color_primary_hover = adjust_brightness($color_primary, -0.15);
  } else {
    $color_primary_hover = adjust_brightness($color_primary, 0.15);
  }
  $color_primary_rgb = hex_to_rgb($color_primary);

  // Text on a Primary background. Not the YIQ test above, which can fail 4.5:1.
  $primary_text = proud_text_color_on($color_primary);
  $primary_text_hover = proud_text_color_on($color_primary_hover);
  $primary_inverse_text = proud_needs_dark_text($color_primary) ? '#000000' : '#ffffff';
  $primary_on_white = proud_readable_on_white($color_primary);
  $primary_on_white_hover = proud_readable_on_white($color_primary_hover);

  // Secondary links
  $color_secondary = proud_hex_theme_mod('color_secondary', $navbar_background);
  $is_secondary_light = is_light_color($color_secondary);
  if (is_light_color($is_secondary_light)) {
    $color_secondary_hover = adjust_brightness($color_secondary, -0.15);
  } else {
    $color_secondary_hover = adjust_brightness($color_secondary, 0.15);
  }
  $color_secondary_rgb = hex_to_rgb($color_secondary);

  $footer_actions_text = proud_needs_dark_text(proud_hex_theme_mod('color_footer_actions', '#FFFFFF')) ? '#000000' : '#ffffff';

  // Get PROUD json scss variables

  $manifestFile = dirname(__FILE__) . '/assets/' . 'manifest.json';
  $subManifestFile = get_template_directory() . '/assets/' . 'manifest.json';

  $manifestHelper = new \Proud\Theme\Assets\JsonManifest($manifestFile);

  $proudSCSS = $manifestHelper->get()['config']['proudSCSS'];

  // Have a child theme
  if ($manifestFile !== $subManifestFile) {
    $subManifestHelper = new \Proud\Theme\Assets\JsonManifest($subManifestFile);
    $subManifest = $subManifestHelper->get();

    // Have child css settings, so add them
    if (!empty($subManifest['config']['proudSCSS']['nav-fixed-top-min'])) {
      $proudSCSS = $subManifest['config']['proudSCSS'];
    }
  }

  // Deal with menu active state
  $color_navbar_active = $color_secondary;
  $color_navbar_active_hover = $color_secondary_hover;
  if ($color_navbar_active == $navbar_background) {
    // If secondary is same color as bar...
    $color_navbar_active = $color_primary;
    $color_navbar_active_hover = $color_primary_hover;
  }

?>
  <!-- proud custom theme settings -->
  <style type="text/css">
    <?php if ($color_background): ?>body {
      background-color: <?php echo $color_background ?>;
    }

    <?php endif; ?><?php if ($background_image): ?>body {
      background-image: url("<?php echo esc_url_raw($background_image) ?>");
      background-repeat: repeat;
    }

    <?php endif; ?>.menu-box,
    .navbar-default {
      background-color: <?php echo $navbar_background ?> !important;
    }

    .navbar.navbar-default {
      border-color: <?php echo $navbar_background ?> !important;
    }

    .navbar-topbar .menu-box,
    .navbar-topbar.navbar-default {
      background-color: <?php echo $topbar_background ?> !important;
    }

    .navbar-topbar.navbar.navbar-default {
      border-color: <?php echo $topbar_background ?> !important;
    }

    .main .text-card a h2 {
      color: <?php echo $link_color; ?>;
    }

    .main .text-card a:hover .card {
      background-color: <?php echo $link_color; ?>;
    }

    .menu-button {
      transition: background-color 0.2s ease, border-color 0.2s ease;
    }

    #menu-button:hover,
    #menu-button:focus-visible {
      background-color: <?php echo $link_color; ?>;
      border-color: <?php echo $link_color; ?>;
    }

    <?php $menu_btn_fg = proud_text_color_on($link_color); ?>
    body .navbar-external #menu-button:is(:hover, :focus-visible) .menu-button-label {
      color: <?php echo esc_html($menu_btn_fg); ?>;
    }

    #menu-button:hover .hamburger-bars,
    #menu-button:hover .hamburger-bars:before,
    #menu-button:hover .hamburger-bars:after,
    #menu-button:focus-visible .hamburger-bars,
    #menu-button:focus-visible .hamburger-bars:before,
    #menu-button:focus-visible .hamburger-bars:after {
      background: <?php echo $menu_btn_fg; ?>;
      background-color: <?php echo $menu_btn_fg; ?>;
    }

    <?php // Mobile-only top-bar sites: the compiled `body.proud-navbar-active.admin-bar`
    // rule reserves only the admin bar's height (47px) with !important, so the
    // position:fixed mobile-only action toolbar (52px) overlaps the logo row and
    // the JS-centered hamburger. Reserve space for both (47 + 52 = 99px) so the
    // logo clears the toolbar; the higher-specificity selector + !important beats
    // the compiled rule. Scoped to the hamburger range and mobile-only sites. ?>
    @media screen and (max-width: <?php echo $proudSCSS['nav-fixed-bottom-max'] ?>) {
      body.proud-navbar-active.proud-navbar-topbar-mobile-only-active.admin-bar {
        padding-top: 99px !important;
      }
    }

    <?php if (proud_navbar_transparent()): ?>.jumbotron-inverse .jumbotron-bg {
      background-color: rgba(<?php echo $navbar_background_rga ?>, <?php echo $navbar_opacity ?>) !important;
      border-color: rgba(<?php echo $navbar_background_rga ?>, <?php echo $navbar_opacity ?>) !important;
    }

    @media screen and (min-width: <?php echo $proudSCSS['nav-fixed-top-min'] ?>) {
      .proud-navbar-transparent .navbar-external {
        background-color: rgba(<?php echo $navbar_background_rga ?>, <?php echo $navbar_opacity ?>) !important;
        border-color: rgba(<?php echo $navbar_background_rga ?>, <?php echo $navbar_opacity ?>) !important;
      }

      .scrolled.proud-navbar-transparent .navbar-external,
      .search-active.proud-navbar-transparent .navbar-external,
      .active-311.proud-navbar-transparent .navbar-external {
        background-color: rgba(<?php echo $navbar_background_rga ?>, 1) !important
      }

      .scrolled .navbar.navbar-external {
        border-color: rgba(<?php echo $navbar_background_rga ?>, 1) !important
      }
    }

    <?php elseif ($navbar_background == '#FFFFFF' || $navbar_background == '#ffffff'): ?>.navbar.navbar-external {
      border-bottom: 1px solid #eeeeee !important;
    }

    <?php endif; ?>
    /** Active navbar items **/
    <?php // @TODO switch to scss?
    ?>@media screen and (min-width: <?php echo $proudSCSS['nav-fixed-bottom-min'] ?>) {

      .navbar-external .below .navbar-nav>.active>a,
      .navbar-external .below .navbar-nav>.active>a:hover,
      .navbar-external .below .navbar-nav>.active>a:focus {
        color: <?php echo esc_html(proud_text_color_on($color_navbar_active)); ?> !important;
      }

      .navbar-external .below .navbar-nav> :not(.active)>a:hover,
      .navbar-external .below .navbar-nav> :not(.active)>a:focus,
      .light-background-topnav .navbar-external .below .navbar-nav>.open:not(.active)>a {
        color: <?php echo esc_html(proud_text_color_on($color_navbar_active_hover)); ?> !important;
      }

      .navbar-external .below .navbar-nav>.active>a,
      .navbar-external .below .navbar-nav>.active>a:hover,
      .navbar-external .below .navbar-nav>.active>a:focus {
        background: <?php echo $color_navbar_active; ?>;
      }

      .navbar-external .below .navbar-nav> :not(.active)>a:hover,
      .navbar-external .below .navbar-nav> :not(.active)>a:focus,
      .light-background-topnav .navbar-external .below .navbar-nav>.open:not(.active)>a {
        background: <?php echo $color_navbar_active_hover; ?>;
      }
    }

    .nav-contain .nav-pills li a,
    .agency-icon {
      background-color: <?php echo $color_secondary ?> !important;
    }

    .nav-contain .nav-pills li a:hover,
    .agency-icon :hover {
      background-color: <?php echo $color_secondary_hover ?> !important;
    }

    .nav-contain .nav-pills li:not(.active) a:hover {
      color: <?php echo esc_html(proud_text_color_on($color_secondary_hover)); ?> !important;
    }

    .card-btn.card-inverse {
      box-shadow: none !important;
    }

    .card-btn.card-inverse,
    .card-btn.card-inverse a,
    .card-btn.card-inverse .h4 {
      color: <?php echo esc_html($primary_inverse_text); ?> !important;
    }

    .jumbo-header>.jumbotron:not(.jumbotron-image),
    .jumbotron-inverse:not(.jumbotron-image),
    .nav-contain .nav-pills li.active a,
    .btn-primary,
    .card-inverse,
    .label-primary {
      background-color: <?php echo  $color_primary ?> !important;
      border-color: <?php echo  $color_primary ?> !important;
    }

    .label-primary {
      color: <?php echo esc_html($primary_text); ?> !important;
    }

    /* proudcity-patterns' light-background rules remove the focus outline and
       assume dark text works everywhere on a light site (wp-proudcity#3060). */
    .light-background-topnav .navbar-external .navbar-nav>li>a:focus-visible,
    .light-background-topnav-topbar .navbar-topbar a:focus-visible {
      outline: 2px solid currentColor !important;
      outline-offset: -4px;
    }

    .light-background-footer footer.page-footer a:not(.btn-primary):hover,
    .light-background-footer footer.page-footer a:not(.btn-primary):focus {
      color: <?php echo esc_html(proud_text_color_on(proud_hex_theme_mod('color_footer', '#333333'))); ?>;
    }

    /* The default hover color is off-white, which misses 4.5:1 on mid-tone bars. */
    body:not(.light-background-topnav) .navbar-header-region .navbar-brand:is(:hover, :focus),
    body:not(.light-background-topnav) .navbar-external .navbar-nav>li>a:is(:hover, :focus),
    body:not(.light-background-topnav-topbar) .navbar-topbar .navbar-brand:is(:hover, :focus),
    body:not(.light-background-topnav-topbar) .navbar-topbar .navbar-nav>li>a:is(:hover, :focus),
    body:not(.light-background-footer-actions) .footer-actions .navbar-nav>li>a:not(.btn-primary):is(:hover, :focus, :active) {
      color: #fff;
    }

    /* Below this the footer dropdowns open on the bar, not on a white menu. */
    @media (max-width: 910px) {
      body .footer-actions .nav>li a:not(.btn-primary):is(:hover, :focus, :active),
      body.light-background-footer-actions .footer-actions .nav>li a:not(.btn-primary):is(:hover, :focus, :active) {
        color: <?php echo esc_html($footer_actions_text); ?>;
      }
    }

    .footer-actions li.gform_widget,
    .footer-actions li.gform_widget :is(label, legend, h2, h3, h4, .h4) {
      color: <?php echo esc_html($footer_actions_text); ?> !important;
    }

    /* Toolbar buttons lighten on hover, which weakens white text. */
    body:not(.light-background-topnav) .navbar-external .navbar-btn:hover,
    body:not(.light-background-topnav-topbar) .navbar-topbar .navbar-btn:hover {
      background-color: rgba(0, 0, 0, 0.1);
    }

    /* The current page is 40% black by default, too dark for dark text. */
    .light-background-topnav-topbar .navbar-topbar .navbar-nav>.active>a {
      background: transparent;
      text-decoration: underline;
    }

    /* The photo Heroes put text in a box: the navbar color when it is transparent, else 70% black. */
    body .jumbotron.jumbotron-inverse .jumbotron-bg,
    body .jumbotron.jumbotron-inverse .jumbotron-bg :is(h1, .h1, h2, .h2, h3, .h3, h4, .h4, h5, .h5, h6, .h6, a:not(.btn):not(.card-btn)) {
      color: <?php echo esc_html($hero_box_text); ?> !important;
    }

    body .jumbotron.jumbotron-inverse .jumbotron-bg a:not(.btn):not(.card-btn) {
      text-decoration: underline;
    }

    /* These sit on Primary, whatever color the area around them is. */
    .btn-primary,
    .jumbotron.jumbotron-inverse.jumbotron-simple:not(.jumbotron-image),
    .jumbotron.jumbotron-inverse.jumbotron-simple:not(.jumbotron-image) :is(h1, .h1, h2, .h2, h3, .h3, h4, .h4, h5, .h5, h6, .h6, a:not(.btn):not(.card-btn)) {
      color: <?php echo esc_html($primary_inverse_text); ?> !important;
    }

    .jumbotron.jumbotron-inverse.jumbotron-simple:not(.jumbotron-image) a:not(.btn):not(.card-btn) {
      text-decoration: underline;
    }

    /* Meeting calendar default; no !important so a per-category inline color wins. */
    .proud-meeting-calendar .fc-event {
      background-color: <?php echo $color_primary ?>;
      border-color: <?php echo $color_primary ?>;
      color: <?php echo esc_html($primary_text); ?>;
    }

    /* Same spacing as wp-fullcalendar's .wpfc-calendar-search. */
    .proud-meeting-calendar-search {
      margin: 0 0 10px;
    }

    .proud-meeting-calendar-filter-label {
      margin: 0;
      font-weight: normal;
    }

    /* The Events calendar renders inside a jQuery UI .ui-widget (12px); match it. */
    .proud-meeting-calendar-search .ui-selectmenu-button {
      font-size: 0.75em;
      /* jQuery UI fixes 14em, which cuts off "All meeting categories" and longer names. */
      width: auto;
      min-width: 14em;
      max-width: 100%;
    }

    /* Category color swatch, sized like wp-fullcalendar's .wpfc-cat-icon. The
       menu is appended to <body>, so this can't be scoped to the calendar.
       Categories without a color show the same default the calendar uses. */
    .proud-meeting-calendar-swatch {
      display: inline-block;
      width: 0.8em;
      height: 0.8em;
      margin: 0 0.6em 0 0;
      border: 1px solid #cdcdcd;
      background-color: <?php echo $color_primary ?>;
    }

    <?php // The text color has to follow the !important background, or GF's own
    // button colors (e.g. secondary Previous / Save & Continue) show through. ?>
    .gform_wrapper .button,
    .gform-theme.gform-theme--framework.gform_wrapper .button:where(:not(.gform-theme-no-framework):not(.gform-theme__disable):not(.gform-theme__disable *):not(.gform-theme__disable-framework):not(.gform-theme__disable-framework *)),
    .gform-theme.gform-theme--framework.gform_wrapper .gform-theme-button:not(.gform-theme-button--simple):where(:not(.gform-theme-no-framework):not(.gform-theme__disable):not(.gform-theme__disable *):not(.gform-theme__disable-framework):not(.gform-theme__disable-framework *)),
    .gform-theme.gform-theme--framework.gform_wrapper :where(:not(.mce-splitbtn))>button:not([id*="mceu_"]):not(.mce-open):not(.gform-theme-button--simple):where(:not(.gform-theme-no-framework):not(.gform-theme__disable):not(.gform-theme__disable *):not(.gform-theme__disable-framework):not(.gform-theme__disable-framework *)),
    .gform-theme.gform-theme--framework.gform_wrapper button.button:where(:not(.gform-theme-no-framework):not(.gform-theme__disable):not(.gform-theme__disable *):not(.gform-theme__disable-framework):not(.gform-theme__disable-framework *)),
    .gform-theme.gform-theme--framework.gform_wrapper input:is([type="submit"], [type="button"], [type="reset"]).button:where(:not(.gform-theme-no-framework):not(.gform-theme__disable):not(.gform-theme__disable *):not(.gform-theme__disable-framework):not(.gform-theme__disable-framework *)),
    .gform-theme.gform-theme--framework.gform_wrapper input:is([type="submit"], [type="button"], [type="reset"]):where(:not(.gform-theme-no-framework):not(.gform-theme__disable):not(.gform-theme__disable *):not(.gform-theme__disable-framework):not(.gform-theme__disable-framework *)),
    .gform_button {
      background-color: <?php echo  $color_primary ?> !important;
      border-color: <?php echo  $color_primary ?> !important;
      color: <?php echo esc_html($primary_text); ?> !important;
    }

    /* Form controls only get a border on hover. A background here bleeds into the native select option list. */
    .gform-theme--framework .gfield:where(.gfield--type-multiselect, .gfield--input-type-multiselect) .chosen-container-multi:where(:not(.gform-theme__disable):not(.gform-theme__disable *):not(.gform-theme__disable-framework):not(.gform-theme__disable-framework *)):hover,
    .gform-theme--framework .gfield:where(.gfield--type-select, .gfield--input-type-select) .chosen-single:where(:not(.gform-theme__disable):not(.gform-theme__disable *):not(.gform-theme__disable-framework):not(.gform-theme__disable-framework *)):hover,
    .gform-theme--framework .gform-theme-field-control:where(:not(.gform-theme__disable):not(.gform-theme__disable *):not(.gform-theme__disable-framework):not(.gform-theme__disable-framework *)):hover,
    .gform-theme--framework select:where(:not(.gform-theme__disable):not(.gform-theme__disable *):not(.gform-theme__disable-framework):not(.gform-theme__disable-framework *)):hover,
    .gform-theme--framework select[multiple]:where(:not(.gform-theme__disable):not(.gform-theme__disable *):not(.gform-theme__disable-framework):not(.gform-theme__disable-framework *)):hover {
      border-color: <?php echo  $color_primary_hover ?>;
    }

    .gform_wrapper .button:hover,
    .gform-theme--framework.gform-theme.gform_wrapper .button:where(:not(.gform-theme-no-framework)):where(:not(.gform-theme__disable):not(.gform-theme__disable *):not(.gform-theme__disable-framework):not(.gform-theme__disable-framework *)):hover,
    .gform-theme--framework.gform-theme.gform_wrapper .gform-theme-button:not(.gform-theme-button--simple):where(:not(.gform-theme-no-framework)):where(:not(.gform-theme__disable):not(.gform-theme__disable *):not(.gform-theme__disable-framework):not(.gform-theme__disable-framework *)):hover,
    .gform-theme--framework.gform-theme.gform_wrapper :where(:not(.mce-splitbtn))>button:not([id*="mceu_"]):not(.mce-open):not(.gform-theme-button--simple):where(:not(.gform-theme-no-framework)):where(:not(.gform-theme__disable):not(.gform-theme__disable *):not(.gform-theme__disable-framework):not(.gform-theme__disable-framework *)):hover,
    .gform-theme--framework.gform-theme.gform_wrapper button.button:where(:not(.gform-theme-no-framework)):where(:not(.gform-theme__disable):not(.gform-theme__disable *):not(.gform-theme__disable-framework):not(.gform-theme__disable-framework *)):hover,
    .gform-theme--framework.gform-theme.gform_wrapper input:is([type="submit"], [type="button"], [type="reset"]).button:where(:not(.gform-theme-no-framework)):where(:not(.gform-theme__disable):not(.gform-theme__disable *):not(.gform-theme__disable-framework):not(.gform-theme__disable-framework *)):hover,
    .gform-theme--framework.gform-theme.gform_wrapper input:is([type="submit"], [type="button"], [type="reset"]):where(:not(.gform-theme-no-framework)):where(:not(.gform-theme__disable):not(.gform-theme__disable *):not(.gform-theme__disable-framework):not(.gform-theme__disable-framework *)):hover,
    .gform-theme--framework.gform-theme.gform_wrapper input[type="submit"].button.gform_button:where(:not(.gform-theme-no-framework)):where(:not(.gform-theme__disable):not(.gform-theme__disable *):not(.gform-theme__disable-framework):not(.gform-theme__disable-framework *)):hover,
    .gform_button:hover {
      background-color: <?php echo  $color_primary_hover ?> !important;
      border-color: <?php echo  $color_primary_hover ?> !important;
      color: <?php echo esc_html($primary_text_hover); ?> !important;
    }

    /* GF hides the button text behind its submit spinner with a plain color, which the !important above beats. */
    .gform_wrapper .gform-has-spinner {
      -webkit-text-fill-color: transparent;
    }

    a.card-btn,
    .widget-proud-social-app .nav-pills>li>a,
    /* Service center icons */
    .action-box dl .h4 .fa,
    .action-box dl .h4 .fa:hover {
      color: <?php echo esc_html($primary_on_white); ?>;
    }

    a.card-btn:hover,
    .widget-proud-social-app .nav-pills>li>a:hover {
      color: <?php echo esc_html($primary_on_white_hover); ?>;
  }

    a.card-btn:focus,
    a.card-btn:hover{
      background-color:<?php echo esc_html($color_primary); ?>;
      color:<?php echo esc_html($primary_inverse_text); ?>;
    }

  a.card-btn:focus .h4,
  a.card-btn:hover .h4{
    color:<?php echo esc_html($primary_inverse_text); ?>;
  }

    a.card-btn.card-inverse:focus,
    a.card-btn.card-inverse:hover {
      background-color:#FFF !important;
      color:<?php echo esc_html($primary_on_white); ?> !important;
      border: 1px solid #FFF;
    }

    a.card-btn.card-inverse:focus .h4,
    a.card-btn.card-inverse:hover .h4 {
      color:<?php echo esc_html($primary_on_white); ?> !important;
    }

    .card .social-card-header,
    .card .social-card-header .post-link a {
      background-color: rgba(<?php echo $color_primary_rgb['r'] . ',' . $color_primary_rgb['g'] . ',' . $color_primary_rgb['b'] ?>, 1);
    }

    a {
      color: <?php echo $link_color ?>;
    }

    a:focus,
    a:hover {
      color: <?php echo $link_color_hover ?>;
    }

    .footer-actions {
      background-color: <?php echo proud_hex_theme_mod('color_footer_actions', '#FFFFFF'); ?>;
    }

    .page-footer,
    .powered-by-footer {
      background-color: <?php echo proud_hex_theme_mod('color_footer', '#333333'); ?>;
    }

    <?php Customizer\customize_font_default_css(); ?><?php Customizer\customize_font_headings_css(); ?><?php Customizer\customize_font_regions_css(); ?>
  </style>
  <meta name="theme-color" content="<?php echo $navbar_background; ?>" />
<?php
}

add_action('wp_head', 'proud_customize_css');

/**
 * Called by preview
 */
function proud_customize_preview()
{
?>
  <script>
    jQuery("#external-fonts-css, #public-sans-font-css").remove();
    <?php Customizer\customize_font_uris(function ($uri, $handle) {
      echo "jQuery('head').append(";
      echo "  \"<link id='$handle-css' href='$uri' rel='stylesheet' type='text/css' media='all' />\"";
      echo ");";
    }); ?>
  </script>
<?php
}
