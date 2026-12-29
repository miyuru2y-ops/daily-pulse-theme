<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="google-site-verification" content="E7BUJzfq4bAehXHePYSRv_96bwgaqWjpg04xsfZoYtY" />
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="masthead">
  <div class="wrap mast-in">
    <a class="brand" href="<?php echo esc_url(home_url('/')); ?>" aria-label="OGamei home">
      <span class="brand-mark" aria-hidden="true">O</span><span class="brand-name">OGamei</span>
    </a>
    <nav class="mainnav" aria-label="Main"><?php dp_main_nav(); ?></nav>
  </div>
</header>
<main>
