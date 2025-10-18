<?php

class SimaksPluginCpt
{
  public function register()
  {
    add_action('init', array($this, 'custom_post_type'));
    add_action('add_meta_boxes', array($this, 'add_meta_box_property'));
    add_action('save_post', array($this, 'save_meta_box_property'), 10, 2);

    add_filter('manage_property_posts_columns', array($this, 'custom_columns_property'));
    add_filter('manage_property_posts_custom_column', array($this, 'custom_columns_property_data'), 10, 2);
    add_filter('manage_edit-property_sortable_columns', array($this, 'custom_columns_property_sort'));
    add_action('pre_get_posts', array($this, 'custom_columns_property_order'));
  }


  public function add_meta_box_property()
  {
    add_meta_box(
      'property_settings',
      esc_html__('Property Settings', 'simaks-plugin'),
      array($this, 'property_meta_box_html'),
      'property',
      'normal'
    );
  }

  public function save_meta_box_property($post_id, $post)
  {
    if (
      !isset($_POST['_simaks_plugin_meta_box_nonce']) ||
      !wp_verify_nonce($_POST['_simaks_plugin_meta_box_nonce'], 'simaks_plugin_meta_box_field')
    ) {
      return $post_id;
    }

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
      return $post_id;
    }

    $post_type_object = get_post_type_object($post->post_type);
    if (!current_user_can($post_type_object->cap->edit_post, $post_id)) {
      return $post_id;
    }

    if (is_null($_POST['simaks_plugin_price'])) {
      delete_post_meta($post_id, 'simaks_plugin_price');
    } else {
      update_post_meta($post_id, 'simaks_plugin_price', sanitize_text_field(intval($_POST['simaks_plugin_price'])));
    }

    if (is_null($_POST['simaks_plugin_period'])) {
      delete_post_meta($post_id, 'simaks_plugin_period');
    } else {
      update_post_meta($post_id, 'simaks_plugin_period', sanitize_text_field($_POST['simaks_plugin_period']));
    }

    if (is_null($_POST['simaks_plugin_agent'])) {
      delete_post_meta($post_id, 'simaks_plugin_agent');
    } else {
      update_post_meta($post_id, 'simaks_plugin_agent', sanitize_text_field($_POST['simaks_plugin_agent']));
    }

    if (is_null($_POST['simaks_plugin_type'])) {
      delete_post_meta($post_id, 'simaks_plugin_type');
    } else {
      update_post_meta($post_id, 'simaks_plugin_type', sanitize_text_field($_POST['simaks_plugin_type']));
    }
  }

  public function property_meta_box_html($post)
  {
    $price = get_post_meta($post->ID, 'simaks_plugin_price', true);
    $period = get_post_meta($post->ID, 'simaks_plugin_period', true);
    $agent = get_post_meta($post->ID, 'simaks_plugin_agent', true);
    $type = get_post_meta($post->ID, 'simaks_plugin_type', true);

    $is_selected_type = array(
      'rent' => selected($type, 'rent', false),
      'sale' => selected($type, 'sale', false),
      'sold' => selected($type, 'sold', false)
    );

    wp_nonce_field('simaks_plugin_meta_box_field', '_simaks_plugin_meta_box_nonce');

    ?>
    <p>
      <label for="simaks_plugin_price"><?php echo esc_html__('Price', 'simaks-plugin'); ?></label>
      <input type="number" id="simaks_plugin_price" name="simaks_plugin_price" value="<?php echo esc_attr($price); ?>" />
    </p>
    <p>
      <label for="simaks_plugin_period"><?php echo esc_html__('Period', 'simaks-plugin'); ?></label>
      <input type="text" id="simaks_plugin_period" name="simaks_plugin_period" value="<?php echo esc_attr($period); ?>" />
    </p>
    <p>
      <label for="simaks_plugin_type"><?php echo esc_html__('Type', 'simaks-plugin'); ?></label>
      <select name="simaks_plugin_type" id="simaks_plugin_type">
        <option value=""><?php echo esc_html__('Select Type', 'simaks-plugin'); ?></option>
        <option value="rent" <?php echo $is_selected_type['rent']; ?>><?php echo esc_html__('Rent', 'simaks-plugin'); ?>
        </option>
        <option value="sale" <?php echo $is_selected_type['sale']; ?>><?php echo esc_html__('Sale', 'simaks-plugin'); ?>
        </option>
        <option value="sold" <?php echo $is_selected_type['sold']; ?>><?php echo esc_html__('Sold', 'simaks-plugin'); ?>
        </option>
      </select>
    </p>
    <?php

    $all_agents = get_posts(array(
      'post_type' => 'agent',
      'posts_per_page' => -1
    ));

    if ($all_agents) { ?>
      <p>
        <label for="simaks_plugin_agent"><?php echo esc_html__('Agent', 'simaks-plugin'); ?></label>
        <select name="simaks_plugin_agent" id="simaks_plugin_agent">
          <option value=""><?php echo esc_html__('Select Agent', 'simaks-plugin'); ?></option>
          <?php
          foreach ($all_agents as $current_agent) {
            $is_selected_agent = selected($agent, $current_agent->ID, false); ?>
            <option value="<?php echo $current_agent->ID; ?>" <?php echo $is_selected_agent; ?>>
              <?php echo esc_html($current_agent->post_title); ?>
            </option>
          <?php }
          ?>
        </select>
      </p>
      <?php
    }
  }

  public function custom_post_type()
  {
    register_taxonomy(
      'location',
      'property',
      array(
        'hierarchical' => true,
        'rewrite' => array('slug' => 'properties/location'),
        'show_admin_column' => true,
        'query_var' => true,
        'show_ui' => true,
        'labels' => array(
          'name' => esc_html__('Location', 'simaks-plugin'),
          'singular_name' => esc_html__('Location', 'simaks-plugin'),
          'search_items' => esc_html__('Search Locations', 'simaks-plugin'),
          'all_items' => esc_html__('All Locations', 'simaks-plugin'),
          'parent_item' => esc_html__('Parent Location', 'simaks-plugin'),
          'parent_item_colon' => esc_html__('Parent Location:', 'simaks-plugin'),
          'edit_item' => esc_html__('Edit Location', 'simaks-plugin'),
          'update_item' => esc_html__('Update Location', 'simaks-plugin'),
          'add_new_item' => esc_html__('Add New Location', 'simaks-plugin'),
          'new_item_name' => esc_html__('New Location Name', 'simaks-plugin'),
          'menu_name' => esc_html__('Location', 'simaks-plugin'),
        )
      )
    );

    register_taxonomy(
      'property-type',
      'property',
      array(
        'hierarchical' => true,
        'rewrite' => array('slug' => 'properties/property-type'),
        'show_admin_column' => true,
        'query_var' => true,
        'show_ui' => true,
        'labels' => array(
          'name' => esc_html__('Type', 'simaks-plugin'),
          'singular_name' => esc_html__('Type', 'simaks-plugin'),
          'search_items' => esc_html__('Search Types', 'simaks-plugin'),
          'all_items' => esc_html__('All Types', 'simaks-plugin'),
          'parent_item' => esc_html__('Parent Type', 'simaks-plugin'),
          'parent_item_colon' => esc_html__('Parent Type:', 'simaks-plugin'),
          'edit_item' => esc_html__('Edit Type', 'simaks-plugin'),
          'update_item' => esc_html__('Update Type', 'simaks-plugin'),
          'add_new_item' => esc_html__('Add New Type', 'simaks-plugin'),
          'new_item_name' => esc_html__('New Type Name', 'simaks-plugin'),
          'menu_name' => esc_html__('Type', 'simaks-plugin'),
        )
      )
    );

    register_post_type(
      'property',
      array(
        'labels' => array(
          'name' => esc_html__('Properties', 'simaks-plugin'),
          'singular_name' => esc_html__('Property', 'simaks-plugin'),
        ),
        'public' => true,
        'has_archive' => true,
        'rewrite' => array('slug' => 'properties'),
        'supports' => array('title', 'editor', 'thumbnail'),
      )
    );

    register_post_type(
      'agent',
      array(
        'labels' => array(
          'name' => esc_html__('Agents', 'simaks-plugin'),
          'singular_name' => esc_html__('Agent', 'simaks-plugin'),
        ),
        'public' => true,
        'has_archive' => true,
        'rewrite' => array('slug' => 'agents'),
        'supports' => array('title', 'editor', 'thumbnail'),
        'show_in_rest' => true
      )
    );
  }

  public function custom_columns_property($columns)
  {
    $columns['agent'] = esc_html__('Agent', 'simaks-plugin');
    $columns['price'] = esc_html__('Price', 'simaks-plugin');
    $columns['offer'] = esc_html__('Offer Type', 'simaks-plugin');
    $columns['period'] = esc_html__('Period', 'simaks-plugin');
    return $columns;
  }

  public function custom_columns_property_data($column, $post_id)
  {
    $agent_id = get_post_meta($post_id, 'simaks_plugin_agent', true);
    $agent = $agent_id ? get_the_title($agent_id) : '';

    switch ($column) {
      case 'agent':
        echo $agent;
        break;
      case 'price':
        echo get_post_meta($post_id, 'simaks_plugin_price', true);
        break;
      case 'offer':
        echo get_post_meta($post_id, 'simaks_plugin_type', true);
        break;
      case 'period':
        echo get_post_meta($post_id, 'simaks_plugin_period', true);
        break;
    }
  }

  public function custom_columns_property_sort($columns)
  {
    $columns['price'] = 'price';
    $columns['offer'] = 'offer';
    $columns['period'] = 'period';
    return $columns;
  }

  public function custom_columns_property_order($query)
  {
    if (!is_admin()) {
      return;
    }

    $orderby = $query->get('orderby');

    if (isset($orderby)) {
      switch ($orderby) {
        case 'price':
          $query->set('meta_key', 'simaks_plugin_price');
          $query->set('orderby', 'meta_value_num');
          break;
        case 'offer':
          $query->set('meta_key', 'simaks_plugin_type');
          $query->set('orderby', 'meta_value');
          break;
        case 'period':
          $query->set('meta_key', 'simaks_plugin_period');
          $query->set('orderby', 'meta_value');
          break;
      }
    }
  }
}

$simaksPluginCpt = new SimaksPluginCpt();
$simaksPluginCpt->register();