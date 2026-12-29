<?php get_header(); while (have_posts()) : the_post(); ?>
<div class="wrap">
<article class="story">
  <?php $parent = wp_get_post_parent_id(get_the_ID()); if ($parent) : ?>
  <nav class="crumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url(home_url('/')); ?>">Home</a> &rsaquo; <a href="<?php echo esc_url(get_permalink($parent)); ?>"><?php echo esc_html(get_the_title($parent)); ?></a> &rsaquo; <span><?php the_title(); ?></span></nav>
  <?php endif; ?>
  <h1><?php the_title(); ?></h1>
  <div class="story-body"><?php the_content(); ?></div>
  <p class="meta">Last updated: <?php echo esc_html(get_the_modified_date()); ?></p>
</article>
</div>
<?php endwhile; get_footer(); ?>
