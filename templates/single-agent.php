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
        ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
          <h2><?php the_title(); ?></h2>
          <?php
          if (has_post_thumbnail()) {
            the_post_thumbnail('large');
          }
          ?>
          <div class="description"><?php the_content(); ?></div>
        </article>
        <?php
      }
      ?>
    </div>
    <?php
  }
  ?>
</div>
<?php

get_footer();