<?php

require(__DIR__ . '/../../../../wp-load.php');

if (
  isset($_POST['action']) &&
  $_POST['action'] == 'simaks_plugin_add_property' &&
  is_user_logged_in() &&
  wp_verify_nonce($_POST['_simaks_plugin_add_property_nonce'], 'simaks_plugin_add_property_field')
) {

  // no add function for image
  $simaks_plugin_property_post = array(
    'post_title' => sanitize_text_field($_POST['property-title']),
    'post_type' => 'property',
    'post_content' => sanitize_textarea_field($_POST['property-description']),
    'post_author' => get_current_user_id(),
    'post_status' => 'pending',
  );

  $simaks_plugin_property_post_id = wp_insert_post($simaks_plugin_property_post);

  // metabox
  if (isset($_POST['property-price'])) {
    update_post_meta($simaks_plugin_property_post_id, 'simaks_plugin_price', sanitize_text_field(intval($_POST['property-price'])));
  }

  if (isset($_POST['property-period'])) {
    update_post_meta($simaks_plugin_property_post_id, 'simaks_plugin_period', sanitize_text_field($_POST['property-period']));
  }

  if (isset($_POST['property-agent']) && $_POST['property-agent'] != '') {
    update_post_meta($simaks_plugin_property_post_id, 'simaks_plugin_agent', sanitize_text_field($_POST['property-agent']));
  }

  if (isset($_POST['property-offer']) && $_POST['property-offer'] != '') {
    update_post_meta($simaks_plugin_property_post_id, 'simaks_plugin_type', sanitize_text_field($_POST['property-offer']));
  }

  // taxonomy 
  if (isset($_POST['property-location']) && $_POST['property-location'] != '') {
    wp_set_object_terms($simaks_plugin_property_post_id, intval(sanitize_text_field($_POST['property-location'])), 'location');
  }

  if (isset($_POST['property-type']) && $_POST['property-type'] != '') {
    wp_set_object_terms($simaks_plugin_property_post_id, intval(sanitize_text_field($_POST['property-type'])), 'property-type');
  }

  $nonce = wp_create_nonce('property_add_success');
  wp_safe_redirect(add_query_arg(['_wpnonce' => $nonce, 'property_added' => true], wp_get_referer()));
  exit();
}