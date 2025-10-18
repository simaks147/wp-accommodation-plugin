<?php

get_header();

?>
<div class="simaks-plugin-wrapper">
  <?php
  if (have_posts()) {
    ?>
    <div class="simaks-plugin-single">
      <?php
      while (have_posts()) {
        the_post();
        $simaks_plugin_template_loader->get_template_part('partials/content-property');
      }
      ?>
    </div>
    <?php
  }
  ?>
</div>
<?php

get_footer();