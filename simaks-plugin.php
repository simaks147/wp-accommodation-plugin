<?php
/*  
Plugin Name: Simaks Plugin
Plugin URI: https://github.com/simaks147
Description: Simaks Plugin
Version: 1.0
Author: Maksim Lobarev
Author URI: https://github.com/simaks147
License: GPL v2 or later
Text Domain: simaks-plugin
Domain Path: /lang
*/

if (!defined('ABSPATH')) {
  exit;
}

define('SIMAKS_PLUGIN_PATH', plugin_dir_path(__FILE__));
define('SIMAKS_PLUGIN_URL', plugin_dir_url(__FILE__));

require_once(SIMAKS_PLUGIN_PATH . 'inc/class-cpt.php');
require_once(SIMAKS_PLUGIN_PATH . 'inc/class-assets.php');
require_once(SIMAKS_PLUGIN_PATH . 'inc/class-gamajo-template-loader.php');
require_once(SIMAKS_PLUGIN_PATH . 'inc/class-template-loader.php');
require_once(SIMAKS_PLUGIN_PATH . 'inc/class-shortcodes.php');
require_once(SIMAKS_PLUGIN_PATH . 'inc/class-property-reservation.php');

class SimaksPlugin
{
  public function register()
  {
    add_action('admin_menu', array($this, 'add_menu_item'));

    add_filter('plugin_action_links_' . plugin_basename(__FILE__), array($this, 'add_settings_link'));

    add_action('admin_init', array($this, 'settings_init'));
  }

  public function settings_init()
  {
    register_setting('simaks-plugin-settings-group', 'simaks-plugin-settings-options');

    add_settings_section(
      'simaks-plugin-settings-section',
      esc_html__('Settings', 'simaks-plugin'),
      array($this, 'add_settings_section_html'),
      'simaks-plugin-settings'
    );

    add_settings_field(
      'filter-title',
      esc_html__('Filter Title', 'simaks-plugin'),
      array($this, 'add_settings_filter_title_html'),
      'simaks-plugin-settings',
      'simaks-plugin-settings-section'
    );
  }

  public function add_settings_section_html()
  {
    echo '<p>' . esc_html__('Simaks Plugin Settings', 'simaks-plugin') . '</p>';
  }

  public function add_settings_filter_title_html()
  {
    $option = get_option('simaks-plugin-settings-options')['filter-title'] ?? '';
    ?>
    <input type="text" name="simaks-plugin-settings-options[filter-title]" id="filter-title"
      value="<?php echo esc_attr($option); ?>" />
    <?php
  }

  public function add_menu_item()
  {
    add_menu_page(
      esc_html__('Simaks Plugin Settings Page', 'simaks-plugin'),
      'Simaks Plugin',
      'manage_options',
      'simaks-plugin-settings',
      array($this, 'add_settings_page'),
      'dashicons-admin-generic',
      100
    );
  }

  public function add_settings_page()
  {
    require_once(SIMAKS_PLUGIN_PATH . 'admin/settings-page.php');
  }

  public function add_settings_link($links)
  {
    $settings_link = '<a href="admin.php?page=simaks-plugin-settings">' . esc_html__('Settings', 'simaks-plugin') . '</a>';
    array_push($links, $settings_link);
    return $links;
  }

  public function activate()
  {
    flush_rewrite_rules();
  }

  public function deactivate()
  {
    flush_rewrite_rules();
  }

  static function get_terms_hierarchical($tax_name, $current_term)
  {
    $taxonomy_terms = get_terms($tax_name, array(
      'parent' => 0,
      'hide_empty' => false,
    ));

    if (!empty($taxonomy_terms)) {
      foreach ($taxonomy_terms as $term) {
        ?>
        <option value="<?php echo $term->term_id; ?>" <?php echo ($term->term_id == $current_term) ? " selected" : " "; ?>>
          <?php echo $term->name; ?>
        </option>
        <?php

        $child_terms = get_terms($tax_name, array(
          'parent' => $term->term_id,
          'hide_empty' => false,
        ));

        if (!empty($child_terms)) {
          foreach ($child_terms as $child_term) {
            ?>
            - <option value="<?php echo $child_term->term_id; ?>" <?php echo ($child_term->term_id == $current_term) ? " selected" : " "; ?>> - <?php echo $child_term->name; ?></option>
            <?php
          }
        }
      }
    }
  }
}

$simaksPlugin = new SimaksPlugin();
$simaksPlugin->register();

register_activation_hook(__FILE__, array($simaksPlugin, 'activate'));
register_deactivation_hook(__FILE__, array($simaksPlugin, 'deactivate'));