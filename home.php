<?php
  session_start();
  include 'init.php';
  
  // get random products to show it in home page
  $products = random_products($country["id"]);

  $categories = get_all('categories');// get all categories

  include $inc . 'header.php';

?>
    <div class="home">
      <section class="slider no-p">

      <div class="slider-container">
        <button class="slider-btn prev" id="left-btn"><i class="fa fa-arrow-right"></i></button>
        <button class="slider-btn next" id="right-btn"><i class="fa fa-arrow-left"></i></button>
        <div id="header-slider" class="row slider header-slider">
          <div class="item" style="--i:1"><img src="img/header01.jpg"></div>
          <div class="item" style="--i:2"><img src="img/header02.jpg"></div>
          <div class="item" style="--i:3"><img src="img/header03.jpg"></div>
          <div class="item" style="--i:4"><img src="img/header04.jpg"></div>
        </div>
      </div>


      </section>
      <section class="about">
        <div class="container">
          <h2 class="title inline-center">منتجات DXN الطبيعية</h2>
          <div class="row">
            <div class="col-md-6">
              <div class="info"> 
                <ul>
                  <li>منتجات صحية طبيعية</li>
                  <li>مكملات غذائية لصحتك وصحة اسرتك</li>
                  <li>مشروبات صحية حارة وباردة</li>
                  <li>منتجات تجميل طبيعية</li>
                  <li>أكثر من 50 منتج طبيعي</li>
                </ul>
              </div>
            </div>
            <div class="col-md-6">
              <div class="img"><img loading="lazy" src="./img/square.jpg"></div>
            </div>
          </div>
        </div>
      </section>
      <section class="categories"> 
        <div class="container">
          <h2 class="title inline-center">اقسام المنتجات</h2>
          <p class="section-desc inline-center">توفر الشركة كل ما يخص المنتجات  الطبيعية بجودة عالية وافضل العروض الاسعار </p>
          <div class="categories-container">
            <div class="row"> 
            <?php foreach ($categories as $cat):?>
              <div class="col-md-6">
                <a target="_blank" href="category.php?cat=<?php echo $cat['id'];?>">
                  <div class="category"><img loading="lazy" src="./img/<?php echo $cat['img'];?>"><span class="name"><?php echo $cat['name'];?></span></div>
                </a>
              </div>
            <?php endforeach;?>
            </div>
          </div>
        </div>
      </section>
      <?php if (COUNT($products) > 0) {?>
        <section class="best-products">
          <h2 class="title inline-center">افضل المنتجات الطبيعية</h2>
          <div class="container-fluid">
            <div class="slider-container">
            <?php if (COUNT($products) > 4) {?>
              <button class="slider-btn prev" id="prev-btn"><i class="fa fa-arrow-right"></i></button>
              <button class="slider-btn next" id="next-btn"><i class="fa fa-arrow-left"></i></button>
            <?php }?>
              <div id="products-slider" class="row slider">
                <?php foreach ($products as $product):?>
                  <div class="col-xl-3 col-sm-6 col-lg-4 product" id="<?php echo $product["id"];?>">
                    <div class="product-img"><img loading="lazy" src="<?php echo $img_folder . $product['img'];?>"><span class="quick-view-btn"><i class="far fa-eye fa-lg"></i><span class="tooltip">نظرة سريعة</span></span></div>
                    <div class="info">
                      <h3 class="name"><?php echo $product['name'];?></h3>
                      <p class="price"><?php echo $product['price'];?> <?php echo $country['currency'];?></p>
                      <p class="description"><?php echo $product['description'];?></p><a target="_blank" class="contact" href="https://web.whatsapp.com/send?phone=<?php echo $owner['phone_number'];?>&text=<?php echo product_msg($product['name'], $product['price'], $product['id']);?>">طلب عبر واتساب <i class="fab fa-whatsapp"></i></a>
                    </div>
                  </div>
                <?php endforeach;?>
              </div>
            </div>
          </div>
        </section>
      <?php }?>
      <section class="features">
        <div class="container">
          <h2 class="title inline-center">مميزاتنا</h2>
          <div class="row">
            <div class="col-md-4 mb-5">
              <div class="feature"><span class="icone"><i class="fas fa-capsules"></i></span>
                <div class="info">
                  <p class="feature">منتجات طبيعية</p>
                  <p class="description">تقدم الشركة احدث المنتجات ماليزية المنشأ الخاصة بأفضل الاسعار والعروض</p>
                </div>
              </div>
            </div>
            <div class="col-md-4 mb-5">
              <div class="feature"><span class="icone"><i class="fas fa-car-side"></i></span>
                <div class="info">
                  <p class="feature">توصيل مجاني</p>
                  <p class="description">توصيل مجاني لجميع منتجات شركة Dxn العراق لغير الأعضاء ولجميع المحافظات</p>
                </div>
              </div>
            </div>
            <div class="col-md-4 mb-5">
              <div class="feature"><span class="icone"><i class="far fa-money-bill-alt"></i></span>
                <div class="info">
                  <p class="feature">افضل الاسعار</p>
                  <p class="description">تقدم الشركة افضل الاسعار والعروض المناسبة للجميع مع خدمة التوصييل المجاني</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
      <section class="contact-us" id="contact">
        <div class="container-fluid">
          <p class="sub-title">لديك اسئلة ؟</p>
          <h2 class="title">اتصل بنا</h2>
          <div class="row">
            <div class="col-lg-5">
              <div class="contact">
                <div class="box">
                  <div class="info">
                    <p class="info-name">ارقام الهاتف</p>
                    <p class="info-value"><?php echo $owner['phone_number'];?></p>
                  </div><span class="icone"><i class="fa fa-mobile fa-4x"></i></span>
                </div>
                <div class="box">
                  <div class="info">
                    <p class="info-name">العنوان</p>
                    <p class="info-value">العنوان : <?php echo $owner['address'];?></p>
                  </div><span class="icone"><i class="fa fa-map fa-3x"></i></span>
                </div>
                <div class="box">
                  <div class="info">
                    <p class="info-name">البريد الالكتروني</p>
                    <p class="info-value"><?php echo $owner['email'];?></p>
                  </div><span class="icone"><i class="fas fa-envelope-open fa-3x"></i></span>
                </div>
              </div>
            </div>
            <div class="col-lg-7">
              <div class="map-container">
                <div class="map"> 
                  <iframe src="<?php echo $owner['location'];?>" allowfullscreen="" loading="lazy"></iframe>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
      <div class="quick-view" id="model">
        <div class="quick-view-bg" id="model-bg"></div>
        <div class="quick-view-content">
          <?php if (isset($_SESSION["user"]) && !empty($_SESSION["user"])):?>
            <span data-url="localhost/dxn_product/index.php?owner=<?php echo $owner['token'];?>&country=<?php echo $country['id'];?>" id="share" class="share"><i class="fas fa-fw fa-copy"></i></span>
          <?php endif;?>
          <div class="img-holder"><img loading="lazy" src="https://via.placeholder.com/450.png/000/FFF" id="model-img"></div>
          <div class="info"> 
            <h2 class="title" id="model-title"></h2>
            <p class="description" id="model-description"> </p>
            <div class="request-btn">
              <div class="price-container">
                <div class="flag">
                  <img src="<?php echo $img_folder . $country['flag'];?>" alt="<?php echo $country['name'];?> flag">
                </div>
                <p class="price" id="model-price"></p>
              </div>
              <a target="_blank" class="contact" id="model-contact" href="">طلب عبر واتساب <i class="fab fa-whatsapp"></i></a>
            </div>
          </div><span class="close" id="model-close"><i class="far fa-times-circle"></i></span>
        </div>
      </div>
    </div>
<?php include $inc . 'footer.php';?>