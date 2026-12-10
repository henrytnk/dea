# Static demo for Netlify

Netlify only hosts plain files, so the demo is a copy of every page of the
local site (http://dea.test), made while the site runs in production mode.

## Build

Herd must be serving http://dea.test. Then, from the project root:

    ./bin/demo/build.sh

Set `DEMO_URL` to the Netlify address so product links shared by WhatsApp
point to the demo:

    DEMO_URL=https://deaparamentos.netlify.app ./bin/demo/build.sh

The copy goes to `./demo`. Commit and push it: the Netlify site is linked to this repo and publishes that folder.

## Deploy

The Netlify site (https://deaparamentos.netlify.app) is linked to this
repo and publishes the `demo` folder (see `netlify.toml`). After a build:

    git add demo && git commit -m "Update demo" && git push

## What works in the demo

- Every page, product, category and the Montagem Express preview.
- Header live search and the search results page (from a search index).
- "Solicitar orçamento" opens the quote form with the product filled in.

Actions that need the server (add to cart, checkout, sending forms,
wishlist, sorting) show a short "Versão de demonstração" note with a
WhatsApp link. Search engines are told not to index the demo.
