<?php

class SimaksPluginShortcodes
{
  public function register()
  {
    add_action('init', array($this, 'register_shortcodes'));
  }
  public function register_shortcodes()
  {
    add_shortcode('simaks-plugin-filter', array($this, 'filter_shortcodes'));
  }

  public function filter_shortcodes($atts)
  {
    extract(shortcode_atts(array(
      'type' => 0,
      'price' => 0,
      'agent' => 0,
      'location' => 0,
      'property_type' => 0
    ), $atts));

    ob_start();
    ?>


    <div class="filter-property">
      <form action="<?php echo get_post_type_archive_link('property') ?>">

        <?php if ($location == 1): ?>
          <?php $location_query = isset($_GET['simaks_plugin_location']) ? sanitize_text_field($_GET['simaks_plugin_location']) : ''; ?>
          <select name="simaks_plugin_location">
            <option value=""><?php echo esc_html__('Select Location', 'simaks-plugin') ?></option>
            <?php SimaksPlugin::get_terms_hierarchical('location', $location_query); ?>
          </select>
        <?php endif; ?>

        <?php if ($property_type == 1): ?>
          <?php $property_type_query = isset($_GET['simaks_plugin_property_type']) ? sanitize_text_field($_GET['simaks_plugin_property_type']) : ''; ?>
          <select name="simaks_plugin_property_type">
            <option value=""><?php echo esc_html__('Select Property Type', 'simaks-plugin') ?></option>
            <?php SimaksPlugin::get_terms_hierarchical('property-type', $property_type_query); ?>
          </select>
        <?php endif; ?>

        <?php if ($price == 1): ?>
          <?php $price_query = isset($_GET['simaks_plugin_price']) ? sanitize_text_field($_GET['simaks_plugin_price']) : ''; ?>
          <input type="text" name="simaks_plugin_price" value="<?php echo esc_attr($price_query); ?>"
            placeholder="<?php echo esc_html__('Max Price', 'simaks-plugin') ?>">
        <?php endif; ?>

        <?php if ($type == 1): ?>
          <?php
          $type_query = isset($_GET['simaks_plugin_type']) ? sanitize_text_field($_GET['simaks_plugin_type']) : '';
          $is_selected_type = array(
            'rent' => selected($type_query, 'rent', false),
            'sale' => selected($type_query, 'sale', false),
            'sold' => selected($type_query, 'sold', false)
          );
          ?>
          <select name="simaks_plugin_type">
            <option value=""><?php echo esc_html__('Select Type', 'simaks-plugin') ?></option>
            <option value="rent" <?php echo $is_selected_type['rent']; ?>><?php echo esc_html__('Rent', 'simaks-plugin'); ?>
            </option>
            <option value="sale" <?php echo $is_selected_type['sale']; ?>><?php echo esc_html__('Sale', 'simaks-plugin'); ?>
            </option>
            <option value="sold" <?php echo $is_selected_type['sold']; ?>><?php echo esc_html__('Sold', 'simaks-plugin'); ?>
            </option>
          </select>
        <?php endif; ?>

        <?php if ($agent == 1): ?>
          <?php
          $agent_query = isset($_GET['simaks_plugin_agent']) ? sanitize_text_field($_GET['simaks_plugin_agent']) : '';
          $all_agents = get_posts(array(
            'post_type' => 'agent',
            'posts_per_page' => -1
          ));
          ?>
          <select name="simaks_plugin_agent">
            <option value=""><?php echo esc_html__('Select Agent', 'simaks-plugin') ?></option>
            <?php
            foreach ($all_agents as $current_agent) {
              $is_selected_agent = selected($agent_query, $current_agent->ID, false); ?>
              <option value="<?php echo $current_agent->ID; ?>" <?php echo $is_selected_agent; ?>>
                <?php echo esc_html($current_agent->post_title); ?>
              </option>
            <?php }
            ?>
          </select>
        <?php endif; ?>

        <input type="submit" name="submit" value="<?php echo esc_html__('Filter', 'simaks-plugin') ?>">
      </form>
    </div>


    <?php
    $output = ob_get_contents();
    ob_end_clean();

    return $output;
  }
}

$simaks_plugin_shortcodes = new SimaksPluginShortcodes();
$simaks_plugin_shortcodes->register();
