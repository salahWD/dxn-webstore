<?php
  // The page shell, top: the head, the icon sprite, the nav (nav-split: the logo, unchanged, in the middle) and <main>.
  // The page sets $page first: title, description, og (optional), current (home|products|categories|login|signup),
  // moment (true on the home page), bar (false hides the phone's order bar), bodyClass.
  $page = array_merge(array('og' => '', 'current' => '', 'moment' => false, 'bar' => true, 'bodyClass' => ''), $page);
  if ($page['og'] === '') $page['og'] = $page['description'];
  $here = function ($key) use ($page) { return $page['current'] === $key ? ' aria-current="page"' : ''; };
  $country_name = hw_country_name($country);
?><!DOCTYPE html>
<html lang="ar" dir="rtl" data-type="product" data-radius="soft" data-buttons="solid" data-motion data-wa="<?php echo hw_e(hw_wa());?>" data-origin="<?php echo hw_e($site['origin']);?>" data-img-base="<?php echo hw_e($img_folder);?>" data-flag-base="<?php echo hw_e($img_folder);?>">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title><?php echo hw_e($page['title']);?></title>
    <meta name="description" content="<?php echo hw_e($page['description']);?>">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="ar_AR">
    <meta property="og:title" content="<?php echo hw_e($page['title']);?>">
    <meta property="og:description" content="<?php echo hw_e($page['og']);?>">
    <meta property="og:image" content="<?php echo hw_e($site['origin'] . '/' . $assets . 'share.jpg');?>">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="icon" href="<?php echo $assets;?>favicon.ico" sizes="any">
    <meta name="theme-color" content="#eef2ec">
    <meta name="site-kind" content="other">
    <meta name="page-type" content="product">
    <link rel="preload" href="<?php echo $assets;?>fonts/readex-pro-arabic.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="<?php echo $assets;?>fonts/playpen-sans-arabic-arabic.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="<?php echo $assets;?>kit/system.css">
    <link rel="stylesheet" href="<?php echo $assets;?>kit/ui/cards.css">
    <link rel="stylesheet" href="<?php echo $assets;?>kit/motion/motion.css">
    <link rel="stylesheet" href="<?php echo $assets;?>kit/layout/layout.css">
    <link rel="stylesheet" href="<?php echo $assets;?>css/main.css">
    <script>document.documentElement.classList.add('m-enter');setTimeout(()=>document.documentElement.classList.add('m-enter-done'),700);setTimeout(()=>document.documentElement.classList.add('thread-safe'),2000)</script>
<?php if ($page['moment']):?>
    <script>document.documentElement.classList.add('mo-js');setTimeout(()=>document.documentElement.classList.add('mo-safe'),2500)</script>
    <link rel="modulepreload" href="<?php echo $assets;?>kit/moments/moments.js">
    <link rel="modulepreload" href="<?php echo $assets;?>kit/moments/lib.js">
    <link rel="modulepreload" href="<?php echo $assets;?>kit/moments/pinned-chapters/moment.js">
<?php endif;?>
  </head>
  <body<?php echo $page['bodyClass'] ? ' class="' . hw_e($page['bodyClass']) . '"' : '';?>>
    <?php readfile(__DIR__ . '/icons.svg');?>
    <header class="nav nav--split">
      <div class="wrap nav__bar">
        <a class="skip-link" href="#top">انتقل إلى المحتوى</a>
        <a class="nav__logo" href="home.php" aria-label="<?php echo hw_e($site['name']);?>، الصفحة الرئيسية"><img src="<?php echo hw_e($site['logo']);?>" alt="<?php echo hw_e($site['name']);?>" width="100" height="100"></a>
        <nav class="nav__links" aria-label="القائمة الرئيسية">
          <div class="nav__item"><a class="nav__link" href="index.php"<?php echo $here('products');?>>المنتجات</a></div>
          <div class="nav__item">
            <a class="nav__link" href="category.php"<?php echo $here('categories');?>>الأقسام<svg class="chev" viewBox="0 0 12 12" aria-hidden="true"><path d="M3 4.5l3 3 3-3" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></a>
            <button class="nav__expand" type="button" aria-label="أقسام المنتجات" aria-expanded="false"><svg viewBox="0 0 12 12" aria-hidden="true"><path d="M3 4.5l3 3 3-3" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></button>
            <div class="nav__menu">
              <div class="wrap grid">
<?php foreach ($hw_categories as $cid => $c): $n = isset($hw_cat_count[$cid]) ? $hw_cat_count[$cid] : 0;?>
                <a class="menu-card span-3" href="index.php?category=<?php echo $cid;?>">
                  <div class="panel"><img class="frame__img" src="<?php echo $assets;?>img/categories/<?php echo isset($hw_photos[$cid]) ? $hw_photos[$cid] : 'drinks';?>.webp" alt="<?php echo hw_e(isset($hw_alts[$cid]) ? $hw_alts[$cid] : $c['name']);?>" loading="lazy" decoding="async"></div>
                  <span class="t-card menu-card__title"><?php echo hw_mark($cid);?><span><?php echo hw_e($c['name']);?></span></span>
                  <span class="t-small muted"><?php echo hw_count_label($n);?></span>
                </a>
<?php endforeach;?>
              </div>
            </div>
          </div>
          <div class="nav__item"><a class="nav__link" href="home.php#how">طريقة الطلب</a></div>
          <div class="nav__item"><a class="nav__link" href="home.php#join">انضم لنا</a></div>
        </nav>
        <div class="nav__actions">
          <details class="country" data-country>
            <summary class="country__btn" aria-label="بلد الأسعار: <?php echo hw_e($country_name);?>"><img src="<?php echo hw_e($img_folder . $country['flag']);?>" alt="" width="24" height="16" data-country-flag><span data-country-name><?php echo hw_e($country_name);?></span><?php echo hw_icon('chevron', 'country__chev');?></summary>
            <div class="country__menu">
              <p class="country__head">الأسعار بالدولار حسب بلدك</p>
              <ul role="list">
<?php foreach (($countries ?: array()) as $c):?>
                <li><a class="country__opt" href="<?php echo hw_e(hw_country_url($c['id']));?>" data-country-id="<?php echo (int) $c['id'];?>" data-flag="<?php echo hw_e($c['flag']);?>"<?php echo (int) $c['id'] === (int) $country['id'] ? ' aria-current="true"' : '';?>><img src="<?php echo hw_e($img_folder . $c['flag']);?>" alt="" width="24" height="16" loading="lazy"><span><?php echo hw_e(hw_country_name($c));?></span><?php echo hw_icon('check', 'country__tick');?></a></li>
<?php endforeach;?>
              </ul>
            </div>
          </details>
          <?php echo hw_order_btn($hw_hello_href);?>

        </div>
        <button class="nav__toggle" type="button" aria-expanded="false" aria-label="القائمة"><svg width="18" height="18" viewBox="0 0 18 18" aria-hidden="true"><path d="M2 5h14M2 13h14" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"></path></svg></button>
      </div>
    </header>
    <main id="top">
