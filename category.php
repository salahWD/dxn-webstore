<?php
  session_start();
  include 'init.php';

  // the old address of a category (category.php?cat=N) now opens the products list filtered to it
  if (isset($_GET['cat']) && is_numeric($_GET['cat'])) {
    header('Location: index.php?category=' . intval($_GET['cat']), true, 301);
    exit();
  }

  include $inc . 'store.php';

  $total = count($hw_products);
  $page = array(
    'title'       => 'أقسام منتجات DXN | طريق الصحة',
    'description' => 'أربعة أقسام من منتجات DXN: مشروبات وأغذية، مكملات غذائية، عناية شخصية ومستحضرات تجميلية، بأسعار بلدك بالدولار وطلب برسالة واتساب.',
    'current'     => 'categories',
    'bar'         => false,
    'bodyClass'   => 'page-operate',
  );
  include $inc . 'header.php';
?>
      <section class="section catalogue catalogue--cats" aria-labelledby="cats-h">
        <div class="wrap">
          <div class="catalogue__head">
            <div>
              <h1 id="cats-h">أقسام المنتجات</h1>
              <p class="catalogue__count"><span><?php echo $total;?></span> <?php echo hw_count_word($total);?> في أربعة أقسام، بأسعار <?php echo hw_flag($country, 20, 14, ' data-country-flag');?> <span data-country-name><?php echo hw_e($country_name);?></span> بالدولار</p>
            </div>
          </div>
          <ul class="cats cats--page" role="list">
<?php foreach ($hw_categories as $cid => $c): $n = isset($hw_cat_count[$cid]) ? $hw_cat_count[$cid] : 0;?>
            <li><a class="cat-tile bubble" href="index.php?category=<?php echo $cid;?>"><span class="cat-tile__photo"><img src="<?php echo $assets;?>img/categories/<?php echo isset($hw_photos[$cid]) ? $hw_photos[$cid] : 'drinks';?>.webp" alt="<?php echo hw_e(isset($hw_alts[$cid]) ? $hw_alts[$cid] : $c['name']);?>" width="720" height="900" loading="<?php echo $cid < 3 ? 'eager' : 'lazy';?>" decoding="async"></span><span class="cat-tile__text"><span class="cat-tile__name"><?php echo hw_mark($cid);?><span><?php echo hw_e($c['name']);?></span></span><span class="cat-tile__count"><?php echo hw_count_label($n);?></span></span></a></li>
<?php endforeach;?>
          </ul>
        </div>
      </section>
<?php include $inc . 'footer.php';?>
