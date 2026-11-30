<?php if ($options["cart_enabled"]): ?>
  <!-- 
  <?= $owner['phone_number']; ?>
  <?= $product['name'] ?>" -->
  <button class="contact" onclick="addProductToCart(<?= $country['id'] ?>, <?= $product['id'] ?>)">
    إضافة الى السلة
  </button>
<?php else: ?>
  <a target="_blank" class="contact" href="https://wa.me/<?php echo $owner['phone_number']; ?>?text=<?php echo product_msg($product['name'], $product['price'], $product['id']); ?>">
    شراء المنتج
    <i class="fab fa-whatsapp"></i>
  </a>
<?php endif; ?>