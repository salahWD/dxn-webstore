<?php
session_start();
include 'init.php';

// get random products to show it in home page
$products = random_products($country["id"], 2);

$page_css = "css/cart.css";

include $inc . 'header.php';

?>

<div class="container">
    <div class="checkout-container">
        <h2>سلة المشتريات</h2>
        <div class="cart-items">
            <?php foreach ($products as $product): ?>
                <div class="cart-item">
                    <div class="cart-item-image">
                        <img src="<?= $img_folder . "products/" . $product["img"] ?>" alt="<?= $product["name"] ?>">
                    </div>
                    <div class="cart-item-details">
                        <div class="cart-item-name"><?= $product["name"] ?></div>
                        <div class="cart-item-price"><?= $product["price"] ?> <?= $country["currency"] ?></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="summary">
            <div class="summary-row total">
                <div>الإجمالي</div>
                <div><?= array_reduce($products, fn($sum, $current) => $sum += floatval($current["price"]), 0) ?> <?= $country["currency"] ?></div>
            </div>
        </div>

        <div class="button-row">
            <a class="button" href="/">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M11.7 17.7L16.4 13H4V11H16.4L11.7 6.3L13.1 4.9L20.2 12L13.1 19.1L11.7 17.7Z" fill="white" />
                </svg>
                إرسال الطلب
            </a>
        </div>
    </div>

</div>

</html>