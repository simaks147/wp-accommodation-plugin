<?php

$properties = get_posts([
  'post_type' => ['property', 'agent'],
  'posts_per_page' => -1
]);

foreach ($properties as $property) {
  wp_delete_post($property->ID, true);
}