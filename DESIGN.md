---
name: "طريق الصحة · DXN webstore"
description: "An Arabic, right-to-left DXN storefront where every order is a WhatsApp message."
colors:
  order-green: "#22d063"
  order-green-hover: "#1cbd58"
  pine-ink: "#0d2018"
  pine-ink-hover: "#1d3a2d"
  leaf-green: "#17773f"
  sage-paper: "#eef2ec"
  thread-sage: "#e2e9df"
  bubble-white: "#ffffff"
  sent-mint: "#dcf5e4"
  mark-mint: "#dcefe2"
  field-wash: "#f6f8f5"
  moss-muted: "#3d4f45"
  pending-tick: "#7d8f84"
  night-surface: "#1a2c24"
  night-muted: "#a6b5ac"
  night-leaf: "#7fdca2"
  error-red: "color-mix(in oklab, #d92d20 72%, #0d2018)"
typography:
  display:
    fontFamily: "Playpen Sans Arabic, Readex Pro, Segoe UI, Tahoma, sans-serif"
    fontSize: "calc(0.92 * clamp(40px, 3.048vw + 28.11px, 72px))"
    fontWeight: 600
    lineHeight: 1.24
    letterSpacing: "0"
  headline:
    fontFamily: "Playpen Sans Arabic, Readex Pro, Segoe UI, Tahoma, sans-serif"
    fontSize: "clamp(30px, 1.72vw + 23.3px, 48px)"
    fontWeight: 600
    lineHeight: 1.32
    letterSpacing: "0"
  title:
    fontFamily: "Readex Pro, Segoe UI, Tahoma, sans-serif"
    fontSize: "20px"
    fontWeight: 600
    lineHeight: 1.45
    letterSpacing: "0"
  lead:
    fontFamily: "Readex Pro, Segoe UI, Tahoma, sans-serif"
    fontSize: "20px"
    fontWeight: 400
    lineHeight: 1.5
    letterSpacing: "0"
  body:
    fontFamily: "Readex Pro, Segoe UI, Tahoma, sans-serif"
    fontSize: "17px"
    fontWeight: 400
    lineHeight: 1.7
    letterSpacing: "0"
  label:
    fontFamily: "Readex Pro, Segoe UI, Tahoma, sans-serif"
    fontSize: "15px"
    fontWeight: 500
    lineHeight: 1.2
    letterSpacing: "0"
  caption:
    fontFamily: "Readex Pro, Segoe UI, Tahoma, sans-serif"
    fontSize: "13px"
    fontWeight: 600
    lineHeight: 1.3
    letterSpacing: "0"
  price:
    fontFamily: "Readex Pro, Segoe UI, Tahoma, sans-serif"
    fontSize: "1.12em"
    fontWeight: 600
    lineHeight: 1.2
    fontFeature: "\"tnum\" 1, \"lnum\" 1"
rounded:
  tail: "4px"
  mark: "8px"
  control: "12px"
  bubble: "16px"
spacing:
  s-1: "4px"
  s-2: "8px"
  s-3: "12px"
  s-4: "16px"
  s-5: "24px"
  s-6: "32px"
  s-7: "48px"
  s-8: "64px"
  s-9: "96px"
  s-10: "128px"
  gutter-desktop: "80px"
  gutter-tablet: "48px"
  gutter-phone: "24px"
components:
  button-order:
    backgroundColor: "{colors.order-green}"
    textColor: "{colors.pine-ink}"
    typography: "{typography.label}"
    rounded: "{rounded.control}"
    height: "44px"
    padding: "0 24px"
  button-order-hover:
    backgroundColor: "{colors.order-green-hover}"
    textColor: "{colors.pine-ink}"
  button-order-lg:
    backgroundColor: "{colors.order-green}"
    textColor: "{colors.pine-ink}"
    typography: "{typography.label}"
    rounded: "{rounded.control}"
    height: "56px"
    padding: "0 32px"
  button-ink:
    backgroundColor: "{colors.pine-ink}"
    textColor: "{colors.bubble-white}"
    typography: "{typography.label}"
    rounded: "{rounded.control}"
    height: "44px"
    padding: "0 24px"
  button-ink-hover:
    backgroundColor: "{colors.pine-ink-hover}"
    textColor: "{colors.bubble-white}"
  button-secondary:
    backgroundColor: "transparent"
    textColor: "{colors.pine-ink}"
    rounded: "{rounded.control}"
    height: "44px"
    padding: "0 24px"
  chip:
    backgroundColor: "{colors.bubble-white}"
    textColor: "{colors.pine-ink}"
    typography: "{typography.label}"
    rounded: "{rounded.bubble}"
    height: "44px"
    padding: "0 16px 0 12px"
  chip-current:
    backgroundColor: "{colors.pine-ink}"
    textColor: "{colors.bubble-white}"
  bubble-in:
    backgroundColor: "{colors.bubble-white}"
    textColor: "{colors.pine-ink}"
    rounded: "{rounded.bubble}"
    padding: "6px"
  bubble-out:
    backgroundColor: "{colors.sent-mint}"
    textColor: "{colors.pine-ink}"
    rounded: "{rounded.bubble}"
  field:
    backgroundColor: "{colors.field-wash}"
    textColor: "{colors.pine-ink}"
    typography: "{typography.body}"
    rounded: "{rounded.control}"
    height: "52px"
    padding: "0 12px"
  field-focus:
    backgroundColor: "{colors.bubble-white}"
    textColor: "{colors.pine-ink}"
  mark-category:
    backgroundColor: "{colors.mark-mint}"
    textColor: "{colors.leaf-green}"
    rounded: "{rounded.mark}"
    size: "26px"
---

# Design System: طريق الصحة · DXN webstore

## Overview

**Creative North Star: "The order is a message"**

The store is set out as a WhatsApp conversation between a DXN distributor and a shopper. Products come in as incoming bubbles from the distributor. The shopper's order is the outgoing pale-mint bubble, already written. One filled green button sends it. Shoppers here order by chat, not by cart, so the page uses a form they already know. The visual system follows from that: the message bubble is the only container, the chat's small signs (typing dots, timestamps, ticks) show state, and green belongs to the act of sending.

The world is calm, close to paper, and Arabic first. Type and the logo sit on a pale sage ground (sage paper). Text is a deep pine ink, and a slightly deeper sage (thread sage) sits behind drawn conversations. The home page persuades: one hero thread, then one or two screens per section. The catalogue is a working list: a dense grid with filter chips and a product thread that opens over it. Both use the same bubble, the same three greens and the same type, so the shop reads as one conversation from start to finish.

The client set two limits, and they define this world. Colour is green only: a reference to ordering on WhatsApp, with no second accent hue and never violet. The logo is used exactly as supplied and is only resized.

**Key Characteristics:**
- One container, the message bubble: a 16px radius with one 4px tail corner.
- Three greens with separate jobs: order green fills the send button, leaf green marks things, pine ink carries text.
- Arabic display type in Playpen Sans Arabic, a warm hand-written face, over Readex Pro text, never letter-spaced.
- Prices always appear with the country flag and the dollar sign, in tabular lining figures.
- Right-to-left throughout, built with logical properties so tails, menus and arrows mirror.
- Motion borrowed from chat: typing dots, bubbles growing from their tails, ticks that turn green when a message is sent.

## Colors

One hue family: greens and green-tinted neutrals, with a single red kept for form errors.

### Primary
- **Order Green** (#22d063): the WhatsApp send colour. It fills the order button and nothing else: the header button, each product's order button, the thread's send button and the closing call to action. Its label is always pine ink (8.3:1), because white on this green fails contrast.
- **Order Green, pressed** (#1cbd58): the order button's hover state.

### Secondary
- **Leaf Green** (#17773f): the marking green, used for category marks, the "رسالة طلبك" label, sent ticks, the caret, the accent colour of checkboxes, and the focus glow on fields (at 25% alpha). It is never used as a large fill.

### Neutral
- **Pine Ink** (#0d2018): all text, the selected chip, the form submit button and the dark footer ground. Its hover state is **Pine Ink, raised** (#1d3a2d).
- **Sage Paper** (#eef2ec): the page ground.
- **Thread Sage** (#e2e9df): the ground behind drawn conversations, one step deeper than the page.
- **Bubble White** (#ffffff): incoming bubbles, cards, tiles, chips and menus.
- **Sent Mint** (#dcf5e4): the outgoing bubble, which holds the shopper's order. It is also the text selection colour.
- **Mark Mint** (#dcefe2): the square behind each category mark.
- **Field Wash** (#f6f8f5): form fields at rest. On focus they turn white.
- **Moss Muted** (#3d4f45): secondary text such as leads, counts, timestamps and card category lines. It measures 7.7:1 on sage paper and 7.1:1 on thread sage.
- **Pending Tick** (#7d8f84): unsent ticks and typing dots. These are signs, not text.
- **Night Surface** (#1a2c24), **Night Muted** (#a6b5ac), **Night Leaf** (#7fdca2): the inverse ground of the dark footer. Its order button keeps Order Green.
- **Error Red** (`color-mix(in oklab, #d92d20 72%, #0d2018)`): form error text and the invalid field border only.

### Named Rules
**The Green Means Send Rule.** Order Green fills only controls that open WhatsApp with an order or a greeting. Links, focus rings, selection, form submits, active chips and decoration never use it. On sage paper it measures 1.9:1, so it never carries text either.

**The Only Green Rule.** Every colour on the site is a green or a green-tinted neutral. Do not add a second accent hue, and never use violet. Error Red is the only exception, and it appears only on a form field that needs fixing.

**The Muted Floor Rule.** The lightest grey allowed for text is Moss Muted. Anything paler is reserved for signs (ticks, dots, borders).

## Typography

**Display Font:** Playpen Sans Arabic 600 (with Readex Pro, Segoe UI, Tahoma)
**Body Font:** Readex Pro (with Segoe UI, Tahoma)

**Character:** Playpen Sans Arabic is handwriting with a rounded pen: the headlines read like a note from the distributor, which is what the store is (a person you message, not a warehouse). It is used only for h1, h2 and the handwritten hero pointer; one static 600 weight, self-hosted as an Arabic subset (41KB, preloaded) and a Latin subset of the characters the headlines use (DXN, figures, punctuation; 22KB). Readex Pro is a clear, modern Arabic text face for everything a shopper reads closely: descriptions, prices, chips, fields and the order message.

### Hierarchy
- **Display** (600, `calc(.92 × clamp(40px, 3.048vw + 28.11px, 72px))`, about 66px at 1440 and 37px at 390, line-height 1.24, 1.32 in the home hero where the hand-written ascenders need the room): the one h1 on each page, at most 14–15ch wide.
- **Headline** (600, `clamp(30px, 1.72vw + 23.3px, 48px)`, line-height 1.32): section h2s, balanced across their lines.
- **Title** (600, 20px, 18px on phones, line-height 1.45): product names in cards and in the thread.
- **Lead** (400, 20px, 18px on phones, line-height 1.5): the line under a headline, at most 46–58ch.
- **Body** (400, 17px, line-height 1.7): descriptions and running text, with `text-wrap: pretty`.
- **Label** (500, 15px): chips, field labels and button words (buttons use 600, at 15px on every button and at every width).
- **Caption** (600, 13px): the "رسالة طلبك" label above the order message. Bubble timestamps use 12px with tabular figures.
- **Price** (600, 1.12em of its context, `"tnum" 1, "lnum" 1`): every price.

### Named Rules
**The No Tracking Rule.** Arabic is never letter-spaced, because spacing breaks the joins between letters. `letter-spacing: 0` is enforced across the whole document.

**The Price Travels Together Rule.** A price never appears bare. The country flag (20×14, 3px radius, 1px hairline) and the dollar sign come with the number, in tabular lining figures, isolated as left-to-right with `<bdi dir="ltr">` inside the Arabic line.

## Layout

The page uses a centred wrap with equal inline gutters: 80px from 1024 up (a 1280px content column at 1440), 48px on tablets and 24px on phones (a 342px column at 390). The spacing scale runs in steps of 4, 8, 12, 16, 24, 32, 48, 64, 96 and 128px. Card gaps follow the gutter: 24px on desktop, 12px on phones.

On the home page each section is one or two screens tall at 1440×900, with a single idea per section. On phones a section is at least one large-viewport height, so the next heading never appears early. The hero splits 7:5: the text on the start side (right) and the drawn thread on the end side. Below 1024 it stacks. Category tiles sit four across at desktop. The catalogue grid has four columns at desktop, three below 1280, and two below 1024 with 16/12px gaps. A list view switches to a single column with a maximum width of 1040px. The product thread opens as a dialog: image and text side by side (400px image column) on desktop, stacked below 1024.

Breakpoints: 639, 767, 1023 and 1279px (max-width), with matching 640 and 1024px min-width rules.

### Named Rules
**The Mirror Rule.** Write positions in logical properties (`inset-inline-start`, `margin-inline-end`, `border-start-end-radius`), never left/right, so tails, menus and arrows mirror with the reading direction. Latin text and numbers are isolated with `dir="ltr"`.

## Elevation & Depth

Depth here is a quiet hybrid. Grounds layer in tone (sage paper, then thread sage, then a white bubble), and each bubble carries one soft shadow, the kind a chat app gives a message. Lift appears only when something can be opened.

### Shadow Vocabulary
- **Bubble rest** (`box-shadow: 0 1px 1px rgb(13 32 24 / .06), 0 8px 20px -14px rgb(13 32 24 / .35)`): every bubble, chip group, view toggle, pager link and menu at rest.
- **Lift** (`box-shadow: 0 2px 2px rgb(13 32 24 / .06), 0 16px 32px -18px rgb(13 32 24 / .45)`): a linked card or category tile on hover, together with a 2px rise.
- **Field focus** (`box-shadow: 0 0 0 3px rgb(23 119 63 / .25)`): the leaf-green glow around a focused field, with a pine-ink border.
- **Flag hairline** (`box-shadow: 0 0 0 1px rgb(13 32 24 / .12)`): the edge that keeps white flags visible on white bubbles.

### Named Rules
**The Lift Is a Promise Rule.** Only things that open something lift on hover (cards, tiles and chips, 2px for cards and 1px for chips). Static bubbles keep the resting shadow. Hover lift applies only on fine pointers.

## Shapes

One shape: the message bubble. A 16px radius with one corner pulled to 4px, plus a small triangular tail (7×12px) at that corner. An incoming bubble (from the distributor) has its tail at the top of the start side, which is the right edge in RTL. An outgoing bubble (the shopper's order) has its tail at the top of the end side. The same 16px radius shapes cards, tiles, chips, notices, menus and the sign-in forms. Compact controls (buttons, fields, view toggle) use 12px. Category marks are 8px squares. Avatars and typing dots are the only circles.

### Named Rules
**The One Bubble Rule.** Every container is the bubble. Don't introduce a second card radius, a square card or a pill-shaped container. A tail appears only on a bubble that speaks: product, order, notice or form.

## Components

### Buttons
Calm, solid and to the point: a verb and an object, with the WhatsApp glyph before the words.
- **Shape:** gently rounded (12px), 44px tall by default. The small variant (product cards) is 40px; the large ones (the phone action bar, form submits) are 52px. Every size uses the same 15px words.
- **Order (primary):** Order Green with a Pine Ink label, weight 600, 24px inline padding. The 20px WhatsApp glyph comes first. It is the only filled green on any screen region.
- **Hover / Focus:** the hover darkens to the pressed green. Focus shows a 2px pine-ink outline with a 3px offset, white on the dark footer. Buttons step on hover and press on click (scale .98).
- **Ink (form submit):** Pine Ink with a white label, used for the sign-in and sign-up submits. It goes to Pine Ink, raised on hover. Forms are not orders, so they don't use green.
- **Secondary:** transparent with a pine-ink label and a hairline border, used for "copy your shop link" and other side actions.

**The One Label Size Rule.** Every button's words are 15px at every width. Button sizes differ only in height, so a page never shows the same action in two type sizes.

### Chips
- **Style:** quick replies. White bubble, a 1px pine border at 14% alpha, 16px radius, 44px tall (40px in the phone hero), with the category mark before the name and a tabular count after it.
- **State:** the current or pressed chip inverts to a pine-ink fill with white text, a white-tinted mark and a pale count. Hover darkens the border and lifts the chip 1px, and press scales it to .98.

### Cards / Containers
- **Corner Style:** the bubble (16px).
- **Background:** Bubble White on sage paper. The order message uses Sent Mint.
- **Shadow Strategy:** resting bubble shadow, with Lift on hover (see Elevation & Depth).
- **Border:** none. The shadow and the tonal step do the separating.
- **Internal Padding:** 6px around the media (4px on phones), so the packshot sits inside the bubble like a sent photo. Text below uses the 8–16px steps.
- **Heading level:** the product name is one level below its section: h2 in the catalogue, where the h1 is the only heading above it, and h3 under a home-page section h2.
- **Product card:** a packshot at native size with `object-fit: contain` on white, so the product is never cropped. Under it: the category line (mark and name in Moss Muted), the name in Title, an optional three-line description, the price, and an order button. The photo zooms to 1.03 inside its frame on hover. When the card is narrower than 170px (two columns on a small phone), its button shows only "اطلب" beside the glyph; "عبر واتساب" stays in the link's accessible name.

### Inputs / Fields
- **Style:** Field Wash background, a 1px pine border at 22% alpha, 12px radius, 52px tall, 17px text, with a visible label above in Label type.
- **Focus:** the field turns white, the border becomes pine ink, and the 3px leaf-green glow appears.
- **Error:** Error Red text under the field, set by the server or on submit, with `aria-invalid` on the field. A count line ("عدد الحقول التي تحتاج تصحيحاً") sits at the top of the form.

### Navigation
- **Style:** a split header. Links sit on the start side, the client's logo is in the middle (48px tall, 40px below 1024, 56px in the footer), and the country picker and order button are on the end side. Links are 16px Readex Pro, and the current page is marked with `aria-current`.
- **Category menu:** a menu card of the four categories, each with its photo and mark.
- **Country picker:** a disclosure that opens a bubble menu with flags, growing from its tail (200ms). Choosing a country keeps the page and changes every price.
- **Mobile:** below 1024 the links collapse behind a toggle. The country picker stays visible, showing only its flag on phones. On the home page a fixed bottom action bar holds the order button, and the header button hides so there is only one. On pages without the bar, below 480px the header order button becomes a 44px square with only the WhatsApp glyph; its words stay as the link's accessible name.

### The Order Thread (signature component)
The hero and the product dialog are both drawn as a chat thread, and the hero is the one a shopper can play with before buying.

- **Hero layout:** at 1024 and wider, the words take the start side (six parts) and the conversation the end side (five parts), the conversation as tall as the hero (at most 780px). Below 1024 the conversation sits under the words, at most 620px wide. A hand-written pointer, "جرّبها هنا: اختر المنتج والكمية" with a drawn arrow in Leaf Green, links the words to the conversation (hidden on phones, where the conversation follows directly).
- **The conversation:** a white head bar (the distributor's 40px avatar, name and status line), the Thread Sage body, and a white composer bar at the bottom. The body is bottom-aligned like a real chat: the product arrives as an incoming photo message (the packshot on white, `object-fit: contain`, then the category line, the name as a link that underlines on hover, the price with its flag and a timestamp), then one row of quick-reply chips that scrolls sideways, then the shopper's Sent Mint order bubble with the exact message, "الآن" and grey ticks.
- **The photo gives way first:** the packshot takes the height the screen has left (about 230px at 1440×900, 150px at 1366×768). On a narrow, short laptop (1024–1279 wide, 820 tall or less), and on tablets and phones, the photo message becomes a row: the packshot (140px, 132px, 96px on phones) beside its caption.
- **Behaviour:** tapping a chip sets the status line to "يكتب…" (Leaf Green), dissolves the photo message, then brings in the new product from its tail and rewrites the order message and the WhatsApp link. Changing the quantity rewrites the message in place with a short mint flash. On load the status shows "يكتب…" until the bubbles grow from their tails (260ms, staggered). After the order is sent the ticks turn Leaf Green. Under reduced motion everything rests.
- **Composer:** the quantity control, then the send button filling the rest of the row. Below 380px the send button shows only "اطلب" beside the WhatsApp glyph; "عبر واتساب" stays in its accessible name.
- **Product dialog:** the same thread for one product, with its description, the same quantity control and send button.

### Quantity Control
A 112×44 group on Field Wash with a 12px radius: a 40px minus button, the number (17px, 600, tabular), a 40px plus button, with "الكمية" as the group's name and the number announced politely. Minus is disabled at 1; the range is 1–99. Quantity 1 keeps the plain order message; from 2 the message adds "الكمية: N", the unit price ("دولار للوحدة") and "المجموع", so the distributor receives the total already worked out.

### Category Mark
Each of the four categories has one line icon (a cup, a capsule, a drop and sparkles) in a 26px Mark Mint square with an 8px radius, drawn in Leaf Green.

**The One Mark per Category Rule.** The icon shape identifies the category, and the colour always stays green. A category never gets its own hue.

## Do's and Don'ts

### Do:
- **Do** fill the order button with Order Green (#22d063) and a Pine Ink label, with the WhatsApp glyph before the words.
- **Do** show the order as the message that will be sent: an outgoing Sent Mint bubble with the real pre-filled text, "الآن" and ticks.
- **Do** build every card, tile, chip, notice and form from the bubble (16px, 4px tail corner).
- **Do** write layout in logical properties and isolate numbers and Latin text with `dir="ltr"`.
- **Do** keep text at Moss Muted (#3d4f45) or darker, and keep touch targets 44px tall by default (40px for card buttons and the compact phone hero chips, never less).
- **Do** use the client's logo exactly as supplied, changing only its height (48 / 40 / 56px).
- **Do** show packshots whole, with `object-fit: contain` on white, and lazy-load all but the first four.

### Don't:
- **Don't** use Order Green for links, focus rings, form submits, the selected chip, backgrounds or decoration.
- **Don't** add a second accent hue, and never violet. The palette is green only.
- **Don't** letter-space Arabic or use tracked, uppercase-style label treatments.
- **Don't** show a price without its country flag and dollar sign, or in proportional figures.
- **Don't** add a second card radius, a square card or a bordered card. The bubble is the only container.
- **Don't** recolour, redraw or replace the logo.
- **Don't** use emoji or drawn pictures as interface icons. Icons come from the line-icon sprite (`include/icons.svg`).
