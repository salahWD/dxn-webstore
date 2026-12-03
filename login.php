<?php
session_start();
if (!isset($_SESSION['owner'])) {
  include 'init.php';

  // login.php: the distributor signs in; login.php?form=signup: a new distributor account
  $signup = isset($_GET['form']) && $_GET['form'] == 'signup';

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

  if ($signup && $_SERVER['REQUEST_METHOD'] == 'POST') {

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

    // get token randomle function
    function getToken($name, $phone) {
      $last_letter = $name[strlen($name) - 1];
      $number_slice = $phone[strlen($phone) - 3];$number_slice .= $phone[strlen($phone) - 2];
      $alphabet = "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789";
      $token = $alphabet[rand(0, strlen($alphabet) - 1)] . floor($number_slice * 9954.5) . $alphabet[rand(0, strlen($alphabet) - 1)] . $last_letter . $alphabet[rand(0, strlen($alphabet) - 1)];
      return $token;
    }

    // username validation
    if (isset($_POST['username']) && !empty($_POST['username'])) {
      $username = validation($_POST['username']);
    }else {
      $erorrs['username'] = 'اسم المستخدم مطلوب';
    }

    // unique username confirm
    if (ther_is_user($username)) {
      $erorrs['username'] = 'هذا الاسم مستخدم بالفعل، اختر اسماً آخر';
    }

    // phone number validation
    if (isset($_POST['phone']) && !empty($_POST['phone'])) {
      $phone = validation($_POST['phone']);
    }else {
      $erorrs['phone'] = 'رقم واتساب مطلوب';
    }

    // email validation
    if (isset($_POST['email']) && !empty($_POST['email'])) {
      $email = validation($_POST['email']);
    }else {
      $erorrs['email'] = 'البريد الإلكتروني مطلوب';
    }

    // address validation
    if (isset($_POST['address']) && !empty($_POST['address'])) {
      $address = validation($_POST['address']);
    }else {
      $erorrs['address'] = 'المدينة والبلد مطلوبان';
    }

    // password validation
    if (isset($_POST['pass']) && !empty($_POST['pass'])) {
      $pass = htmlspecialchars($_POST['pass']);
    }else {
      $erorrs['pass'] = 'كلمة المرور مطلوبة';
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

  }elseif (!$signup && $_SERVER['REQUEST_METHOD'] == 'POST') {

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
      $erorrs['pass'] = 'كلمة المرور مطلوبة';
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
        $erorrs['username'] = 'اسم المستخدم أو كلمة المرور غير صحيحة';
      }
    }

  }

  // ---------------------------------------------------------------- the page
  include $inc . 'store.php';

  // a field: its label, its input, the server's reason (or the browser check's reason, hidden until needed)
  function hw_field($id, $name, $label, $input, $client_err, $hint = '', $full = false) {
    global $erorrs;
    $err = isset($erorrs[$name]) ? $erorrs[$name] : '';
    $value = ($name !== 'pass' && isset($_POST[$name])) ? ' value="' . hw_e($_POST[$name]) . '"' : '';
    $described = ($hint ? $id . '-hint ' : '') . $id . '-err';
    $out  = '<div class="field' . ($full ? ' field--full' : '') . '">';
    $out .= '<label for="' . $id . '">' . $label . '</label>';
    $out .= '<input id="' . $id . '" name="' . $name . '" ' . $input . $value . ' required aria-describedby="' . $described . '"' . ($err ? ' aria-invalid="true"' : '') . '>';
    if ($hint) $out .= '<p class="field__hint" id="' . $id . '-hint">' . $hint . '</p>';
    $out .= '<p class="field__error" id="' . $id . '-err"' . ($err ? '' : ' hidden') . '>' . hw_e($err ? $err : $client_err) . '</p>';
    return $out . '</div>';
  }

  $page = $signup ? array(
    'title'       => 'حساب موزع جديد | طريق الصحة',
    'description' => 'أنشئ حساب موزع في طريق الصحة لتحصل على رابط متجر يرسل طلبات منتجات DXN إلى رقم واتساب الخاص بك.',
    'current'     => 'signup',
    'bar'         => false,
    'bodyClass'   => 'page-operate page-auth',
  ) : array(
    'title'       => 'دخول الموزعين | طريق الصحة',
    'description' => 'دخول موزعي طريق الصحة إلى حسابهم للحصول على رابط متجرهم الذي يرسل الطلبات إلى رقم واتساب الخاص بهم.',
    'current'     => 'login',
    'bar'         => false,
    'bodyClass'   => 'page-operate page-auth',
  );
  include $inc . 'header.php';
  $status = $erorrs ? 'عدد الحقول التي تحتاج تصحيحاً: ' . count($erorrs) : '';
  $arrow = '<svg class="m-arrow" viewBox="0 0 12 12" aria-hidden="true"><path class="m-arrow__stem" d="M1 6h8"></path><path class="m-arrow__head" d="M4.5 2.5 8 6l-3.5 3.5"></path></svg>';
?>
      <section class="section auth" aria-labelledby="auth-h">
        <div class="wrap auth__grid">
<?php if ($signup):?>
          <div class="auth__intro">
            <h1 id="auth-h">حساب موزع جديد</h1>
            <p class="auth__lead">سجّل رقم واتساب الذي تستقبل عليه الطلبات، فتحصل على رابط متجر باسمك. من يطلب من رابطك تصل رسالته إلى رقمك.</p>
            <div class="bubble bubble--in auth__note"><p>لديك حساب؟ <a class="link" href="login.php">سجّل الدخول<?php echo $arrow;?></a></p></div>
          </div>
          <form class="form auth__form bubble" action="login.php?form=signup" method="post" novalidate data-fix="عدد الحقول التي تحتاج تصحيحاً: {n}">
            <?php echo hw_field('f-user', 'username', 'اسم المستخدم', 'type="text" autocomplete="username"', 'اختر اسم مستخدم.');?>

            <?php echo hw_field('f-phone', 'phone', 'رقم واتساب', 'type="tel" inputmode="tel" autocomplete="tel" dir="ltr" pattern="[0-9+ ]{8,16}"', 'اكتب رقم واتساب بمفتاح البلد، من 8 إلى 16 رقماً.', 'بمفتاح البلد، بالأرقام فقط.');?>

            <?php echo hw_field('f-email', 'email', 'البريد الإلكتروني', 'type="email" inputmode="email" autocomplete="email" dir="ltr"', 'اكتب بريداً إلكترونياً فيه @.');?>

            <?php echo hw_field('f-address', 'address', 'المدينة والبلد', 'type="text" autocomplete="address-level2" placeholder="إسطنبول، تركيا"', 'اكتب مدينتك وبلدك.');?>

            <?php echo hw_field('f-pass', 'pass', 'كلمة المرور', 'type="password" autocomplete="new-password"', 'اختر كلمة مرور.', '', true);?>

            <label class="check field--full" for="f-remember"><input id="f-remember" name="remeber" type="checkbox" value="1"<?php echo !empty($_POST['remeber']) ? ' checked' : '';?>><span>تذكرني على هذا الجهاز</span></label>
            <div class="btn-row"><button class="btn btn--ink" type="submit" name="signup">أنشئ الحساب</button></div>
            <p class="form__status" data-form-status role="status"><?php echo hw_e($status);?></p>
          </form>
<?php else:?>
          <div class="auth__intro">
            <h1 id="auth-h">دخول الموزعين</h1>
            <p class="auth__lead">ادخل إلى حسابك لتأخذ رابط متجرك. كل طلب يصل من رابطك يُرسل إلى رقم واتساب الخاص بك.</p>
            <div class="bubble bubble--in auth__note"><p>ليس لديك حساب موزع؟ <a class="link" href="login.php?form=signup">أنشئ حساباً جديداً<?php echo $arrow;?></a></p></div>
          </div>
          <form class="form auth__form bubble" action="login.php" method="post" novalidate data-fix="عدد الحقول التي تحتاج تصحيحاً: {n}">
            <?php echo hw_field('f-user', 'username', 'اسم المستخدم', 'type="text" autocomplete="username"', 'اكتب اسم المستخدم الذي سجّلت به.', '', true);?>

            <?php echo hw_field('f-pass', 'pass', 'كلمة المرور', 'type="password" autocomplete="current-password"', 'اكتب كلمة المرور.', '', true);?>

            <label class="check field--full" for="f-remember"><input id="f-remember" name="remeber" type="checkbox" value="1"<?php echo !empty($_POST['remeber']) ? ' checked' : '';?>><span>تذكرني على هذا الجهاز</span></label>
            <div class="btn-row"><button class="btn btn--ink" type="submit" name="login">سجّل الدخول</button></div>
            <p class="form__status" data-form-status role="status"><?php echo hw_e($status);?></p>
          </form>
<?php endif;?>
        </div>
      </section>
<?php
  include $inc . 'footer.php';
}else {
  header('Location: index.php');
  exit();
}
?>
