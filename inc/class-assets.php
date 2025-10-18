<?php

class SimaksPluginAssets
{
  public function register()
  {
    add_action('wp_enqueue_scripts', array($this, 'enqueue_assets'));
    add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_assets'));
  }

  public function enqueue_assets()
  {
    wp_enqueue_style('simaks-plugin-style', SIMAKS_PLUGIN_URL . 'assets/css/front/style.css');
    wp_enqueue_script('simaks-plugin-script', SIMAKS_PLUGIN_URL . 'assets/js/front/script.js', array(), '1.0.0', true);
  }

  public function enqueue_admin_assets()
  {
    wp_enqueue_style('simaks-plugin-admin-style', SIMAKS_PLUGIN_URL . 'assets/css/admin/style.css');
    wp_enqueue_script('simaks-plugin-admin-script', SIMAKS_PLUGIN_URL . 'assets/js/admin/script.js', array(), '1.0.0', true);
  }
}

$simaksPluginAssets = new SimaksPluginAssets();
$simaksPluginAssets->register();