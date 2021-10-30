<?php
session_start();
if (!isset($_SESSION['owner'])) {
  include 'init.php';?>

  <?php if (isset($_GET['form']) && $_GET['form'] == 'signup'):?>
    <?php if ($_SERVER['REQUEST_METHOD'] == 'POST'):

      // function to validate every data type
      function validation($data) {
        $data = trim($data);
        $data = strip_tags($data);
        $data = htmlspecialchars($data);
        return $data;
      }

      // check if user exists
      function ther_is_user($username) {
        global $con;
        $stmt = $con->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$username]);
        if ($stmt->rowCount() > 0) {
          return $stmt->fetch(PDO::FETCH_NUM)[0];
        }else {
          return false;
        }
      }

      // check for username and password to login
      function login($username, $pass) {
        global $con;
        $stmt = $con->prepare("SELECT id FROM users WHERE password = ? AND username = ?");
        $stmt->execute([$pass, $username]);
        if ($stmt->rowCount() > 0) {
          return $stmt->fetch(PDO::FETCH_NUM)[0];
        }else {
          return false;
        }
      }

      // get token randomle function
      function getToken($name, $phone) {
        $last_letter = $name[strlen($name) - 1];
        $number_slice = $phone[strlen($phone) - 3];$number_slice .= $phone[strlen($phone) - 2];
        $alphabet = "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789";
        $token = $alphabet[rand(0, strlen($alphabet) - 1)] . floor($number_slice * 9954.5) . $alphabet[rand(0, strlen($alphabet) - 1)] . $last_letter . $alphabet[rand(0, strlen($alphabet) - 1)];
        return $token;
      }

      // initial array for errors
      $erorrs = array();

      // username validation
      if (isset($_POST['username']) && !empty($_POST['username'])) {
        $username = validation($_POST['username']);
      }else {
        $erorrs['username'] = 'اسم المستخدم مطلوب';
      }

      // unique username confirm
      if (ther_is_user($username)) {
        $erorrs['username'] = 'هذا الاسم مستخدم بالفعل';
      }

      // phone number validation
      if (isset($_POST['phone']) && !empty($_POST['phone'])) {
        $phone = validation($_POST['phone']);
      }else {
        $erorrs['phone'] = 'رقم الهاتف مطلوب';
      }

      // email validation
      if (isset($_POST['email']) && !empty($_POST['email'])) {
        $email = validation($_POST['email']);
      }else {
        $erorrs['email'] = 'البريد الألكتروني مطلوب';
      }

      // address validation
      if (isset($_POST['address']) && !empty($_POST['address'])) {
        $address = validation($_POST['address']);
      }else {
        $erorrs['address'] = 'العنوان مطلوب';
      }

      // password validation
      if (isset($_POST['pass']) && !empty($_POST['pass'])) {
        $pass = htmlspecialchars($_POST['pass']);
      }else {
        $erorrs['pass'] = 'اكلمة المرور مطلوبة';
      }

      // remeber validation
      if (isset($_POST['remeber']) && !empty($_POST['remeber'])) {
        $remeber = $_POST['remeber'] == 1 ? 1: 0;
      }

      // errors view
      if (empty($erorrs)) {
        $stmt = $con->prepare("INSERT INTO users (username, phone_number, email, address, password, token) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([
          $username,
          $phone,
          $email,
          $address,
          $pass,
          getToken($name, $phone)
        ]);
        
        if ($_SESSION['owner'] = login($username, $pass)) {
          header("Location: profile.php");
          exit();
        }else {
          header("Location: index.php");
          exit();
        }
      }

    endif;?>

    <?php
    include $inc . 'header.php';?>

    <div class="login" id="login">
      <div class="container">
        <h1 class="title inline-center">انشاء حساب</h1>
        <form action="<?php echo $_SERVER['PHP_SELF'] . '?form=signup';?>" method="post">
          <div class="input-container">
            <input id="username" type="text" name="username">
            <label for="username">اسم المستخدم</label>
          </div>
          <?php if (isset($erorrs['username'])):?>
            <p class="erorr"><?php echo $erorrs['username'];?></p>
          <?php endif;?>
          <div class="input-container">
            <input id="phone" type="number" name="phone">
            <label for="phone">رقم الهاتف (واتساب)</label>
          </div>
          <?php if (isset($erorrs['phone'])):?>
            <p class="erorr"><?php echo $erorrs['phone'];?></p>
          <?php endif;?>
          <div class="input-container">
            <input id="email" type="email" name="email">
            <label for="email">البريد الألكتروني</label>
          </div>
          <?php if (isset($erorrs['email'])):?>
            <p class="erorr"><?php echo $erorrs['email'];?></p>
          <?php endif;?>
          <div class="input-container">
            <input id="address" type="text" name="address">
            <label for="address">العنوان : مثال (تركيا / اسطنبول)</label>
          </div>
          <?php if (isset($erorrs['address'])):?>
            <p class="erorr"><?php echo $erorrs['address'];?></p>
          <?php endif;?>
          <div class="input-container">
            <input id="password" type="password" name="pass">
            <label for="password">كلمة المرور</label>
          </div>
          <?php if (isset($erorrs['pass'])):?>
            <p class="erorr"><?php echo $erorrs['pass'];?></p>
          <?php endif;?>
          <div class="input-container margin-1">
            <input id="remeber" type="checkbox" name="remeber">
            <label class="checkbox" for="remeber">تذكرني</label>
          </div>
          <div class="input-container margin-1">
            <input type="submit" name="signup" value="تسجيل">
          </div>
        </form>
      </div>
    </div>
    
  <?php else:// if ther is $_GET[not signup]?>

    <?php if ($_SERVER['REQUEST_METHOD'] == 'POST'):

      // function to validate every data type
      function validation($data) {
        $data = trim($data);
        $data = strip_tags($data);
        $data = htmlspecialchars($data);
        return $data;
      }

      // check for username and password to login
      function login($username, $pass) {
        global $con;
        $stmt = $con->prepare("SELECT id FROM users WHERE password = ? AND username = ?");
        $stmt->execute([$pass, $username]);
        if ($stmt->rowCount() > 0) {
          return $stmt->fetch(PDO::FETCH_NUM)[0];
        }else {
          return false;
        }
      }

      // initial array for errors
      $erorrs = array();

      // username validation
      if (isset($_POST['username']) && !empty($_POST['username'])) {
        $username = validation($_POST['username']);
      }else {
        $erorrs['username'] = 'اسم المستخدم مطلوب';
      }

      // password validation
      if (isset($_POST['pass']) && !empty($_POST['pass'])) {
        $pass = htmlspecialchars($_POST['pass']);
      }else {
        $erorrs['pass'] = 'اكلمة المرور مطلوبة';
      }

      // remeber validation
      if (isset($_POST['remeber']) && !empty($_POST['remeber'])) {
        $remeber = $_POST['remeber'] == 1 ? 1: 0;
      }

      // errors view
      if (empty($erorrs)) {
        if ($user = login($username, $pass)) {
          $_SESSION['user'] = $user;
          header("Location: profile.php");
          exit();
        }else {
          $erorrs['username'] = 'اسم المستخدم او كلمة المرور خاطئة';
        }
      }

    endif;?>

    <?php
      include $inc . 'header.php';?>

    <div class="login" id="login">
      <div class="container">
        <h1 class="title inline-center">تسجيل الدخول</h1>
        <form action="<?php echo $_SERVER['PHP_SELF'];?>" method="post">
          <div class="input-container">
            <input id="username" type="text" name="username">
            <label for="username">اسم المستخدم</label>
          </div>
          <?php if (isset($erorrs['username'])):?>
            <p class="erorr"><?php echo $erorrs['username'];?></p>
          <?php endif;?>
          <div class="input-container">
            <input id="password" type="password" name="pass">
            <label for="password">كلمة المرور</label>
          </div>
          <?php if (isset($erorrs['pass'])):?>
            <p class="erorr"><?php echo $erorrs['pass'];?></p>
          <?php endif;?>
          <div class="input-container margin-1">
            <input id="remeber" type="checkbox" name="remeber">
            <label class="checkbox" for="remeber">تذكرني</label>
          </div>
          <div class="input-container margin-1">
            <input type="submit" name="login" value="تسجيل الدخول">
          </div>
        </form>
      </div>
    </div>

  <?php endif?>

<?php
  include $inc . 'footer.php';
}else {
  header('Location: index.php');
  exit();
}
?>