if (document.querySelectorAll('#model').length > 0) {

  let model         = $('#model');
  let modelBg       = $('#model-bg');
  let close         = $('#model-close');
  let title         = $('#model-title');
  let modelImg      = $('#model-img');
  let description   = $('#model-description');
  let price         = $('#model-price');
  let contact       = $('#model-contact');
  let img           = document.querySelectorAll('.product-img');

  if (document.getElementById("share")) {
    var shareBtn      = $('#share');
    var url           = shareBtn.getAttribute("data-url");
    var productUrl    = `${url}`;
    shareBtn.addEventListener("click", () => {
      shareBtn.classList.add("active")
      window.navigator.clipboard.writeText(productUrl);
    });
  }
  
  function openProduct(productElement) {
    if (document.getElementById("share")) {
      shareBtn.classList.remove("active");
      productUrl              = `${url}&product=${productElement.id}`;
    }
    let viewImg             = productElement.querySelector('img').src;
    title.innerHTML         = productElement.querySelector('.name').innerHTML;
    description.innerHTML   = productElement.querySelector('.description').innerHTML;
    price.innerHTML         = productElement.querySelector('.price').innerHTML;
    contact.href            = productElement.querySelector('.contact').href;
    modelImg.setAttribute('src', viewImg);
    model.classList.add('active');
  }
  
  img.forEach(img => {
    img.addEventListener('click', () => {
      openProduct(img.parentElement);
    });
  });
  
  close.addEventListener('click', () => {
    model.classList.remove('active');
  });
  
  modelBg.addEventListener('click', () => {
    model.classList.remove('active');
  });

  document.addEventListener('DOMContentLoaded', function() {

    let params = new URLSearchParams(location.search);

    let product = null;

    if (product = document.getElementById(`${params.get("product")}`)) {
      setTimeout(() => {
        openProduct(product)
      }, 500);
    }
  });
}