<?php
/**
 * Product card used by every WooCommerce loop (shortcodes, related products, up-sells).
 */
defined('ABSPATH') || exit;

global $product;

if (! is_a($product, WC_Product::class) || ! $product->is_visible()) {
    return;
}

echo '<li class="list-none">'.\Roots\view('partials.product-card', ['product' => $product])->render().'</li>';
