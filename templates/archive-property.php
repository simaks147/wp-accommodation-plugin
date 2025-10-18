<?php

get_header();

$submit = $_GET['submit'] ?? '';

?>
<div class="simaks-plugin-wrapper">
  <?php $simaks_plugin_template_loader->get_template_part('partials/filter-property'); ?>

  <div class="simaks-plugin-archive">
    <?php
    if ($submit) {
      $args = array(
        'post_type' => 'property',
        'posts_per_page' => -1,
        'post_status' => 'publish',
        'meta_query' => ['relation' => 'AND'],
        'tax_query' => ['relation' => 'AND'],
      );

      if (isset($_GET['simaks_plugin_type']) && !empty($_GET['simaks_plugin_type'])) {
        $args['meta_query'][] = array(
          'key' => 'simaks_plugin_type',
          'value' => sanitize_text_field($_GET['simaks_plugin_type']),
        );
      }

      if (isset($_GET['simaks_plugin_price']) && !empty($_GET['simaks_plugin_price'])) {
        $args['meta_query'][] = array(
          'key' => 'simaks_plugin_price',
          'value' => sanitize_text_field($_GET['simaks_plugin_price']),
          'type' => 'numeric',
          'compare' => '<=',
        );
      }

      if (isset($_GET['simaks_plugin_agent']) && !empty($_GET['simaks_plugin_agent'])) {
        $args['meta_query'][] = array(
          'key' => 'simaks_plugin_agent',
          'value' => sanitize_text_field($_GET['simaks_plugin_agent']),
        );
      }

      if (isset($_GET['simaks_plugin_location']) && !empty($_GET['simaks_plugin_location'])) {
        $args['tax_query'][] = array(
          'taxonomy' => 'location',
          'field' => 'id',
          'terms' => sanitize_text_field($_GET['simaks_plugin_location']),
        );
      }

      if (isset($_GET['simaks_plugin_property_type']) && !empty($_GET['simaks_plugin_property_type'])) {
        $args['tax_query'][] = array(
          'taxonomy' => 'property-type',
          'field' => 'id',
          'terms' => sanitize_text_field($_GET['simaks_plugin_property_type']),
        );
      }

      $properties = get_posts($args);

      if (!empty($properties)) {
        foreach ($properties as $post) {
          setup_postdata($post);
          $simaks_plugin_template_loader->get_template_part('partials/content-property');
        }
      } else {
        echo '<p>' . esc_html__('No posts found', 'simaks-plugin') . '</p>';
      }

      wp_reset_postdata();

    } else {
      if (have_posts()) {
        while (have_posts()) {
          the_post();
          $simaks_plugin_template_loader->get_template_part('partials/content-property');
        }

        posts_nav_link();
      } else {
        echo '<p>' . esc_html__('No posts found', 'simaks-plugin') . '</p>';
      }
    }
    ?>
  </div>
</div>
<?php

get_footer();