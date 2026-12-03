<?php
  // Health Way (طريق الصحة): the shared helpers and parts of the redesigned store.
  // Included by every page after init.php, which gives $con, $owner, $country, $countries and $img_folder.
  // The markup matches the static build in dist/ (front/*.pug), so one stylesheet and one script serve both.

  $assets = 'dist/';// the built kit, styles, fonts, script, icons and category photographs (npm run build)

  $site = array(
    'name'   => 'طريق الصحة',
    'origin' => 'http://health.happiness2u.com',
    'logo'   => 'https://via.placeholder.com/100.png/09f/DDD',
  );

  $hw_order_label = 'اطلب عبر واتساب';
  $hw_marks  = array(1 => 'coffee', 2 => 'pill', 3 => 'droplet', 4 => 'sparkles');
  $hw_photos = array(1 => 'drinks', 2 => 'supplements', 3 => 'personal-care', 4 => 'cosmetics');
  $hw_alts   = array(
    1 => 'علب قهوة وشاي لينجزي من DXN مع فنجان قهوة',
    2 => 'علب مكملات DXN الغذائية من الفطر الريشي والسبايرولينا',
    3 => 'معجون أسنان وصابون وشامبو جانوزي من DXN',
    4 => 'مستحضرات تجميل الألوفيرا وجانوزي من DXN',
  );
  $hw_country_ar = array(1 => 'تركيا', 2 => 'السعودية', 3 => 'الأردن', 4 => 'الإمارات', 5 => 'قطر', 11 => 'العراق', 12 => 'لبنان');

  // escape for HTML text and attributes
  function hw_e($s) {
    return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
  }

  // a country's name in Arabic (the table's own name when it has none here)
  function hw_country_name($c) {
    global $hw_country_ar;
    return isset($hw_country_ar[(int) $c['id']]) ? $hw_country_ar[(int) $c['id']] : $c['name'];
  }

  // the distributor's WhatsApp number, digits only, as wa.me reads it
  function hw_wa() {
    global $owner;
    return preg_replace('/\D+/', '', isset($owner['phone_number']) ? (string) $owner['phone_number'] : '');
  }

  function hw_wa_href($text) {
    return 'https://wa.me/' . hw_wa() . '?text=' . rawurlencode($text);
  }

  // the order message: the product, its price for the shopper's country and its link
  function hw_order_text($p) {
    global $site;
    return 'مرحبا اريد أن أطلب: ' . $p['name'] . "\nالسعر: " . $p['price'] . " دولار\nالرابط: " . $site['origin'] . '/index.php?product=' . (int) $p['id'] . "\nشكرا جزيلا";
  }

  function hw_order_href($p) {
    return hw_wa_href(hw_order_text($p));
  }

  $hw_hello_href = hw_wa_href('مرحبا، أريد أن أطلب منتجات DXN');
  $hw_join_href  = hw_wa_href('مرحبا، أريد أن أعرف كيف أنضم إلى DXN كمسوق حر');

  // the database stored some emoji as "?" (latin1 column): drop a lone "?" that stands where an emoji was
  function hw_clean_text($s) {
    $s = str_replace("\r", '', (string) $s);
    $s = preg_replace('/(^|[\s،.!])\?+(?=\s|$)/u', '$1', $s);
    $s = preg_replace('/([\x{2600}-\x{27BF}\x{FE0F}]|[\x{1F000}-\x{1FAFF}])\?+/u', '$1', $s);
    $s = preg_replace('/[ \t]+\n/', "\n", $s);
    $s = preg_replace('/\n{3,}/', "\n\n", $s);
    return trim($s);
  }

  // the first line of a description, for a card
  function hw_first_line($s) {
    $lines = explode("\n", hw_clean_text($s));
    $t = $lines[0];
    if (mb_strlen($t, 'UTF-8') > 120) {
      $t = preg_replace('/\s+\S*$/u', '', mb_substr($t, 0, 118, 'UTF-8')) . '…';
    }
    return $t;
  }

  // "1 منتج", "2 منتجان", "7 منتجات", "20 منتجاً"
  function hw_count_word($n) {
    return $n > 10 ? 'منتجاً' : ($n == 1 ? 'منتج' : ($n == 2 ? 'منتجان' : 'منتجات'));
  }
  function hw_count_label($n) {
    return $n . ' ' . hw_count_word($n);
  }

  // the same page with another country (the other query values kept, the open product and page dropped)
  function hw_country_url($id) {
    $q = $_GET;
    unset($q['product'], $q['page'], $q['owner']);
    $q['country'] = (int) $id;
    return '?' . http_build_query($q);
  }

  // ---------------------------------------------------------------- the parts (one look on every page)

  // an icon from the sprite (include/icons.svg)
  function hw_icon($name, $cls = '') {
    return '<svg class="ic' . ($cls ? ' ' . $cls : '') . '" aria-hidden="true" focusable="false"><use href="#i-' . $name . '"></use></svg>';
  }

  // the category's mark: the same on chips, cards and messages
  function hw_mark($cat) {
    global $hw_marks;
    $cat = (int) $cat;
    return '<span class="mark-cat" data-cat="' . $cat . '">' . hw_icon(isset($hw_marks[$cat]) ? $hw_marks[$cat] : 'sparkles') . '</span>';
  }

  function hw_wa_glyph() {
    return '<svg class="ic ic--wa" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><use href="#i-whatsapp"></use></svg>';
  }

  // how many: store.js writes the number into the order message and its total; one is the default and the least
  function hw_qty() {
    return '<div class="qty" role="group" aria-label="الكمية"><button class="qty__btn" type="button" data-qty="-1" aria-label="أنقص الكمية" disabled>' . hw_icon('minus') . '</button><output class="qty__n" data-qty-n aria-live="polite">1</output><button class="qty__btn" type="button" data-qty="1" aria-label="زِد الكمية">' . hw_icon('plus') . '</button></div>';
  }

  // the one order button: green, dark label, the same words everywhere
  function hw_order_btn($href, $cls = '', $extra = '') {
    global $hw_order_label;
    $ow = explode(' ', $hw_order_label, 2);
    return '<a class="btn btn--primary btn--order' . ($cls ? ' ' . $cls : '') . '" href="' . hw_e($href) . '" target="_blank" rel="noopener"' . $extra . '>' . hw_wa_glyph() . '<span>' . $ow[0] . '<span class="btn__via"> ' . $ow[1] . '</span></span></a>';
  }

  function hw_flag($c, $w = 20, $h = 14, $extra = '') {
    global $img_folder;
    return '<img class="price__flag" src="' . hw_e($img_folder . $c['flag']) . '" alt="" width="' . $w . '" height="' . $h . '"' . $extra . '>';
  }

  // a price is never bare: the flag and the currency travel with the number
  function hw_price($p) {
    global $country;
    return '<span class="price">' . hw_flag($country, 20, 14, ' data-country-flag') . '<bdi class="price__n" dir="ltr">$' . hw_e($p['price']) . '</bdi><span class="visually-hidden"> بسعر ' . hw_e(hw_country_name($country)) . '</span></span>';
  }

  // the order message as the shopper reads it: one line a row, the link kept left to right
  function hw_order_msg($p, $attrs = '') {
    $out = '<p class="thread__msg"' . $attrs . '>';
    foreach (explode("\n", hw_order_text($p)) as $line) {
      $at = strpos($line, 'http');
      $out .= $at === false
        ? '<span class="msg-line">' . hw_e($line) . '</span>'
        : '<span class="msg-line">' . hw_e(substr($line, 0, $at)) . '<bdi class="msg-url" dir="ltr">' . hw_e(substr($line, $at)) . '</bdi></span>';
    }
    return $out . '</p>';
  }

  function hw_cat_name($id) {
    global $hw_categories;
    return isset($hw_categories[(int) $id]) ? $hw_categories[(int) $id]['name'] : '';
  }

  // a product card: one bubble; the name opens the product, the green button sends its order
  function hw_product_card($p, $opts = array()) {
    global $img_folder, $hw_order_label;
    $id  = (int) $p['id'];
    $cat = (int) $p['categories'];
    $href = 'index.php?product=' . $id;
    $out  = '<article class="pcard bubble" id="p' . $id . '" data-product="' . $id . '" data-cat="' . $cat . '">';
    $out .= '<a class="pcard__media" href="' . $href . '" data-open-product="' . $id . '" tabindex="-1" aria-hidden="true">';
    $out .= '<img src="' . hw_e($img_folder . $p['img']) . '" alt="' . hw_e($p['name']) . '" width="400" height="350" loading="' . (!empty($opts['eager']) ? 'eager' : 'lazy') . '" decoding="async"></a>';
    $out .= '<div class="pcard__body">';
    $out .= '<p class="pcard__cat">' . hw_mark($cat) . '<span>' . hw_e(hw_cat_name($cat)) . '</span></p>';
    $h = (!empty($opts['h']) && $opts['h'] === 'h2') ? 'h2' : 'h3';
    $out .= '<' . $h . ' class="pcard__name"><a href="' . $href . '" data-open-product="' . $id . '">' . hw_e($p['name']) . '</a></' . $h . '>';
    if (!empty($opts['desc'])) {
      $line = hw_first_line($p['description']);
      if ($line !== '') $out .= '<p class="pcard__desc">' . hw_e($line) . '</p>';
    }
    $out .= '<div class="pcard__foot">' . hw_price($p);
    if (!empty($opts['order'])) {
      // the words after the verb step aside when the card is too narrow for them (they stay in the link's name)
      $ow = explode(' ', $hw_order_label, 2);
      $out .= '<a class="btn btn--primary btn--order btn--sm" href="' . hw_e(hw_order_href($p)) . '" target="_blank" rel="noopener" data-order="' . $id . '">' . hw_wa_glyph() . '<span>' . $ow[0] . '<span class="btn__via"> ' . $ow[1] . '</span></span></a>';
    }
    return $out . '</div></div></article>';
  }

  // JSON inside <script type="application/json">: never closes the tag
  function hw_json($data) {
    return json_encode($data, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP);
  }

  // ---------------------------------------------------------------- the data every page shares

  // the categories, by id
  $hw_categories = array();
  foreach ((get_all('categories') ?: array()) as $c) {
    $hw_categories[(int) $c['id']] = $c;
  }

  // the products priced for the shopper's country, and how many each category has
  $hw_products = get_products($country['id']);
  $hw_products = $hw_products[1] ?: array();
  $hw_cat_count = array();
  foreach ($hw_products as $p) {
    $k = (int) $p['categories'];
    $hw_cat_count[$k] = (isset($hw_cat_count[$k]) ? $hw_cat_count[$k] : 0) + 1;
  }
  function hw_by_id($id) {
    global $hw_products;
    foreach ($hw_products as $p) {
      if ((int) $p['id'] === (int) $id) return $p;
    }
    return null;
  }

  // a signed-in distributor: their own store link, to copy from the product
  $hw_share = '';
  if (!empty($_SESSION['user'])) {
    $stmt = $con->prepare('SELECT token FROM users WHERE id = ? LIMIT 1');
    $stmt->execute(array($_SESSION['user']));
    $me = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($me && !empty($me['token'])) {
      $hw_share = $site['origin'] . '/index.php?owner=' . rawurlencode($me['token']) . '&country=' . (int) $country['id'];
    }
  }
