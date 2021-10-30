<?php

  // routing variables
  $inc = './include/';

  // include connecting file
  include $inc . 'connect.php';
  
  $protocol   = 'http://';
  $img_folder = './img/';

  // cheks if there is owner with this token
  function ther_is_user_token($from) {
    global $con;
    $token = htmlspecialchars($from);
    $stmt = $con->prepare("SELECT * FROM users WHERE token = ? LIMIT 1");
    $stmt->execute([$token]);
    if ($stmt->rowCount() > 0) {
      return $stmt->fetch(PDO::FETCH_ASSOC);
    }else {
      return false;
    }
  }

  // get a owner info by token
  function get_user_token($urltoken) {
    global $con;

    $token = filter_var($urltoken, FILTER_SANITIZE_STRING);
    $stmt = $con->prepare("SELECT * FROM users WHERE token = ? LIMIT 1");
    $stmt->execute([$token]);
    if ($stmt->rowCount() > 0) {
      return $stmt->fetch(PDO::FETCH_ASSOC);
    }else {
      return false;
    }
  }

  // select * from [ table name ]
  function get_all($name) {
    global $con;
    $stmt = $con->prepare("SELECT * FROM $name");
    $stmt->execute();
    if ($stmt->rowCount() > 0) {
      return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }else {
      return false;
    }
  }

  // gets the owner of the link
  function get_link_owner() {
    global $con;

    if (isset($_GET['owner']) && !empty($_GET['owner'])) {// if ther is get token
      if (ther_is_user_token($_GET['owner'])) {// if get token is valid
        $owner = get_user_token($_GET['owner']);
        setcookie('owner', $_GET['owner'], time() + (86400 * 30), "/");
      }else {
        $stmt = $con->prepare("SELECT * FROM users WHERE id = 1");
        $stmt->execute();// getting first user token
        $owner = $stmt->fetch(PDO::FETCH_ASSOC);
      }
    }elseif (isset($_COOKIE['owner']) && !empty($_COOKIE['owner'])) {
      if (ther_is_user_token($_COOKIE['owner'])) {
        $owner = get_user_token($_COOKIE['owner']);
      }else {
        $stmt = $con->prepare("SELECT * FROM users WHERE id = 1");
        $stmt->execute();// getting first user token
        $owner = $stmt->fetch(PDO::FETCH_ASSOC);
      }
    }else {
      $stmt = $con->prepare("SELECT * FROM users WHERE id = 1");
      $stmt->execute();// getting first user token
      $owner = $stmt->fetch(PDO::FETCH_ASSOC);
    }

    return $owner;
  }

  // massage that sends to whatsapp when user wana pay a product
  function product_msg($product, $price, $id) {
    return urlencode("
    مرحبا انا زبون اريد طلب: $product
    السعر: $price دولار
    الرابط: http://localhost/dxn_product/index.php?product=$id
    شكرا جزيلا
    ");
  }

  // gets random products
  function random_products($owner_default_country) {
    
    global $con;

    $all_products = $con->prepare("SELECT products.id FROM products INNER JOIN prices ON prices.product = products.id WHERE prices.country = ?");
    $all_products->execute([$owner_default_country]);
    $all_products = $all_products->fetchAll(PDO::FETCH_ASSOC);

    $products = array();
    
    for ($i=0; $i < 10; $i++) { 
      array_push($products, $all_products[rand(0, count($all_products) - 1)]["id"]);
    }

    $idStr = implode(',', $products);
    $random_products = $con->prepare("SELECT pro.*, prices.price FROM products AS pro INNER JOIN prices ON prices.product = pro.id WHERE pro.id IN ($idStr) AND prices.country = ? ORDER BY rand()");
    $random_products->execute([$owner_default_country]);
    
    $result = $random_products->fetchAll(PDO::FETCH_ASSOC);

    return $result;

  }

  function get_products($country) {
    global $con;

    $stmt = $con->prepare("SELECT products.*, prices.price FROM products INNER JOIN prices ON prices.product = products.id WHERE prices.country = ?");
    $stmt->execute([$country]);

    if ($stmt->rowCount() > 0) {
      return [$stmt->rowCount(), $stmt->fetchAll(PDO::FETCH_ASSOC)];
    }else {
      return [0, null];
    }

  }

  function get_category_products($cat_id) {
    global $con;

    $stmt = $con->prepare("SELECT products.*, prices.price FROM products INNER JOIN prices ON prices.product = products.id WHERE products.categories = ?");
    $stmt->execute([$cat_id]);

    return [$stmt->rowCount(), $stmt->fetchAll(PDO::FETCH_ASSOC)];

  }

  function get_category_products_by_country($cat_id, $country) {
    global $con;

    $stmt = $con->prepare(
      "SELECT products.*, prices.price
      FROM products
      INNER JOIN prices ON prices.product = products.id
      WHERE products.categories = ? AND prices.country = ?");
    $stmt->execute([$cat_id, $country]);

    return [$stmt->rowCount(), $stmt->fetchAll(PDO::FETCH_ASSOC)];

  }

  function get_country($owner_default_country) {
    global $con;

    $country = $owner_default_country;

    if (isset($_GET["country"]) && !empty($_GET["country"])) {
      if (valid_country($_GET["country"])) {
        $country = $_GET["country"];
        setcookie("country", $country, time() + (3600 * 24 * 30));
      }
    }elseif (isset($_COOKIE["country"]) && !empty($_COOKIE["country"])) {
      if (valid_country($_COOKIE["country"])) {
        $country = $_COOKIE["country"];
      }
    }

    $stmt = $con->prepare("SELECT * FROM countries WHERE id = ?");
    $stmt->execute([$country]);

    if ($stmt->rowCount() > 0) {
      return $stmt->fetch(PDO::FETCH_ASSOC);
    }else {
      return false;
    }

  }

  // checks if valid country given
  function valid_country($country_id) {
    
    global $con;

    $get_country = $con->prepare("SELECT id FROM countries WHERE id = ?");
    $get_country->execute([$country_id]);

    if ($get_country->rowCount() > 0) {
      return true;
    }else {
      return false;
    }
  }

  /* some configration */
  $item_count_in_page = 12;
  $pagination_count = 1;// dont change

  $owner = get_link_owner();// get woner data
  $country = get_country($owner["default_country"]);// checks [get, coockies] then gets country info
  $countries = get_all('countries');// get all countries

?>