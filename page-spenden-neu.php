<?php
/**
 * Template Name: Spenden neu
 */
get_header();
?>

<?php
while (have_posts()) :
  the_post();
  ?>

    <div class="c-page-full-width">
       <?php the_content(); ?>
    </div>

<?php
endwhile;
get_footer();
