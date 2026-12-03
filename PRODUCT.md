# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Users

Shoppers who want DXN natural products and order them from a Health Way (طريق الصحة) distributor over WhatsApp (confirmed: shoppers ordering are the main audience). They read Arabic and live in the countries the store prices for: Türkiye, Saudi Arabia, Jordan, the UAE, Qatar, Iraq and Lebanon. Many arrive through a distributor's shared link (`?owner=<token>`), which routes their order to that distributor's WhatsApp number.

Secondary audience: people interested in joining DXN as members/distributors (the "انضم لنا" card on the live site).

## Product Purpose

A catalogue for the Health Way DXN distributorship. It shows each product with its photo, description and the price for the visitor's country, and turns interest into a WhatsApp message pre-filled with the product's name, price and link. Success means a shopper finds the product they want and sends that WhatsApp order.

## Positioning

Ordering is a conversation with a real distributor rather than a checkout: the WhatsApp message is pre-filled, prices are set per country, and each distributor's link sends orders to their own number.

## Operating Context

- Pages: home (`home.php`), all products (`index.php`, 12 per page, with grid/list views and a quick-view panel), categories (`category.php`, four categories), distributor sign-up and login (`login.php`).
- A flag-based country selector sets the price list. Countries on the live site: Türkiye (1), Saudi Arabia (2), Jordan (3), UAE (4), Qatar (5), Iraq (11), Lebanon (12). Prices are shown in USD.
- Categories: مشروبات وأغذية (drinks and food), مكملات غذائية (supplements), عناية شخصية (personal care), مستحضرات تجميلية (cosmetics).
- Order message template (Arabic): greeting, product name, price in dollars, product link, thanks; sent to `https://wa.me/<distributor number>`.

## Capabilities and Constraints

- Arabic, right-to-left, `lang="ar"`.
- No cart, checkout or online payment. The only way to order is a WhatsApp link.
- Stack: PHP + MySQL render the live site. The front-end sources are Pug + SCSS + vanilla JS in `front/`, built to `dist/` as a static mockup.
- Live site: https://health.happiness2u.com (real data: products, prices, photos, flags).
- Open: the product count on the home page says "more than 70" while the live catalogue lists 51; which figure is current is undecided.

## Brand Commitments

- Name: Health Way / طريق الصحة, selling DXN products ("DXN منتجات").
- The logo stays exactly as it is.
- WhatsApp green `#22d063` stays, as the colour of ordering on WhatsApp (user: "only green, to refer to ordering via WhatsApp"). All other colours are free to change.

## Evidence on Hand

- 51 real products with pack shots, names, USD prices and descriptions on the live site (`img/products/*.jpg`); copies in `dist/img/products/` for the mockup.
- Four category banners (`img/headers/header01-04.webp`) and one range photo (`img/headers/square.webp`), each with the Health Way mark printed in the image.
- Country flags (`img/flags/`).
- No reviews, ratings, testimonials, sales figures or customer names exist. Never invent them.
- No street address or email is published; the WhatsApp number comes from each distributor's record.

## Product Principles

1. The WhatsApp order is the one action. It is visible and unmistakable on every product, and it keeps the green.
2. The price for the visitor's country is always shown before they order, with the country it applies to.
3. Real pack shots and real product facts; no invented health claims or proof.
4. Inferred, to confirm: most shoppers browse on a phone after following a distributor's link, so the phone layout comes first.

## Accessibility & Inclusion

Right-to-left Arabic throughout, body text large enough for older readers (inferred: health products draw a wide age range), and WCAG AA contrast.
