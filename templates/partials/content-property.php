<?php
$current_post_id = get_the_ID();
$locations = get_the_terms($current_post_id, 'location');
$types = get_the_terms($current_post_id, 'property-type');
$price = get_post_meta($current_post_id, 'simaks_plugin_price', true);
$offer = get_post_meta($current_post_id, 'simaks_plugin_type', true);
$period = get_post_meta($current_post_id, 'simaks_plugin_period', true);
$agent_id = get_post_meta($current_post_id, 'simaks_plugin_agent', true);
$agent = $agent_id ? get_post($agent_id)->post_title : '';
?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
  <h2><?php the_title(); ?></h2>

  <?php
  if (has_post_thumbnail()) {
    the_post_thumbnail();
  }
  ?>

  <div class="description"><?php the_excerpt(); ?></div>
  <div class="property_info">
    <div class="location"><?php esc_html_e('Location: ', 'simaks-plugin');
    foreach ($locations as $location) {
      echo esc_html($location->name);
    }
    ?>
    </div>
    <div class="type"><?php esc_html_e('Type: ', 'simaks-plugin');
    foreach ($types as $type) {
      echo esc_html($type->name);
    }
    ?></div>
    <div class="price"><?php esc_html_e('Price: ', 'simaks-plugin');
    echo esc_html($price); ?></div>
    <div class="offer"><?php esc_html_e('Offer: ', 'simaks-plugin');
    echo esc_html($offer); ?></div>
    <div class="period"><?php esc_html_e('Period: ', 'simaks-plugin');
    echo esc_html($period); ?></div>
    <div class="agent"><?php esc_html_e('Agent: ', 'simaks-plugin');
    echo esc_html($agent); ?></div>
  </div>

  <?php if (!is_singular('property')): ?>
    <a href="<?php the_permalink(); ?>"><?php esc_html_e('Read more', 'simaks-plugin'); ?></a>
  <?php endif; ?>

  <?php

  if (is_singular('property')) {
    $location_names = array();
    foreach ($locations as $location) {
      $location_names[] = $location->name;
    }

    $type_names = array();
    foreach ($types as $type) {
      $type_names[] = $type->name;
    }

    do_shortcode('[simaks-plugin-property-reservation 
      type="' . $offer .
      '" price="' . $price .
      '" agent="' . $agent .
      '" location="' . implode(',', $location_names) .
      '" property_type="' . implode(',', $type_names) .
      '"]');
  }

  ?>

</article>