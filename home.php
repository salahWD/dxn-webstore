<?php
  session_start();
  include 'init.php';
  include $inc . 'store.php';

  $total = count($hw_products);

  // the hero thread: one product from each category (the client's own picks when the country has them)
  $hero = array();
  foreach (array(5, 18, 4, 11) as $id) {
    if ($p = hw_by_id($id)) $hero[(int) $p['categories']] = $p;
  }
  foreach ($hw_products as $p) {
    $k = (int) $p['categories'];
    if (!isset($hero[$k]) && isset($hw_categories[$k])) $hero[$k] = $p;
  }
  ksort($hero);
  $hero = array_slice(array_values($hero), 0, 4);
  $short = array(5 => 'قهوة لينجزي السوداء', 18 => 'حبوب سبايرولينا', 4 => 'معجون أسنان جانوزي', 11 => 'كريم شجرة الشاي');
  $payload = array();
  foreach ($hero as $p) {
    $payload[] = array('id' => (int) $p['id'], 'name' => $p['name'], 'price' => $p['price'], 'img' => $p['img'], 'cat' => (int) $p['categories'], 'catName' => hw_cat_name($p['categories']), 'line' => hw_first_line($p['description']));
  }
  $hp = $hero ? $hero[0] : null;

  // the dark band: one more product from each category
  $hero_ids = array_map(function ($p) { return (int) $p['id']; }, $hero);
  $picks = array();
  foreach (array(42, 30, 15, 64) as $id) {
    if ($p = hw_by_id($id)) $picks[(int) $p['categories']] = $p;
  }
  foreach ($hw_products as $p) {
    $k = (int) $p['categories'];
    if (!isset($picks[$k]) && !in_array((int) $p['id'], $hero_ids) && isset($hw_categories[$k])) $picks[$k] = $p;
  }
  ksort($picks);

  $page = array(
    'title'       => 'طريق الصحة: منتجات DXN الصحية تطلبها برسالة واتساب',
    'description' => $total . ' ' . hw_count_word($total) . ' من DXN: قهوة وشاي بالجانوديرما، مكملات غذائية، عناية شخصية ومستحضرات تجميل. اختر بلدك لترى السعر بالدولار، ثم أرسل طلبك برسالة واتساب جاهزة.',
    'og'          => 'اختر منتج DXN، واقرأ رسالة الطلب بسعر بلدك، وأرسلها على واتساب.',
    'current'     => 'home',
    'moment'      => true,
  );
  include $inc . 'header.php';
?>
      <section class="hero hero--product hero--chat" data-enter aria-labelledby="hero-h">
        <div class="wrap">
          <div class="hero-text hero__in">
            <div class="hero__copy">
              <h1 id="hero-h">منتجات DXN الصحية، تطلبها برسالة واتساب</h1>
              <p class="hero__lead">قهوة وشاي بالجانوديرما، مكملات غذائية، عناية شخصية ومستحضرات تجميل. <strong class="hero__fact"><?php echo $total . ' ' . hw_count_word($total);?> بأسعار <span data-country-name><?php echo hw_e($country_name);?></span> بالدولار</strong>، ورسالة الطلب نكتبها عنك.</p>
              <div class="btn-row"><a class="btn btn--secondary" href="index.php">تصفّح المنتجات الـ<?php echo $total;?></a></div>
<?php if ($hp):?>
              <p class="hero__note"><span>جرّبها هنا: اختر المنتج والكمية</span><svg class="hero__arrow" viewBox="0 0 96 48" aria-hidden="true" focusable="false"><path d="M90 8c-14 2-30 9-42 20-8 7-17 11-34 12"></path><path d="M22 31l-9 9 11 4"></path></svg></p>
<?php endif;?>
            </div>
<?php if ($hp):?>
            <div class="chat thread" data-thread>
              <script id="thread-data" type="application/json"><?php echo hw_json($payload);?></script>
              <div class="chat__head">
                <img class="thread__avatar" src="<?php echo hw_e($site['logo']);?>" alt="" width="40" height="40">
                <p class="chat__who"><b><?php echo hw_e($site['name']);?></b><span class="chat__status" data-status data-idle="موزع منتجات DXN">موزع منتجات DXN</span></p>
              </div>
              <div class="chat__body">
                <div class="thread__typing" aria-hidden="true"><span></span><span></span><span></span></div>
                <div class="bubble bubble--in chat__photo" data-bubble>
                  <a class="chat__media" href="index.php?product=<?php echo (int) $hp['id'];?>" data-t="link" tabindex="-1" aria-hidden="true"><img class="thread__img" src="<?php echo hw_e($img_folder . $hp['img']);?>" alt="<?php echo hw_e($hp['name']);?>" width="400" height="350" fetchpriority="high" data-t="img"></a>
                  <div class="chat__caption">
                    <p class="pcard__cat" data-t="cat"><?php echo hw_mark($hp['categories']);?><span><?php echo hw_e(hw_cat_name($hp['categories']));?></span></p>
                    <p class="thread__name"><a class="m-link m-link--bare" href="index.php?product=<?php echo (int) $hp['id'];?>" data-t="name"><?php echo hw_e($hp['name']);?></a></p>
                    <div class="chat__row">
                      <p class="thread__price"><?php echo hw_price($hp);?></p>
                      <span class="bubble__meta" aria-hidden="true"><time data-now>الآن</time></span>
                    </div>
                  </div>
                </div>
                <div class="thread__chips" role="group" aria-label="اختر منتجاً لرسالة الطلب">
<?php foreach ($hero as $i => $p): $pid = (int) $p['id'];?>
                  <button class="chip" type="button" data-pick="<?php echo $pid;?>" aria-pressed="<?php echo $i === 0 ? 'true' : 'false';?>"><?php echo hw_mark($p['categories']);?><span><?php echo hw_e(isset($short[$pid]) ? $short[$pid] : $p['name']);?></span></button>
<?php endforeach;?>
                </div>
                <div class="bubble bubble--out thread__order" data-bubble>
                  <p class="thread__label">رسالة طلبك</p>
                  <?php echo hw_order_msg($hp, ' data-order-msg');?>

                  <span class="bubble__meta"><time data-now>الآن</time><span class="ticks" data-ticks aria-label="لم تُرسل بعد"><?php echo hw_icon('check');?></span></span>
                </div>
              </div>
              <div class="thread__composer chat__composer">
                <?php echo hw_qty();?>

                <?php echo hw_order_btn(hw_order_href($hp), 'thread__send', ' data-order-link');?>

              </div>
            </div>
<?php endif;?>
          </div>
        </div>
      </section>

      <section class="section" id="categories" aria-labelledby="cat-h">
        <div class="wrap">
          <div class="section-head section-head--split">
            <div>
              <h2 id="cat-h">أقسام منتجات DXN الأربعة</h2>
              <p class="section-lead">مشروبات صحية حارة وباردة، مكملات غذائية لك ولأسرتك، وعناية شخصية ومستحضرات تجميل طبيعية. لكل قسم علامة تجدها على كل منتج منه.</p>
            </div>
            <a class="link" href="category.php">كل الأقسام<svg class="m-arrow" viewBox="0 0 12 12" aria-hidden="true"><path class="m-arrow__stem" d="M1 6h8"></path><path class="m-arrow__head" d="M4.5 2.5 8 6l-3.5 3.5"></path></svg></a>
          </div>
          <ul class="cats fill" role="list">
<?php foreach ($hw_categories as $cid => $c): $n = isset($hw_cat_count[$cid]) ? $hw_cat_count[$cid] : 0;?>
            <li><a class="cat-tile bubble" href="index.php?category=<?php echo $cid;?>"><span class="cat-tile__photo"><img src="<?php echo $assets;?>img/categories/<?php echo isset($hw_photos[$cid]) ? $hw_photos[$cid] : 'drinks';?>.webp" alt="<?php echo hw_e(isset($hw_alts[$cid]) ? $hw_alts[$cid] : $c['name']);?>" width="720" height="900" loading="lazy" decoding="async"></span><span class="cat-tile__text"><span class="cat-tile__name"><?php echo hw_mark($cid);?><span><?php echo hw_e($c['name']);?></span></span><span class="cat-tile__count"><?php echo hw_count_label($n);?></span></span></a></li>
<?php endforeach;?>
          </ul>
        </div>
      </section>

<?php if ($hp):?>
      <section class="section" id="how" style="--h: 2" data-moment="pinned-chapters" aria-labelledby="how-h">
        <div class="wrap mo-pc__grid">
          <div class="mo-pc__text">
            <h2 id="how-h">الطلب رسالة واحدة على واتساب</h2>
            <ol class="mo-pc__steps">
              <li class="mo-pc__step">
                <h3>اختر المنتج وسعر بلدك</h3>
                <p><span class="mo-pc__p-in">اختر علم بلدك أعلى الصفحة فتظهر الأسعار بالدولار لبلدك، ثم افتح أي منتج لترى صورته ووصفه وسعره.</span></p>
                <figure class="mo-pc__visual mo-pc__visual--lit" role="img" aria-label="منتج <?php echo hw_e($hp['name']);?> بسعر <?php echo hw_e($hp['price']);?> دولاراً مع أعلام البلدان">
                  <div class="demo-thread">
                    <div class="bubble bubble--in demo-product"><img src="<?php echo hw_e($img_folder . $hp['img']);?>" alt="" width="400" height="350" loading="lazy">
                      <div class="thread__info">
                        <p class="thread__name"><?php echo hw_e($hp['name']);?></p>
                        <p class="thread__price"><?php echo hw_price($hp);?></p>
                      </div>
                    </div>
                    <ul class="demo-flags" role="list">
<?php foreach (($countries ?: array()) as $c):?>
                      <li<?php echo (int) $c['id'] === (int) $country['id'] ? ' class="is-on"' : '';?>><img src="<?php echo hw_e($img_folder . $c['flag']);?>" alt="" width="24" height="16" loading="lazy"><span><?php echo hw_e(hw_country_name($c));?></span></li>
<?php endforeach;?>
                    </ul>
                  </div>
                </figure>
              </li>
              <li class="mo-pc__step">
                <h3>نكتب رسالة الطلب عنك</h3>
                <p><span class="mo-pc__p-in">اسم المنتج وسعره ورابطه في رسالة جاهزة، تقرؤها قبل أن ترسلها وتضيف إليها ما تريد.</span></p>
                <figure class="mo-pc__visual mo-pc__visual--lit" role="img" aria-label="رسالة طلب جاهزة فيها اسم المنتج وسعره ورابطه">
                  <div class="demo-thread">
                    <div class="bubble bubble--out demo-order">
                      <p class="thread__label">رسالة طلبك</p>
                      <?php echo hw_order_msg($hp);?>

                      <span class="bubble__meta"><time>10:24</time><span class="ticks"><?php echo hw_icon('check');?></span></span>
                    </div>
                  </div>
                </figure>
              </li>
              <li class="mo-pc__step">
                <h3>أرسلها على واتساب</h3>
                <p><span class="mo-pc__p-in">تُفتح الرسالة على رقم موزع طريق الصحة، فتتفقان في المحادثة نفسها على الدفع والتوصيل عبر فروع DXN.</span></p>
                <figure class="mo-pc__visual mo-pc__visual--lit" role="img" aria-label="الرسالة أُرسلت إلى الموزع وهو يكتب الرد">
                  <div class="demo-thread">
                    <div class="bubble bubble--out demo-sent">
                      <p class="thread__msg">مرحبا اريد أن أطلب: <?php echo hw_e($hp['name']);?></p>
                      <span class="bubble__meta"><time>10:24</time><span class="ticks is-sent"><?php echo hw_icon('checks');?></span></span>
                    </div>
                    <div class="thread__typing is-on" aria-hidden="true"><span></span><span></span><span></span></div>
                    <div class="thread__composer demo-composer">
                      <p class="thread__field"><?php echo hw_icon('link', 'thread__field-ic');?><span>تُفتح الرسالة في واتساب جاهزة للإرسال</span></p>
                      <span class="demo-send"><?php echo hw_wa_glyph();?></span>
                    </div>
                  </div>
                </figure>
              </li>
            </ol>
          </div>
          <div class="mo-pc__visuals frame"></div>
        </div>
      </section>
<?php endif;?>

<?php if ($picks):?>
      <section class="section ground-inverse" id="picks" aria-labelledby="picks-h">
        <div class="wrap">
          <div class="section-head section-head--split">
            <div>
              <h2 id="picks-h">منتج من كل قسم</h2>
              <p class="section-lead">كل منتج يفتح بصورته ووصفه وسعره لبلدك، ومعه رسالة طلبه جاهزة.</p>
            </div>
            <a class="link" href="index.php">كل المنتجات الـ<?php echo $total;?><svg class="m-arrow" viewBox="0 0 12 12" aria-hidden="true"><path class="m-arrow__stem" d="M1 6h8"></path><path class="m-arrow__head" d="M4.5 2.5 8 6l-3.5 3.5"></path></svg></a>
          </div>
          <div class="picks fill">
<?php foreach ($picks as $p) echo '            ' . hw_product_card($p, array('desc' => true)) . "\n";?>
          </div>
        </div>
      </section>
<?php endif;?>

      <section class="section" id="join" aria-labelledby="join-h">
        <div class="wrap grid grid--middle">
          <div class="span-6 join__text">
            <h2 id="join-h">انضم إلى DXN كمسوّق حر</h2>
            <p class="join__lead">فرصة لكل طموح، رجلاً أو امرأة، موظفاً أو ربة منزل.</p>
            <p>إن كنت ترغب أن يكون لك مصدر دخل باستثمار وقت فراغك فيمكنك الآن البدء معنا كمسوق حر، دون التزام بدوام محدد ولا مكان عمل، ولا تحتاج رأس مال كبير لتبدأ مشروعك. من أي بلد تستطيع أن تبدأ معنا، وأن تكون شريكاً في الأرباح عبر شراكتك معنا في المبيعات من خلال فروعنا حول العالم.</p>
            <div class="btn-row">
              <a class="btn btn--secondary" href="<?php echo hw_e($hw_join_href);?>" target="_blank" rel="noopener">اسأل عن الانضمام</a>
              <a class="link" href="login.php?form=signup">أنشئ حساب موزع<svg class="m-arrow" viewBox="0 0 12 12" aria-hidden="true"><path class="m-arrow__stem" d="M1 6h8"></path><path class="m-arrow__head" d="M4.5 2.5 8 6l-3.5 3.5"></path></svg></a>
            </div>
          </div>
          <div class="span-5 start-8">
            <div class="join__photo bubble"><img src="<?php echo $assets;?>img/categories/drinks-packs.webp" alt="ثلاث عبوات من قهوة DXN: لينجزي السوداء والكورديسيبس ولينجزي 3 في 1" width="720" height="390" loading="lazy" decoding="async"></div>
          </div>
        </div>
      </section>
<?php include $inc . 'footer.php';?>
