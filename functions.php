<?php
/**
 * OGamei theme — gaming codes, guides and tools.
 * Lean by design: no frameworks, no jQuery, no page builders.
 */
if (!defined('ABSPATH')) exit;
define('DP_VERSION', '2.0.0');

add_action('after_setup_theme', 'dp_setup');
function dp_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script'));
}
add_action('wp_enqueue_scripts', 'dp_assets');
function dp_assets() {
    wp_enqueue_style('ogamei', get_stylesheet_uri(), array(), DP_VERSION);
    wp_enqueue_script('ogamei-tools', get_template_directory_uri() . '/dp.js', array(), DP_VERSION, true);
}
remove_action('wp_head', 'wp_generator');
remove_action('wp_head', 'rel_canonical');

/* Sitemap: evergreen pages only. No posts, no taxonomies, no users. */
add_filter('wp_sitemaps_post_types', function ($types) {
    return isset($types['page']) ? array('page' => $types['page']) : array();
});
add_filter('wp_sitemaps_taxonomies', function () { return array(); });
add_filter('wp_sitemaps_add_provider', function ($provider, $name) {
    if ($name === 'users') return false;
    return $provider;
}, 10, 2);

/* Page meta written via REST: meta description + FAQ JSON. */
add_action('init', 'dp_register_meta');
function dp_register_meta() {
    foreach (array('dp_meta_desc', 'dp_faq') as $key) {
        register_meta('page', $key, array(
            'type' => 'string', 'single' => true, 'show_in_rest' => true,
            'auth_callback' => function () { return current_user_can('edit_pages'); },
        ));
    }
}

function dp_word_safe_trim($text, $max = 160) {
    $text = trim(preg_replace('/\s+/', ' ', $text));
    if (mb_strlen($text) <= $max) return $text;
    $cut = mb_substr($text, 0, $max - 1);
    $cut = preg_replace('/\s+\S*$/u', '', $cut);
    return rtrim($cut) . '…';
}

function dp_meta_description() {
    if (is_front_page()) {
        return 'Working game codes, sensitivity settings and free gaming tools — checked daily, with honest notes on what is verified.';
    }
    if (is_singular()) {
        $id = get_queried_object_id();
        $desc = get_post_meta($id, 'dp_meta_desc', true);
        if (!$desc) $desc = get_the_excerpt($id);
        if (!$desc) $desc = wp_trim_words(wp_strip_all_tags(get_post_field('post_content', $id)), 30);
        return dp_word_safe_trim(wp_strip_all_tags($desc), 160);
    }
    return '';
}

add_action('wp_head', 'dp_meta_tags', 1);
function dp_meta_tags() {
    if (defined('WPSEO_VERSION') || defined('RANK_MATH_VERSION')) return;
    $canon = is_404() ? '' : (is_singular() ? get_permalink(get_queried_object_id()) : home_url('/'));
    if ($canon) echo '<link rel="canonical" href="' . esc_url($canon) . '">' . "\n";
    if (is_author() || is_date() || is_search() || is_category() || is_tag() || is_archive()) {
        echo '<meta name="robots" content="noindex,follow">' . "\n";
    }
    $desc = dp_meta_description();
    if ($desc) {
        echo '<meta name="description" content="' . esc_attr($desc) . '">' . "\n";
        echo '<meta property="og:description" content="' . esc_attr($desc) . '">' . "\n";
        echo '<meta name="twitter:description" content="' . esc_attr($desc) . '">' . "\n";
    }
    $title = wp_get_document_title();
    echo '<meta property="og:title" content="' . esc_attr($title) . '">' . "\n";
    echo '<meta name="twitter:title" content="' . esc_attr($title) . '">' . "\n";
    echo '<meta property="og:type" content="website">' . "\n";
    if ($canon) echo '<meta property="og:url" content="' . esc_url($canon) . '">' . "\n";
    echo '<meta property="og:site_name" content="OGamei">' . "\n";
    echo '<meta name="twitter:card" content="summary">' . "\n";
}

add_action('wp_head', 'dp_json_ld', 2);
function dp_json_ld() {
    if (defined('WPSEO_VERSION') || defined('RANK_MATH_VERSION')) return;
    $home = home_url('/');
    $schemas = array(
        array('@context' => 'https://schema.org', '@type' => 'Organization', 'name' => 'OGamei', 'url' => $home),
        array('@context' => 'https://schema.org', '@type' => 'WebSite', 'name' => 'OGamei', 'url' => $home),
    );
    if (is_page()) {
        $id = get_queried_object_id();
        $faq = get_post_meta($id, 'dp_faq', true);
        if ($faq) {
            $items = json_decode($faq, true);
            if (is_array($items) && $items) {
                $entities = array();
                foreach ($items as $qa) {
                    if (empty($qa['q']) || empty($qa['a'])) continue;
                    $entities[] = array(
                        '@type' => 'Question', 'name' => $qa['q'],
                        'acceptedAnswer' => array('@type' => 'Answer', 'text' => $qa['a']),
                    );
                }
                if ($entities) {
                    $schemas[] = array('@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $entities);
                }
            }
        }
        $parent = wp_get_post_parent_id($id);
        $crumbs = array(array('@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $home));
        $pos = 2;
        if ($parent) {
            $crumbs[] = array('@type' => 'ListItem', 'position' => $pos++, 'name' => get_the_title($parent), 'item' => get_permalink($parent));
        }
        $crumbs[] = array('@type' => 'ListItem', 'position' => $pos, 'name' => get_the_title($id), 'item' => get_permalink($id));
        $schemas[] = array('@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $crumbs);
    }
    foreach ($schemas as $schema) {
        echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";
    }
}

/** Main navigation: Codes, Guides, Tools, About, Contact. */
function dp_main_nav() {
    $items = array(
        array('codes', 'Codes'), array('guides', 'Guides'), array('tools', 'Tools'),
        array('about', 'About'), array('contact', 'Contact'),
    );
    $current = is_page() ? get_post_field('post_name', get_queried_object_id()) : '';
    $parent = is_page() ? wp_get_post_parent_id(get_queried_object_id()) : 0;
    $parent_slug = $parent ? get_post_field('post_name', $parent) : '';
    foreach ($items as $item) {
        $page = get_page_by_path($item[0]);
        if (!$page) continue;
        $on = ($current === $item[0] || $parent_slug === $item[0]) ? ' class="on"' : '';
        echo '<a href="' . esc_url(get_permalink($page)) . '"' . $on . '>' . esc_html($item[1]) . '</a>';
    }
}

/** Card linking to a page by path; renders nothing if the page is missing. */
function dp_page_card($path, $kicker, $blurb) {
    $page = get_page_by_path($path);
    if (!$page) return;
    echo '<a class="card" href="' . esc_url(get_permalink($page)) . '">';
    echo '<span class="kicker">' . esc_html($kicker) . '</span>';
    echo '<h3>' . esc_html(get_the_title($page)) . '</h3>';
    echo '<p>' . esc_html($blurb) . '</p>';
    echo '<span class="card-cta">Open &rarr;</span></a>';
}
