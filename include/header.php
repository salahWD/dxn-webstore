<!--
  Developed by Salah:
  contact:
    whatsapp: +96181344798
    telegram: https://github.com/salahWD
    email: salahbakhash@gmail.com
-->
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Changa:wght@200;300;400;500;600;700;800&amp;display=swap">
  <link rel="stylesheet" href="./css/main.css">
  <?php if (isset($page_css) && !empty($page_css)): ?>
    <link rel="stylesheet" href="<?php echo $page_css; ?>">
  <?php endif; ?>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.6.0/css/bootstrap-grid.min.css">
  <link rel="shortcut icon" href="./img/headers/dxn-logo.png" type="image/x-icon">
  <title>DXN منتجات</title>
</head>

<body>
  <header id="header">
    <!-- <div class="logo"> <img loading="lazy" src="./img/headers/dxn-logo.png"></div> -->
    <div class="languages-option">
      <button class="flag" id="languages-btn">
        <img class="flag-image" src="<?php echo $img_folder . "flags/" . $country["flag"]; ?>" alt="<?php echo $country["name"]; ?>">
      </button>
      <div class="languages-container" id="languages-list">
        <ul class="lang-list">
          <?php foreach ($countries as $count): ?>
            <li class="lang-item">
              <a href="<?php echo $_SERVER["PHP_SELF"] . "?country=" . $count["id"] ?>" class="flag">
                <img title="<?= $count["name"]; ?>" src="<?php echo $img_folder . "flags/" . $count["flag"]; ?>" alt="<?php echo $count["name"]; ?>">
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
    <ul class="unstyled pages" id="navabr">
      <?php if (isset($_SESSION["user"]) && !empty($_SESSION["user"])): ?>
        <a href="./profile.php">
          <li class="list-item">حسابي</li>
        </a>
      <?php endif; ?>
      <a href="./home.php">
        <li class="list-item">الرئيسية</li>
      </a>
      <a href="./category.php">
        <li class="list-item">الأقسام</li>
      </a>
      <a href="./index.php">
        <li class="list-item">المنتجات</li>
      </a>
      <a href="./home.php#contact">
        <li class="list-item">تواصل معنا</li>
      </a>
      <li id="be-with-us" class="list-item be-with-us">انضم لنا</li>
    </ul>
    <button id="toggle-navabr" class="toggle-btn"><i class="fas fa-lg fa-bars"></i></button>
    <div class="navbar-bg"></div>
  </header>
  <div class="not-container" id="not-container">
    <div class="not-overlay" id="not-overlay"></div>
    <div class="card" id="join-us-card">
      <!-- <div class="video">
        <video controls id="video-player"></video>
      </div> -->
      <p class="lead">فرصة لكل طموح
        رجلاً أو امرأة
        موظف او ربة منزل
        إن كنت ترغب أن يكون لك مصدر دخل باستثمار وقت فراغك فيمكنك الان البدء معنا كمسوق حر دون التزام بدوام محدد ولا مكان عمل ولا تحتاج رأس مال كبير لتبدأ مشروعك.<br />من أي بلد تستطيع أن تبدأ معنا ، وأن تكون شريكاً في الأرباح عبر شراكتك معنا في المبيعات من خلال فروعنا حول العالم.
        للمزيد من التفاصيل حول المشروع وكيفية البدء</p>
      <div class="btns-container">
        <!-- <button id="join-us-next-btn" class="btn btn-primary">التالي</button> -->
        <a class="contact" href="https://wa.me/<?php echo $owner["phone_number"]; ?>">تواصل معنا</a>
        <!-- <button id="join-us-prev-btn" class="btn btn-primary">السابق</button> -->
      </div>
    </div>
  </div>