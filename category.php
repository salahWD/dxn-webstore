<?php
  session_start();
  include 'init.php';
  include $inc . 'header.php';

  if (isset($_GET['cat']) && !empty($_GET['cat']) && is_numeric($_GET['cat'])) {
    $cat_id = intval($_GET['cat']);
    
    $products_info = get_category_products_by_country($cat_id, $country["id"]);
    
    $count_view = $products_info[0];// products count
    $products = $products_info[1];// list of products


    if ($count_view > 0) {?>
      <div class="content">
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
        <div class="container">
          <div class="toolbar-container">
            <div class="options"> 
              <div class="view">
                <button class="active" id="window-view"><i class="fas fa-border-all"></i></button>
                <button id="full-view"><i class="fas fa-th-list"></i></button>
              </div>
            </div>
            <div class="info"><span><?php echo $count_view;?> منتج متوفر في <?php echo $country["name"];?> </span></div>
          </div>
          <div class="products-container">
            <?php foreach ($products as $index => $product):?>
              <?php if ($index == 0): ?>
                <div class="row page active" data-page="<?php echo $pagination_count;?>">
              <?php elseif ($index % $item_count_in_page == 0):?>
                <?php $pagination_count++;?>
                </div>
                <div class="row page" data-page="<?php echo $pagination_count;?>">
              <?php endif;?>
                  <div class="col-sm-6 col-lg-4 col-xl-3">
                    <div class="product">
                      <div class="product-img"><img loading="lazy" src="<?php echo $img_folder . $product['img'];?>"><span class="quick-view-btn"><i class="far fa-eye fa-lg"></i><span class="tooltip">نظرة سريعة</span></span></div>
                      <div class="info">
                        <h3 class="name"><?php echo $product['name'];?></h3>
                        <p class="price"><?php echo $product['price'];?> <?php echo $country['currency']?></p>
                        <p class="description"><?php echo $product['description'];?></p><a class="contact" href="https://web.whatsapp.com/send?phone=<?php echo $owner['phone_number'];?>&text=<?php echo product_msg($product['name'], $product['price'], $product['id']);?>">طلب عبر واتساب <i class="fab fa-whatsapp"></i></a>
                      </div>
                    </div>
                  </div>
            <?php endforeach;?>
            </div>
          </div>
          <div class="pagination">
            <ul id="pagination" class="unstyled pages">
              <?php for ($i=0; $i < $pagination_count; $i++):?>
                <li <?php if($i==0){echo 'class="active"';}?> data-page="<?php echo $i + 1;?>"><?php echo $i + 1;?></li>
              <?php endfor;?>
            </ul>
          </div>
        </div>
      </div>

    <?php
    }else {?>

      <div class="container mt-5" style="padding: 5rem 0 3rem 0;">
        <div class="alert-danger">
          <h2 class="title mt-2">No Products</h2>
          <p class="lead">there is no products in this category on your country.</p>
        </div>
      </div>

    <?php
      header("refresh:5;url=category.php");
    }
  }else {?>
    <?php $categories = get_all('categories')?>
    <section class="main categories"> 
      <div class="container">
        <h2 class="title inline-center">اقسام المنتجات</h2>
        <p class="section-desc inline-center">توفر الشركة كل ما يخص المنتجات  الطبيعية بجودة عالية وافضل العروض الاسعار </p>
        <div class="categories-container">
          <div class="row"> 
          <?php foreach ($categories as $cat):?>
            <div class="col-md-6">
              <a href="category.php?cat=<?php echo $cat['id'];?>">
                <div class="category"><img loading="lazy" src="./img/<?php echo $cat['img'];?>"><span class="name"><?php echo $cat['name'];?></span></div>
              </a>
            </div>
          <?php endforeach;?>
          </div>
        </div>
      </div>
    </section>
  <?php }?>
  <?php include $inc . 'footer.php';?>