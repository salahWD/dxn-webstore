function addProductToCart(countryId, productId) {

  let cartItemsCounterEl = document.getElementById("cart-items-counter");

  fetch('/api/cart.php', {
    method: 'POST',
    headers: {
      'Accept': 'application/json',
      'Content-Type': 'application/json',
    },
    body: JSON.stringify({
      country: countryId,
      product: productId,
      count: 1,
      cart: window.cart_id
    }),
  }).then(response => response.json())
    .then(data => {
      if (data && data.response && data.response.cart_id) {
        window.cart_id = data.response.cart_id;
      }
      cartItemsCounterEl.classList.add("active");
      cartItemsCounterEl.innerHTML = data.items_count;
    })
    .catch(e => console.error("error when adding product to cart: " + e));
}
