function $(selector, output = "notArray") {
  let elements = document.querySelectorAll(selector);
  if (elements.length > 1) {
    return elements;
  }else if (elements.length == 1) {
    if (output == "array") {
      return elements;
    }else {
      return elements[0];
    }
  }else {
    return undefined;
  }
}
if (document.querySelectorAll('#model').length > 0){

  let model         = $('#model');
  let modelBg       = $('#model-bg');
  let close         = $('#model-close');
  let title         = $('#model-title');
  let modelImg      = $('#model-img');
  let description   = $('#model-description');
  let price         = $('#model-price');
  let img           = document.querySelectorAll('.product-img');
  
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
}
if (document.querySelector('#window-view')) {
  let windowBtn = $("#window-view");
  let fullBtn   = $("#full-view");
  
  windowBtn.addEventListener('click', () => {
    windowBtn.classList.add("active");
    fullBtn.classList.remove("active");
    $('.row').classList.add('card-view')
    $('.row').classList.remove('full-view');
    $(".col-md-12", "array").forEach(product => {
      product.classList.add("col-md-3");
      product.classList.remove("col-md-12");
    });
  });
  
  fullBtn.addEventListener('click', () => {
    fullBtn.classList.add("active");
    windowBtn.classList.remove("active");
    $('.row').classList.add('full-view');
    $('.row').classList.remove('card-view');
    $(".col-md-3", "array").forEach(product => {
      product.classList.add("col-md-12");
      product.classList.remove("col-md-3");
    });
  });
}
if (document.querySelector('#products-slider')) {
  let transitionEffect    = `all 500ms ease-out`;
  let productsList        = $('.products-slider .product');
  let productsSlider      = $('#products-slider');
  let prevBtn             = $('#prev-btn');
  let nextBtn             = $('#next-btn');
  let size                = productsList[0].clientWidth;
  let slidesInOneRow      = 4;
  let slidesInOneSwap     = 2;
  let sliderCounter       = 0;

  function slide(direction, slidesInSwap) {
    if (direction == 'next') {
      if ((sliderCounter + slidesInOneRow) < productsList.length) {
        productsSlider.style.transition = transitionEffect;
        productsSlider.style.transform = `translateX(${size * (slidesInSwap + sliderCounter)}px)`;
        sliderCounter += slidesInSwap;
      }
    }else {
      if (sliderCounter > 0) {
        productsSlider.style.transition = transitionEffect;
        productsSlider.style.transform = `translateX(${size * ((slidesInSwap * -1) + sliderCounter)}px)`;
        sliderCounter -= slidesInSwap;
      }
    }
  }

  nextBtn.addEventListener('click', () => {
    slide('next', slidesInOneSwap);  
  });

  prevBtn.addEventListener('click', () => {
    slide('prev', slidesInOneSwap);
  });

  let autoSlide = setInterval(() => {
    if ((sliderCounter + slidesInOneRow) >= productsList.length) {
      autoDirection = 'back';
    }else if (sliderCounter <= 0) {
      autoDirection = 'front';
    }
    if (autoDirection == 'front') {
      slide('next', 1);
    }else {
      slide('prev', 1);
    }
  }, 3000);
}