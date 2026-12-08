<?php
/**
 * Sample-data importer. Run with:  wp eval-file import/import.php
 *
 * Creates categories (same names and slugs as the live store), ~10 products per
 * main category / ~3 per sub-category, pages, menus and WooCommerce settings.
 * Product images point at the live site's uploads until the media library is migrated.
 */

if (! defined('ABSPATH')) {
    exit;
}

const DEA_UPLOADS = 'https://www.deaparamentos.com.br/wp-content/uploads/';

$data = json_decode(file_get_contents(__DIR__.'/data.json'), true);

/* ---------- WooCommerce + WordPress settings ---------- */
update_option('blogname', 'D&A Paramentos');
update_option('blogdescription', 'Paramentos litúrgicos, alfaias e metais sacros');
update_option('timezone_string', 'America/Sao_Paulo');
update_option('date_format', 'd/m/Y');
update_option('woocommerce_currency', 'BRL');
update_option('woocommerce_currency_pos', 'left_space');
update_option('woocommerce_price_thousand_sep', '.');
update_option('woocommerce_price_decimal_sep', ',');
update_option('woocommerce_price_num_decimals', 2);
update_option('woocommerce_default_country', 'BR:SP');
update_option('woocommerce_weight_unit', 'g');
update_option('woocommerce_dimension_unit', 'cm');
update_option('woocommerce_coming_soon', 'no');
update_option('woocommerce_store_pages_only', 'no');
update_option('permalink_structure', '/%postname%/');
update_option('woocommerce_permalinks', [
    'product_base' => '/produto',
    'category_base' => 'categoria-produto',
    'tag_base' => 'tag-produto',
    'attribute_base' => '',
    'use_verbose_page_rules' => false,
]);

/* ---------- Pages (same slugs as the live site) ---------- */
function dea_page(string $slug, string $title, string $content = '', int $parent = 0): int
{
    $existing = get_page_by_path($slug);
    if ($existing) {
        wp_update_post(['ID' => $existing->ID, 'post_title' => $title] + ($content ? ['post_content' => $content] : []));

        return $existing->ID;
    }

    return wp_insert_post(['post_type' => 'page', 'post_status' => 'publish', 'post_name' => $slug, 'post_title' => $title, 'post_content' => $content, 'post_parent' => $parent]);
}

// Re-slug the pages WooCommerce created on activation.
$wcPages = [
    'shop' => ['dea-paramentos-vendas-online', 'Loja'],
    'cart' => ['orcamento', 'Orçamento'],
    'checkout' => ['finalizar-orcamento', 'Finalizar'],
    'myaccount' => ['conta', 'Minha conta'],
];
foreach ($wcPages as $key => [$slug, $title]) {
    $id = (int) get_option("woocommerce_{$key}_page_id");
    if ($id && get_post($id)) {
        wp_update_post(['ID' => $id, 'post_name' => $slug, 'post_title' => $title]);
    } else {
        $content = ['cart' => '[woocommerce_cart]', 'checkout' => '[woocommerce_checkout]', 'myaccount' => '[woocommerce_my_account]'][$key] ?? '';
        update_option("woocommerce_{$key}_page_id", dea_page($slug, $title, $content));
    }
}

$placeholder = '<p>Conteúdo a ser migrado do site atual.</p>';
$home = dea_page('inicio', 'Início');
update_option('show_on_front', 'page');
update_option('page_on_front', $home);

$pages = [
    'quem-somos' => 'Quem Somos',
    'perguntas-frequentes' => 'Perguntas Frequentes',
    'politicas-de-devolucao' => 'Políticas de Devolução',
    'politica-de-privacidade' => 'Política de Privacidade',
    'tabela-de-medidas' => 'Tabela de Medidas',
    'modo-de-lavar' => 'Modo de Lavar',
    'vendas-para-exportacao' => 'Vendas para Exportação',
    'personalizacao-casula' => 'Montagem Express',
    'orcamento-produto-personalizado' => 'Orçamento Produto Personalizado',
    'galeria-clientes-da' => 'Galeria Clientes D&A',
    'depoimentos' => 'Depoimentos',
    'noticias' => 'Notícias',
    'mapa-de-navegacao' => 'Mapa de navegação',
    'wishlist' => 'Lista de Desejos',
    'da-sao-paulo-2' => 'D&A São Paulo',
    'dea-rio-de-janeiro' => 'D&A Rio de Janeiro',
    'dea-belo-horizonte' => 'D&A Belo Horizonte',
    'dea-brasilia' => 'D&A Brasília',
    'contato' => 'Contato',
];
$pageIds = [];
foreach ($pages as $slug => $title) {
    $content = $slug === 'wishlist' ? '[yith_wcwl_wishlist]' : $placeholder;
    $pageIds[$slug] = dea_page($slug, $title, $content);
}
update_option('yith_wcwl_wishlist_page_id', $pageIds['wishlist']);
update_post_meta($pageIds['contato'], '_wp_page_template', 'template-contact.blade.php');
foreach (['da-sao-paulo-2', 'dea-rio-de-janeiro', 'dea-belo-horizonte', 'dea-brasilia'] as $s) {
    update_post_meta($pageIds[$s], '_wp_page_template', 'template-store.blade.php');
}
update_post_meta($pageIds['personalizacao-casula'], '_wp_page_template', 'template-montagem.blade.php');

/* ---------- Categories ---------- */
$catMap = []; // live id => local term id
$cats = $data['cats'];
usort($cats, fn ($a, $b) => ($a[3] === 0 ? 0 : 1) <=> ($b[3] === 0 ? 0 : 1));
foreach ($cats as [$id, $name, $slug, $parent]) {
    $term = get_term_by('slug', $slug, 'product_cat');
    $args = ['slug' => $slug, 'parent' => $parent ? ($catMap[$parent] ?? 0) : 0];
    if ($term) {
        wp_update_term($term->term_id, 'product_cat', $args + ['name' => $name]);
        $catMap[$id] = $term->term_id;
    } else {
        $res = wp_insert_term($name, 'product_cat', $args);
        $catMap[$id] = is_wp_error($res) ? 0 : $res['term_id'];
    }
}
// Keep the original menu order: Coleções, Paramentos, Outros Produtos, Metais first.
foreach (['colecoes' => 1, 'paramentos' => 2, 'outros-produtos' => 3, 'metais' => 4] as $slug => $order) {
    if ($t = get_term_by('slug', $slug, 'product_cat')) {
        update_term_meta($t->term_id, 'order', $order);
    }
}

/* ---------- Images ---------- */
function dea_attachment(string $path, string $title): int
{
    static $cache = [];
    if (isset($cache[$path])) {
        return $cache[$path];
    }
    $url = DEA_UPLOADS.$path;
    $found = get_posts(['post_type' => 'attachment', 'meta_key' => '_dea_remote_src', 'meta_value' => $url, 'fields' => 'ids', 'numberposts' => 1, 'post_status' => 'any']);
    if ($found) {
        return $cache[$path] = $found[0];
    }
    $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
    $id = wp_insert_attachment([
        'post_title' => $title,
        'post_mime_type' => $ext === 'png' ? 'image/png' : 'image/jpeg',
        'post_status' => 'inherit',
        'guid' => $url,
    ]);
    update_post_meta($id, '_dea_remote_src', $url);
    update_post_meta($id, '_wp_attachment_metadata', ['width' => 1000, 'height' => 1000, 'file' => $path, 'sizes' => []]);

    return $cache[$path] = $id;
}

/* ---------- Products ---------- */
$created = 0;
$count = count($data['products']);
foreach ($data['products'] as $i => $p) {
    $name = html_entity_decode($p['n'], ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $existing = get_page_by_path($p['s'], OBJECT, 'product');
    $isVariable = $p['t'] === 'v' && collect_has_variation($p);

    $product = $existing ? wc_get_product($existing->ID) : ($isVariable ? new WC_Product_Variable() : new WC_Product_Simple());
    if ($existing && $isVariable && ! $product->is_type('variable')) {
        $product = new WC_Product_Variable($existing->ID);
    }

    $product->set_name($name);
    $product->set_slug($p['s']);
    $product->set_status('publish');
    $product->set_catalog_visibility('visible');
    $product->set_description(fix_html($p['d'] ?? ''));
    $product->set_short_description(fix_html($p['sd'] ?? ''));
    $product->set_category_ids(array_values(array_filter(array_map(fn ($c) => $catMap[$c] ?? 0, $p['c']))));
    if (! empty($p['w']) && (float) $p['w'] > 0) {
        $product->set_weight((string) $p['w']);
    }
    $sku = $p['k'] ?? '';
    if ($sku && wc_get_product_id_by_sku($sku) && wc_get_product_id_by_sku($sku) !== $product->get_id()) {
        $sku .= '-'.substr(md5($p['s']), 0, 4);
    }
    try {
        $product->set_sku($sku);
    } catch (Exception $e) {
    }

    $attrs = [];
    foreach ($p['a'] ?? [] as $pos => [$aname, $isVar, $terms]) {
        $a = new WC_Product_Attribute();
        $a->set_name($aname);
        $a->set_options(array_values(array_unique($terms)));
        $a->set_position($pos);
        $a->set_visible(true);
        $a->set_variation($isVariable && $isVar);
        $attrs[] = $a;
    }
    $product->set_attributes($attrs);

    $imgs = array_map(fn ($path) => dea_attachment($path, $name), $p['i'] ?? []);
    if ($imgs) {
        $product->set_image_id(array_shift($imgs));
        $product->set_gallery_image_ids($imgs);
    }

    $price = (float) ($p['p'] ?? 0);
    $sale = isset($p['sp']) ? (float) $p['sp'] : null;

    if (! $isVariable) {
        $product->set_regular_price($price > 0 ? (string) $price : '');
        $product->set_sale_price($sale ? (string) $sale : '');
        $product->set_stock_status('instock');
    }
    $id = $product->save();

    if ($isVariable) {
        // One "any option" variation carries the price, like the live store.
        $children = $product->get_children();
        $variation = $children ? wc_get_product($children[0]) : new WC_Product_Variation();
        $variation->set_parent_id($id);
        $variation->set_attributes([]);
        $variation->set_regular_price($price > 0 ? (string) $price : '');
        $variation->set_sale_price($sale ? (string) $sale : '');
        $variation->set_stock_status('instock');
        $variation->set_backorders('notify');
        $variation->save();
        WC_Product_Variable::sync($id);
    }

    wp_update_post(['ID' => $id, 'post_date' => date('Y-m-d H:i:s', time() - $i * 3600)]);
    $created++;
}

function collect_has_variation(array $p): bool
{
    foreach ($p['a'] ?? [] as [, $isVar]) {
        if ($isVar) {
            return true;
        }
    }

    return false;
}

function fix_html(string $html): string
{
    $html = preg_replace('#<p>\s*$#', '', $html);
    $html = str_replace(['https://www.deaparamentos.com.br', 'http://www.deaparamentos.com.br'], home_url(), $html);

    return force_balance_tags($html);
}

/* ---------- Menus ---------- */
function dea_menu(string $name, string $location): int
{
    $menu = wp_get_nav_menu_object($name);
    if ($menu) {
        foreach (wp_get_nav_menu_items($menu->term_id) ?: [] as $item) {
            wp_delete_post($item->ID, true);
        }
        $id = $menu->term_id;
    } else {
        $id = wp_create_nav_menu($name);
    }
    $locations = get_theme_mod('nav_menu_locations', []);
    $locations[$location] = $id;
    set_theme_mod('nav_menu_locations', $locations);

    return $id;
}

function dea_item(int $menu, string $title, array $target, int $parent = 0): int
{
    $args = ['menu-item-title' => $title, 'menu-item-status' => 'publish', 'menu-item-parent-id' => $parent];
    if (isset($target['cat'])) {
        $t = get_term_by('slug', $target['cat'], 'product_cat');
        $args += ['menu-item-type' => 'taxonomy', 'menu-item-object' => 'product_cat', 'menu-item-object-id' => $t ? $t->term_id : 0];
    } elseif (isset($target['page'])) {
        $p = get_page_by_path($target['page']);
        $args += ['menu-item-type' => 'post_type', 'menu-item-object' => 'page', 'menu-item-object-id' => $p ? $p->ID : 0];
    } else {
        $args += ['menu-item-type' => 'custom', 'menu-item-url' => $target['url'] ?? '#'];
    }

    return wp_update_nav_menu_item($menu, 0, $args);
}

$m = dea_menu('Menu principal', 'primary_navigation');
dea_item($m, 'Início', ['url' => home_url('/')]);

$col = dea_item($m, 'Coleções', ['cat' => 'colecoes']);
$porAno = dea_item($m, 'Por Ano', ['url' => '#'], $col);
foreach (['2011', '2012', '2013', '2014', '2015', '2016', '2017', '2018'] as $y) {
    dea_item($m, "Coleção $y", ['cat' => "colecao-$y"], $porAno);
}
$esp = dea_item($m, 'Específicas', ['url' => '#'], $col);
foreach ([
    'Ano Vocacional' => 'ano-vocacional', 'Coleção Mariana' => 'colecao-mariana',
    'Coleção Jubileu da Misericórdia' => 'colecao-jubileu-da-misericordia', 'Linha Econômica' => 'linha-economica',
    'Conjuntos Especiais' => 'conjuntos-especiais', 'Coleção Especial' => 'colecao-especial',
    'Coleção de Personalizados' => 'colecao-de-personalizados', 'Coleção Barcelona-Gaudí' => 'colecao-barcelona-gaudi',
    'Coleção 2026-2027' => 'colecao-2026-2027',
] as $t => $s) {
    dea_item($m, $t, ['cat' => $s], $esp);
}

$par = dea_item($m, 'Paramentos', ['cat' => 'paramentos']);
dea_item($m, 'Modo de lavar', ['page' => 'modo-de-lavar'], $par);
foreach (['Alvas' => 'alvas', 'Batinas' => 'batinas', 'Kit Episcopal' => 'kit-episcopal', 'Capas' => 'capas', 'Casulas Romanas' => 'casulas-romanas', 'Casulas' => 'casulas', 'Casula Semigótica' => 'casula-semigotica', 'Dalmáticas' => 'dalmaticas', 'Kit Ordenação' => 'kit-ordenacao', 'Estolas' => 'estolas', 'Sobrepeliz' => 'sobrepeliz', 'Mitras' => 'mitras', 'Túnicas' => 'tunicas'] as $t => $s) {
    dea_item($m, $t, ['cat' => $s], $par);
}

$out = dea_item($m, 'Mais Produtos', ['cat' => 'outros-produtos']);
foreach (['Alfaias' => 'alfaias', 'Cíngulos' => 'cingulos', 'Conopeus' => 'conopeus', 'Estandarte' => 'estandarte', 'Palas' => 'palas', 'Pano para Ambão' => 'pano-para-ambao', 'Toalhas de Altar' => 'toalhas-de-altar', 'Véus' => 'veus'] as $t => $s) {
    dea_item($m, $t, ['cat' => $s], $out);
}

$met = dea_item($m, 'Metais', ['cat' => 'metais']);
foreach (['Alamares' => 'alamares', 'Bacias e Bandejas' => 'bacias-e-bandejas', 'Caldeiras' => 'caldeiras', 'Cálices' => 'calices', 'Carrilhões' => 'carrilhoes', 'Castiçais' => 'casticais', 'Cibórios e Âmbulas' => 'ciborios-e-ambulas', 'Conjuntos' => 'conjuntos', 'Cruzes' => 'cruzes', 'Galhetas' => 'galhetas', 'Jarro e Lavabo' => 'jarro-e-lavabo', 'Kit Bispo' => 'kit-bispo', 'Lâmpadas' => 'lampadas', 'Naveta' => 'naveta', 'Ostensórios' => 'ostensorios', 'Patenas' => 'patenas', 'Pias' => 'pias', 'Sacrários' => 'sacrarios', 'Tecas' => 'tecas', 'Turíbulos' => 'turibulos', 'Diversos' => 'diversos', 'Via Sacra' => 'via-sacra'] as $t => $s) {
    dea_item($m, $t, ['cat' => $s], $met);
}

dea_item($m, 'Montagem Express', ['page' => 'personalizacao-casula']);
$lojas = dea_item($m, 'Nossas Lojas', ['url' => '#']);
dea_item($m, 'D&A Belo Horizonte – Vendas on-line', ['page' => 'dea-belo-horizonte'], $lojas);
dea_item($m, 'D&A Brasília', ['page' => 'dea-brasilia'], $lojas);
dea_item($m, 'D&A Rio de Janeiro', ['page' => 'dea-rio-de-janeiro'], $lojas);
dea_item($m, 'D&A São Paulo – Novo local!', ['page' => 'da-sao-paulo-2'], $lojas);
dea_item($m, 'Contato', ['page' => 'contato']);

$f = dea_menu('Institucional', 'footer_navigation');
foreach (['quem-somos' => 'Quem Somos', 'perguntas-frequentes' => 'Perguntas Frequentes', 'tabela-de-medidas' => 'Tabela de Medidas', 'modo-de-lavar' => 'Modo de Lavar', 'vendas-para-exportacao' => 'Vendas para Exportação', 'politicas-de-devolucao' => 'Políticas de devolução', 'politica-de-privacidade' => 'Política de privacidade', 'mapa-de-navegacao' => 'Mapa de Navegação'] as $s => $t) {
    dea_item($f, $t, ['page' => $s]);
}

flush_rewrite_rules();
wc_delete_product_transients();
WP_CLI::success("Imported $created of $count products, ".count($catMap).' categories.');
