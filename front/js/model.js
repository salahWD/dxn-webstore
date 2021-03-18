let model         = $('#model');
let modelBg       = $('#model-bg');
let close         = $('#model-close');
let title         = $('#model-title');
let modelImg      = $('#model-img');
let description   = $('#model-description');
let price         = $('#model-price');
let img           = document.querySelectorAll('.product-img');

function $(selector) {
  let elements = document.querySelectorAll(selector);
  if (elements.length > 1) {
    return elements;
  }else if (elements.length == 1) {
    return elements[0];
  }else {
    return undefined;
  }
}

img.forEach(img => {
  img.addEventListener('click', () => {
    let viewImg     = img.querySelector('img').src;
    let product     = img.parentElement;
    title.innerHTML         = product.querySelector('.name').innerHTML;
    description.innerHTML   = product.querySelector('.description').innerHTML;
    price.innerHTML         = product.querySelector('.price').innerHTML;
    modelImg.setAttribute('src', viewImg);
    model.classList.add('active');
  });
});

close.addEventListener('click', () => {
  model.classList.remove('active');
});

modelBg.addEventListener('click', () => {
  model.classList.remove('active');
});

let windowBtn = $("#window-view");
let fullBtn   = $("#full-view");

windowBtn.addEventListener('click', () => {
  windowBtn.classList.add("active");
  fullBtn.classList.remove("active");
  $('.row').classList.add('card-view')
  $('.row').classList.remove('full-view');
  $(".col-md-12").forEach(product => {
    product.classList.add("col-md-3");
    product.classList.remove("col-md-12");
  });
});

fullBtn.addEventListener('click', () => {
  fullBtn.classList.add("active");
  windowBtn.classList.remove("active");
  $('.row').classList.add('full-view');
  $('.row').classList.remove('card-view');
  $(".col-md-3").forEach(product => {
    product.classList.add("col-md-12");
    product.classList.remove("col-md-3");
  });
});