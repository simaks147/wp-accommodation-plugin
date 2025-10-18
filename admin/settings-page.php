<?php settings_errors() ?>

<form action="options.php" method="POST">
  <?php
  settings_fields('simaks-plugin-settings-group');
  do_settings_sections('simaks-plugin-settings');
  submit_button();
  ?>
</form>