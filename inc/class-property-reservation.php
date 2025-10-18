<?php

class SimaksPluginPropertyReservation
{
  public function __construct()
  {
    add_action('wp_enqueue_scripts', array($this, 'enqueue'));
    add_action('init', array($this, 'property_reservation_shortcode'));

    add_action('wp_ajax_simaks_plugin_property_reservation', array($this, 'property_reservation_form'));
    add_action('wp_ajax_nopriv_simaks_plugin_property_reservation', array($this, 'property_reservation_form'));
  }

  public function enqueue()
  {
    if (is_singular('property')) {
      wp_enqueue_script('simaks-plugin-property-reservation', SIMAKS_PLUGIN_URL . 'assets/js/front/property-reservation.js', array(), '1.0.0', true);

      wp_localize_script('simaks-plugin-property-reservation', 'simaks_plugin_property_reservation', array(
        'form_id' => 'simaks-plugin-property-reservation-form',
        'button_id' => 'simaks-plugin-property-reservation-submit',
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('_wpnonce'),
        'action' => 'simaks_plugin_property_reservation'
      ));
    }
  }

  public function property_reservation_shortcode()
  {
    add_shortcode('simaks-plugin-property-reservation', array($this, 'property_reservation_html'));
  }

  public function property_reservation_html($atts)
  {
    extract(shortcode_atts(array(
      'title' => 'Reservation',
      'type' => 0,
      'price' => 0,
      'agent' => 0,
      'location' => 0,
      'property_type' => 0
    ), $atts));
    ?>

    <h3><?php esc_html_e($title, 'simaks-plugin') ?></h3>

    <form method="POST" id="simaks-plugin-property-reservation-form">
      <input type="text" name="name">
      <input type="email" name="email">
      <input type="text" name="phone">

      <?php if (!empty($type)): ?>
        <input type="hidden" name="type" value="<?php echo $type; ?>">
      <?php endif; ?>

      <?php if (!empty($price)): ?>
        <input type="hidden" name="price" value="<?php echo $price; ?>">
      <?php endif; ?>

      <?php if (!empty($agent)): ?>
        <input type="hidden" name="agent" value="<?php echo $agent; ?>">
      <?php endif; ?>

      <?php if (!empty($location)): ?>
        <input type="hidden" name="location" value="<?php echo $location; ?>">
      <?php endif; ?>

      <?php if (!empty($property_type)): ?>
        <input type="hidden" name="property_type" value="<?php echo $property_type; ?>">
      <?php endif; ?>

      <input type="submit" name="submit" id="simaks-plugin-property-reservation-submit">
    </form>

    <?php
  }

  public function property_reservation_form()
  {
    check_ajax_referer('_wpnonce', 'nonce');

    $data = array();
    $admin_message = '';

    if (!empty($_POST)) {
      if (isset($_POST['name'])) {
        $data['name'] = sanitize_text_field($_POST['name']);
        $admin_message .= 'Name: ' . $data['name'] . '<br>';
      }

      if (isset($_POST['email'])) {
        $data['email'] = sanitize_email($_POST['email']);
        $admin_message .= 'Email: ' . $data['email'] . '<br>';
      }

      if (isset($_POST['phone'])) {
        $data['phone'] = sanitize_text_field($_POST['phone']);
        $admin_message .= 'Phone: ' . $data['phone'] . '<br>';
      }

      if (isset($_POST['type'])) {
        $data['type'] = sanitize_text_field($_POST['type']);
        $admin_message .= 'Type: ' . $data['type'] . '<br>';
      }

      if (isset($_POST['price'])) {
        $data['price'] = sanitize_text_field($_POST['price']);
        $admin_message .= 'Price: ' . $data['price'] . '<br>';
      }

      if (isset($_POST['agent'])) {
        $data['agent'] = sanitize_text_field($_POST['agent']);
        $admin_message .= 'Agent: ' . $data['agent'] . '<br>';
      }

      if (isset($_POST['location'])) {
        $data['location'] = sanitize_text_field($_POST['location']);
        $admin_message .= 'Location: ' . $data['location'] . '<br>';
      }

      if (isset($_POST['property_type'])) {
        $data['property_type'] = sanitize_text_field($_POST['property_type']);
        $admin_message .= 'Property Type: ' . $data['property_type'] . '<br>';
      }

      // admin email
      wp_mail(
        get_option('admin_email'),
        esc_html__('New reservation', 'simaks-plugin'),
        $admin_message
      );

      // client email
      wp_mail(
        $data['email'],
        esc_html__('Your reservation', 'simaks-plugin'),
        'Hello ' . $data['name'] . ', thank you for your reservation'
      );

    } else {
      $data = array('error' => esc_html__('Form data is empty', 'simaks-plugin'));
    }

    echo json_encode($data);

    wp_die();
  }
}

new SimaksPluginPropertyReservation();