<?php

/**
 * WooCommerce integration.
 */

namespace App;

/**
 * Let WooCommerce find our Blade templates for shop, category and product pages.
 */
add_filter('woocommerce_template_loader_files', function ($templates, $default_file) {
    $map = [
        'archive-product.php' => 'resources/views/woocommerce/archive-product.blade.php',
        'taxonomy-product_cat.php' => 'resources/views/woocommerce/archive-product.blade.php',
        'taxonomy-product_tag.php' => 'resources/views/woocommerce/archive-product.blade.php',
        'single-product.php' => 'resources/views/woocommerce/single-product.blade.php',
    ];

    return isset($map[$default_file])
        ? array_merge([$map[$default_file]], $templates)
        : $templates;
}, 10, 2);

/**
 * Drop WooCommerce's default front-end CSS; the theme styles everything.
 */
add_filter('woocommerce_enqueue_styles', function ($styles) {
    unset($styles['woocommerce-general'], $styles['woocommerce-layout'], $styles['woocommerce-smallscreen']);

    return $styles;
});

/**
 * Shop loop settings.
 */
add_filter('loop_shop_per_page', fn () => 24);
add_filter('loop_shop_columns', fn () => 4);
add_filter('woocommerce_output_related_products_args', function ($args) {
    return array_merge($args, ['posts_per_page' => 4, 'columns' => 4]);
});

/**
 * Breadcrumb markup.
 */
add_filter('woocommerce_breadcrumb_defaults', function () {
    return [
        'delimiter' => '<span class="mx-2 text-line-strong" aria-hidden="true">/</span>',
        'wrap_before' => '<nav class="text-xs text-muted" aria-label="Breadcrumb">',
        'wrap_after' => '</nav>',
        'before' => '',
        'after' => '',
        'home' => 'Início',
    ];
});

/**
 * Keep the header cart count in sync after AJAX add-to-cart.
 */
add_filter('woocommerce_add_to_cart_fragments', function ($fragments) {
    $count = WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
    $fragments['span.dea-cart-count'] = '<span class="dea-cart-count absolute -right-1 -top-1 grid h-5 min-w-5 place-items-center rounded-full bg-gold px-1 text-[10px] font-bold text-white'.($count ? '' : ' hidden').'">'.$count.'</span>';

    return $fragments;
});

/**
 * Sample-data images: attachments imported with a `_dea_remote_src` meta value
 * are served straight from that URL until the real media library is migrated.
 */
add_filter('wp_get_attachment_image_src', function ($image, $id, $size) {
    $remote = get_post_meta($id, '_dea_remote_src', true);
    if (! $remote) {
        return $image;
    }

    // Only the 150px and 300px crops exist for every image on the live site.
    $sizes = [
        'thumbnail' => [150, '-150x150'],
        'woocommerce_gallery_thumbnail' => [150, '-150x150'],
        'medium' => [300, '-300x300'],
    ];
    [$w, $suffix] = is_string($size) && isset($sizes[$size]) ? $sizes[$size] : [1000, ''];
    $url = $suffix ? preg_replace('/(\.[a-z]+)$/i', $suffix.'$1', $remote) : $remote;

    return [$url, $w, $w, (bool) $suffix];
}, 10, 3);

add_filter('wp_get_attachment_url', function ($url, $id) {
    return get_post_meta($id, '_dea_remote_src', true) ?: $url;
}, 10, 2);

add_filter('wp_calculate_image_srcset', function ($sources, $size, $src, $meta, $id) {
    return get_post_meta($id, '_dea_remote_src', true) ? false : $sources;
}, 10, 5);

/**
 * Helpers used by the views.
 */
function dea_product_secondary_image($product): ?string
{
    $ids = $product->get_gallery_image_ids();

    return $ids ? wp_get_attachment_image($ids[0], 'woocommerce_thumbnail', false, [
        'class' => 'absolute inset-0 h-full w-full object-cover opacity-0 transition-opacity duration-500 group-hover:opacity-100',
        'loading' => 'lazy',
        'alt' => '',
    ]) : null;
}

/**
 * Image for a product category: its own thumbnail, else the newest product's image.
 */
function dea_term_image($term, string $size = 'woocommerce_thumbnail', array $attr = []): string
{
    $attr = array_merge(['class' => 'h-full w-full object-cover', 'loading' => 'lazy', 'alt' => ''], $attr);
    $thumb = (int) get_term_meta($term->term_id, 'thumbnail_id', true);
    if ($thumb) {
        return wp_get_attachment_image($thumb, $size, false, $attr);
    }
    $ids = wc_get_products(['category' => dea_term_and_children($term->slug), 'limit' => 1, 'return' => 'ids', 'status' => 'publish']);

    return $ids ? (wc_get_product($ids[0])->get_image($size, $attr) ?: '') : '';
}

/**
 * Newest products in a category.
 */
function dea_products_in(string $slug, int $limit = 8): array
{
    return wc_get_products(['category' => dea_term_and_children($slug), 'limit' => $limit, 'status' => 'publish', 'orderby' => 'date', 'order' => 'DESC']);
}

/**
 * A category slug plus the slugs of all its sub-categories.
 */
function dea_term_and_children(string $slug): array
{
    $term = get_term_by('slug', $slug, 'product_cat');
    if (! $term) {
        return [$slug];
    }
    $children = get_terms(['taxonomy' => 'product_cat', 'child_of' => $term->term_id, 'fields' => 'slugs', 'hide_empty' => false]);

    return array_merge([$slug], is_wp_error($children) ? [] : $children);
}

/**
 * Button labels used on the live store.
 */
// Button labels match the live site exactly.
add_filter('woocommerce_product_single_add_to_cart_text', fn () => 'Comprar');
add_filter('woocommerce_product_add_to_cart_text', fn () => 'ver detalhes');

/**
 * Cart and checkout block buttons: same wording as the live site's cart
 * ("Continuar para a finalização de compra") and checkout ("Finalizar pedido").
 */
add_filter('render_block', function ($html, $block) {
    $labels = [
        'woocommerce/proceed-to-checkout-block' => ['data-button-label', 'Continuar para a finalização de compra'],
        'woocommerce/checkout-actions-block' => ['data-place-order-button-label', 'Finalizar pedido'],
    ];
    if (! isset($labels[$block['blockName'] ?? ''])) {
        return $html;
    }
    [$attr, $label] = $labels[$block['blockName']];

    return preg_replace('/<div\b/', '<div '.$attr.'="'.esc_attr($label).'"', $html, 1);
}, 10, 2);

/**
 * Empty cart state, used inside the cart block: [dea_cart_empty]
 */
add_shortcode('dea_cart_empty', fn () => \Roots\view('partials.cart-empty')->render());

/**
 * Liturgical icon name for a category or page slug (see components/sacred-icon).
 */
function dea_icon_for(string $slug): string
{
    if (str_starts_with($slug, 'colecao-20') && $slug !== 'colecao-2026-2027') {
        return 'calendario';
    }

    return [
        'alvas' => 'alva', 'batinas' => 'batina', 'kit-episcopal' => 'baculo', 'capas' => 'capa',
        'casulas-romanas' => 'casula-romana', 'casulas' => 'casula', 'casula-semigotica' => 'casula-semigotica',
        'dalmaticas' => 'dalmatica', 'kit-ordenacao' => 'kit', 'estolas' => 'estola', 'sobrepeliz' => 'sobrepeliz',
        'mitras' => 'mitra', 'tunicas' => 'tunica', 'modo-de-lavar' => 'lavar',
        'alfaias' => 'alfaia', 'cingulos' => 'cingulo', 'conopeus' => 'conopeu', 'estandarte' => 'estandarte',
        'palas' => 'pala', 'pano-para-ambao' => 'ambao', 'toalhas-de-altar' => 'toalha', 'veus' => 'veu',
        'alamares' => 'alamar', 'bacias-e-bandejas' => 'bandeja', 'caldeiras' => 'caldeira', 'calices' => 'calice',
        'carrilhoes' => 'sino', 'casticais' => 'castical', 'ciborios-e-ambulas' => 'ciborio', 'conjuntos' => 'conjunto',
        'cruzes' => 'cruz', 'galhetas' => 'galheta', 'jarro-e-lavabo' => 'jarro', 'kit-bispo' => 'baculo',
        'lampadas' => 'lampada', 'naveta' => 'naveta', 'ostensorios' => 'ostensorio', 'patenas' => 'patena',
        'pias' => 'pia', 'sacrarios' => 'sacrario', 'tecas' => 'teca', 'turibulos' => 'turibulo',
        'diversos' => 'diversos', 'via-sacra' => 'via-sacra',
        'colecao-2026-2027' => 'estrela', 'ano-vocacional' => 'estrela', 'colecao-mariana' => 'mariana',
        'colecao-jubileu-da-misericordia' => 'porta', 'linha-economica' => 'etiqueta', 'conjuntos-especiais' => 'camadas',
        'colecao-especial' => 'estrela', 'colecao-de-personalizados' => 'agulha', 'colecao-barcelona-gaudi' => 'catedral',
        'dea-belo-horizonte' => 'online', 'dea-brasilia' => 'loja', 'dea-rio-de-janeiro' => 'loja', 'da-sao-paulo-2' => 'loja',
        'personalizacao-casula' => 'agulha',
        'paramentos' => 'casula', 'metais' => 'calice', 'outros-produtos' => 'alfaia', 'colecoes' => 'estrela',
    ][$slug] ?? 'cruz';
}

/**
 * Reassurance notes under the cart's checkout button.
 */
add_filter('render_block_woocommerce/proceed-to-checkout-block', function ($html) {
    return $html.\Roots\view('partials.cart-assure', ['light' => true])->render();
});

add_filter('render_block_woocommerce/cart-line-items-block', function ($html) {
    return $html.\Roots\view('partials.cart-continue')->render();
});

add_filter('render_block_woocommerce/checkout-order-summary-block', function ($html) {
    return $html.\Roots\view('partials.cart-assure', ['light' => true])->render();
});

/**
 * Live search: GET /wp-json/dea/v1/search?q=... returns a few matching
 * categories and products for the header search dropdown.
 */
add_action('rest_api_init', function () {
    register_rest_route('dea/v1', '/search', [
        'methods' => 'GET',
        'permission_callback' => '__return_true',
        'args' => ['q' => ['type' => 'string', 'required' => true, 'sanitize_callback' => 'sanitize_text_field']],
        'callback' => function (\WP_REST_Request $request) {
            $q = trim((string) $request['q']);
            if (mb_strlen($q) < 2) {
                return ['products' => [], 'categories' => [], 'total' => 0];
            }

            $query = new \WP_Query([
                'post_type' => 'product',
                'post_status' => 'publish',
                's' => $q,
                'posts_per_page' => 6,
                'no_found_rows' => false,
                'tax_query' => [[
                    'taxonomy' => 'product_visibility',
                    'field' => 'name',
                    'terms' => ['exclude-from-search'],
                    'operator' => 'NOT IN',
                ]],
            ]);

            $text = fn ($html) => trim(preg_replace('/\s+/u', ' ', html_entity_decode(wp_strip_all_tags($html), ENT_QUOTES, 'UTF-8')));

            $products = array_values(array_filter(array_map(function ($post) use ($text) {
                $product = wc_get_product($post);
                if (! $product) {
                    return null;
                }
                $cat = get_the_terms($product->get_id(), 'product_cat');
                $price = $product->is_on_sale() && $product->is_type('simple')
                    ? wc_price($product->get_price())
                    : $product->get_price_html();

                return [
                    'title' => $product->get_name(),
                    'url' => get_permalink($product->get_id()),
                    'image' => wp_get_attachment_image_url($product->get_image_id(), 'thumbnail') ?: wc_placeholder_img_src('thumbnail'),
                    'category' => $cat && ! is_wp_error($cat) ? $cat[0]->name : '',
                    'price' => $text($price),
                ];
            }, $query->posts)));

            $categories = array_map(fn ($t) => [
                'title' => $t->name,
                'url' => get_term_link($t),
                'count' => (int) $t->count,
            ], get_terms([
                'taxonomy' => 'product_cat',
                'name__like' => $q,
                'hide_empty' => true,
                'number' => 3,
                'exclude' => [get_option('default_product_cat')],
            ]) ?: []);

            return [
                'products' => $products,
                'categories' => $categories,
                'total' => (int) $query->found_posts,
                'all' => add_query_arg(['s' => $q, 'post_type' => 'product'], home_url('/')),
            ];
        },
    ]);
});
