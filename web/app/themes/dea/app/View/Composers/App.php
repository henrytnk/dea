<?php

namespace App\View\Composers;

use Roots\Acorn\View\Composer;

class App extends Composer
{
    protected static $views = [
        '*',
    ];

    /**
     * Data passed to every view.
     */
    public function with(): array
    {
        return [
            'siteName' => $this->siteName(),
            'contacts' => $this->contacts(),
            'stores' => $this->stores(),
            'departments' => $this->departments(),
            'primaryMenu' => $this->primaryMenu(),
            'cartCount' => $this->cartCount(),
        ];
    }

    protected function siteName(): string
    {
        return get_bloginfo('name', 'display');
    }

    /**
     * Contact channels shown in the header, footer and product pages.
     */
    protected function contacts(): array
    {
        return [
            'sac' => [
                'label' => 'E-commerce / Vendas internacionais',
                'phone' => '(11) 91174-2841',
                'whatsapp' => 'https://api.whatsapp.com/send?l=pt_BR&phone=5511911742841',
            ],
            'brasil' => [
                'label' => 'Vendas diretas no Brasil',
                'phone' => '(11) 99412-8100',
                'whatsapp' => 'https://api.whatsapp.com/send?l=pt_BR&phone=5511994128100',
            ],
            'facebook' => 'https://www.facebook.com/deabrasilia/',
            'instagram' => 'https://www.instagram.com/dea_paramentos/',
        ];
    }

    /**
     * Physical stores (each links to its own page).
     */
    protected function stores(): array
    {
        return [
            ['city' => 'São Paulo', 'slug' => 'da-sao-paulo-2', 'note' => 'Rua Herval, 602 – Belenzinho', 'phone' => '(11) 99412-8100', 'wa' => '5511994128100',
                'address' => 'Rua Herval, 602 – Belenzinho<br>São Paulo / SP – CEP 03062-000', 'hours' => ['Segunda a sexta: 9h às 17h30', 'Sábado: 9h às 12h30'], 'email' => 'paramentos@deadecoracoes.com.br', 'extra' => 'Telefone: (11) 3333-2014'],
            ['city' => 'Rio de Janeiro', 'slug' => 'dea-rio-de-janeiro', 'note' => 'Laranjeiras', 'phone' => '(21) 96755-3044', 'wa' => '5521967553044',
                'address' => 'Rua das Laranjeiras, 34 – Loja A<br>Rio de Janeiro / RJ – CEP 22240-000', 'hours' => ['Segunda a sexta: 9h às 17h30'], 'email' => 'lojario@deaparamentos.com.br', 'extra' => 'Telefone: (21) 2323-6866'],
            ['city' => 'Belo Horizonte', 'slug' => 'dea-belo-horizonte', 'note' => 'Vendas on-line', 'phone' => '(31) 98910-1439', 'wa' => '5531989101439',
                'address' => null, 'hours' => ['Segunda a sexta: 9h às 17h30', 'Sábado: 9h às 12h'], 'email' => 'lojabh@deaparamentos.com.br', 'extra' => null],
            ['city' => 'Brasília', 'slug' => 'dea-brasilia', 'note' => 'Asa Sul', 'phone' => '(61) 98667-2523', 'wa' => '5561986672523',
                'address' => 'CLS 305, Bloco A, Loja 09 – Asa Sul<br>Brasília / DF – CEP 70352-510', 'hours' => ['Segunda a sexta: 9h às 18h', 'Sábado: 9h às 13h'], 'email' => 'brasilia@deaparamentos.com.br', 'extra' => 'Telefone: (61) 3554-9954'],
        ];
    }

    /**
     * Primary menu as a nested tree (menu > column headings > links).
     */
    protected function primaryMenu(): array
    {
        $locations = get_nav_menu_locations();
        if (empty($locations['primary_navigation'])) {
            return [];
        }
        $items = wp_get_nav_menu_items($locations['primary_navigation']) ?: [];
        $byParent = [];
        foreach ($items as $item) {
            $byParent[(int) $item->menu_item_parent][] = $item;
        }
        $build = function ($parent) use (&$build, $byParent) {
            return array_map(fn ($i) => [
                'title' => $i->title,
                'url' => $i->url === '#' ? null : $i->url,
                'active' => untrailingslashit($i->url) === untrailingslashit(home_url(add_query_arg([]))),
                'children' => $build($i->ID),
            ], $byParent[$parent] ?? []);
        };

        return $build(0);
    }

    /**
     * Main shop departments with their sub-categories, for the mega menu.
     */
    protected function departments(): array
    {
        if (! taxonomy_exists('product_cat')) {
            return [];
        }

        $order = ['colecoes', 'paramentos', 'outros-produtos', 'metais'];
        $out = [];

        foreach ($order as $slug) {
            $term = get_term_by('slug', $slug, 'product_cat');
            if (! $term) {
                continue;
            }
            $children = get_terms([
                'taxonomy' => 'product_cat',
                'parent' => $term->term_id,
                'hide_empty' => false,
                'orderby' => 'name',
            ]);
            $out[] = [
                'term' => $term,
                'url' => get_term_link($term),
                'children' => is_wp_error($children) ? [] : $children,
            ];
        }

        return $out;
    }

    protected function cartCount(): int
    {
        return function_exists('WC') && WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
    }
}
