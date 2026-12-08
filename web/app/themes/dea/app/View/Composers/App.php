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
        $build = function ($parent, $depth = 0) use (&$build, $byParent) {
            return array_map(function ($i) use ($build, $depth) {
                $slug = match ($i->object) {
                    'product_cat' => get_term($i->object_id)->slug ?? '',
                    'page' => get_post_field('post_name', $i->object_id),
                    default => sanitize_title($i->title),
                };

                return [
                    'title' => html_entity_decode($i->title),
                    'url' => $i->url === '#' ? null : $i->url,
                    'slug' => $slug,
                    'icon' => $this->menuIcon($slug),
                    'active' => untrailingslashit($i->url) === untrailingslashit(home_url(add_query_arg([]))),
                    'featured' => $depth === 0 ? $this->menuFeatured($slug) : [],
                    'children' => $build($i->ID, $depth + 1),
                ];
            }, collect($byParent[$parent] ?? [])->sortBy(fn ($i) => $i->object === 'page' && $depth > 0 && $i->menu_item_parent && get_post_field('post_name', $i->object_id) === 'modo-de-lavar' ? 1 : 0)->values()->all());
        };

        return $build(0);
    }

    /**
     * Icon for a menu item, picked by its category or page slug.
     */
    protected function menuIcon(string $slug): string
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
        ][$slug] ?? 'cruz';
    }

    /**
     * Two featured image cards shown on the right side of each mega menu.
     */
    protected function menuFeatured(string $slug): array
    {
        $uploads = 'https://www.deaparamentos.com.br/wp-content/uploads/';
        $cat = function (string $catSlug, string $label, string $eyebrow) {
            $term = get_term_by('slug', $catSlug, 'product_cat');
            if (! $term) {
                return null;
            }

            return [
                'eyebrow' => $eyebrow,
                'label' => $label,
                'url' => get_term_link($term),
                'image' => \App\dea_term_image($term, 'woocommerce_thumbnail', ['class' => 'h-full w-full object-cover transition duration-700 ease-out group-hover/card:scale-105', 'alt' => '']),
            ];
        };
        $img = fn (string $src) => '<img src="'.esc_url($src).'" alt="" loading="lazy" class="h-full w-full object-cover transition duration-700 ease-out group-hover/card:scale-105">';

        $cards = match ($slug) {
            'colecoes' => [
                $cat('colecao-2026-2027', 'Conheça a Coleção 2026–2027', 'Lançamento'),
                $cat('colecao-barcelona-gaudi', 'Coleção Barcelona-Gaudí', 'Destaque'),
            ],
            'paramentos' => [
                $cat('casulas', 'Ver todas as casulas', 'Mais procuradas'),
                ($c = $cat('colecao-de-personalizados', 'Monte a sua casula', 'Montagem Express')) ? array_merge($c, ['url' => home_url('/personalizacao-casula/')]) : null,
            ],
            'outros-produtos' => [
                $cat('toalhas-de-altar', 'Toalhas de altar', 'Para o altar'),
                $cat('estandarte', 'Estandartes bordados', 'Destaque'),
            ],
            'metais' => [
                $cat('calices', 'Cálices', 'Mais procurados'),
                $cat('ostensorios', 'Ostensórios', 'Destaque'),
            ],
            'nossas-lojas' => [
                ['eyebrow' => 'Matriz', 'label' => 'D&A São Paulo – novo endereço', 'url' => home_url('/da-sao-paulo-2/'), 'image' => $img($uploads.'2017/10/nossa-lojas-SP.jpg')],
                ['eyebrow' => 'Filial', 'label' => 'D&A Rio de Janeiro', 'url' => home_url('/dea-rio-de-janeiro/'), 'image' => $img($uploads.'2017/10/nossa-lojas-RJ.jpg')],
            ],
            default => [],
        };

        return array_values(array_filter($cards, fn ($c) => $c && $c['image']));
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
