<?php
$type = isset($_GET['simaks_plugin_type']) ? sanitize_text_field($_GET['simaks_plugin_type']) : '';
$price = isset($_GET['simaks_plugin_price']) ? sanitize_text_field($_GET['simaks_plugin_price']) : '';
$agent = isset($_GET['simaks_plugin_agent']) ? sanitize_text_field($_GET['simaks_plugin_agent']) : '';
$location = isset($_GET['simaks_plugin_location']) ? sanitize_text_field($_GET['simaks_plugin_location']) : '';
$property_type = isset($_GET['simaks_plugin_property_type']) ? sanitize_text_field($_GET['simaks_plugin_property_type']) : '';
$filter_title = get_option('simaks-plugin-settings-options')['filter-title'] ?: '';


$is_selected_type = array(
  'rent' => selected($type, 'rent', false),
  'sale' => selected($type, 'sale', false),
  'sold' => selected($type, 'sold', false)
);

$all_agents = get_posts(array(
  'post_type' => 'agent',
  'posts_per_page' => -1
));
?>

<div class="filter-property">
  <?php
  if ($filter_title) {
    echo '<h2>' . esc_html($filter_title) . '</h2>';
  }
  ?>

  <form action="<?php echo get_post_type_archive_link('property') ?>">
    <select name="simaks_plugin_location">
      <option value=""><?php echo esc_html__('Select Location', 'simaks-plugin') ?></option>
      <?php SimaksPlugin::get_terms_hierarchical('location', $location); ?>
    </select>

    <select name="simaks_plugin_property_type">
      <option value=""><?php echo esc_html__('Select Property Type', 'simaks-plugin') ?></option>
      <?php SimaksPlugin::get_terms_hierarchical('property-type', $property_type); ?>
    </select>

    <input type="text" name="simaks_plugin_price" value="<?php echo esc_attr($price); ?>"
      placeholder="<?php echo esc_html__('Max Price', 'simaks-plugin') ?>">

    <select name="simaks_plugin_type">
      <option value=""><?php echo esc_html__('Select Type', 'simaks-plugin') ?></option>
      <option value="rent" <?php echo $is_selected_type['rent']; ?>><?php echo esc_html__('Rent', 'simaks-plugin'); ?>
      </option>
      <option value="sale" <?php echo $is_selected_type['sale']; ?>><?php echo esc_html__('Sale', 'simaks-plugin'); ?>
      </option>
      <option value="sold" <?php echo $is_selected_type['sold']; ?>><?php echo esc_html__('Sold', 'simaks-plugin'); ?>
      </option>
    </select>

    <select name="simaks_plugin_agent">
      <option value=""><?php echo esc_html__('Select Agent', 'simaks-plugin') ?></option>
      <?php
      foreach ($all_agents as $current_agent) {
        $is_selected_agent = selected($agent, $current_agent->ID, false); ?>
        <option value="<?php echo $current_agent->ID; ?>" <?php echo $is_selected_agent; ?>>
          <?php echo esc_html($current_agent->post_title); ?>
        </option>
      <?php }
      ?>
    </select>

    <input type="submit" name="submit" value="<?php echo esc_html__('Filter', 'simaks-plugin') ?>">
  </form>
</div>