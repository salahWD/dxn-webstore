<?php
session_start();
if (isset($_SESSION['user']) && !empty($_SESSION['user']) && is_numeric($_SESSION['user'])) {
  include 'init.php';

  if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $erorrs = array();

    // function to validate every data type
    function validation($data)
    {
      $data = trim($data);
      $data = strip_tags($data);
      $data = htmlspecialchars($data);
      return $data;
    }

    // check if user exists
    function ther_is_user($username)
    {
      global $con;
      $stmt = $con->prepare("SELECT id FROM users WHERE username = ? && id != ?");
      $stmt->execute([$username, $_SESSION['user']]);
      if ($stmt->rowCount() > 0) {
        return $stmt->fetch(PDO::FETCH_NUM)[0];
      } else {
        return false;
      }
    }

    // check for username and password to login
    function login($username, $pass)
    {
      global $con;
      $stmt = $con->prepare("SELECT id FROM users WHERE password = ? AND username = ? LIMIT 1");
      $stmt->execute([$pass, $username]);
      if ($stmt->rowCount() > 0) {
        return $stmt->fetch(PDO::FETCH_NUM)[0];
      } else {
        return false;
      }
    }

    // username validation
    if (isset($_POST['username']) && !empty($_POST['username'])) {
      $username = validation($_POST['username']);
    } else {
      $erorrs['username'] = 'اسم المستخدم مطلوب';
    }

    // unique username confirm
    if (ther_is_user($username)) {
      $erorrs['username'] = 'هذا الاسم مستخدم بالفعل';
    }

    // phone number validation
    if (isset($_POST['phone']) && !empty($_POST['phone'])) {
      $phone = validation($_POST['phone']);
    } else {
      $erorrs['phone'] = 'رقم الهاتف مطلوب';
    }

    // email validation
    if (isset($_POST['email']) && !empty($_POST['email'])) {
      $email = validation($_POST['email']);
    } else {
      $erorrs['email'] = 'البريد الألكتروني مطلوب';
    }

    // address validation
    if (isset($_POST['address']) && !empty($_POST['address'])) {
      $address = validation($_POST['address']);
    } else {
      $erorrs['address'] = 'العنوان مطلوب';
    }

    // password validation
    if (!isset($_POST['pass']) || empty($_POST['pass'])) {
      $pass = false;
    } else {
      $pass = htmlspecialchars($_POST['pass']);
    }

    if (empty($erorrs)) {
      if ($pass == false) {
        $stmt = $con->prepare("UPDATE users SET username=?, phone_number=?, email=?, address=? WHERE id = ?");
        $stmt->execute([
          $username,
          $phone,
          $email,
          $address,
          $_SESSION['user'],
        ]);
      } else {
        $stmt = $con->prepare("UPDATE users SET username=?, phone_number=?, email=?, address=?, password=? WHERE id = ?");
        $stmt->execute([
          $username,
          $phone,
          $email,
          $address,
          $pass,
          $_SESSION['user'],
        ]);
      }
    }
  }

  include $inc . 'header.php';

  $stmt = $con->prepare("SELECT * FROM users WHERE id = ?");
  $stmt->execute([$_SESSION['user']]);

  if ($stmt->rowCount() > 0) {
    $info = $stmt->fetch(PDO::FETCH_ASSOC); ?>

    <div class="profile">
      <div class="container">
        <h1 class="title inline-center">معلومات الحساب</h1>
        <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
          <div class="input-container">
            <input id="link" disabled class="active" value="https://health.happiness2u.com/home.php?owner=<?php echo $info['token']; ?>&country=<?php echo $country["id"]; ?>">
            <label for="link">الرابط الشخصي</label>
            <img class="flag" src="<?php echo $img_folder . "flags/" . $country["flag"]; ?>" alt="<?php echo $country["name"]; ?>">
          </div>
          <div class="input-container">
            <input id="username" type="text" name="username" class="active" value="<?php echo $info['username']; ?>">
            <label for="username">اسم المستخدم</label>
          </div>
          <?php if (isset($erorrs['username'])): ?>
            <p class="erorr"><?php echo $erorrs['username']; ?></p>
          <?php endif; ?>
          <div class="input-container">
            <input id="phone" type="number" name="phone" class="active" value="<?php echo $info['phone_number']; ?>">
            <label for="phone">رقم الهاتف</label>
          </div>
          <?php if (isset($erorrs['phone'])): ?>
            <p class="erorr"><?php echo $erorrs['phone']; ?></p>
          <?php endif; ?>
          <div class="input-container">
            <input id="email" type="email" name="email" class="active" value="<?php echo $info['email']; ?>">
            <label for="email">البريد الألكتروني</label>
          </div>
          <?php if (isset($erorrs['email'])): ?>
            <p class="erorr"><?php echo $erorrs['email']; ?></p>
          <?php endif; ?>
          <div class="input-container">
            <input id="address" type="text" name="address" class="active" value="<?php echo $info['address']; ?>">
            <label for="address">العنوان : مثال (تركيا / اسطنبول)</label>
          </div>
          <?php if (isset($erorrs['address'])): ?>
            <p class="erorr"><?php echo $erorrs['address']; ?></p>
          <?php endif; ?>
          <div class="input-container">
            <input id="password" type="password" name="pass">
            <label for="password">تغيير كلمة المرور</label>
          </div>
          <?php if (isset($erorrs['pass'])): ?>
            <p class="erorr"><?php echo $erorrs['pass']; ?></p>
          <?php endif; ?>
          <div class="input-container">
            <input type="submit" name="signup" value="تعديل">
          </div>
          <div class="input-container">
            <a class="cancel" href="./home.php">الغاء</a>
          </div>
        </form>
      </div>
    </div>
  <?php
  } else {
    header("Location: index.php");
    exit();
  } ?>

<?php
  include $inc . 'footer.php';
} else {
  header('Location: index.php');
  exit();
} ?>