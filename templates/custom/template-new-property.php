<?php

/* 
Template Name: Template New Property
*/


get_header();


if (
  isset($_GET['property_added']) &&
  isset($_GET['_wpnonce']) && wp_verify_nonce($_GET['_wpnonce'], 'property_add_success')
) {
  echo '<div class="success-message">Property added successfully!</div>';
}


?>
<div class="simaks-plugin-wrapper">
  <?php
  if (have_posts()) {
    while (have_posts()) {
      the_post();
      ?>

      <div id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
        <h2><?php the_title(); ?></h2>
        <div class="description"><?php the_content(); ?></div>
      </div>

      <?php if (is_user_logged_in()): ?>

        <?php
        $all_agents = get_posts(array(
          'post_type' => 'agent',
          'posts_per_page' => -1
        ));

        $locations = get_terms(array('taxonomy' => 'location', 'hide_empty' => false));
        $types = get_terms(array('taxonomy' => 'property-type', 'hide_empty' => false));
        ?>

        <form method="POST" action="<?php echo SIMAKS_PLUGIN_URL . 'form-action/add-property.php'; ?>"
          enctype="multipart/form-data" id="add-property-form" class="add-property-form">
          <p>
            <label for="property-title"><?php esc_html_e('Add Title', 'simaks-plugin'); ?></label>
            <input type="text" name="property-title" value="" id="property-title" tabindex="1" required>
          </p>
          <p>
            <label for="property-description"><?php esc_html_e('Add Description', 'simaks-plugin'); ?></label>
            <textarea name="property-description" id="property-description" tabindex="2" required></textarea>
          </p>
          <p>
            <label for="property-image"><?php esc_html_e('Add Image', 'simaks-plugin'); ?></label>
            <input type="file" name="property-image" id="property-image" tabindex="3">
          </p>
          <p>
            <label for="property-location"><?php esc_html_e('Select Location', 'simaks-plugin'); ?></label>
            <select name="property-location" id="property-location" tabindex="4">
              <option value=""><?php esc_html_e('Not Selected', 'simaks-plugin'); ?></option>
              <?php
              if (!empty($locations)) {
                foreach ($locations as $location) {
                  echo '<option value="' . $location->term_id . '">' . $location->name . '</option>';
                }
              }
              ?>
            </select>
          </p>
          <p>
            <label for="property-type"><?php esc_html_e('Select Type', 'simaks-plugin'); ?></label>
            <select name="property-type" id="property-type" tabindex="5">
              <option value=""><?php esc_html_e('Not Selected', 'simaks-plugin'); ?></option>
              <?php
              if (!empty($types)) {
                foreach ($types as $type) {
                  echo '<option value="' . $type->term_id . '">' . $type->name . '</option>';
                }
              }
              ?>
            </select>
          </p>
          <p>
            <label for="property-price"><?php esc_html_e('Add Price', 'simaks-plugin'); ?></label>
            <input type="text" name="property-price" value="" id="property-price" tabindex="6">
          </p>
          <p>
            <label for="property-period"><?php esc_html_e('Add Period', 'simaks-plugin'); ?></label>
            <input type="text" name="property-period" value="" id="property-period" tabindex="7">
          </p>
          <p>
            <label for="property-offer"><?php esc_html_e('Select Offer', 'simaks-plugin'); ?></label>
            <select name="property-offer" id="property-offer" tabindex="8">
              <option value=""><?php esc_html_e('Not Selected', 'simaks-plugin'); ?></option>
              <option value="rent"><?php esc_html_e('Rent', 'simaks-plugin'); ?></option>
              <option value="sale"><?php esc_html_e('Sale', 'simaks-plugin'); ?></option>
              <option value="sold"><?php esc_html_e('Sold', 'simaks-plugin'); ?></option>
            </select>
          </p>
          <p>
            <label for="property-agent"><?php esc_html_e('Select Agent', 'simaks-plugin'); ?></label>
            <select name="property-agent" id="property-agent" tabindex="9">
              <option value=""><?php esc_html_e('Not Selected', 'simaks-plugin'); ?></option>
              <?php
              if (!empty($all_agents)) {
                foreach ($all_agents as $agent) {
                  echo '<option value="' . $agent->ID . '">' . $agent->post_title . '</option>';
                }
              }
              ?>
            </select>
          </p>
          <p>
            <?php
            wp_nonce_field('simaks_plugin_add_property_field', '_simaks_plugin_add_property_nonce');
            ?>
            <input type="hidden" name="action" value="simaks_plugin_add_property">
            <input type="submit" name="property-submit" id="property-submit" tabindex="9" value="Add New Property">
          </p>
        </form>

      <?php endif; ?>

      <?php
    }
  }
  ?>
</div>
<?php

get_footer();