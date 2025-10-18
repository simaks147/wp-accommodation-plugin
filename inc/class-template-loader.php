<?php

class SimaksPluginTemplateLoader extends Gamajo_Template_Loader
{
  protected $filters_prefix = 'simaks-plugin';

  protected $theme_template_directory = 'simaks-plugin';

  protected $plugin_directory = SIMAKS_PLUGIN_PATH;

  protected $plugin_template_directory = 'templates';

  // for custom templates
  public $custom_templates = array(
    'templates/custom/template-new-property.php' => 'Template New Property',
  );

  public function simaks_plugin_register()
  {
    add_filter('template_include', array($this, 'simaks_plugin_templates'));

    // for custom templates
    add_filter('theme_page_templates', array($this, 'simaks_plugin_add_custom_templates'));
    add_filter('template_include', array($this, 'simaks_plugin_load_custom_templates'));

  }

  public function simaks_plugin_templates($template)
  {
    $templates = array(
      'archive' => array(
        'property' => 'archive-property.php',
        'agent' => 'archive-agent.php',
      ),
      'single' => array(
        'property' => 'single-property.php',
        'agent' => 'single-agent.php',
      ),
    );

    foreach ($templates as $template_type => $template_files) {
      foreach ($template_files as $post_type => $template_file) {
        if ($template_type == 'archive') {
          $check_template_function = 'is_post_type_archive';
        } else if ($template_type == 'single') {
          $check_template_function = 'is_singular';
        }

        if ($check_template_function($post_type)) {
          $theme_template_files = array(
            $template_file,
            'simaks-plugin/' . $template_file,
          );

          $exist = locate_template($theme_template_files);

          if ($exist) {
            return $exist;
          } else if (file_exists(SIMAKS_PLUGIN_PATH . 'templates/' . $template_file)) {
            return SIMAKS_PLUGIN_PATH . 'templates/' . $template_file;
          }
        }
      }
    }

    return $template;
  }

  public function simaks_plugin_add_custom_templates($templates)
  {
    $templates = array_merge($templates, $this->custom_templates);

    return $templates;
  }

  public function simaks_plugin_load_custom_templates($templates)
  {
    global $post;

    $template_name = get_post_meta($post->ID, '_wp_page_template', true);

    if ($template_name && $this->custom_templates[$template_name]) {
      $file = SIMAKS_PLUGIN_PATH . $template_name;

      if (file_exists($file)) {
        return $file;
      }
    }

    return $templates;
  }
}

$simaks_plugin_template_loader = new SimaksPluginTemplateLoader();
$simaks_plugin_template_loader->simaks_plugin_register();