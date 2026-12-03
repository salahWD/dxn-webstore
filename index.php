<?php
  session_start();
  include 'init.php';
  include $inc . 'store.php';

  // all the country's products are on the page; ?category=N and ?page=N filter them in the browser (store.js),
  // ?product=N opens the product over the list (and Back closes it)
  $total = count($hw_products);
  $cat = isset($_GET['category']) ? (int) $_GET['category'] : 0;
  if (!isset($hw_categories[$cat])) $cat = 0;

  $payload = array();
  foreach ($hw_products as $p) {
    $payload[] = array('id' => (int) $p['id'], 'name' => $p['name'], 'price' => $p['price'], 'img' => $p['img'], 'cat' => (int) $p['categories'], 'catName' => hw_cat_name($p['categories']), 'desc' => hw_clean_text($p['description']));
  }

  // the dialog starts filled: the product of ?product=N, else the first (store.js refills it with the one opened)
  $dp = (isset($_GET['product']) && hw_by_id($_GET['product'])) ? hw_by_id($_GET['product']) : ($hw_products ? $hw_products[0] : null);

  $title = $cat ? $hw_categories[$cat]['name'] . ': منتجات DXN | طريق الصحة' : 'كل منتجات DXN بأسعار بلدك | طريق الصحة';
  $page = array(
    'title'       => $title,
    'description' => 'كل منتجات DXN عند طريق الصحة: ' . $total . ' ' . hw_count_word($total) . ' في أربعة أقسام بأسعار بلدك بالدولار. افتح المنتج لترى وصفه وأرسل طلبه برسالة واتساب جاهزة.',
    'current'     => 'products',
    'bar'         => false,
    'bodyClass'   => 'page-operate',
  );
  include $inc . 'header.php';
  $shown = $cat ? (isset($hw_cat_count[$cat]) ? $hw_cat_count[$cat] : 0) : $total;
?>
      <section class="section catalogue" aria-labelledby="catalogue-h">
        <div class="wrap">
          <div class="catalogue__head">
            <div>
              <h1 id="catalogue-h" data-catalogue-title><?php echo $cat ? hw_e($hw_categories[$cat]['name']) : 'كل منتجات DXN';?></h1>
              <p class="catalogue__count"><span data-count><?php echo $shown;?></span> <span data-count-word><?php echo hw_count_word($shown);?></span> بأسعار <?php echo hw_flag($country, 20, 14, ' data-country-flag');?> <span data-country-name><?php echo hw_e($country_name);?></span> بالدولار</p>
            </div>
            <div class="view-toggle" role="group" aria-label="طريقة العرض">
              <button type="button" data-view="grid" aria-pressed="true" aria-label="عرض شبكي"><?php echo hw_icon('grid');?></button>
              <button type="button" data-view="list" aria-pressed="false" aria-label="عرض بالقائمة"><?php echo hw_icon('list');?></button>
            </div>
          </div>
          <nav class="legend" aria-label="الأقسام">
            <a class="chip" href="index.php" data-filter="all"<?php echo $cat ? '' : ' aria-current="page"';?>><span>الكل</span><span class="chip__n"><?php echo $total;?></span></a>
<?php foreach ($hw_categories as $cid => $c):?>
            <a class="chip" href="index.php?category=<?php echo $cid;?>" data-filter="<?php echo $cid;?>"<?php echo $cat === $cid ? ' aria-current="page"' : '';?>><?php echo hw_mark($cid);?><span><?php echo hw_e($c['name']);?></span><span class="chip__n"><?php echo isset($hw_cat_count[$cid]) ? $hw_cat_count[$cid] : 0;?></span></a>
<?php endforeach;?>
          </nav>
          <div class="pgrid" data-grid data-view="grid">
<?php foreach ($hw_products as $i => $p) echo '            ' . hw_product_card($p, array('desc' => true, 'order' => true, 'eager' => $i < 4, 'h' => 'h2')) . "\n";?>
          </div>
          <div class="bubble notice" data-empty<?php echo $total ? ' hidden' : '';?>>
            <p>لا منتجات في هذا القسم لبلدك الآن.</p>
            <a class="link" href="index.php">اعرض كل المنتجات<svg class="m-arrow" viewBox="0 0 12 12" aria-hidden="true"><path class="m-arrow__stem" d="M1 6h8"></path><path class="m-arrow__head" d="M4.5 2.5 8 6l-3.5 3.5"></path></svg></a>
          </div>
          <nav class="pager" aria-label="صفحات المنتجات" data-pager hidden></nav>
        </div>
      </section>

      <dialog class="pthread" data-pthread aria-labelledby="pt-name">
        <script id="catalog-data" type="application/json"><?php echo hw_json($payload);?></script>
        <div class="pthread__bar">
          <p class="thread__from"><img class="thread__avatar" src="<?php echo hw_e($site['logo']);?>" alt="" width="28" height="28"><span><b><?php echo hw_e($site['name']);?></b> · موزع منتجات DXN</span></p>
<?php if ($hw_share):?>
          <button class="btn btn--secondary btn--sm pthread__share" type="button" data-share="<?php echo hw_e($hw_share);?>"><?php echo hw_icon('link');?><span>انسخ رابط متجرك</span></button>
<?php endif;?>
          <button class="pthread__close" type="button" data-close aria-label="إغلاق المنتج"><?php echo hw_icon('close');?></button>
        </div>
        <div class="pthread__body">
          <div class="bubble bubble--in pthread__product">
            <img class="pthread__img" src="<?php echo $dp ? hw_e($img_folder . $dp['img']) : '';?>" alt="<?php echo $dp ? hw_e($dp['name']) : '';?>" width="400" height="350" loading="lazy" data-p="img">
            <div class="thread__info">
              <p class="pcard__cat" data-p="cat"><?php if ($dp) echo hw_mark($dp['categories']) . '<span>' . hw_e(hw_cat_name($dp['categories'])) . '</span>';?></p>
              <h2 class="thread__name" id="pt-name" data-p="name"><?php echo $dp ? hw_e($dp['name']) : '';?></h2>
              <div class="pthread__desc" data-p="desc"><?php echo $dp ? hw_e(hw_clean_text($dp['description'])) : '';?></div>
              <p class="thread__price"><span class="price"><?php echo hw_flag($country, 20, 14, ' data-country-flag');?><bdi class="price__n" dir="ltr" data-p="price"><?php echo $dp ? '$' . hw_e($dp['price']) : '';?></bdi><span class="visually-hidden">بسعر <span data-country-name><?php echo hw_e($country_name);?></span></span></span></p>
            </div>
          </div>
          <div class="bubble bubble--out thread__order">
            <p class="thread__label">رسالة طلبك</p>
            <?php echo $dp ? hw_order_msg($dp, ' data-p="msg"') : '<p class="thread__msg" data-p="msg"></p>';?>
            <span class="bubble__meta"><time data-now>الآن</time><span class="ticks" data-ticks aria-label="لم تُرسل بعد"><?php echo hw_icon('check');?></span></span>
          </div>
        </div>
        <div class="thread__composer">
          <?php echo hw_qty();?>
          <p class="thread__field"><?php echo hw_icon('link', 'thread__field-ic');?><span>تُفتح الرسالة في واتساب جاهزة للإرسال</span></p>
          <?php echo hw_order_btn($dp ? hw_order_href($dp) : $hw_hello_href, 'thread__send', ' data-p="order"');?>

        </div>
      </dialog>
<?php include $inc . 'footer.php';?>
