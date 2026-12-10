<?php
/**
 * Prints the product and category index used by the static demo's search.
 * Run with: wp eval-file bin/demo/search-index.php
 */
$text = fn ($html) => trim(preg_replace('/\s+/u', ' ', html_entity_decode(wp_strip_all_tags($html), ENT_QUOTES, 'UTF-8')));
$path = fn ($url) => preg_replace('#^https?://[^/]+#', '', $url);

$ids = get_posts([
    'post_type' => 'product',
    'post_status' => 'publish',
    'numberposts' => -1,
    'fields' => 'ids',
    'orderby' => 'menu_order title',
    'order' => 'ASC',
    'tax_query' => [[
        'taxonomy' => 'product_visibility',
        'field' => 'name',
        'terms' => ['exclude-from-search'],
        'operator' => 'NOT IN',
    ]],
]);

$products = [];
foreach ($ids as $id) {
    $product = wc_get_product($id);
    if (! $product) {
        continue;
    }
    $cats = get_the_terms($id, 'product_cat');
    $names = $cats && ! is_wp_error($cats) ? wp_list_pluck($cats, 'name') : [];
    $price = $product->is_on_sale() && $product->is_type('simple') ? wc_price($product->get_price()) : $product->get_price_html();
    $image = $product->get_image_id();
    $products[] = [
        't' => $product->get_name(),
        'u' => $path(get_permalink($id)),
        'i' => wp_get_attachment_image_url($image, 'thumbnail') ?: wc_placeholder_img_src('thumbnail'),
        'f' => wp_get_attachment_image_url($image, 'woocommerce_single') ?: wc_placeholder_img_src('woocommerce_single'),
        'c' => $names[0] ?? '',
        'k' => implode(' ', array_merge($names, [$product->get_sku(), $text($product->get_short_description())])),
        'p' => $text($price),
    ];
}

$categories = array_values(array_map(fn ($t) => [
    't' => $t->name,
    'u' => $path(get_term_link($t)),
    'n' => (int) $t->count,
], get_terms(['taxonomy' => 'product_cat', 'hide_empty' => true, 'exclude' => [get_option('default_product_cat')]]) ?: []));

echo wp_json_encode(['products' => $products, 'categories' => $categories], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
