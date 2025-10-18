<?php

get_header();

?>
<div class="simaks-plugin-wrapper">
  <?php
  if (have_posts()) {
    ?>
    <div class="simaks-plugin-archive">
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
          <div class="description"><?php the_excerpt(); ?></div>
          <a href="<?php the_permalink(); ?>"><?php esc_html_e('Read more', 'simaks-plugin'); ?></a>
        </article>
        <?php
      }
      ?>
    </div>
    <?php
    posts_nav_link();
  } else {
    echo '<p>' . esc_html__('No posts found', 'simaks-plugin') . '</p>';
  }
  ?>
</div>
<?php

get_footer();