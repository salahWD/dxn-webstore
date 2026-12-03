---
version: 1
slug: "front-pages-home-pug"
primary_target: "front/home.pug"
related_targets: ["front/index.pug","front/category.pug","front/login.pug","front/signup.pug","home.php","index.php","category.php","login.php","include/header.php","include/footer.php"]
---

## Scope

The Health Way DXN store front: home (Persuade), all products and category views (Operate), distributor sign-in and sign-up (Operate). Pug/SCSS/JS sources in `front/`, built to `dist/`, mirrored in `home.php`, `index.php`, `category.php`, `login.php` and `include/header.php` / `include/footer.php`.

## Audience, job, action

Arabic-speaking shoppers in Lebanon, Iraq, the Gulf, Jordan and Türkiye, mostly on phones after following a distributor's WhatsApp link. Job: find a DXN product, see its price for their country, order it. Action: "اطلب عبر واتساب", a wa.me link carrying the pre-filled order message (product, price, link). Proof and content: 51 real products with pack shots, names, USD prices and descriptions; four categories; seven countries. No reviews or figures exist; none are invented. Constraint: the logo stays as it is; WhatsApp green #22d063 stays as the colour of ordering.

## Direction contract

THESIS: The store is the distributor's WhatsApp thread: products arrive as messages and the order is a message the shopper reads, then sends. It refuses the category default: a banner slider over a grid of identical cards with a WhatsApp button stuck on each.

OWN-WORLD: Light thread ground #eef2ec, white incoming bubbles with a 6px tail on the start side, the shopper's order bubble in pale green #dcf5e4, deep green ink #0d2018, one deep-green band. #22d063 only for ordering, its label in dark ink. Playpen Sans Arabic headlines (a hand-written note from the distributor), Readex Pro text, tabular prices with the flag attached. Timestamps, ticks and typing dots are the state vocabulary; one bubble unit (one radius, one tail) builds cards, chips, notices and fields. Never WhatsApp's teal, wallpaper or logo.

STORY: Shoppers learn what is sold (Lingzhi coffee and tea, supplements, personal care, cosmetics), see the price for their country, and see that ordering is one pre-written message to a real distributor; they pick a product, read the message, send it.

FIRST VIEWPORT: Fixed header: nav words on the start side, the logo in the middle, the country flag and the green order button on the end side. At 1024 and wider the hero is two parts: on the start side the h1 "منتجات DXN الصحية، تطلبها برسالة واتساب", the lead with the fact "51 منتجاً بأسعار <country> بالدولار", the browse button and a hand-written pointer "جرّبها هنا: اختر المنتج والكمية"; on the end side, the full height of the hero, the conversation: a head bar with the distributor and a status line, a photo message with the pack shot, name, price and flag, quick-reply chips that switch the product, the shopper's order bubble with the exact message, and a composer with a quantity control and the green "اطلب عبر واتساب" that sends it. Below 1024 the conversation follows the words. Signature interaction: picking a product rewrites the order message live before it opens WhatsApp. Motion grammar: bubbles arrive once from their tails (scale 0.96 to 1, 240ms ease-out, staggered), the status line reads "يكتب…" before the distributor's bubble arrives and again while a picked product loads; rests under reduced motion.

FORM: The conversation thread, grounded candidate 3 of 7 by resonance; seed:4c0cfad9b1867ce9.

FINISH: unreviewed and undocumented is unfinished; this build ends with the finish review, the verdict, DESIGN.md, and every shipping raster carrying its provenance

## Raised lines (from the declined challengers)

- Category code (gravity-rain garden): each category has one mark used identically on chips, cards and messages; the legend sits at the catalogue head.
- Price seamed to country (memory quilt): the flag and currency travel with every price.
- Every product addressable (HyperCard): `index.php?product=N` opens that product's thread; Back closes it.
- Where you are is lit (step row): the country, the category and the page are always marked.
- Tabular figures (gate board): prices in tabular figures at one spot on every card.
- One unit (plate book): the bubble builds every component.

## Memorable moment

The hero's order message rewriting itself as the shopper taps a product chip, then opening in WhatsApp word for word.

## Unresolved

- The home page's "more than 70 products" against 51 in the live catalogue.
- The logo is the repo's placeholder image (blue square); the live `img/headers/dxn-logo.png` returns 404. Kept as is per the brief.
