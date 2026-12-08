# D&A Paramentos - local rebuild

Bedrock + Sage 11 (Tailwind 4) + WooCommerce, copying the structure of the live site
(WordPress + WooCommerce on the Flatsome theme).

## Run locally

- Site: http://dea.test (served by Herd from `web/`)
- Admin: http://dea.test/wp/wp-admin (local user `admin`, password `admin`; local only)
- Database: MySQL `dea` on 127.0.0.1 (see `.env`)

Theme work:

    cd web/app/themes/dea
    npm run dev      # live reload
    npm run build    # production assets

## Sample data

`import/data.json` holds 197 products from the live store: up to 10 per main
category and up to 3 per sub-category. All 67 category names and slugs match the live site.

Re-run the import at any time (it updates in place):

    wp eval-file import/import.php

Product images are not copied yet. They load from the live site's uploads folder
(attachments carry a `_dea_remote_src` meta). For a real migration, copy
`wp-content/uploads` from the current host and drop the remote-image filters in
`web/app/themes/dea/app/woocommerce.php`.

## Same structure as the live site

- Permalinks: `/produto/...`, `/categoria-produto/...`
- Cart = `/orcamento/`, checkout = `/finalizar-orcamento/`, account = `/conta/`
- Same page slugs (stores, FAQ, policies, Montagem Express = `/personalizacao-casula/`)
- Same main menu: Home, Coleções, Paramentos, Mais Produtos, Metais, Montagem Express, Nossas Lojas, Contato

## Page text

`import/pages.php` holds the text of every content page, copied from the live site and
tidied up (FAQ, size charts and export info as fold-out sections). Re-run it with:

    wp eval-file import/pages.php

The client gallery list is in `import/gallery.txt`. Page images also load from the live
uploads folder. The "Notícias" page is moved to the trash (it is empty on the live site),
and "Mapa de navegação" is built on the fly from the pages and categories.

## Not yet migrated

- Payment (Rede), shipping (Melhor Envio), multi-currency, wallet, reviews feed, GTranslate settings
- The custom casula builder on `/personalizacao-casula/` (now a simple guide + WhatsApp quote)
