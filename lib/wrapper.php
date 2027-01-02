<?php

namespace Proud\Theme\Wrapper;

use Proud\Theme\Setup;

/**
 * Theme wrapper
 *
 * @link https://roots.io/proud/docs/theme-wrapper/
 * @link http://scribu.net/wordpress/theme-wrappers.html
 */

function container_class() {
  global $proudcore;
  return ( $proudcore::$layout->post_is_full_width() && !$proudcore::$layout->page_parent_info() )
      ? 'full-width-container'
      : 'container';
}

function template_path() {
  return ProudWrapping::$main_template;
}

function sidebar_path() {
  return new ProudWrapping('templates/sidebar.php');
}

function sidebar_agency_path() {
  return new ProudWrapping('templates/sidebar-agency.php');
}

function sidebar_proudtopic_path() {
  return new ProudWrapping('templates/sidebar-proud-topic.php');
}

function parent_title() {
  global $pageInfo;
  $parent_post = $pageInfo['parent_post'] ?? null;
  $url = get_permalink( $parent_post );
  $title = get_the_title( $parent_post );
  return "<a href='$url' title='$title'>$title</a>";
}

function alert_bar() {
  if (get_option('alert_active')) {
    // @todo: get this in a template
    // #2515: named region so the text sits in a landmark. Not role="alert", which
    // would announce it on every page load.
    $html = do_shortcode( wp_kses_post( get_option('alert_message') ) );
    $severity = esc_attr(get_option('alert_severity'));
    $severity = str_replace(['danger', 'warning'], ['red', 'yellow'], $severity);
    // An empty bar (the editor can leave <p>&nbsp;</p>) gets no landmark, which
    // would only be noise.
    $text = html_entity_decode( wp_strip_all_tags( $html, true ), ENT_QUOTES, 'UTF-8' );
    $has_content = 1 === preg_match( '/[^\s\x{00A0}]/u', $text ) || false !== stripos( $html, '<img' );
    $landmark = $has_content ? ' role="region" aria-label="' . esc_attr__( 'Site alert', 'proud' ) . '"' : '';
    return '<div class="alert-banner proud-alert-banner text-center alert alert-'. $severity .'"' . $landmark . '>' . stripslashes( $html ) . '</div>';
  }
  return '';
}

class ProudWrapping {
  // Stores the full path to the main template file
  public static $main_template;

  // Basename of template file
  public $slug;

  // Array of templates
  public $templates;

  // Stores the base name of the template file; e.g. 'page' for 'page.php' etc.
  public static $base;

  public function __construct($template = 'base.php') {
    $this->slug = basename($template, '.php');
    $this->templates = [$template];

    if (self::$base) {
      $str = substr($template, 0, -4);
      array_unshift($this->templates, sprintf($str . '-%s.php', self::$base));
    }
  }

  public function __toString() {
    $this->templates = apply_filters('proud/wrap_' . $this->slug, $this->templates);
    return locate_template($this->templates);
  }

  public static function wrap($main) {
    // Check for other filters returning null
    if (!is_string($main)) {
      return $main;
    }

    self::$main_template = $main;
    self::$base = basename(self::$main_template, '.php');

    if (self::$base === 'index') {
      self::$base = false;
    }

    return new ProudWrapping();
  }
}
add_filter('template_include', [__NAMESPACE__ . '\\ProudWrapping', 'wrap'], 109);
