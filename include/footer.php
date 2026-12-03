    </main>
    <footer class="footer closing footer--dark ground-inverse" id="contact" aria-labelledby="close-h">
      <div class="wrap">
        <div class="closing__cta close--word">
          <div class="section-head--split">
            <div>
              <h2 id="close-h">اختر منتجك، ورسالة الطلب جاهزة</h2>
              <p class="closing__line">اسم المنتج وسعره لبلدك ورابطه في رسالة واحدة إلى موزع طريق الصحة على واتساب.</p>
            </div>
            <?php echo hw_order_btn($hw_hello_href);?>

          </div>
          <p class="close__word" aria-hidden="true">طريق الصحة</p>
        </div>
        <div class="closing__links">
          <div class="grid">
            <div class="span-4 stack-5 footer__brand">
              <a class="nav__logo" href="home.php" aria-label="<?php echo hw_e($site['name']);?>، الصفحة الرئيسية"><img src="<?php echo hw_e($site['logo']);?>" alt="<?php echo hw_e($site['name']);?>" width="100" height="100" loading="lazy"></a>
              <p class="footer__lede">منتجات DXN الطبيعية بأسعار بلدك، والطلب برسالة واتساب.</p>
<?php if (!empty($owner['address'])):?>
              <p class="footer__lede"><?php echo hw_e($owner['address']);?></p>
<?php endif;?>
            </div>
            <div class="span-3 start-6 footer__col">
              <h4>الأقسام</h4>
              <ul role="list">
<?php foreach ($hw_categories as $cid => $c):?>
                <li><a href="index.php?category=<?php echo $cid;?>"><?php echo hw_e($c['name']);?></a></li>
<?php endforeach;?>
              </ul>
            </div>
            <div class="span-2 footer__col">
              <h4>المتجر</h4>
              <ul role="list">
                <li><a href="index.php">كل المنتجات</a></li>
                <li><a href="home.php#how">طريقة الطلب</a></li>
                <li><a href="home.php#join">انضم لنا</a></li>
              </ul>
            </div>
            <div class="span-2 footer__col">
              <h4>الموزعون</h4>
              <ul role="list">
<?php if (!empty($_SESSION['user']) || !empty($_SESSION['owner'])):?>
                <li><a href="logout.php">تسجيل الخروج</a></li>
<?php else:?>
                <li><a href="login.php">دخول الموزعين</a></li>
                <li><a href="login.php?form=signup">حساب موزع جديد</a></li>
<?php endif;?>
              </ul>
            </div>
          </div>
          <div class="footer__legal">
            <span>© <?php echo date('Y');?> طريق الصحة (Health Way). منتجات DXN.</span>
            <span>تطوير وإدارة salahWD</span>
            <details class="credits">
              <summary>الصور من موقع طريق الصحة، والأيقونات من Lucide وSimple Icons</summary>
              <p>صور المنتجات والأقسام من موقع health.happiness2u.com. أيقونات الأقسام والواجهة على نهج Lucide (رخصة ISC)، وشعار واتساب من Simple Icons (CC0)، وهو علامة تجارية لشركة Meta.</p>
            </details>
          </div>
        </div>
      </div>
    </footer>
<?php if ($page['bar']):?>
    <nav class="actionbar" aria-label="إجراء سريع"><?php echo hw_order_btn($hw_hello_href);?></nav>
<?php endif;?>
    <script type="module" src="<?php echo $assets;?>kit/system.js"></script>
    <script type="module" src="<?php echo $assets;?>kit/motion/motion.js"></script>
    <script type="module" src="<?php echo $assets;?>kit/layout/layout.js"></script>
    <script type="module" src="<?php echo $assets;?>js/store.js"></script>
  </body>
</html>
